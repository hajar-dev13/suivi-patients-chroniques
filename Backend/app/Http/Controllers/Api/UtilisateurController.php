<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUtilisateurRequest;
use App\Http\Requests\UpdateUtilisateurRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UtilisateurService;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    public function __construct(private UtilisateurService $utilisateurs)
    {
    }

    // GET /api/utilisateurs
    public function index()
    {
        return UserResource::collection($this->utilisateurs->lister());
    }

    // POST /api/utilisateurs
    public function store(StoreUtilisateurRequest $request)
    {
        $user = $this->utilisateurs->creer($request->validated());

        return UserResource::make($user)->response()->setStatusCode(201);
    }

    // GET /api/utilisateurs/{utilisateur}
    public function show(User $utilisateur)
    {
        return UserResource::make($utilisateur);
    }

    // PUT /api/utilisateurs/{utilisateur}
    public function update(UpdateUtilisateurRequest $request, User $utilisateur)
    {
        return UserResource::make(
            $this->utilisateurs->modifier($utilisateur, $request->user(), $request->validated())
        );
    }

    // DELETE /api/utilisateurs/{utilisateur}
    public function destroy(Request $request, User $utilisateur)
    {
        $this->utilisateurs->supprimer($utilisateur, $request->user());

        return response()->noContent();
    }
}