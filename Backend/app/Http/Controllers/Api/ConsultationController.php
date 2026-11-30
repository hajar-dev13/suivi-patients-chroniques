<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConfirmerConsultationRequest;
use App\Http\Requests\StoreConsultationRequest;
use App\Http\Requests\UpdateConsultationRequest;
use App\Http\Resources\ConsultationResource;
use App\Models\Consultation;
use App\Services\ConsultationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ConsultationController extends Controller
{
    public function __construct(private ConsultationService $consultations)
    {
    }

    // GET /api/consultations
    public function index(Request $request)
    {
        return ConsultationResource::collection($this->consultations->lister($request->user()));
    }

    // POST /api/consultations (patient : demande, médecin : planification)
    public function store(StoreConsultationRequest $request)
    {
        $consultation = $this->consultations->creer($request->user(), $request->validated());

        return ConsultationResource::make($consultation)->response()->setStatusCode(201);
    }

    // GET /api/consultations/{consultation}
    public function show(Consultation $consultation)
    {
        Gate::authorize('view', $consultation);

        return ConsultationResource::make($this->consultations->detail($consultation));
    }

    // PUT /api/consultations/{consultation}
    public function update(UpdateConsultationRequest $request, Consultation $consultation)
    {
        return ConsultationResource::make($this->consultations->modifier($consultation, $request->validated()));
    }

    // DELETE /api/consultations/{consultation}
    public function destroy(Consultation $consultation)
    {
        Gate::authorize('delete', $consultation);

        $this->consultations->supprimer($consultation);

        return response()->noContent();
    }

    // POST /api/consultations/{consultation}/confirmer
    public function confirmer(ConfirmerConsultationRequest $request, Consultation $consultation)
    {
        return ConsultationResource::make(
            $this->consultations->confirmer($consultation, $request->user(), $request->validated('date_heure'))
        );
    }

    // POST /api/consultations/{consultation}/terminer
    public function terminer(Request $request, Consultation $consultation)
    {
        Gate::authorize('terminer', $consultation);

        return ConsultationResource::make($this->consultations->terminer($consultation, $request->user()));
    }

    // POST /api/consultations/{consultation}/annuler
    public function annuler(Request $request, Consultation $consultation)
    {
        Gate::authorize('annuler', $consultation);

        return ConsultationResource::make($this->consultations->annuler($consultation, $request->user()));
    }
}