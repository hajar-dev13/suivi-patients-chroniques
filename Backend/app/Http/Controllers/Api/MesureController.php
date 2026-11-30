<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MesureRequest;
use App\Http\Resources\MesureResource;
use App\Models\Mesure;
use App\Services\MesureService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MesureController extends Controller
{
    public function __construct(private MesureService $mesures)
    {
    }

    // GET /api/mesures?patient_id=&type_mesure=
    public function index(Request $request)
    {
        $liste = $this->mesures->lister(
            $request->user(),
            $request->integer('patient_id') ?: null,
            $request->query('type_mesure')
        );

        return MesureResource::collection($liste);
    }

    // POST /api/mesures
    public function store(MesureRequest $request)
    {
        $mesure = $this->mesures->creer($request->user(), $request->validated());

        return MesureResource::make($mesure)->response()->setStatusCode(201);
    }

    // GET /api/mesures/{mesure}
    public function show(Mesure $mesure)
    {
        Gate::authorize('view', $mesure);

        return MesureResource::make($mesure);
    }

    // PUT /api/mesures/{mesure}
    public function update(MesureRequest $request, Mesure $mesure)
    {
        return MesureResource::make($this->mesures->modifier($mesure, $request->validated()));
    }

    // DELETE /api/mesures/{mesure}
    public function destroy(Mesure $mesure)
    {
        Gate::authorize('delete', $mesure);

        $this->mesures->supprimer($mesure);

        return response()->noContent();
    }
}