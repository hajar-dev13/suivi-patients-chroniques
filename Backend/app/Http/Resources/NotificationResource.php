<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'contenu' => $this->contenu,
            'lue' => $this->lue,
            'date_envoi' => $this->date_envoi->format('Y-m-d H:i:s'),
        ];
    }
}