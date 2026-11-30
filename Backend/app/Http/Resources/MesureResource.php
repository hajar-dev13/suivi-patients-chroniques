<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MesureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_id' => $this->patient_id,
            'type_mesure' => $this->type_mesure,
            'valeur' => $this->valeur,
            'unite' => $this->unite,
            'date_mesure' => $this->date_mesure->format('Y-m-d H:i:s'),
            'commentaire' => $this->commentaire,
            'est_anormale' => $this->est_anormale,
        ];
    }
}