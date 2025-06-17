<?php

namespace App\Http\Controllers;

use App\Models\AsistenciaEstudiante;
use App\Models\Curso;
use App\Models\Estudiante;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;

class AsistenciaEstudianteController extends Controller
{
    // Asignacion de permisos para el controlador
    public function __construct()
    {
        $this->middleware('can:ver asistencia')
            ->only(['index', 'show']);
        $this->middleware('can:crear asistencia')
            ->only(['create', 'store']);
        $this->middleware('can:editar asistencia')
            ->only(['edit', 'update']);
        $this->middleware('can:eliminar asistencia')
            ->only(['destroy']);
    }
    public function index(Request $request)
    {
        $cursos = Curso::all();
        $cursoSeleccionado = $request->input('curso');

        $asistencias = AsistenciaEstudiante::with('estudiante.curso')
            ->where('estado', 'Atraso')
            ->when($cursoSeleccionado, function ($query) use ($cursoSeleccionado) {
                $query->whereHas('estudiante', function ($q) use ($cursoSeleccionado) {
                    $q->where('curso_id', $cursoSeleccionado);
                });
            })
            ->when($request->filled('estudiante'), function ($query) use ($request) {
                $query->whereHas('estudiante', function ($q) use ($request) {
                    $q->where('nombres', 'LIKE', "%{$request->estudiante}%")
                        ->orWhere('apell_paterno', 'LIKE', "%{$request->estudiante}%")
                        ->orWhere('apell_materno', 'LIKE', "%{$request->estudiante}%");
                });
            })
            ->when($request->filled('fecha'), function ($query) use ($request) {
                $query->whereDate('fecha', $request->fecha);
            })
            ->get();

        return view('asistencia_estudiantes.main', compact('asistencias', 'cursos', 'cursoSeleccionado'));
    }

    public function create()
    {
        $cursos = Curso::all();
        return view('asistencia_estudiantes.create', compact('cursos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_estudiante' => 'required|exists:estudiantes,id',
            'estado' => 'required|in:Falta,Atraso,Permiso',
            'uniforme' => 'required|boolean',
            'motivo' => 'nullable|string|max:255',
            'observacion' => 'nullable|string|max:255',
        ]);

        $datos['fecha'] = now()->setTimezone('Pacific/Midway')->format('Y-m-d');
        $datos['hora_ingreso'] = now()->setTimezone('Pacific/Midway')->format('H:i:s');

        // Buscar el estudiante y actualizar su contador de atrasos si corresponde
        $estudiante = Estudiante::find($datos['id_estudiante']);
        if ($datos['estado'] === 'Atraso') {
            $estudiante->increment('num_atrasos');
        }

        AsistenciaEstudiante::create($datos);

        return redirect()->route('asistencia_estudiantes.index')->with('success', 'Registro de atraso agregado.');
    }

    public function edit(AsistenciaEstudiante $asistencia_estudiante)
    {
        return view('asistencia_estudiantes.edit', ['asistencia' => $asistencia_estudiante]);
    }

    public function update(Request $request, AsistenciaEstudiante $asistencia_estudiante)
    {
        $datos = $request->validate([
            'estado' => 'required|in:Falta,Atraso,Permiso',
            'uniforme' => 'required|boolean',
            'motivo' => 'nullable|string|max:255',
            'observacion' => 'nullable|string|max:255',
        ]);

        $asistencia_estudiante->update($datos);
        return redirect()->route('asistencia_estudiantes.index')->with('success', 'Registro actualizado.');
    }

    public function destroy($id)
    {
        $asistencia = AsistenciaEstudiante::findOrFail($id);
        
        // Restar un atraso si el estado es "Atraso"
        if ($asistencia->estado === 'Atraso') {
            Estudiante::where('id', $asistencia->id_estudiante)->decrement('num_atrasos');
        }

        $asistencia->delete();
        return redirect()->route('asistencia_estudiantes.index')->with('success', 'Registro eliminado.');
    }

    public function getEstudiantesPorCurso(Request $request)
    {
        $cursoId = $request->input('curso');
        $search = $request->input('search');

        if (!$cursoId) {
            return response()->json([]);
        }

        $query = Estudiante::where('curso_id', $cursoId);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nombres', 'LIKE', "%{$search}%")
                  ->orWhere('apell_paterno', 'LIKE', "%{$search}%")
                  ->orWhere('apell_materno', 'LIKE', "%{$search}%");
            });
        }

        return response()->json($query->get());
    }

    public function faltasPermisos(Request $request)
    {
        $cursos = Curso::all();
        $cursoSeleccionado = $request->input('curso');

        $asistencias = AsistenciaEstudiante::with('estudiante.curso')
            ->whereIn('estado', ['Falta', 'Permiso'])
            ->when($cursoSeleccionado, function ($query) use ($cursoSeleccionado) {
                return $query->whereHas('estudiante', function ($q) use ($cursoSeleccionado) {
                    $q->where('curso_id', $cursoSeleccionado);
                });
            })
            ->get();

        return view('asistencia_estudiantes.faltas_permisos', compact('asistencias', 'cursos', 'cursoSeleccionado'));
    }

    public function atrasosPorRango(Request $request)
    {
        $request->validate([
            'desde' => 'required|date',
            'hasta' => 'required|date|after_or_equal:desde',
        ]);

        $asistencias = AsistenciaEstudiante::whereBetween('fecha', [$request->desde, $request->hasta])
            ->where('estado', 'Atraso')
            ->with('estudiante')
            ->orderBy('fecha')
            ->get();

            $fecha = now()->format('d/m/Y');
            $pdf = PDF::loadView('reportes.atrasos', [
            'asistencias' => $asistencias,
            'desde' => $request->desde,
            'hasta' => $request->hasta,
            'fecha' => $fecha,
        ])->setPaper('A4', 'landscape');

        return $pdf->download('atrasos_estudiantes.pdf');
    }

    public function reporteFaltasPermisosPDF()
    {
        $asistencias = AsistenciaEstudiante::with('estudiante.curso')
            ->whereIn('estado', ['Falta', 'Permiso'])
            ->orderBy('fecha', 'desc')
            ->get();

        $fecha = now()->format('d/m/Y');

        $pdf = Pdf::loadView('reportes.faltas_permisos', compact('asistencias', 'fecha'))->setPaper('A4', 'portrait');
        return $pdf->download('reporte_faltas_permisos.pdf');
    }

}