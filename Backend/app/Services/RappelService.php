<?php

namespace App\Services;

use App\Models\Rappel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RappelService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function envoyerRappelsDus(): int
    {
        $maintenant = now();
        $envoyes = 0;

        foreach (Rappel::with('traitement')->where('actif', true)->get() as $rappel) {
            $traitement = $rappel->traitement;

            if (!$traitement || !$traitement->est_actif
                || $maintenant->lt(Carbon::parse($traitement->date_debut)->startOfDay())) {
                continue;
            }

            $date = Carbon::parse($rappel->date_heure);

            if ($rappel->frequence === 'Hebdomadaire' && $date->dayOfWeek !== $maintenant->dayOfWeek) {
                continue;
            }
            if ($rappel->frequence === 'Unique' && !$date->isSameDay($maintenant)) {
                continue;
            }

            // L'heure doit être passée depuis moins de 30 minutes
            $prevu = $maintenant->copy()->setTime($date->hour, $date->minute, 0);
            if ($maintenant->lt($prevu) || $maintenant->gte($prevu->copy()->addMinutes(30))) {
                continue;
            }

            // Une seule fois par jour pour cette heure
            if ($rappel->dernier_envoi && Carbon::parse($rappel->dernier_envoi)->isSameDay($maintenant)) {
                continue;
            }

            $this->notifications->envoyer($traitement->patient_id, $rappel->message, 'RAPPEL');

            DB::table('rappels')->where('id', $rappel->id)->update([
                'dernier_envoi' => $maintenant,
                'actif' => $rappel->frequence !== 'Unique',
            ]);

            $envoyes++;
        }

        return $envoyes;
    }
}