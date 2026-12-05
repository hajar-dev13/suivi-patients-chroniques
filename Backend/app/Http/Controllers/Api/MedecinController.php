<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedecinRequest;
use App\Http\Requests\UpdateMedecinRequest;
use App\Http\Resources\MedecinResource;
use App\Models\Medecin;
use App\Services\MedecinService;

class MedecinController extends Controller
{
    public function __construct(private MedecinService $medecins)
    {
    }

    // GET /api/medecins
    public function index()
    {
        return MedecinResource::collection($this->medecins->lister());
    }

    // POST /api/medecins : crée le médecin et lui envoie ses identifiants
    public function store(StoreMedecinRequest $request)
    {
        $resultat = $this->medecins->creer($request->validated());

        return response()->json(
            MedecinResource::make($resultat['medecin'])->resolve() + ['email_envoye' => $resultat['email_envoye']],
            201
        );
    }

    // GET /api/medecins/{medecin}
    public function show(Medecin $medecin)
    {
        return MedecinResource::make($this->medecins->detail($medecin));
    }

    // PUT /api/medecins/{medecin}
    public function update(UpdateMedecinRequest $request, Medecin $medecin)
    {
        return MedecinResource::make($this->medecins->modifier($medecin, $request->validated()));
    }

    // DELETE /api/medecins/{medecin}
    public function destroy(Medecin $medecin)
    {
        $this->medecins->supprimer($medecin);

        return response()->noContent();
    }

    // POST /api/medecins/{medecin}/identifiants : nouveau mot de passe envoyé par e-mail
    public function renvoyerIdentifiants(Medecin $medecin)
    {
        $envoye = $this->medecins->renvoyerIdentifiants($medecin);

        return response()->json([
            'email_envoye' => $envoye,
            'message' => $envoye
                ? "Les nouveaux identifiants ont été envoyés à {$medecin->user->email}."
                : "L'e-mail n'a pas pu être envoyé : le mot de passe n'a pas été modifié.",
        ], $envoye ? 200 : 502);
    }
}