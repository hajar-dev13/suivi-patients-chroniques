<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUtilisateurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->estAdmin();
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => ['required', Rule::in(['PATIENT', 'MEDECIN', 'ADMIN'])],
            // Facultatifs : utilisés pour créer la fiche patient ou médecin
            'date_naissance' => 'nullable|date|before:today',
            'sexe' => ['nullable', Rule::in(['Homme', 'Femme'])],
            'telephone' => 'nullable|string|max:30',
            'adresse' => 'nullable|string|max:255',
            'specialite' => 'nullable|string|max:255',
            'num_ordre' => 'nullable|string|max:50',
        ];
    }
}