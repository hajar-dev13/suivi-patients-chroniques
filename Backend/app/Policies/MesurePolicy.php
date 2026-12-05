<?php

namespace App\Policies;

use App\Models\Mesure;
use App\Models\User;

class MesurePolicy
{
    // Le médecin voit les mesures de SES patients ; le patient seulement les siennes
    public function view(User $user, Mesure $mesure): bool
    {
        return $this->estMedecinDuPatient($user, $mesure) || $this->estProprietaire($user, $mesure);
    }

    // Seul un patient saisit des mesures
    public function create(User $user): bool
    {
        return $user->estPatient();
    }

    // Seul le patient propriétaire modifie ou supprime sa mesure
    public function update(User $user, Mesure $mesure): bool
    {
        return $this->estProprietaire($user, $mesure);
    }

    public function delete(User $user, Mesure $mesure): bool
    {
        return $this->estProprietaire($user, $mesure);
    }

    private function estProprietaire(User $user, Mesure $mesure): bool
    {
        return $user->estPatient() && (int) $mesure->patient_id === (int) $user->id;
    }

    private function estMedecinDuPatient(User $user, Mesure $mesure): bool
    {
        $mesure->loadMissing('patient');

        return $user->estMedecin() && (int) $mesure->patient->medecin_id === (int) $user->id;
    }
}