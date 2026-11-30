<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmerConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('confirmer', $this->route('consultation'));
    }

    public function rules(): array
    {
        return [
            'date_heure' => 'nullable|date|after:now',
        ];
    }
}