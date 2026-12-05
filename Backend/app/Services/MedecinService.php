<?php

namespace App\Services;

use App\Mail\IdentifiantsMedecinMail;
use App\Models\Medecin;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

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
     * Crée le médecin avec un mot de passe généré, puis lui envoie ses identifiants par e-mail.
     * Retourne le médecin et un indicateur : l'e-mail a-t-il pu partir ?
     */
    public function creer(array $donnees): array
    {
        $motDePasse = $this->genererMotDePasse();

        $medecin = DB::transaction(function () use ($donnees, $motDePasse) {
            $user = User::create([
                'nom' => $donnees['nom'],
                'prenom' => $donnees['prenom'],
                'email' => $donnees['email'],
                'password' => $motDePasse, // haché automatiquement par le modèle
                'role' => 'MEDECIN',
            ]);

            $medecin = Medecin::create([
                'user_id' => $user->id,
                'specialite' => $donnees['specialite'] ?? 'Généraliste',
                'num_ordre' => $donnees['num_ordre'] ?? null,
            ]);

            return $this->detail($medecin);
        });

        // Le compte existe déjà : un problème d'e-mail est seulement signalé, il n'annule pas la création
        try {
            Mail::to($medecin->user->email)->send(new IdentifiantsMedecinMail($medecin, $motDePasse));
            $envoye = true;
        } catch (Throwable $e) {
            Log::warning("Échec d'envoi des identifiants à {$medecin->user->email} : " . $e->getMessage());
            $envoye = false;
        }

        return ['medecin' => $medecin, 'email_envoye' => $envoye];
    }

    /**
     * Génère un NOUVEAU mot de passe et l'envoie. Si l'envoi échoue, rien n'est modifié :
     * le médecin garde son ancien mot de passe.
     */
    public function renvoyerIdentifiants(Medecin $medecin): bool
    {
        $medecin->loadMissing('user');
        $motDePasse = $this->genererMotDePasse();

        try {
            DB::transaction(function () use ($medecin, $motDePasse) {
                $medecin->user->update(['password' => $motDePasse]);
                $medecin->user->tokens()->delete(); // déconnecte les anciennes sessions

                // Si l'envoi lève une exception, la transaction est annulée
                Mail::to($medecin->user->email)->send(new IdentifiantsMedecinMail($medecin, $motDePasse, true));
            });

            return true;
        } catch (Throwable $e) {
            Log::warning("Échec du renvoi des identifiants à {$medecin->user->email} : " . $e->getMessage());

            return false;
        }
    }

    /**
     * Le mot de passe se change uniquement par « Renvoyer les identifiants ».
     */
    public function modifier(Medecin $medecin, array $donnees): Medecin
    {
        DB::transaction(function () use ($medecin, $donnees) {
            $medecin->user->update(Arr::only($donnees, ['nom', 'prenom', 'email']));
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

    // 10 caractères sans lettres ambiguës (pas de 0/O, 1/l/I) pour éviter les erreurs de recopie
    private function genererMotDePasse(int $longueur = 10): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        $motDePasse = '';

        for ($i = 0; $i < $longueur; $i++) {
            $motDePasse .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        return $motDePasse;
    }
}