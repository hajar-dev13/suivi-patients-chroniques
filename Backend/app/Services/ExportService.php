<?php

namespace App\Services;

use App\Exports\TableauExport;
use App\Models\Mesure;
use App\Models\Patient;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class ExportService
{
    public function __construct(private DashboardService $dashboard)
    {
    }

    /**
     * $type : patients | mesures | statistiques    $format : excel | pdf
     */
    public function exporter(string $type, string $format, User $auteur): Response
    {
        $tableau = match ($type) {
            'patients' => $this->patients(),
            'mesures' => $this->mesures(),
            'statistiques' => $this->statistiques($auteur),
        };

        return $format === 'pdf'
            ? $this->enPdf($tableau, $type, $auteur)
            : $this->enExcel($tableau, $type);
    }

    private function enExcel(array $t, string $type): Response
    {
        return Excel::download(new TableauExport($t['titre'], $t['entetes'], $t['lignes']), "{$type}.xlsx");
    }

    private function enPdf(array $t, string $type, User $auteur): Response
    {
        return Pdf::loadView('exports.tableau', [
            'titre' => $t['titre'],
            'entetes' => $t['entetes'],
            'lignes' => $t['lignes'],
            'date' => now()->format('d/m/Y H:i'),
            'auteur' => "{$auteur->prenom} {$auteur->nom}",
        ])->setPaper('a4', $t['orientation'])->download("{$type}.pdf");
    }

    private function patients(): array
    {
        $lignes = Patient::with('user')
            ->whereHas('user', fn ($q) => $q->where('role', 'PATIENT'))
            ->orderBy('user_id')
            ->get()
            ->map(fn (Patient $p) => [
                $p->user_id, $p->user->nom, $p->user->prenom, $p->user->email,
                $p->sexe, $p->age, $p->telephone, $p->adresse,
            ])
            ->all();

        return [
            'titre' => 'Patients',
            'entetes' => ['ID', 'Nom', 'Prénom', 'Email', 'Sexe', 'Âge', 'Téléphone', 'Adresse'],
            'lignes' => $lignes,
            'orientation' => 'landscape',
        ];
    }

    private function mesures(): array
    {
        $lignes = Mesure::with('patient.user')
            ->orderByDesc('date_mesure')
            ->get()
            ->map(fn (Mesure $m) => [
                $m->id,
                $m->patient->user->prenom . ' ' . $m->patient->user->nom,
                $m->type_mesure,
                $m->valeur,
                $m->unite,
                $m->date_mesure->format('d/m/Y H:i'),
                $m->est_anormale ? 'Oui' : 'Non',
            ])
            ->all();

        return [
            'titre' => 'Mesures',
            'entetes' => ['ID', 'Patient', 'Type', 'Valeur', 'Unité', 'Date', 'Anormale'],
            'lignes' => $lignes,
            'orientation' => 'landscape',
        ];
    }

    private function statistiques(User $auteur): array
    {
        $lignes = [];
        foreach ($this->dashboard->statistiques($auteur) as $cle => $valeur) {
            $lignes[] = [DashboardService::LIBELLES[$cle] ?? $cle, $valeur];
        }

        return [
            'titre' => 'Statistiques',
            'entetes' => ['Indicateur', 'Valeur'],
            'lignes' => $lignes,
            'orientation' => 'portrait',
        ];
    }
}