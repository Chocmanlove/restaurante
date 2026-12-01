<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias_platos', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('nombre', 60)->unique();
            $table->unsignedSmallInteger('orden')->default(0);
            $table->boolean('activa')->default(true);
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });

        Schema::create('platos', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('categoria_plato_id')->constrained('categorias_platos');
            $table->string('nombre', 100);
            $table->string('descripcion');
            $table->decimal('precio', 8, 2)->nullable();
            $table->string('imagen')->nullable();
            $table->boolean('disponible')->default(true);
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platos');
        Schema::dropIfExists('categorias_platos');
    }
};
