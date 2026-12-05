<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\Traitement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TraitementService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function lister(User $user): Collection
    {
        return Traitement::with(['patient.user', 'rappels'])
            ->when($user->estPatient(), fn ($query) => $query->where('patient_id', $user->id))
            ->when($user->estMedecin(), fn ($query) => $query->whereHas(
                'patient', fn ($p) => $p->where('medecin_id', $user->id)
            ))
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->get();
    }

    public function creer(User $medecin, array $donnees): Traitement
    {
        $patient = Patient::where('user_id', $donnees['patient_id'])
            ->where('medecin_id', $medecin->id)
            ->first();

        if (!$patient) {
            throw ValidationException::withMessages([
                'patient_id' => ['Ce patient ne fait pas partie de vos patients.'],
            ]);
        }

        return DB::transaction(function () use ($medecin, $patient, $donnees) {
            $traitement = Traitement::create([
                'patient_id' => $patient->user_id,
                'medecin_id' => $medecin->id,
                'medicament' => $donnees['medicament'],
                'posologie' => $donnees['posologie'],
                'date_debut' => $donnees['date_debut'],
                'date_fin' => $donnees['date_fin'],
                'statut' => 'En cours',
            ]);

            // Un rappel par heure saisie
            foreach ($donnees['heures_rappel'] as $heure) {
                $traitement->rappels()->create([
                    'message' => "Rappel ({$heure}) : prenez {$traitement->medicament} — {$traitement->posologie}",
                    'date_heure' => Carbon::parse($donnees['date_debut'] . ' ' . $heure),
                    'frequence' => $donnees['frequence_rappel'],
                    'actif' => true,
                ]);
            }

            $this->notifications->envoyer(
                $patient->user_id,
                "Nouveau traitement : {$traitement->medicament}. Rappels à " . implode(', ', $donnees['heures_rappel']),
                'INFO'
            );

            return $traitement->load(['patient.user', 'rappels']);
        });
    }

    public function detail(Traitement $traitement): Traitement
    {
        return $traitement->load(['patient.user', 'rappels']);
    }

    public function modifier(Traitement $traitement, array $donnees): Traitement
    {
        $traitement->update(Arr::except($donnees, ['frequence_rappel', 'heure_rappel', 'heures_rappel']));

        return $traitement->fresh(['patient.user', 'rappels']);
    }

    public function supprimer(Traitement $traitement): void
    {
        $traitement->delete();
    }

    public function terminer(Traitement $traitement): Traitement
    {
        $traitement->update(['statut' => 'Terminé']);

        return $traitement->fresh(['patient.user', 'rappels']);
    }
}