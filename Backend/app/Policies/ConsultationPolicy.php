<?php

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class ConsultationPolicy
{
    // Le médecin voit les consultations de SES patients ; le patient seulement les siennes
    public function view(User $user, Consultation $consultation): bool
    {
        return $this->estMedecinDuPatient($user, $consultation) || $this->estProprietaire($user, $consultation);
    }

    // Le patient demande, le médecin planifie
    public function create(User $user): bool
    {
        return $user->estPatient() || $user->estMedecin();
    }

    // Modifier, supprimer, confirmer, terminer : le médecin du patient
    public function update(User $user, Consultation $consultation): bool
    {
        return $this->estMedecinDuPatient($user, $consultation);
    }

    public function delete(User $user, Consultation $consultation): bool
    {
        return $this->estMedecinDuPatient($user, $consultation);
    }

    public function confirmer(User $user, Consultation $consultation): bool
    {
        return $this->estMedecinDuPatient($user, $consultation);
    }

    public function terminer(User $user, Consultation $consultation): bool
    {
        return $this->estMedecinDuPatient($user, $consultation);
    }

    // Annuler : le médecin du patient, ou le patient pour sa propre consultation
    public function annuler(User $user, Consultation $consultation): bool
    {
        return $this->estMedecinDuPatient($user, $consultation) || $this->estProprietaire($user, $consultation);
    }

    private function estMedecinDuPatient(User $user, Consultation $consultation): bool
    {
        $consultation->loadMissing('patient');

        return $user->estMedecin() && (int) $consultation->patient->medecin_id === (int) $user->id;
    }

    private function estProprietaire(User $user, Consultation $consultation): bool
    {
        return $user->estPatient() && (int) $consultation->patient_id === (int) $user->id;
    }
}