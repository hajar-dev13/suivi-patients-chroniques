<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class NotificationService
{
    /**
     * Envoie une notification à un utilisateur.
     * Types : INFO | ALERTE | RAPPEL | CONSULTATION
     */
    public function envoyer(int $userId, string $contenu, string $type = 'INFO'): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'contenu' => $contenu,
            'lue' => false,
            'date_envoi' => now(),
        ]);
    }

    /**
     * Envoie la même notification à tous les médecins.
     */
    public function envoyerAuxMedecins(string $contenu, string $type = 'INFO'): void
    {
        User::where('role', 'MEDECIN')->each(
            fn (User $medecin) => $this->envoyer($medecin->id, $contenu, $type)
        );
    }

    /**
     * Les notifications d'un utilisateur, de la plus récente à la plus ancienne.
     */
    public function pourUtilisateur(User $user): Collection
    {
        return Notification::where('user_id', $user->id)
            ->orderByDesc('date_envoi')
            ->orderByDesc('id')
            ->get();
    }

    public function marquerLue(Notification $notification): Notification
    {
        $notification->update(['lue' => true]);

        return $notification;
    }
}