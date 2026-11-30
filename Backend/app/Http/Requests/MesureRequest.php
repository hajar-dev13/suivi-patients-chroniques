<?php

namespace App\Http\Requests;

use App\Models\Mesure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MesureRequest extends FormRequest
{
    public function authorize(): bool
    {
        $mesure = $this->route('mesure'); // présente seulement pour une modification

        return $mesure
            ? $this->user()->can('update', $mesure)
            : $this->user()->can('create', Mesure::class);
    }

    public function rules(): array
    {
        return [
            'type_mesure' => ['required', Rule::in(array_keys(Mesure::TYPES))],
            'valeur' => 'required|numeric|between:0,1000',
            'commentaire' => 'nullable|string|max:255',
            'date_mesure' => 'nullable|date|before_or_equal:now',
        ];
    }
}