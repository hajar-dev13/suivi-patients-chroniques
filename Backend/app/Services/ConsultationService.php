<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\Medecin;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConsultationService
{
    private const LIEN_VISIO = 'https://meet.suivi-patients.ma/room-';

    public function __construct(private NotificationService $notifications)
    {
    }

    /**
     * Patient : ses consultations. Médecin : toutes les consultations.
     */
    public function lister(User $user): Collection
    {
        return Consultation::with(['patient.user', 'medecin.user'])
            ->when($user->estPatient(), fn ($query) => $query->where('patient_id', $user->id))
            ->orderByDesc('id')
            ->get();
    }

    public function detail(Consultation $consultation): Consultation
    {
        return $consultation->load(['patient.user', 'medecin.user']);
    }

    /**
     * Un patient fait une demande ; un médecin planifie une consultation.
     */
    public function creer(User $acteur, array $donnees): Consultation
    {
        return $acteur->estMedecin()
            ? $this->planifier($acteur, $donnees)
            : $this->demander($acteur, $donnees);
    }

    /**
     * Demande du patient : statut « Demandée », sans médecin ni date pour l'instant.
     */
    private function demander(User $patient, array $donnees): Consultation
    {
        return DB::transaction(function () use ($patient, $donnees) {
            $consultation = Consultation::create([
                'patient_id' => $patient->id,
                'type' => $donnees['type'],
                'motif' => $donnees['motif'],
                'statut' => 'Demandée',
            ]);
            $this->majLienVisio($consultation);

            $this->notifications->envoyerAuxMedecins(
                "Demande de consultation de {$patient->prenom} {$patient->nom} : {$consultation->motif}",
                'CONSULTATION'
            );

            return $this->detail($consultation);
        });
    }

    /**
     * Planification par le médecin : statut « Confirmée » d'emblée, le patient est notifié.
     */
    private function planifier(User $medecin, array $donnees): Consultation
    {
        return DB::transaction(function () use ($medecin, $donnees) {
            $this->assurerFicheMedecin($medecin);

            $consultation = Consultation::create([
                'patient_id' => $donnees['patient_id'],
                'medecin_id' => $medecin->id,
                'date_heure' => $donnees['date_heure'],
                'type' => $donnees['type'],
                'motif' => $donnees['motif'],
                'statut' => 'Confirmée',
            ]);
            $this->majLienVisio($consultation);

            $this->notifications->envoyer(
                $consultation->patient_id,
                'Consultation planifiée le ' . $consultation->date_heure->format('d/m/Y à H:i'),
                'CONSULTATION'
            );

            return $this->detail($consultation);
        });
    }

    /**
     * Modifier : date, type, motif, compte rendu. Le patient est prévenu si la date change.
     */
    public function modifier(Consultation $consultation, array $donnees): Consultation
    {
        $ancienneDate = $consultation->date_heure?->format('Y-m-d H:i:s');

        $consultation->update([
            'date_heure' => array_key_exists('date_heure', $donnees) ? $donnees['date_heure'] : $consultation->date_heure,
            'type' => $donnees['type'],
            'motif' => $donnees['motif'],
            'compte_rendu' => array_key_exists('compte_rendu', $donnees) ? $donnees['compte_rendu'] : $consultation->compte_rendu,
        ]);
        $this->majLienVisio($consultation);

        $nouvelleDate = $consultation->date_heure?->format('Y-m-d H:i:s');
        if ($nouvelleDate !== null && $nouvelleDate !== $ancienneDate) {
            $this->notifications->envoyer(
                $consultation->patient_id,
                'La date de votre consultation est maintenant le ' . $consultation->date_heure->format('d/m/Y à H:i'),
                'CONSULTATION'
            );
        }

        return $this->detail($consultation);
    }

    public function confirmer(Consultation $consultation, User $acteur, ?string $dateHeure = null): Consultation
    {
        return $this->transition(
            $consultation, $acteur, ['Demandée'], 'Confirmée',
            $dateHeure ? ['date_heure' => $dateHeure] : []
        );
    }

    public function terminer(Consultation $consultation, User $acteur): Consultation
    {
        return $this->transition($consultation, $acteur, ['Confirmée'], 'Terminée');
    }

    public function annuler(Consultation $consultation, User $acteur): Consultation
    {
        return $this->transition($consultation, $acteur, ['Demandée', 'Confirmée'], 'Annulée');
    }

    public function supprimer(Consultation $consultation): void
    {
        $consultation->delete();
    }

    /**
     * Changement de statut : vérifie que la transition est permise,
     * assigne le médecin si besoin, puis envoie la notification
     * (<<include>> « Envoyer une notification »).
     */
    private function transition(Consultation $consultation, User $acteur, array $statutsAutorises, string $nouveauStatut, array $extra = []): Consultation
    {
        if (!in_array($consultation->statut, $statutsAutorises, true)) {
            throw ValidationException::withMessages([
                'statut' => ["Action impossible : la consultation est actuellement « {$consultation->statut} »."],
            ]);
        }

        return DB::transaction(function () use ($consultation, $acteur, $nouveauStatut, $extra) {
            $attributs = ['statut' => $nouveauStatut] + $extra;

            // Le premier médecin qui s'en occupe devient le médecin responsable
            if ($acteur->estMedecin() && $consultation->medecin_id === null) {
                $this->assurerFicheMedecin($acteur);
                $attributs['medecin_id'] = $acteur->id;
            }

            $consultation->update($attributs);
            $this->notifierChangement($consultation, $acteur);

            return $this->detail($consultation);
        });
    }

    private function notifierChangement(Consultation $consultation, User $acteur): void
    {
        if ($acteur->estMedecin()) {
            // Le médecin agit : le patient est prévenu
            $this->notifications->envoyer(
                $consultation->patient_id,
                "Votre consultation est maintenant : {$consultation->statut}",
                'CONSULTATION'
            );
            return;
        }

        // Le patient agit (il annule) : les médecins sont prévenus
        $this->notifications->envoyerAuxMedecins(
            "{$acteur->prenom} {$acteur->nom} a annulé sa consultation ({$consultation->motif}).",
            'CONSULTATION'
        );
    }

    // Une téléconsultation a un lien de visio, une consultation présentielle n'en a pas
    private function majLienVisio(Consultation $consultation): void
    {
        $lien = $consultation->type === 'Téléconsultation' ? self::LIEN_VISIO . $consultation->id : null;

        if ($consultation->lien_visio !== $lien) {
            $consultation->update(['lien_visio' => $lien]);
        }
    }

    // La clé étrangère medecin_id pointe vers la table medecins : la fiche doit exister
    private function assurerFicheMedecin(User $medecin): void
    {
        Medecin::firstOrCreate(['user_id' => $medecin->id], ['specialite' => 'Généraliste']);
    }
}