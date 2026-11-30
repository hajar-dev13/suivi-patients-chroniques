<?php

namespace App\Http\Requests;

use App\Models\Traitement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTraitementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Traitement::class);
    }

    public function rules(): array
    {
        return [
            'patient_id' => 'required|integer|exists:patients,user_id',
            'medicament' => 'required|string|max:255',
            'posologie' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'frequence_rappel' => ['nullable', Rule::in(['Quotidien', 'Hebdomadaire', 'Unique'])],
            'heure_rappel' => 'nullable|date_format:H:i',
        ];
    }
}