<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangerMotDePasseRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class CompteController extends Controller
{
    public function motDePasse(ChangerMotDePasseRequest $request)
    {
        $user = $request->user();

        if (!Hash::check($request->validated('ancien_mot_de_passe'), $user->password)) {
            throw ValidationException::withMessages([
                'ancien_mot_de_passe' => ["L'ancien mot de passe est incorrect."],
            ]);
        }

        $user->update(['password' => $request->validated('mot_de_passe')]); // haché par le modèle

        // Ferme les autres sessions, garde la session actuelle
        $user->tokens()->where('id', '!=', $user->currentAccessToken()->id)->delete();

        return response()->json(['message' => 'Votre mot de passe a été modifié.']);
    }
}