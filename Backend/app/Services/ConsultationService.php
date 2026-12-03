<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConsultationService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function lister(User $user): Collection
    {
        return Consultation::with(['patient.user', 'medecin.user'])
            ->when($user->estPatient(), fn ($q) => $q->where('patient_id', $user->id))
            ->when($user->estMedecin(), fn ($q) => $q->whereHas(
                'patient', fn ($p) => $p->where('medecin_id', $user->id)
            ))
            ->orderByDesc('id')
            ->get();
    }

    public function detail(Consultation $consultation): Consultation
    {
        return $consultation->load(['patient.user', 'medecin.user']);
    }

    public function creer(User $acteur, array $donnees): Consultation
    {
        return $acteur->estMedecin()
            ? $this->planifier($acteur, $donnees)
            : $this->demander($acteur, $donnees);
    }

    private function demander(User $patient, array $donnees): Consultation
    {
        return DB::transaction(function () use ($patient, $donnees) {
            $medecinId = Patient::where('user_id', $patient->id)->value('medecin_id');

            $consultation = Consultation::create([
                'patient_id' => $patient->id,
                'medecin_id' => $medecinId,
                'type' => $donnees['type'],
                'motif' => $donnees['motif'],
                'statut' => 'Demandée',
            ]);

            if ($medecinId !== null) {
                $this->notifications->envoyer($medecinId, "Nouvelle demande de consultation de {$patient->prenom} {$patient->nom}.", 'CONSULTATION');
            }

            return $this->detail($consultation);
        });
    }

    private function planifier(User $medecin, array $donnees): Consultation
    {
        $this->refuserDatePassee($donnees['date_heure']);

        return DB::transaction(function () use ($medecin, $donnees) {
            Medecin::firstOrCreate(['user_id' => $medecin->id], ['specialite' => 'Généraliste']);

            $consultation = Consultation::create([
                'patient_id' => $donnees['patient_id'],
                'medecin_id' => $medecin->id,
                'date_heure' => $donnees['date_heure'],
                'type' => $donnees['type'],
                'motif' => $donnees['motif'],
                'lien_visio' => $donnees['type'] === 'Téléconsultation' ? ($donnees['lien_visio'] ?? null) : null,
                'statut' => 'Confirmée',
            ]);

            $this->notifications->envoyer(
                $consultation->patient_id,
                'Consultation planifiée le ' . $consultation->date_heure->format('d/m/Y à H:i'),
                'CONSULTATION'
            );

            return $this->detail($consultation);
        });
    }

    public function modifier(Consultation $consultation, array $donnees): Consultation
    {
        $ancienneDate = $consultation->date_heure?->format('Y-m-d H:i');

        if (!empty($donnees['date_heure'])
            && Carbon::parse($donnees['date_heure'])->format('Y-m-d H:i') !== $ancienneDate) {
            $this->refuserDatePassee($donnees['date_heure']);
        }

        $lien = array_key_exists('lien_visio', $donnees) ? $donnees['lien_visio'] : $consultation->lien_visio;

        $consultation->update([
            'date_heure' => array_key_exists('date_heure', $donnees) ? $donnees['date_heure'] : $consultation->date_heure,
            'type' => $donnees['type'],
            'motif' => $donnees['motif'],
            'lien_visio' => $donnees['type'] === 'Téléconsultation' ? $lien : null,
            'compte_rendu' => array_key_exists('compte_rendu', $donnees) ? $donnees['compte_rendu'] : $consultation->compte_rendu,
        ]);

        $nouvelleDate = $consultation->date_heure?->format('Y-m-d H:i');
        if ($consultation->statut === 'Confirmée' && $nouvelleDate !== null && $nouvelleDate !== $ancienneDate) {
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
        $date = $dateHeure ?: $consultation->date_heure;
        if (!$date) {
            $this->refuser('date_heure', 'Fixez la date avant de confirmer.');
        }
        $this->refuserDatePassee($date);

        return $this->transition($consultation, $acteur, ['Demandée'], 'Confirmée', $dateHeure ? ['date_heure' => $dateHeure] : []);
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

    private function transition(Consultation $consultation, User $acteur, array $autorises, string $statut, array $extra = []): Consultation
    {
        if (!in_array($consultation->statut, $autorises, true)) {
            $this->refuser('statut', "Action impossible : la consultation est actuellement « {$consultation->statut} ».");
        }

        return DB::transaction(function () use ($consultation, $acteur, $statut, $extra) {
            $consultation->update(['statut' => $statut] + $extra);

            if ($acteur->estMedecin()) {
                $this->notifications->envoyer($consultation->patient_id, "Votre consultation est maintenant : {$statut}", 'CONSULTATION');
            } elseif ($consultation->medecin_id !== null) {
                $this->notifications->envoyer($consultation->medecin_id, "{$acteur->prenom} {$acteur->nom} a annulé sa consultation.", 'CONSULTATION');
            }

            return $this->detail($consultation);
        });
    }

    private function refuserDatePassee($date): void
    {
        if (Carbon::parse($date)->lte(now())) {
            $this->refuser('date_heure', 'La date de la consultation est passée. Choisissez une date future.');
        }
    }

    private function refuser(string $champ, string $message): never
    {
        throw ValidationException::withMessages([$champ => [$message]]);
    }
}