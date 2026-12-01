<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('codigo', 12)->unique();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios');
            $table->string('nombre_contacto', 100);
            $table->string('celular_contacto', 20)->nullable();
            $table->date('fecha')->index();
            $table->time('hora');
            $table->foreignId('turno_id')->constrained('turnos');
            $table->foreignId('combinacion_id')->nullable()->constrained('combinaciones');
            $table->foreignId('zona_preferida_id')->nullable()->constrained('zonas');
            $table->unsignedTinyInteger('adultos');
            $table->unsignedTinyInteger('ninos')->default(0);
            $table->unsignedTinyInteger('bebes')->default(0);
            $table->string('ocasion', 20)->nullable();
            $table->boolean('movilidad_reducida')->default(false);
            $table->string('alergias')->nullable();
            $table->text('comentarios')->nullable();
            $table->string('estado', 20);
            $table->unsignedTinyInteger('activa')->nullable();
            $table->timestamp('cancelada_en')->nullable();
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
            // Los nulos no chocan: solo limita las reservas activas de un cliente.
            $table->unique(['usuario_id', 'fecha', 'turno_id', 'activa'], 'reserva_activa_por_cliente');
        });

        Schema::create('reserva_mesa', function (Blueprint $table) {
            $table->foreignId('reserva_id')->constrained('reservas')->cascadeOnDelete();
            $table->foreignId('mesa_id')->constrained('mesas');
            $table->date('fecha');
            $table->foreignId('turno_id')->constrained('turnos');
            $table->unsignedTinyInteger('activa')->nullable();
            $table->primary(['reserva_id', 'mesa_id']);
            $table->unique(['mesa_id', 'fecha', 'turno_id', 'activa'], 'mesa_ocupada_una_vez');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reserva_mesa');
        Schema::dropIfExists('reservas');
    }
};
