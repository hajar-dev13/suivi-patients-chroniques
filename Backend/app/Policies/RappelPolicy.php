<?php

namespace App\Policies;

use App\Models\Rappel;
use App\Models\User;

class RappelPolicy
{
    // Le médecin peut déclencher n'importe quel rappel ; le patient seulement les siens
    public function declencher(User $user, Rappel $rappel): bool
    {
        if ($user->estMedecin()) {
            return true;
        }

        $rappel->loadMissing('traitement');

        return $user->estPatient() && (int) $rappel->traitement->patient_id === (int) $user->id;
    }
}