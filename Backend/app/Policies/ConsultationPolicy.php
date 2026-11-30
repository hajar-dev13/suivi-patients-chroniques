<?php

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class ConsultationPolicy
{
    // Le médecin voit toutes les consultations ; le patient seulement les siennes
    public function view(User $user, Consultation $consultation): bool
    {
        return $user->estMedecin() || $this->estProprietaire($user, $consultation);
    }

    // Le patient demande, le médecin planifie
    public function create(User $user): bool
    {
        return $user->estPatient() || $user->estMedecin();
    }

    // Modifier, supprimer, confirmer, terminer : médecin seulement
    public function update(User $user, Consultation $consultation): bool
    {
        return $user->estMedecin();
    }

    public function delete(User $user, Consultation $consultation): bool
    {
        return $user->estMedecin();
    }

    public function confirmer(User $user, Consultation $consultation): bool
    {
        return $user->estMedecin();
    }

    public function terminer(User $user, Consultation $consultation): bool
    {
        return $user->estMedecin();
    }

    // Annuler : le médecin, ou le patient pour sa propre consultation
    public function annuler(User $user, Consultation $consultation): bool
    {
        return $user->estMedecin() || $this->estProprietaire($user, $consultation);
    }

    private function estProprietaire(User $user, Consultation $consultation): bool
    {
        return $user->estPatient() && (int) $consultation->patient_id === (int) $user->id;
    }
}