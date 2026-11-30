<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth)
    {
    }

    // POST /api/login
    public function login(LoginRequest $request)
    {
        $resultat = $this->auth->connecter(
            $request->validated('email'),
            $request->validated('password')
        );

        return response()->json([
            'token' => $resultat['token'],
            'user' => UserResource::make($resultat['user']),
        ]);
    }

    // POST /api/logout
    public function logout(Request $request)
    {
        $this->auth->deconnecter($request->user());

        return response()->json(['message' => 'Déconnexion réussie.']);
    }

    // GET /api/me : l'utilisateur connecté
    public function me(Request $request)
    {
        return UserResource::make($request->user());
    }
}