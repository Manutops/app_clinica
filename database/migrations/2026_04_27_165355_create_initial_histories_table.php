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
        Schema::create('initial_histories', function (Blueprint $table) {
            $table->id();
            $table->string('patient_ci');
            $table->foreign('patient_ci')->references('ci')->on('patients')->onDelete('cascade');
            $table->datetime('fecha');
            // Anamnesis
            $table->text('motivo_consulta');
            $table->text('relato_cronologico');
            $table->text('antecedentes_patologicos');
            $table->text('enfermedades_cronicas');
            $table->text('cirugias_previas');
            $table->text('alergias');
            $table->text('antecedentes_familiares');
            $table->text('habitos_psicobiologicos');
            // Examen físico
            $table->string('tension'); // mmHg
            $table->integer('frecuencia_cardiaca'); // latidos/min
            $table->integer('frecuencia_respiratoria'); // respiraciones/min
            $table->decimal('temperatura', 4, 1); // grados
            $table->decimal('peso', 5, 2); // kg
            $table->decimal('talla', 4, 2); // m
            $table->decimal('imc', 4, 2); // índice
            // Análisis y Plan
            $table->text('impresion_diagnostica');
            $table->text('examenes_laboratorio');
            $table->text('imagenes_diagnostico');
            $table->text('medicamentos');
            $table->text('tratamiento');
            $table->date('fecha_nueva_consulta');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('initial_histories');
    }
};
