<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->user_id,
            'nom' => $this->user->nom,
            'prenom' => $this->user->prenom,
            'email' => $this->user->email,
            'date_naissance' => $this->date_naissance->format('Y-m-d'),
            'sexe' => $this->sexe,
            'telephone' => $this->telephone,
            'adresse' => $this->adresse,
            'age' => $this->age,
            'nb_anomalies' => $this->mesures->filter(fn ($m) => $m->est_anormale)->count(),
        ];
    }
}