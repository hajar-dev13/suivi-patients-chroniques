<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\Medecin;
use App\Models\Mesure;
use App\Models\Patient;
use App\Models\Traitement;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DashboardService
{
    // Libellés lisibles, réutilisés dans l'export des statistiques
    public const LIBELLES = [
        'patients' => 'Patients',
        'medecins' => 'Médecins',
        'mesures' => 'Mesures',
        'anomalies' => 'Mesures anormales',
        'traitements_actifs' => 'Traitements actifs',
        'consultations_a_venir' => 'Consultations à venir',
        'consultations_en_attente' => 'Demandes en attente',
    ];

    public function statistiques(User $user): array
    {
        return match (true) {
            $user->estPatient() => $this->pourPatient($user),
            $user->estMedecin() => $this->pourMedecin($user),
            default => $this->pourAdmin(),
        };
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

    // Statistiques d'un médecin : SES patients seulement
    private function pourMedecin(User $medecin): array
    {
        $patientIds = Patient::where('medecin_id', $medecin->id)->pluck('user_id');
        $mesures = Mesure::whereIn('patient_id', $patientIds)->get();

        return [
            'patients' => $patientIds->count(),
            'mesures' => $mesures->count(),
            'anomalies' => $mesures->filter(fn (Mesure $m) => $m->est_anormale)->count(),
            'traitements_actifs' => $this->traitementsActifs()->whereIn('patient_id', $patientIds)->count(),
            'consultations_en_attente' => Consultation::whereIn('patient_id', $patientIds)
                ->where('statut', 'Demandée')->count(),
        ];
    }

    // Administrateur : effectifs et répartition des patients par médecin (aucune donnée médicale)
    private function pourAdmin(): array
    {
        $medecins = Medecin::with(['user', 'patients.user'])
            ->whereHas('user', fn ($u) => $u->where('role', 'MEDECIN'))
            ->orderBy('user_id')
            ->get();

        return [
            'patients' => User::where('role', 'PATIENT')->count(),
            'medecins' => $medecins->count(),
            'par_medecin' => $medecins->map(fn (Medecin $m) => [
                'id' => $m->user_id,
                'nom' => $m->user->nom,
                'prenom' => $m->user->prenom,
                'specialite' => $m->specialite,
                'nb_patients' => $m->patients->count(),
                'patients' => $m->patients->map(fn (Patient $p) => [
                    'id' => $p->user_id,
                    'nom' => $p->user->nom,
                    'prenom' => $p->user->prenom,
                ])->values()->all(),
            ])->values()->all(),
        ];
    }

    // Même définition que l'attribut est_actif du modèle Traitement
    private function traitementsActifs(): Builder
    {
        return Traitement::where('statut', 'En cours')->whereDate('date_fin', '>=', today());
    }
}