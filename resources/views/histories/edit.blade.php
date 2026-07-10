<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Historia Médica - App Clínica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">App Clínica</a>
            <a href="{{ route('histories.show', $patient->ci) }}" class="btn btn-secondary">Volver</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Actualizar Historia Médica - {{ $patient->nombre_completo }}</h1>
        <form method="POST" action="{{ route('histories.update', $patient->ci) }}">
            @csrf
            @method('PUT')

            <h3>Nota de Evolución (SOAP)</h3>

            <h5>Subjetivo</h5>
            <div class="mb-3">
                <label for="estado_general" class="form-label">Estado General (¿Cómo se siente hoy?)</label>
                <textarea class="form-control" id="estado_general" name="estado_general" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="sintomas_actuales" class="form-label">Síntomas Actuales</label>
                <textarea class="form-control" id="sintomas_actuales" name="sintomas_actuales" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="adherencia_tratamiento" class="form-label">Adherencia al Tratamiento</label>
                <select class="form-control" id="adherencia_tratamiento" name="adherencia_tratamiento" required>
                    <option value="1">Sí</option>
                    <option value="0">No</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="efectos_colaterales" class="form-label">Efectos Colaterales</label>
                <textarea class="form-control" id="efectos_colaterales" name="efectos_colaterales" rows="3" required></textarea>
            </div>

            <h5>Objetivo</h5>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="tension" class="form-label">Tensión (mmHg)</label>
                    <input type="text" class="form-control" id="tension" name="tension" placeholder="Ej. 120-60 o 120/60" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="frecuencia_cardiaca" class="form-label">Frecuencia Cardíaca (lat/min)</label>
                    <input type="number" class="form-control" id="frecuencia_cardiaca" name="frecuencia_cardiaca" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="frecuencia_respiratoria" class="form-label">Frecuencia Respiratoria (resp/min)</label>
                    <input type="number" class="form-control" id="frecuencia_respiratoria" name="frecuencia_respiratoria" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="temperatura" class="form-label">Temperatura (°C)</label>
                    <input type="number" step="0.1" class="form-control" id="temperatura" name="temperatura" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="peso" class="form-label">Peso (kg)</label>
                    <input type="number" step="0.01" class="form-control" id="peso" name="peso" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="talla" class="form-label">Talla (m)</label>
                    <input type="number" step="0.01" class="form-control" id="talla" name="talla" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="imc" class="form-label">IMC</label>
                    <input type="number" step="0.01" class="form-control" id="imc" name="imc" required>
                </div>
            </div>

            <h5>Evaluación</h5>
            <div class="mb-3">
                <label for="evaluacion_objetiva" class="form-label">Evaluación Objetiva</label>
                <textarea class="form-control" id="evaluacion_objetiva" name="evaluacion_objetiva" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="diagnostico" class="form-label">Diagnóstico</label>
                <textarea class="form-control" id="diagnostico" name="diagnostico" rows="3" required></textarea>
            </div>

            <h5>Plan</h5>
            <div class="mb-3">
                <label for="nuevas_ordenes" class="form-label">Nuevas Órdenes</label>
                <textarea class="form-control" id="nuevas_ordenes" name="nuevas_ordenes" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="consejos" class="form-label">Consejos</label>
                <textarea class="form-control" id="consejos" name="consejos" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="fecha_nuevo_control" class="form-label">Fecha de Nuevo Control</label>
                <input type="date" class="form-control" id="fecha_nuevo_control" name="fecha_nuevo_control" required>
            </div>

            <button type="submit" class="btn btn-primary">Agregar Actualización</button>
        </form>
    </div>
</body>
</html>