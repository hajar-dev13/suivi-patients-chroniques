<?php

namespace App\Policies;

use App\Models\Traitement;
use App\Models\User;

class TraitementPolicy
{
    // Le médecin voit les traitements de SES patients ; le patient seulement les siens
    public function view(User $user, Traitement $traitement): bool
    {
        return $this->estMedecinDuPatient($user, $traitement)
            || ($user->estPatient() && (int) $traitement->patient_id === (int) $user->id);
    }

    public function create(User $user): bool
    {
        return $user->estMedecin();
    }

    public function update(User $user, Traitement $traitement): bool
    {
        return $this->estMedecinDuPatient($user, $traitement);
    }

    public function delete(User $user, Traitement $traitement): bool
    {
        return $this->estMedecinDuPatient($user, $traitement);
    }

    public function terminer(User $user, Traitement $traitement): bool
    {
        return $this->estMedecinDuPatient($user, $traitement);
    }

    private function estMedecinDuPatient(User $user, Traitement $traitement): bool
    {
        $traitement->loadMissing('patient');

        return $user->estMedecin() && (int) $traitement->patient->medecin_id === (int) $user->id;
    }
}