<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesas', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('zona_id')->constrained('zonas');
            $table->string('numero', 10)->unique();
            $table->unsignedTinyInteger('sillas');
            $table->unsignedSmallInteger('posicion_x')->default(0);
            $table->unsignedSmallInteger('posicion_y')->default(0);
            $table->boolean('activa')->default(true);
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesas');
    }
};
