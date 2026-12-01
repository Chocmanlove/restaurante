<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('combinaciones', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('nombre', 60);
            $table->unsignedTinyInteger('capacidad');
            $table->boolean('activa')->default(true);
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });

        Schema::create('combinacion_mesa', function (Blueprint $table) {
            $table->foreignId('combinacion_id')->constrained('combinaciones')->cascadeOnDelete();
            $table->foreignId('mesa_id')->constrained('mesas');
            $table->primary(['combinacion_id', 'mesa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('combinacion_mesa');
        Schema::dropIfExists('combinaciones');
    }
};
