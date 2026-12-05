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
            'patient_id' => [
                'required', 'integer',
                Rule::exists('patients', 'user_id')->where('medecin_id', $this->user()->id),
            ],
            'medicament' => 'required|string|max:255',
            'posologie' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'frequence_rappel' => ['required', Rule::in(['Quotidien', 'Hebdomadaire', 'Unique'])],
            'heures_rappel' => 'required|array|min:1|max:6',
            'heures_rappel.*' => 'required|date_format:H:i|distinct',
        ];
    }

    public function messages(): array
    {
        return ['heures_rappel.*.distinct' => 'Les heures de rappel doivent être différentes.'];
    }
}