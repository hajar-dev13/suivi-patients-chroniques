<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TraitementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_id' => $this->patient_id,
            'medecin_id' => $this->medecin_id,
            'medicament' => $this->medicament,
            'posologie' => $this->posologie,
            'date_debut' => $this->date_debut->format('Y-m-d'),
            'date_fin' => $this->date_fin->format('Y-m-d'),
            'statut' => $this->statut,
            'est_actif' => $this->est_actif,
            'patient' => $this->whenLoaded('patient', fn () => [
                'id' => $this->patient->user_id,
                'nom' => $this->patient->user->nom,
                'prenom' => $this->patient->user->prenom,
            ]),
            'rappels' => RappelResource::collection($this->whenLoaded('rappels')),
        ];
    }
}