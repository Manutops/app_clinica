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
        Schema::create('soap_updates', function (Blueprint $table) {
            $table->id();
            $table->string('patient_ci');
            $table->foreign('patient_ci')->references('ci')->on('patients')->onDelete('cascade');
            $table->datetime('fecha');
            // SOAP fields
            $table->text('estado_general');
            $table->text('sintomas_actuales');
            $table->boolean('adherencia_tratamiento');
            $table->text('efectos_colaterales');
            // Examen físico (repeated)
            $table->string('tension');
            $table->integer('frecuencia_cardiaca');
            $table->integer('frecuencia_respiratoria');
            $table->decimal('temperatura', 4, 1);
            $table->decimal('peso', 5, 2);
            $table->decimal('talla', 4, 2);
            $table->decimal('imc', 4, 2);
            // Assessment and Plan
            $table->text('evaluacion_objetiva');
            $table->text('diagnostico');
            $table->text('nuevas_ordenes');
            $table->text('consejos');
            $table->date('fecha_nuevo_control');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soap_updates');
    }
};
