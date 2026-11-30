<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTraitementRequest;
use App\Http\Requests\UpdateTraitementRequest;
use App\Http\Resources\TraitementResource;
use App\Models\Traitement;
use App\Services\TraitementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TraitementController extends Controller
{
    public function __construct(private TraitementService $traitements)
    {
    }

    // GET /api/traitements
    public function index(Request $request)
    {
        return TraitementResource::collection($this->traitements->lister($request->user()));
    }

    // POST /api/traitements
    public function store(StoreTraitementRequest $request)
    {
        $traitement = $this->traitements->creer($request->user(), $request->validated());

        return TraitementResource::make($traitement)->response()->setStatusCode(201);
    }

    // GET /api/traitements/{traitement}
    public function show(Traitement $traitement)
    {
        Gate::authorize('view', $traitement);

        return TraitementResource::make($this->traitements->detail($traitement));
    }

    // PUT /api/traitements/{traitement}
    public function update(UpdateTraitementRequest $request, Traitement $traitement)
    {
        return TraitementResource::make($this->traitements->modifier($traitement, $request->validated()));
    }

    // DELETE /api/traitements/{traitement}
    public function destroy(Traitement $traitement)
    {
        Gate::authorize('delete', $traitement);

        $this->traitements->supprimer($traitement);

        return response()->noContent();
    }

    // POST /api/traitements/{traitement}/terminer
    public function terminer(Traitement $traitement)
    {
        Gate::authorize('terminer', $traitement);

        return TraitementResource::make($this->traitements->terminer($traitement));
    }
}