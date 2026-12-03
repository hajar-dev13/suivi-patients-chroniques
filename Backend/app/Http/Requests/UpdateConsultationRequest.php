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
            'type' => ['required', Rule::in(['Présentielle', 'Téléconsultation'])],
            'motif' => 'required|string|max:255',
            'date_heure' => 'nullable|date',
            'lien_visio' => 'nullable|string|max:255',
            'compte_rendu' => 'nullable|string',
        ];
    }
}