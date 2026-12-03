<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransfertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->estAdmin();
    }

    public function rules(): array
    {
        return [
            'medecin_id' => [
                'required', 'integer',
                Rule::exists('medecins', 'user_id'),
                Rule::exists('users', 'id')->where('role', 'MEDECIN'),
            ],
        ];
    }
}