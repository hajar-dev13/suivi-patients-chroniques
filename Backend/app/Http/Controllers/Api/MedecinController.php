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

    // POST /api/medecins
    public function store(StoreMedecinRequest $request)
    {
        $medecin = $this->medecins->creer($request->validated());

        return MedecinResource::make($medecin)->response()->setStatusCode(201);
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
}