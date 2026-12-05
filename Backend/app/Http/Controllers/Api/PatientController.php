<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use App\Services\PatientService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PatientController extends Controller
{
    public function __construct(private PatientService $patients)
    {
    }

    // GET /api/patients?search=&sexe=&page=&per_page=   (seulement MES patients)
    public function index(Request $request)
    {
        $liste = $this->patients->rechercher(
            $request->user(),
            $request->query('search'),
            $request->query('sexe'),
            $request->integer('per_page', 4)
        );

        return $liste->through(fn (Patient $p) => PatientResource::make($p)->resolve());
    }

    // POST /api/patients   (le patient est rattaché au médecin connecté)
    public function store(StorePatientRequest $request)
    {
        $patient = $this->patients->creer($request->user(), $request->validated());

        return PatientResource::make($patient)->response()->setStatusCode(201);
    }

    // GET /api/patients/{patient}
    public function show(Patient $patient)
    {
        Gate::authorize('view', $patient);

        return PatientResource::make($this->patients->detail($patient));
    }

    // PUT /api/patients/{patient}
    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        return PatientResource::make($this->patients->modifier($patient, $request->validated()));
    }

    // DELETE /api/patients/{patient}
    public function destroy(Patient $patient)
    {
        Gate::authorize('delete', $patient);

        $this->patients->supprimer($patient);

        return response()->noContent();
    }
}