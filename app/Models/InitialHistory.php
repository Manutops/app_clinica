<?php

// Este modelo representa una historia médica inicial de un paciente.
// Contiene toda la información recopilada en la primera consulta.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InitialHistory extends Model
{
    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'patient_ci', // Cédula del paciente (clave foránea)
        'fecha', // Fecha en que se creó la historia
        // Sección de Anamnesis (historia clínica)
        'motivo_consulta', // Por qué vino el paciente
        'relato_cronologico', // Historia de la enfermedad actual
        'antecedentes_patologicos', // Enfermedades previas
        'enfermedades_cronicas', // Enfermedades que tiene actualmente
        'cirugias_previas', // Operaciones que ha tenido
        'alergias', // Alergias a medicamentos o alimentos
        'antecedentes_familiares', // Enfermedades en la familia
        'habitos_psicobiologicos', // Hábitos como fumar, comer, etc.
        // Sección de Examen Físico
        'tension', // Presión arterial en mmHg
        'frecuencia_cardiaca', // Latidos por minuto
        'frecuencia_respiratoria', // Respiraciones por minuto
        'temperatura', // Temperatura corporal
        'peso', // Peso en kg
        'talla', // Altura en metros
        'imc', // Índice de masa corporal
        // Sección de Análisis y Plan
        'impresion_diagnostica', // Lo que piensa el doctor
        'examenes_laboratorio', // Pruebas de laboratorio a pedir
        'imagenes_diagnostico', // Rayos X, etc.
        'medicamentos', // Medicinas a recetar
        'tratamiento', // Qué debe hacer el paciente
        'fecha_nueva_consulta', // Próxima cita
    ];

    // Relación inversa: esta historia pertenece a un paciente
    public function patient()
    {
        // belongsTo significa "pertenece a", relaciona con Patient
        return $this->belongsTo(Patient::class, 'patient_ci', 'ci');
    }
}
