<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('usuarios')->where('rol', 'recepcion')->update(['rol' => 'mesero']);

        Schema::table('platos', function (Blueprint $table) {
            $table->unique('nombre');
            $table->string('imagen_credito')->nullable();
        });

        Schema::table('reservas', function (Blueprint $table) {
            $table->decimal('total', 8, 2)->nullable();
            $table->decimal('adelanto', 8, 2)->nullable();
            $table->string('metodo_pago', 20)->nullable();
            $table->string('estado_pago', 20)->nullable();
            $table->timestamp('pagado_en')->nullable();
        });

        Schema::create('reserva_plato', function (Blueprint $table) {
            $table->foreignId('reserva_id')->constrained('reservas')->cascadeOnDelete();
            $table->foreignId('plato_id')->constrained('platos');
            $table->string('nombre', 100);
            $table->unsignedSmallInteger('cantidad');
            $table->decimal('precio_unitario', 8, 2);
            $table->primary(['reserva_id', 'plato_id']);
        });

        Schema::create('imagenes_sitio', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('clave', 40)->unique();
            $table->string('nombre', 80);
            $table->string('imagen')->nullable();
            $table->string('imagen_credito')->nullable();
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagenes_sitio');
        Schema::dropIfExists('reserva_plato');
        Schema::table('reservas', fn (Blueprint $table) => $table->dropColumn(['total', 'adelanto', 'metodo_pago', 'estado_pago', 'pagado_en']));
        Schema::table('platos', function (Blueprint $table) {
            $table->dropUnique(['nombre']);
            $table->dropColumn('imagen_credito');
        });
        DB::table('usuarios')->where('rol', 'mesero')->update(['rol' => 'recepcion']);
    }
};
