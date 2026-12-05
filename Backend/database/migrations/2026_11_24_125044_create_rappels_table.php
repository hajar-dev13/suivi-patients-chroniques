<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rappels', function (Blueprint $table) {
            $table->dateTime('dernier_envoi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rappels', function (Blueprint $table) {
            $table->dropColumn('dernier_envoi');
        });
    }
};