<?php

namespace App\Services;

use App\Models\Medecin;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PatientService
{
    /**
     * Les patients d'UN médecin : recherche + filtre par sexe + pagination.
     */
    public function rechercher(User $medecin, ?string $terme, ?string $sexe, int $parPage = 4): LengthAwarePaginator
    {
        $parPage = min(max($parPage, 1), 100);

        return Patient::with(['user', 'mesures'])
            ->where('medecin_id', $medecin->id)
            ->whereHas('user', fn ($u) => $u->where('role', 'PATIENT'))
            ->when($terme, function ($query, $terme) {
                $like = '%' . $terme . '%';
                $query->whereHas('user', function ($u) use ($like) {
                    $u->where(function ($w) use ($like) {
                        $w->where('nom', 'like', $like)
                          ->orWhere('prenom', 'like', $like)
                          ->orWhere('email', 'like', $like);
                    });
                });
            })
            ->when($sexe, fn ($query, $sexe) => $query->where('sexe', $sexe))
            ->orderBy('user_id')
            ->paginate($parPage);
    }

    /**
     * Un patient = un utilisateur (rôle PATIENT) + une fiche patient rattachée au médecin qui l'ajoute.
     * La transaction garantit que les deux sont créés, ou aucun.
     */
    public function creer(User $medecin, array $donnees): Patient
    {
        return DB::transaction(function () use ($medecin, $donnees) {
            Medecin::firstOrCreate(['user_id' => $medecin->id], ['specialite' => 'Généraliste']);

            $user = User::create([
                'nom' => $donnees['nom'],
                'prenom' => $donnees['prenom'],
                'email' => $donnees['email'],
                'password' => $donnees['password'],
                'role' => 'PATIENT',
            ]);

            $patient = Patient::create([
                'user_id' => $user->id,
                'medecin_id' => $medecin->id,
                'date_naissance' => $donnees['date_naissance'],
                'sexe' => $donnees['sexe'],
                'telephone' => $donnees['telephone'] ?? null,
                'adresse' => $donnees['adresse'] ?? null,
            ]);

            return $patient->load(['user', 'mesures']);
        });
    }

    public function detail(Patient $patient): Patient
    {
        return $patient->load(['user', 'mesures']);
    }

    public function modifier(Patient $patient, array $donnees): Patient
    {
        DB::transaction(function () use ($patient, $donnees) {
            $donneesUser = Arr::only($donnees, ['nom', 'prenom', 'email']);
            if (!empty($donnees['password'])) {
                $donneesUser['password'] = $donnees['password']; // haché automatiquement par le modèle
            }

            $patient->user->update($donneesUser);
            $patient->update(Arr::only($donnees, ['date_naissance', 'sexe', 'telephone', 'adresse']));
        });

        return $patient->fresh(['user', 'mesures']);
    }

    /**
     * Supprimer l'utilisateur supprime aussi le patient, ses mesures, traitements,
     * consultations et notifications (cascade définie dans les migrations).
     */
    public function supprimer(Patient $patient): void
    {
        $patient->user->delete();
    }
}