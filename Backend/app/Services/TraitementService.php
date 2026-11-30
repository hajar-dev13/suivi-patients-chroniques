<?php

namespace App\Services;

use App\Models\Medecin;
use App\Models\Rappel;
use App\Models\Traitement;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TraitementService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    /**
     * Patient : ses traitements. Médecin : tous les traitements.
     */
    public function lister(User $user): Collection
    {
        return Traitement::with(['patient.user', 'rappels'])
            ->when($user->estPatient(), fn ($query) => $query->where('patient_id', $user->id))
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->get();
    }

    public function detail(Traitement $traitement): Traitement
    {
        return $traitement->load(['patient.user', 'rappels']);
    }

    /**
     * Prescrire un traitement :
     *  1. crée le traitement,
     *  2. programme son rappel (<<include>> « Programmer les rappels »),
     *  3. notifie le patient.
     */
    public function creer(User $medecin, array $donnees): Traitement
    {
        return DB::transaction(function () use ($medecin, $donnees) {
            // Sécurité : le médecin doit avoir sa fiche dans la table medecins
            Medecin::firstOrCreate(['user_id' => $medecin->id], ['specialite' => 'Généraliste']);

            $traitement = Traitement::create([
                'patient_id' => $donnees['patient_id'],
                'medecin_id' => $medecin->id,
                'medicament' => $donnees['medicament'],
                'posologie' => $donnees['posologie'],
                'date_debut' => $donnees['date_debut'],
                'date_fin' => $donnees['date_fin'],
                'statut' => 'En cours',
            ]);

            $this->programmerRappel(
                $traitement,
                $donnees['frequence_rappel'] ?? 'Quotidien',
                $donnees['heure_rappel'] ?? '08:00'
            );

            $this->notifications->envoyer(
                $traitement->patient_id,
                "Nouveau traitement prescrit : {$traitement->medicament}",
                'INFO'
            );

            return $this->detail($traitement);
        });
    }

    public function modifier(Traitement $traitement, array $donnees): Traitement
    {
        $traitement->update([
            'medicament' => $donnees['medicament'],
            'posologie' => $donnees['posologie'],
            'date_debut' => $donnees['date_debut'],
            'date_fin' => $donnees['date_fin'],
        ]);

        // Le message du rappel reste cohérent avec le traitement
        $traitement->rappels()->update(['message' => $this->messageRappel($traitement)]);

        return $this->detail($traitement);
    }

    /**
     * Terminer un traitement : il passe à « Terminé » et ses rappels sont désactivés.
     */
    public function terminer(Traitement $traitement): Traitement
    {
        $traitement->update(['statut' => 'Terminé']);
        $traitement->rappels()->update(['actif' => false]);

        return $this->detail($traitement);
    }

    /**
     * Les rappels sont supprimés avec le traitement (cascade définie dans les migrations).
     */
    public function supprimer(Traitement $traitement): void
    {
        $traitement->delete();
    }

    /**
     * Déclencher un rappel : crée une notification de type RAPPEL pour le patient.
     */
    public function declencher(Rappel $rappel)
    {
        if (!$rappel->actif) {
            throw ValidationException::withMessages([
                'rappel' => ['Ce rappel est désactivé.'],
            ]);
        }

        $rappel->loadMissing('traitement');

        return $this->notifications->envoyer($rappel->traitement->patient_id, $rappel->message, 'RAPPEL');
    }

    private function programmerRappel(Traitement $traitement, string $frequence, string $heure): Rappel
    {
        return Rappel::create([
            'traitement_id' => $traitement->id,
            'message' => $this->messageRappel($traitement),
            'date_heure' => $traitement->date_debut->format('Y-m-d') . ' ' . $heure . ':00',
            'frequence' => $frequence,
            'actif' => true,
        ]);
    }

    private function messageRappel(Traitement $traitement): string
    {
        return "Prendre {$traitement->medicament} : {$traitement->posologie}";
    }
}