<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\InitialHistory;
use App\Models\SoapUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Controlador para gestionar las historias médicas de pacientes.
 *
 * Este controlador maneja las operaciones CRUD (Crear, Leer, Actualizar, Eliminar)
 * para las historias médicas, incluyendo la creación inicial, búsquedas por CI,
 * visualización, actualizaciones SOAP y eliminación.
 *
 * @package App\Http\Controllers
 */
class HistoryController extends Controller
{
    /**
     * Muestra el dashboard principal.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('dashboard');
    }

    /**
     * Muestra el formulario para crear una nueva historia médica.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('histories.create');
    }

    /**
     * Almacena una nueva historia médica en la base de datos.
     *
     * Valida los datos del formulario, crea el paciente si no existe,
     * y guarda la historia inicial.
     *
     * @param \Illuminate\Http\Request $request Los datos del formulario
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validar y guardar paciente si no existe
        $request->validate([
            'ci' => 'required|unique:patients',
            'nombre_completo' => 'required',
            'fecha_nacimiento' => 'required|date',
            'edad' => 'required|integer',
            'ocupacion' => 'required',
            'estado_civil' => 'required',
            'telefono' => 'required',
            // Anamnesis
            'motivo_consulta' => 'required',
            'relato_cronologico' => 'required',
            'antecedentes_patologicos' => 'required',
            'enfermedades_cronicas' => 'required',
            'cirugias_previas' => 'required',
            'alergias' => 'required',
            'antecedentes_familiares' => 'required',
            'habitos_psicobiologicos' => 'required',
            // Examen físico
            'tension' => ['required', 'regex:/^\d{2,3}[-\/]\d{2,3}$/'],
            'frecuencia_cardiaca' => 'required|integer',
            'frecuencia_respiratoria' => 'required|integer',
            'temperatura' => 'required|numeric',
            'peso' => 'required|numeric',
            'talla' => 'required|numeric',
            'imc' => 'required|numeric',
            // Análisis y plan
            'impresion_diagnostica' => 'required',
            'examenes_laboratorio' => 'required',
            'imagenes_diagnostico' => 'required',
            'medicamentos' => 'required',
            'tratamiento' => 'required',
            'fecha_nueva_consulta' => 'required|date',
        ]);

        // Crear el paciente con los datos de filiación
        $patient = Patient::create($request->only([
            'ci', 'nombre_completo', 'fecha_nacimiento', 'edad', 'ocupacion', 'estado_civil', 'telefono'
        ]));

        // Normalizar la tensión para guardarla en formato 120-60.
        $tension = str_replace('/', '-', preg_replace('/\s+/', '', $request->input('tension')));

        // Crear la historia inicial con los datos médicos y la CI del paciente
        $historyData = $request->except([
            'ci', 'nombre_completo', 'fecha_nacimiento', 'edad', 'ocupacion', 'estado_civil', 'telefono'
        ]);
        $historyData['patient_ci'] = $patient->ci;
        $historyData['fecha'] = now();
        $historyData['tension'] = $tension;

        InitialHistory::create($historyData);

        return redirect('/dashboard')->with('success', 'Historia médica creada.');
    }

    /**
     * Busca una historia médica por el número de CI del paciente.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function search(Request $request)
    {
        $ci = $request->input('ci');
        $patient = Patient::where('ci', $ci)->first();

        if (!$patient) {
            return back()->withErrors(['ci' => 'Paciente no encontrado.']);
        }

        return redirect()->route('histories.show', $patient->ci);
    }

    /**
     * Muestra la historia médica completa de un paciente.
     *
     * Incluye la historia inicial y todas las actualizaciones SOAP ordenadas por fecha.
     *
     * @param string $ci El número de CI del paciente
     * @return \Illuminate\View\View
     */
    public function show($ci)
    {
        $patient = Patient::where('ci', $ci)->firstOrFail();
        $initial = $patient->initialHistories()->first();
        $updates = $patient->soapUpdates()->orderBy('fecha')->get();

        return view('histories.show', compact('patient', 'initial', 'updates'));
    }

    /**
     * Muestra el formulario para actualizar la historia médica (SOAP).
     *
     * @param string $ci El número de CI del paciente
     * @return \Illuminate\View\View
     */
    public function edit($ci)
    {
        $patient = Patient::where('ci', $ci)->firstOrFail();

        return view('histories.edit', compact('patient'));
    }

    /**
     * Actualiza la historia médica agregando una nueva nota SOAP.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $ci El número de CI del paciente
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $ci)
    {
        $request->validate([
            'estado_general' => 'required',
            'sintomas_actuales' => 'required',
            'adherencia_tratamiento' => 'required|boolean',
            'efectos_colaterales' => 'required',
            'tension' => ['required', 'regex:/^\d{2,3}[-\/]\d{2,3}$/'],
            'frecuencia_cardiaca' => 'required|integer',
            'frecuencia_respiratoria' => 'required|integer',
            'temperatura' => 'required|numeric',
            'peso' => 'required|numeric',
            'talla' => 'required|numeric',
            'imc' => 'required|numeric',
            'evaluacion_objetiva' => 'required',
            'diagnostico' => 'required',
            'nuevas_ordenes' => 'required',
            'consejos' => 'required',
            'fecha_nuevo_control' => 'required|date',
        ]);

        // Normalizar la tensión para guardarla en formato 120-60.
        $tension = str_replace('/', '-', preg_replace('/\s+/', '', $request->input('tension')));

        // Crear una nueva actualización SOAP
        SoapUpdate::create(array_merge($request->all(), ['patient_ci' => $ci, 'fecha' => now(), 'tension' => $tension]));

        return redirect()->route('histories.show', $ci)->with('success', 'Actualización agregada.');
    }

    /**
     * Elimina toda la historia médica de un paciente.
     *
     * @param string $ci El número de CI del paciente
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($ci)
    {
        $patient = Patient::where('ci', $ci)->firstOrFail();
        $patient->delete(); // Eliminación en cascada

        return redirect('/dashboard')->with('success', 'Historia médica eliminada.');
    }
}
