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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_completo');
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->string('ciudad')->nullable();
            $table->enum('nivel_buceo', ['OW', 'AOW', 'Rescue', 'Divemaster', 'Nitrox', 'Otro'])->nullable();
            $table->enum('certificadora', ['PADI', 'SSI', 'NAUI', 'TDI', 'Otro'])->nullable();
            $table->enum('estado_crm', ['Inscrito', 'Caliente', 'Tibio', 'Frío', 'Descartado'])->default('Tibio');
            $table->boolean('equipo_propio')->default(false);
            $table->integer('num_inmersiones')->default(0);
            $table->boolean('tiene_acompanante')->default(false);
            $table->enum('tipo_habitacion', ['Sencilla', 'Doble', 'Triple'])->nullable();
            $table->text('notas')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
