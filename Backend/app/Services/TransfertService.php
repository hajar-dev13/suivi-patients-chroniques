<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\Traitement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class TransfertService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    // Transfère un seul patient
    public function transferer(Patient $patient, int $nouveauId): void
    {
        $ancienId = $patient->medecin_id;

        if ((int) $ancienId === $nouveauId) {
            $this->refuser('Ce patient est déjà suivi par ce médecin.');
        }

        DB::transaction(function () use ($patient, $ancienId, $nouveauId) {
            $patient->loadMissing('user');
            $nouveau = User::findOrFail($nouveauId);
            $nom = "{$patient->user->prenom} {$patient->user->nom}";

            $patient->update(['medecin_id' => $nouveauId]);
            Traitement::where('patient_id', $patient->user_id)->update(['medecin_id' => $nouveauId]);
            Consultation::where('patient_id', $patient->user_id)->update(['medecin_id' => $nouveauId]);

            $this->notifications->envoyer($patient->user_id, "Vous êtes maintenant suivi(e) par le Dr {$nouveau->prenom} {$nouveau->nom}.", 'INFO');
            $this->notifications->envoyer($nouveauId, "Nouveau patient transféré : {$nom}.", 'INFO');

            if ($ancienId !== null) {
                $this->notifications->envoyer($ancienId, "Le patient {$nom} a été transféré à un autre médecin.", 'INFO');
            }

            Log::info("Transfert du patient {$patient->user_id} : médecin {$ancienId} vers {$nouveauId}");
        });
    }

    // Transfère tous les patients d'un médecin
    public function transfererTous(Medecin $source, int $nouveauId): int
    {
        if ((int) $source->user_id === $nouveauId) {
            $this->refuser('Choisissez un médecin différent.');
        }

        $patients = $source->patients()->get();

        if ($patients->isEmpty()) {
            $this->refuser("Ce médecin n'a aucun patient.");
        }

        DB::transaction(function () use ($patients, $nouveauId) {
            foreach ($patients as $patient) {
                $this->transferer($patient, $nouveauId);
            }
        });

        return $patients->count();
    }

    private function refuser(string $message): never
    {
        throw ValidationException::withMessages(['medecin_id' => [$message]]);
    }
}