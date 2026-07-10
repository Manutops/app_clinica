<?php

// Este modelo representa una actualización de la historia médica usando el formato SOAP.
// SOAP significa Subjective (Subjetivo), Objective (Objetivo), Assessment (Evaluación), Plan (Plan).
// Se usa para notas de evolución sin borrar la historia anterior.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoapUpdate extends Model
{
    // Campos fillable para asignación masiva
    protected $fillable = [
        'patient_ci', // Cédula del paciente
        'fecha', // Fecha de la actualización
        // Parte Subjetiva (S): lo que dice el paciente
        'estado_general', // Cómo se siente hoy
        'sintomas_actuales', // Síntomas que tiene ahora
        'adherencia_tratamiento', // Si siguió el tratamiento (true/false)
        'efectos_colaterales', // Efectos secundarios del tratamiento
        // Parte Objetiva (O): lo que mide el doctor
        'tension', // Presión arterial
        'frecuencia_cardiaca', // Latidos por minuto
        'frecuencia_respiratoria', // Respiraciones por minuto
        'temperatura', // Temperatura
        'peso', // Peso
        'talla', // Altura
        'imc', // IMC
        // Parte de Evaluación (A): lo que piensa el doctor
        'evaluacion_objetiva', // Observaciones del médico
        'diagnostico', // Diagnóstico actual
        // Parte de Plan (P): qué hacer
        'nuevas_ordenes', // Nuevas instrucciones médicas
        'consejos', // Consejos para el paciente
        'fecha_nuevo_control', // Fecha de la próxima visita
    ];

    // Relación: esta actualización pertenece a un paciente
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_ci', 'ci');
    }
}
