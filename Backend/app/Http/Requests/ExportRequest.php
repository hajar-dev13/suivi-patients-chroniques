<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user->estMedecin()
            || ($user->estAdmin() && $this->route('type') === 'statistiques');
    }

    public function rules(): array
    {
        return [
            'format' => ['required', Rule::in(['excel', 'pdf'])],
        ];
    }
}