<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Distinto de `activa`: es una avería temporal. Nulo = la mesa funciona.
        Schema::table('mesas', fn (Blueprint $table) => $table->string('motivo_averia', 150)->nullable());
    }

    public function down(): void
    {
        Schema::table('mesas', fn (Blueprint $table) => $table->dropColumn('motivo_averia'));
    }
};
