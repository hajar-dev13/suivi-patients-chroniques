<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('patient'));
    }

    public function rules(): array
    {
        $patient = $this->route('patient');

        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($patient->user_id)],
            'password' => 'nullable|string|min:6',
            'date_naissance' => 'required|date|before:today',
            'sexe' => ['required', Rule::in(['Homme', 'Femme'])],
            'telephone' => 'nullable|string|max:30',
            'adresse' => 'nullable|string|max:255',
        ];
    }
}