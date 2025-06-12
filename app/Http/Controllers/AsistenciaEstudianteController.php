<?php

namespace App\Http\Controllers;

use App\Models\AsistenciaEstudiante;
use App\Models\Curso;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class AsistenciaEstudianteController extends Controller
{
    public function index(Request $request)
    {
        $cursos = Curso::all();
        $cursoSeleccionado = $request->input('curso');
        
        $asistencias = AsistenciaEstudiante::with('estudiante')
            ->where('estado', 'Atraso')
            ->when($cursoSeleccionado, function ($query) use ($cursoSeleccionado) {
                return $query->whereHas('estudiante', function ($q) use ($cursoSeleccionado) {
                    $q->where('curso_id', $cursoSeleccionado);
                });
            })
            ->get();

        return view('asistencia_estudiantes.main', compact('asistencias', 'cursos', 'cursoSeleccionado'));
    }

    public function create()
    {
        $cursos = Curso::all(); // Obtener todos los cursos
        $estudiantes = Estudiante::all(); // Lista de estudiantes
        return view('asistencia_estudiantes.create', compact('cursos', 'estudiantes'));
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

        $datos['fecha'] = now()->format('Y-m-d');
        $datos['hora_ingreso'] = now()->format('H:i:s');

        AsistenciaEstudiante::create($datos);
        return redirect()->route('asistencia_estudiantes.index')->with('success', 'Registro de atraso agregado.');
    }

   public function edit(AsistenciaEstudiante $asistencia)
    {
        return view('asistencia_estudiantes.edit', compact('asistencia'));
    }

    public function update(Request $request, AsistenciaEstudiante $asistencia)
    {
        $datos = $request->validate([
            'estado' => 'required|in:Falta,Atraso,Permiso',
            'uniforme' => 'required|boolean',
            'motivo' => 'nullable|string|max:255',
            'observacion' => 'nullable|string|max:255',
        ]);

        $asistencia->update($datos);
        return redirect()->route('asistencia_estudiantes.index')->with('success', 'Registro actualizado.');
    }

    public function destroy($id)
    {
        $asistencia = AsistenciaEstudiante::findOrFail($id);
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
}