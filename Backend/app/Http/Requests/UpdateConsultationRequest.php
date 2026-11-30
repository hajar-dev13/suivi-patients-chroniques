<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('consultation'));
    }

    public function rules(): array
    {
        return [
            'date_heure' => 'nullable|date',
            'type' => ['required', Rule::in(['Présentielle', 'Téléconsultation'])],
            'motif' => 'required|string|max:255',
            'compte_rendu' => 'nullable|string|max:5000',
        ];
    }
}