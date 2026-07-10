<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historia Médica - App Clínica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">App Clínica</a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Volver</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Historia Médica de {{ $patient->nombre_completo }}</h1>
        <p><strong>CI:</strong> {{ $patient->ci }}</p>

        @if($initial)
        <h2>Historia Inicial ({{ $initial->fecha }})</h2>
        <div class="card mb-4">
            <div class="card-body">
                <h5>Datos de Filiación</h5>
                <p>Fecha de Nacimiento: {{ $patient->fecha_nacimiento }}</p>
                <p>Edad: {{ $patient->edad }}</p>
                <p>Ocupación: {{ $patient->ocupacion }}</p>
                <p>Estado Civil: {{ $patient->estado_civil }}</p>
                <p>Teléfono: {{ $patient->telefono }}</p>

                <h5>Anamnesis</h5>
                <p><strong>Motivo de Consulta:</strong> {{ $initial->motivo_consulta }}</p>
                <p><strong>Relato Cronológico:</strong> {{ $initial->relato_cronologico }}</p>
                <p><strong>Antecedentes Patológicos:</strong> {{ $initial->antecedentes_patologicos }}</p>
                <p><strong>Enfermedades Crónicas:</strong> {{ $initial->enfermedades_cronicas }}</p>
                <p><strong>Cirugías Previas:</strong> {{ $initial->cirugias_previas }}</p>
                <p><strong>Alergias:</strong> {{ $initial->alergias }}</p>
                <p><strong>Antecedentes Familiares:</strong> {{ $initial->antecedentes_familiares }}</p>
                <p><strong>Hábitos Psicobiológicos:</strong> {{ $initial->habitos_psicobiologicos }}</p>

                <h5>Examen Físico</h5>
                <p>Tensión: {{ $initial->tension }}</p>
                <p>Frecuencia Cardíaca: {{ $initial->frecuencia_cardiaca }}</p>
                <p>Frecuencia Respiratoria: {{ $initial->frecuencia_respiratoria }}</p>
                <p>Temperatura: {{ $initial->temperatura }}</p>
                <p>Peso: {{ $initial->peso }}</p>
                <p>Talla: {{ $initial->talla }}</p>
                <p>IMC: {{ $initial->imc }}</p>

                <h5>Análisis y Plan</h5>
                <p><strong>Impresión Diagnóstica:</strong> {{ $initial->impresion_diagnostica }}</p>
                <p><strong>Exámenes de Laboratorio:</strong> {{ $initial->examenes_laboratorio }}</p>
                <p><strong>Imágenes de Diagnóstico:</strong> {{ $initial->imagenes_diagnostico }}</p>
                <p><strong>Medicamentos:</strong> {{ $initial->medicamentos }}</p>
                <p><strong>Tratamiento:</strong> {{ $initial->tratamiento }}</p>
                <p><strong>Fecha Nueva Consulta:</strong> {{ $initial->fecha_nueva_consulta }}</p>
            </div>
        </div>
        @endif

        @foreach($updates as $update)
        <h2>Actualización SOAP ({{ $update->fecha }})</h2>
        <div class="card mb-4">
            <div class="card-body">
                <h5>Subjetivo</h5>
                <p><strong>Estado General:</strong> {{ $update->estado_general }}</p>
                <p><strong>Síntomas Actuales:</strong> {{ $update->sintomas_actuales }}</p>
                <p><strong>Adherencia al Tratamiento:</strong> {{ $update->adherencia_tratamiento ? 'Sí' : 'No' }}</p>
                <p><strong>Efectos Colaterales:</strong> {{ $update->efectos_colaterales }}</p>

                <h5>Objetivo</h5>
                <p>Tensión: {{ $update->tension }}</p>
                <p>Frecuencia Cardíaca: {{ $update->frecuencia_cardiaca }}</p>
                <p>Frecuencia Respiratoria: {{ $update->frecuencia_respiratoria }}</p>
                <p>Temperatura: {{ $update->temperatura }}</p>
                <p>Peso: {{ $update->peso }}</p>
                <p>Talla: {{ $update->talla }}</p>
                <p>IMC: {{ $update->imc }}</p>

                <h5>Evaluación</h5>
                <p><strong>Evaluación Objetiva:</strong> {{ $update->evaluacion_objetiva }}</p>
                <p><strong>Diagnóstico:</strong> {{ $update->diagnostico }}</p>

                <h5>Plan</h5>
                <p><strong>Nuevas Órdenes:</strong> {{ $update->nuevas_ordenes }}</p>
                <p><strong>Consejos:</strong> {{ $update->consejos }}</p>
                <p><strong>Fecha Nuevo Control:</strong> {{ $update->fecha_nuevo_control }}</p>
            </div>
        </div>
        @endforeach

        <a href="{{ route('histories.edit', $patient->ci) }}" class="btn btn-warning">Actualizar Historia</a>
        <form method="POST" action="{{ route('histories.destroy', $patient->ci) }}" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar toda la historia médica?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Eliminar Historia</button>
        </form>
    </div>
</body>
</html>