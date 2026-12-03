<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedecinResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->user_id,
            'nom' => $this->user->nom,
            'prenom' => $this->user->prenom,
            'email' => $this->user->email,
            'specialite' => $this->specialite,
            'num_ordre' => $this->num_ordre,
            'nb_patients' => $this->patients_count ?? $this->patients()->count(),
            'created_at' => $this->user->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}