<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('consultations')->where('type', 'Téléconsultation')->pluck('id') as $id) {
            DB::table('consultations')->where('id', $id)
                ->update(['lien_visio' => 'https://meet.jit.si/SuiviPatients-' . Str::random(20)]);
        }
    }

    public function down(): void
    {
    }
};