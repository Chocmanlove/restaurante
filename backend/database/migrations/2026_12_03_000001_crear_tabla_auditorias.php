<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nombre, correo y rol se copian: el registro no cambia si luego cambia el usuario.
        Schema::create('auditorias', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('usuario_id')->nullable()->index();
            $table->string('usuario_nombre', 100)->nullable();
            $table->string('usuario_correo', 150)->nullable();
            $table->string('rol', 20)->nullable();
            $table->string('accion', 80);
            $table->string('referencia', 150)->nullable();
            $table->boolean('exitosa');
            $table->unsignedSmallInteger('codigo_http');
            $table->json('detalle')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('creado_en')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditorias');
    }
};
