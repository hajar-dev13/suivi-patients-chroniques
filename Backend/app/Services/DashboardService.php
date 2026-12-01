<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\Mesure;
use App\Models\Traitement;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DashboardService
{
    // Libellés lisibles, réutilisés dans l'export des statistiques
    public const LIBELLES = [
        'patients' => 'Patients',
        'utilisateurs' => 'Utilisateurs',
        'mesures' => 'Mesures',
        'anomalies' => 'Mesures anormales',
        'traitements_actifs' => 'Traitements actifs',
        'consultations_a_venir' => 'Consultations à venir',
        'consultations_en_attente' => 'Demandes en attente',
    ];

    public function statistiques(User $user): array
    {
        return $user->estPatient() ? $this->pourPatient($user) : $this->globales();
    }

    // Statistiques personnelles du patient
    private function pourPatient(User $patient): array
    {
        $mesures = Mesure::where('patient_id', $patient->id)->get();

        return [
            'mesures' => $mesures->count(),
            'anomalies' => $mesures->filter(fn (Mesure $m) => $m->est_anormale)->count(),
            'traitements_actifs' => $this->traitementsActifs()->where('patient_id', $patient->id)->count(),
            'consultations_a_venir' => Consultation::where('patient_id', $patient->id)
                ->whereIn('statut', ['Demandée', 'Confirmée'])->count(),
        ];
    }

    // Statistiques globales (médecin et administrateur)
    private function globales(): array
    {
        return [
            'patients' => User::where('role', 'PATIENT')->count(),
            'mesures' => Mesure::count(),
            // La règle « anormale » est dans le modèle Mesure : on la réutilise telle quelle
            'anomalies' => Mesure::cursor()->filter(fn (Mesure $m) => $m->est_anormale)->count(),
            'traitements_actifs' => $this->traitementsActifs()->count(),
            'consultations_en_attente' => Consultation::where('statut', 'Demandée')->count(),
            'utilisateurs' => User::count(),
        ];
    }

    // Même définition que l'attribut est_actif du modèle Traitement
    private function traitementsActifs(): Builder
    {
        return Traitement::where('statut', 'En cours')->whereDate('date_fin', '>=', today());
    }
}