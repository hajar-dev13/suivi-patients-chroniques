<?php

namespace App\Console\Commands;

use App\Services\RappelService;
use Illuminate\Console\Command;

class EnvoyerRappels extends Command
{
    protected $signature = 'rappels:envoyer';

    protected $description = 'Envoie les rappels de traitement';

    public function handle(RappelService $rappels): int
    {
        $this->info($rappels->envoyerRappelsDus() . ' rappel(s) envoyé(s).');

        return self::SUCCESS;
    }
}