<?php

namespace App\Policies;

use App\Models\Traitement;
use App\Models\User;

class TraitementPolicy
{
    // Le médecin voit tous les traitements ; le patient seulement les siens
    public function view(User $user, Traitement $traitement): bool
    {
        return $user->estMedecin()
            || ($user->estPatient() && (int) $traitement->patient_id === (int) $user->id);
    }

    // Seul le médecin prescrit, modifie, supprime ou termine un traitement
    public function create(User $user): bool
    {
        return $user->estMedecin();
    }

    public function update(User $user, Traitement $traitement): bool
    {
        return $user->estMedecin();
    }

    public function delete(User $user, Traitement $traitement): bool
    {
        return $user->estMedecin();
    }

    public function terminer(User $user, Traitement $traitement): bool
    {
        return $user->estMedecin();
    }
}