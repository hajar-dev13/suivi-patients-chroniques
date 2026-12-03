<?php

namespace App\Services;

use App\Models\Medecin;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MedecinService
{
    public function lister(): Collection
    {
        return Medecin::with('user')
            ->withCount('patients')
            ->whereHas('user', fn ($u) => $u->where('role', 'MEDECIN'))
            ->orderBy('user_id')
            ->get();
    }

    public function detail(Medecin $medecin): Medecin
    {
        return $medecin->load('user')->loadCount('patients');
    }

    /**
     * Un médecin = un utilisateur (rôle MEDECIN) + une fiche médecin.
     */
    public function creer(array $donnees): Medecin
    {
        return DB::transaction(function () use ($donnees) {
            $user = User::create([
                'nom' => $donnees['nom'],
                'prenom' => $donnees['prenom'],
                'email' => $donnees['email'],
                'password' => $donnees['password'],
                'role' => 'MEDECIN',
            ]);

            $medecin = Medecin::create([
                'user_id' => $user->id,
                'specialite' => $donnees['specialite'] ?? 'Généraliste',
                'num_ordre' => $donnees['num_ordre'] ?? null,
            ]);

            return $this->detail($medecin);
        });
    }

    public function modifier(Medecin $medecin, array $donnees): Medecin
    {
        DB::transaction(function () use ($medecin, $donnees) {
            $donneesUser = Arr::only($donnees, ['nom', 'prenom', 'email']);
            if (!empty($donnees['password'])) {
                $donneesUser['password'] = $donnees['password']; // haché automatiquement par le modèle
            }

            $medecin->user->update($donneesUser);
            $medecin->update(Arr::only($donnees, ['specialite', 'num_ordre']));
        });

        return $this->detail($medecin->fresh());
    }

    /**
     * Un médecin qui a encore des patients ne peut pas être supprimé.
     */
    public function supprimer(Medecin $medecin): void
    {
        $nb = $medecin->patients()->count();

        if ($nb > 0) {
            throw ValidationException::withMessages([
                                'medecin' => ["Ce médecin a encore {$nb} patient(s). Transférez-les avant de le supprimer."],
            ]);
        }

        DB::transaction(function () use ($medecin) {
            $user = $medecin->user;
            $user->tokens()->delete(); // révoque ses connexions
            $user->delete();           // supprime aussi sa fiche médecin (cascade)
        });
    }
}