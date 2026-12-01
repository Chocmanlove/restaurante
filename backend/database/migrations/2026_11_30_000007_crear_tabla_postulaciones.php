<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postulaciones', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('nombre', 60);
            $table->string('apellido', 60);
            $table->string('telefono', 20);
            $table->text('mensaje');
            $table->string('cv_ruta');
            $table->string('cv_extension', 5);
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulaciones');
    }
};
