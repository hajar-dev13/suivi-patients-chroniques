<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy
{
    public function view(User $user, Patient $patient): bool
    {
        return $this->estSonMedecin($user, $patient);
    }

    public function create(User $user): bool
    {
        return $user->estMedecin();
    }

    public function update(User $user, Patient $patient): bool
    {
        return $this->estSonMedecin($user, $patient);
    }

    public function delete(User $user, Patient $patient): bool
    {
        return $this->estSonMedecin($user, $patient);
    }

    private function estSonMedecin(User $user, Patient $patient): bool
    {
        return $user->estMedecin() && (int) $patient->medecin_id === (int) $user->id;
    }
}