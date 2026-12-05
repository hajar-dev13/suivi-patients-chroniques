<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangerMotDePasseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->estMedecin();
    }

    public function rules(): array
    {
        return [
            'ancien_mot_de_passe' => 'required|string',
            'mot_de_passe' => ['required', 'string', 'min:8', 'regex:/[A-Za-z]/', 'regex:/[0-9]/', 'confirmed', 'different:ancien_mot_de_passe'],
        ];
    }

    public function messages(): array
    {
        return [
            'ancien_mot_de_passe.required' => "L'ancien mot de passe est obligatoire.",
            'mot_de_passe.required' => 'Le nouveau mot de passe est obligatoire.',
            'mot_de_passe.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'mot_de_passe.regex' => 'Le nouveau mot de passe doit contenir des lettres et des chiffres.',
            'mot_de_passe.confirmed' => 'La confirmation ne correspond pas.',
            'mot_de_passe.different' => "Le nouveau mot de passe doit être différent de l'ancien.",
        ];
    }
}