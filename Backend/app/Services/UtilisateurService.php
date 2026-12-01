<?php

namespace App\Services;

use App\Models\Medecin;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UtilisateurService
{
    public function lister(): Collection
    {
        return User::orderBy('id')->get();
    }

    public function creer(array $donnees): User
    {
        return DB::transaction(function () use ($donnees) {
            $user = User::create(Arr::only($donnees, ['nom', 'prenom', 'email', 'password', 'role']));
            $this->assurerFiche($user, $donnees);

            return $user;
        });
    }

    public function modifier(User $cible, User $acteur, array $donnees): User
    {
        $nouveauRole = $donnees['role'] ?? $cible->role;

        if ($nouveauRole !== $cible->role) {
            if ($cible->id === $acteur->id) {
                $this->refuser('role', 'Vous ne pouvez pas changer votre propre rôle.');
            }
            if ($cible->estAdmin() && $this->estDernierAdmin()) {
                $this->refuser('role', "Impossible : c'est le dernier administrateur.");
            }
        }

        return DB::transaction(function () use ($cible, $donnees) {
            $attributs = Arr::only($donnees, ['nom', 'prenom', 'email', 'role']);
            if (!empty($donnees['password'])) {
                $attributs['password'] = $donnees['password']; // haché automatiquement par le modèle
            }

            $cible->update($attributs);
            $this->assurerFiche($cible, $donnees); // fiche patient ou médecin si le rôle a changé

            return $cible->fresh();
        });
    }

    public function supprimer(User $cible, User $acteur): void
    {
        if ($cible->id === $acteur->id) {
            $this->refuser('utilisateur', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        if ($cible->estAdmin() && $this->estDernierAdmin()) {
            $this->refuser('utilisateur', "Impossible : c'est le dernier administrateur.");
        }

        DB::transaction(function () use ($cible) {
            $cible->tokens()->delete(); // révoque ses connexions
            $cible->delete();           // supprime aussi sa fiche et ses données (cascade)
        });
    }

    /**
     * Crée la fiche correspondant au rôle si elle n'existe pas encore.
     * Une fiche existante n'est jamais supprimée : changer de rôle ne détruit aucune donnée.
     */
    private function assurerFiche(User $user, array $d): void
    {
        match ($user->role) {
            'PATIENT' => Patient::firstOrCreate(['user_id' => $user->id], [
                'date_naissance' => $d['date_naissance'] ?? '2000-01-01',
                'sexe' => $d['sexe'] ?? 'Homme',
                'telephone' => $d['telephone'] ?? null,
                'adresse' => $d['adresse'] ?? null,
            ]),
            'MEDECIN' => Medecin::firstOrCreate(['user_id' => $user->id], [
                'specialite' => $d['specialite'] ?? 'Généraliste',
                'num_ordre' => $d['num_ordre'] ?? null,
            ]),
            default => null,
        };
    }

    private function estDernierAdmin(): bool
    {
        return User::where('role', 'ADMIN')->count() <= 1;
    }

    private function refuser(string $champ, string $message): never
    {
        throw ValidationException::withMessages([$champ => [$message]]);
    }
}