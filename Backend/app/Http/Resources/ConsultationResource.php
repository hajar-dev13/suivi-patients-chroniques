<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConsultationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_id' => $this->patient_id,
            'medecin_id' => $this->medecin_id,
            'date_heure' => $this->date_heure?->format('Y-m-d H:i:s'),
            'type' => $this->type,
            'lien_visio' => $this->lien_visio,
            'motif' => $this->motif,
            'compte_rendu' => $this->compte_rendu,
            'statut' => $this->statut,
            'patient' => $this->whenLoaded('patient', fn () => [
                'id' => $this->patient->user_id,
                'nom' => $this->patient->user->nom,
                'prenom' => $this->patient->user->prenom,
            ]),
            'medecin' => $this->whenLoaded('medecin', fn () => [
                'id' => $this->medecin->user_id,
                'nom' => $this->medecin->user->nom,
                'prenom' => $this->medecin->user->prenom,
            ]),
        ];
    }
}