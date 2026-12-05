<?php

namespace App\Policies;

use App\Models\Rappel;
use App\Models\User;

class RappelPolicy
{
    // Le médecin déclenche les rappels de SES patients ; le patient seulement les siens
    public function declencher(User $user, Rappel $rappel): bool
    {
        $rappel->loadMissing('traitement.patient');
        $patient = $rappel->traitement->patient;

        if ($user->estMedecin()) {
            return (int) $patient->medecin_id === (int) $user->id;
        }

        return $user->estPatient() && (int) $patient->user_id === (int) $user->id;
    }
}