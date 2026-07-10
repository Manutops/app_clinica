<?php

// Este archivo define el modelo Patient, que representa a un paciente en la base de datos.
// En Laravel, los modelos son clases que interactúan con las tablas de la base de datos.
// Permiten hacer consultas, guardar datos, etc., de manera fácil.

namespace App\Models; // El namespace agrupa clases relacionadas en la carpeta app/Models

use Illuminate\Database\Eloquent\Model; // Importamos la clase Model de Laravel, que es la base para nuestros modelos

class Patient extends Model // Definimos la clase Patient que hereda de Model
{
    // La clave primaria de esta tabla no es 'id' (como es usual), sino 'ci'
    protected $primaryKey = 'ci';

    // Como la clave primaria no es numérica autoincremental, decimos que no incrementa
    public $incrementing = false;

    // El tipo de la clave primaria es string (cadena de texto), no integer
    protected $keyType = 'string';

    // Estos son los campos que se pueden llenar de manera masiva (mass assignment)
    // Es una medida de seguridad para evitar que se asignen campos no deseados
    protected $fillable = [
        'ci', // Cédula de Identidad, clave primaria
        'nombre_completo', // Nombre completo del paciente
        'fecha_nacimiento', // Fecha de nacimiento
        'edad', // Edad del paciente
        'ocupacion', // Ocupación
        'estado_civil', // Estado civil
        'telefono', // Número de teléfono
    ];

    // Esta función define la relación: un paciente puede tener muchas historias iniciales
    public function initialHistories()
    {
        // hasMany significa "tiene muchos", relaciona con InitialHistory
        // 'patient_ci' es la columna en initial_histories que apunta a 'ci' en patients
        return $this->hasMany(InitialHistory::class, 'patient_ci', 'ci');
    }

    // Similar, un paciente puede tener muchas actualizaciones SOAP
    public function soapUpdates()
    {
        return $this->hasMany(SoapUpdate::class, 'patient_ci', 'ci');
    }
}
