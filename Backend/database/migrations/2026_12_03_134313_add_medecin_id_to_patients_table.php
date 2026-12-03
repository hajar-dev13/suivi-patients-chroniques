<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->unsignedBigInteger('medecin_id')->nullable()->after('user_id');
            $table->foreign('medecin_id')->references('user_id')->on('medecins')->restrictOnDelete();
        });

        // Les patients déjà enregistrés sont rattachés au premier médecin
        $premier = DB::table('medecins')->orderBy('user_id')->value('user_id');
        if ($premier) {
            DB::table('patients')->whereNull('medecin_id')->update(['medecin_id' => $premier]);
        }
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropForeign(['medecin_id']);
            $table->dropColumn('medecin_id');
        });
    }
};