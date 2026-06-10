<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('viajes', function (Blueprint $table) {
            $table->id();
            $table->string('destino');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->integer('cupos_totales');
            $table->integer('cupos_disponibles');
            $table->decimal('costo_por_persona', 10, 2);
            $table->decimal('costo_reserva', 10, 2);
            $table->decimal('segundo_pago', 10, 2);
            $table->decimal('saldo_final', 10, 2);
            $table->text('descripcion')->nullable();
            $table->enum('estado', ['Planificado', 'Activo', 'Completado', 'Cancelado'])->default('Planificado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viajes');
    }
};
