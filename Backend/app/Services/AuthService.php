<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Vérifie l'email et le mot de passe, puis crée un token d'accès.
     * Le message d'erreur est volontairement le même dans les deux cas,
     * pour ne pas révéler si l'email existe.
     */
    public function connecter(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email ou mot de passe incorrect.'],
            ]);
        }

               return [
            'token' => $user->createToken('api', ['*'], now()->addHours(8))->plainTextToken,
            'user' => $user,
        ];
    }

    /**
     * Supprime le token utilisé pour cette requête.
     */
    public function deconnecter(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}