<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransfertRequest;
use App\Models\Medecin;
use App\Models\Patient;
use App\Services\TransfertService;

class TransfertController extends Controller
{
    public function __construct(private TransfertService $transferts)
    {
    }

    public function patient(TransfertRequest $request, Patient $patient)
    {
        $this->transferts->transferer($patient, (int) $request->validated('medecin_id'));

        return response()->json(['message' => 'Patient transféré.']);
    }

    public function tous(TransfertRequest $request, Medecin $medecin)
    {
        $nombre = $this->transferts->transfererTous($medecin, (int) $request->validated('medecin_id'));

        return response()->json(['message' => "{$nombre} patient(s) transféré(s)."]);
    }
}
