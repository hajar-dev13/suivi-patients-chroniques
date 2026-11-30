<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // les droits par rôle seront ajoutés à l'étape authentification
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'date_naissance' => 'required|date|before:today',
            'sexe' => ['required', Rule::in(['Homme', 'Femme'])],
            'telephone' => 'nullable|string|max:30',
            'adresse' => 'nullable|string|max:255',
        ];
    }
}