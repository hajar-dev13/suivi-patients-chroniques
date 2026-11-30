<?php

namespace App\Services;

use App\Models\Mesure;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class MesureService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    /**
     * Patient : ses propres mesures. Médecin : celles du patient demandé.
     */
    public function lister(User $user, ?int $patientId, ?string $type): Collection
    {
        if ($user->estPatient()) {
            $patientId = $user->id; // un patient ne voit jamais celles des autres
        } elseif ($patientId === null) {
            throw ValidationException::withMessages([
                'patient_id' => ['Le patient est obligatoire.'],
            ]);
        }

        return Mesure::where('patient_id', $patientId)
            ->when($type, fn ($query, $type) => $query->where('type_mesure', $type))
            ->orderByDesc('date_mesure')
            ->get();
    }

    public function creer(User $patient, array $donnees): Mesure
    {
        $mesure = Mesure::create([
            'patient_id' => $patient->id,
            'type_mesure' => $donnees['type_mesure'],
            'valeur' => $donnees['valeur'],
            'unite' => Mesure::TYPES[$donnees['type_mesure']], // l'unité est déduite du type
            'date_mesure' => $donnees['date_mesure'] ?? now(),
            'commentaire' => $donnees['commentaire'] ?? null,
        ]);

        $this->alerterSiAnormale($mesure);

        return $mesure;
    }

    public function modifier(Mesure $mesure, array $donnees): Mesure
    {
        $mesure->update([
            'type_mesure' => $donnees['type_mesure'],
            'valeur' => $donnees['valeur'],
            'unite' => Mesure::TYPES[$donnees['type_mesure']],
            'date_mesure' => $donnees['date_mesure'] ?? $mesure->date_mesure,
            'commentaire' => $donnees['commentaire'] ?? null,
        ]);

        $this->alerterSiAnormale($mesure);

        return $mesure;
    }

    public function supprimer(Mesure $mesure): void
    {
        $mesure->delete();
    }

    /**
     * Règle métier (<<extend>> « Alerter le médecin ») :
     * une mesure anormale crée une notification d'alerte pour les médecins.
     */
    private function alerterSiAnormale(Mesure $mesure): void
    {
        if (!$mesure->est_anormale) {
            return;
        }

        $patient = $mesure->loadMissing('patient.user')->patient->user;

        $this->notifications->envoyerAuxMedecins(
            "Anomalie : {$patient->prenom} {$patient->nom} — {$mesure->type_mesure} = {$mesure->valeur} {$mesure->unite}",
            'ALERTE'
        );
    }
}