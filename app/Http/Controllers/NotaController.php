<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;
use App\Models\Nota;
use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Personal;

class NotaController extends Controller
{
    // Lista de Cursos
    public function cursos()
    {
        $cursos = Curso::all();
        return view('notas.main', compact('cursos'));
    }

    public function asignaturas(Curso $curso)
    {
        $asignaturas = $curso->materias()->get();
        return view('notas.asignaturas', compact('curso', 'asignaturas'));
    }

    public function estudiantes(Curso $curso)
    {
        $estudiantes = $curso->estudiantes()->get();
        return view('notas.estudiantes', compact('curso', 'estudiantes'));
    }

    // Nota de un estudiante
    public function notaEstudiante(Estudiante $estudiante)
    {
        // Obtener todas las notas del estudiante con asignatura y materia
        $notas = $estudiante->curso->asignaturas()->with([
            'materia',
            'notas' => function ($q) use ($estudiante) {
                $q->where('estudiante_id', $estudiante->id)->orderBy('trimestre');
            }
        ])->get();
        return view('notas.estudianteNotas', compact('estudiante', 'notas'));
    }


    public function seleccionar()
    {
        $usuario = auth()->user();
        $personal = $usuario->personal;
        $materias = $personal?->materias ?? collect();

        if ($materias->isEmpty()) {
            return view('notas.seleccionar', compact('materias'))
                ->with('error', 'Usted no tiene materias asignadas.');
        }

        $cursos = Curso::whereHas('materias', function ($query) use ($materias) {
            $query->whereIn('materia_id', $materias->pluck('id'));
        })->get()->keyBy('id');

        return view('notas.seleccionar', compact('materias', 'cursos'));
    }

    public function ingresar(Request $request)
    {
        $materia = Materia::findOrFail($request->id_materia);
        $curso = Curso::findOrFail($request->curso_id);
        $estudiantes = Estudiante::where('curso_id', $curso->id)->get();

        return view('notas.ingresarnotas', compact('materia', 'curso', 'estudiantes'));
    }

    public function listar(Request $request)
    {
        $materia = Materia::findOrFail($request->id_materia);
        $curso = Curso::findOrFail($request->curso_id);
        $trimestre = $request->trimestre ?? 1;

        $estudiantes = Estudiante::where('curso_id', $curso->id)->get();

        return view('notas.ingresarnotas', compact('materia', 'curso', 'trimestre', 'estudiantes'));
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'id_materia' => 'required|exists:materias,id',
            'curso_id' => 'required|exists:cursos,id',
            'trimestre' => 'required|in:1,2,3',
            'notas' => 'required|array',
        ]);

        $trimestre = $request->trimestre ?? 1;

        foreach ($request->notas as $id_estudiante => $puntaje) {
            Nota::updateOrCreate(
                [
                    'id_estudiante' => $id_estudiante,
                    'id_materia' => $request->id_materia,
                    'trimestre' => $trimestre
                ],
                [
                    'puntaje' => $puntaje
                ]
            );
        }

        return redirect()->route('notas.seleccionar')->with('success', 'Notas guardadas correctamente.');
    }

    public function verNotas(Request $request)
    {
        $cursos = Curso::all();
        $estudiantes = collect();

        if ($request->curso_id) {
            $estudiantes = Estudiante::where('curso_id', $request->curso_id)->get();
        }

        $notas = collect();
        $materias = collect();

        if ($request->id_estudiante) {
            $notas = Nota::where('id_estudiante', $request->id_estudiante)->get()->groupBy('id_materia');
            $materias = Materia::whereIn('id', $notas->keys())->get();
        }

        return view('notas.vernotas', compact('cursos', 'estudiantes', 'notas', 'materias'));
    }
}