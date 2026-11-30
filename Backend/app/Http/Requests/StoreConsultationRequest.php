<?php

namespace App\Http\Requests;

use App\Models\Consultation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Consultation::class);
    }

    public function rules(): array
    {
        $regles = [
            'type' => ['required', Rule::in(['Présentielle', 'Téléconsultation'])],
            'motif' => 'required|string|max:255',
        ];

        if ($this->user()->estMedecin()) {
            $regles['patient_id'] = 'required|integer|exists:patients,user_id';
            $regles['date_heure'] = 'required|date|after:now';
        }

        return $regles;
    }
}