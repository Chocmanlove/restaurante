<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ajustes_reserva', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->decimal('adelanto_por_persona', 8, 2);
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ajustes_reserva');
    }
};
