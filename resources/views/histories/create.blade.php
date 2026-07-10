<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Historia Médica - App Clínica</title>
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
        <h1>Crear Nueva Historia Médica</h1>
        <form method="POST" action="{{ route('histories.store') }}">
            @csrf

            <h3>Datos de Filiación</h3>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="ci" class="form-label">Cédula de Identidad</label>
                    <input type="text" class="form-control" id="ci" name="ci" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nombre_completo" class="form-label">Nombre Completo</label>
                    <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number" class="form-control" id="edad" name="edad" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="ocupacion" class="form-label">Ocupación</label>
                    <input type="text" class="form-control" id="ocupacion" name="ocupacion" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="estado_civil" class="form-label">Estado Civil</label>
                    <select class="form-control" id="estado_civil" name="estado_civil" required>
                        <option>Soltero</option>
                        <option>Casado</option>
                        <option>Divorciado</option>
                        <option>Viudo</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" required>
                </div>
            </div>

            <h3>Anamnesis</h3>
            <div class="mb-3">
                <label for="motivo_consulta" class="form-label">Motivo de Consulta</label>
                <textarea class="form-control" id="motivo_consulta" name="motivo_consulta" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="relato_cronologico" class="form-label">Relato Cronológico de la Enfermedad Actual</label>
                <textarea class="form-control" id="relato_cronologico" name="relato_cronologico" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="antecedentes_patologicos" class="form-label">Antecedentes Patológicos</label>
                <textarea class="form-control" id="antecedentes_patologicos" name="antecedentes_patologicos" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="enfermedades_cronicas" class="form-label">Enfermedades Crónicas</label>
                <textarea class="form-control" id="enfermedades_cronicas" name="enfermedades_cronicas" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="cirugias_previas" class="form-label">Cirugías Previas</label>
                <textarea class="form-control" id="cirugias_previas" name="cirugias_previas" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="alergias" class="form-label">Alergias</label>
                <textarea class="form-control" id="alergias" name="alergias" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="antecedentes_familiares" class="form-label">Antecedentes Familiares</label>
                <textarea class="form-control" id="antecedentes_familiares" name="antecedentes_familiares" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="habitos_psicobiologicos" class="form-label">Hábitos Psicobiológicos</label>
                <textarea class="form-control" id="habitos_psicobiologicos" name="habitos_psicobiologicos" rows="3" required></textarea>
            </div>

            <h3>Examen Físico</h3>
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

            <h3>Análisis y Plan</h3>
            <div class="mb-3">
                <label for="impresion_diagnostica" class="form-label">Impresión Diagnóstica</label>
                <textarea class="form-control" id="impresion_diagnostica" name="impresion_diagnostica" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="examenes_laboratorio" class="form-label">Exámenes de Laboratorio</label>
                <textarea class="form-control" id="examenes_laboratorio" name="examenes_laboratorio" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="imagenes_diagnostico" class="form-label">Imágenes de Diagnóstico</label>
                <textarea class="form-control" id="imagenes_diagnostico" name="imagenes_diagnostico" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="medicamentos" class="form-label">Medicamentos</label>
                <textarea class="form-control" id="medicamentos" name="medicamentos" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="tratamiento" class="form-label">Tratamiento</label>
                <textarea class="form-control" id="tratamiento" name="tratamiento" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="fecha_nueva_consulta" class="form-label">Fecha de Nueva Consulta</label>
                <input type="date" class="form-control" id="fecha_nueva_consulta" name="fecha_nueva_consulta" required>
            </div>

            <button type="submit" class="btn btn-primary">Guardar Historia Médica</button>
        </form>
    </div>
</body>
</html>