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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id');
            $table->unsignedBigInteger('viaje_id');
            $table->decimal('cuota_reserva', 10, 2)->default(0);
            $table->decimal('segundo_pago', 10, 2)->default(0);
            $table->decimal('saldo_final', 10, 2)->default(0);
            $table->decimal('total_pagado', 10, 2)->default(0);
            $table->date('fecha_pago_reserva')->nullable();
            $table->date('fecha_segundo_pago')->nullable();
            $table->date('fecha_saldo')->nullable();
            $table->enum('estado_pago', ['Pendiente', 'Pagado', 'Atrasado'])->default('Pendiente');
            $table->text('notas')->nullable();
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('cascade');
            $table->foreign('viaje_id')->references('id')->on('viajes')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
