<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use App\Services\PatientService;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // Laravel fournit automatiquement le service (injection de dépendance)
    public function __construct(private PatientService $patients)
    {
    }

    // GET /api/patients?search=&sexe=&page=&per_page=
    public function index(Request $request)
    {
        $liste = $this->patients->rechercher(
            $request->query('search'),
            $request->query('sexe'),
            $request->integer('per_page', 4)
        );

        // On garde le format de pagination de Laravel (data, current_page, last_page, total)
        return $liste->through(fn (Patient $p) => PatientResource::make($p)->resolve());
    }

    // POST /api/patients
    public function store(StorePatientRequest $request)
    {
        $patient = $this->patients->creer($request->validated());

        return PatientResource::make($patient)->response()->setStatusCode(201);
    }

    // GET /api/patients/{patient}
    public function show(Patient $patient)
    {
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
        $this->patients->supprimer($patient);

        return response()->noContent();
    }
}