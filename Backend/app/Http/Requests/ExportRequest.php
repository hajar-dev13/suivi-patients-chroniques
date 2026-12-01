<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->estMedecin() || $this->user()->estAdmin();
    }

    public function rules(): array
    {
        return [
            'format' => ['required', Rule::in(['excel', 'pdf'])],
        ];
    }
}