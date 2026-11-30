<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RappelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'traitement_id' => $this->traitement_id,
            'message' => $this->message,
            'date_heure' => $this->date_heure->format('Y-m-d H:i:s'),
            'frequence' => $this->frequence,
            'actif' => $this->actif,
        ];
    }
}