<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;
use App\Models\Nota;
use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\pivot\AsignacionCursoMateria;
use Barryvdh\DomPDF\Facade\Pdf;

class NotaController extends Controller
{
    // Lista general de cursos
    public function cursos()
    {
        $cursos = Curso::all();
        return view('notas.main', compact('cursos'));
    }

    // Mostrar materias de un curso
    public function asignaturas(Curso $curso)
    {
        $asignaturas = $curso->materias()->get();
        return view('notas.asignaturas', compact('curso', 'asignaturas'));
    }

    // Vista de selección de curso y materia (filtrada por docente logueado)
    public function seleccionar()
    {
        $ciDocente = auth()->user()->personal_ci;

        // Verificamos que tenga un CI válido asociado
        if (!$ciDocente) {
            $materias = collect();
            $cursos = collect();
            return view('notas.seleccionar', compact('materias', 'cursos'))
                ->with('error', 'No se encontró la relación del usuario con el personal.');
        }

        // Buscar asignaciones del docente
        $asignaciones = \App\Models\pivot\AsignacionCursoMateria::where('docente_ci', $ciDocente)->get();

        // Si no hay asignaciones, mostrar mensaje y no mostrar selects
        if ($asignaciones->isEmpty()) {
            $materias = collect();
            $cursos = collect();
            return view('notas.seleccionar', compact('materias', 'cursos'))
                ->with('error', 'Usted no tiene asignaciones registradas.');
        }

        // Obtener solo materias y cursos asignados específicamente a ese docente
        $materiaIds = $asignaciones->pluck('materia_id')->unique();
        $cursoIds = $asignaciones->pluck('curso_id')->unique();

        $materias = \App\Models\Materia::whereIn('id', $materiaIds)->get();
        $cursos = \App\Models\Curso::whereIn('id', $cursoIds)->get()->keyBy('id');

        return view('notas.seleccionar', compact('materias', 'cursos'));
    }

    // Mostrar campo para seleccionar trimestre y notas
    public function ingresar(Request $request)
    {
        $materia = Materia::findOrFail($request->id_materia);
        $curso = Curso::findOrFail($request->curso_id);
        $estudiantes = Estudiante::where('curso_id', $curso->id)->get();

        return view('notas.ingresarnotas', compact('materia', 'curso', 'estudiantes'));
    }

    // Listar estudiantes con campos de nota, según trimestre
    public function listar(Request $request)
    {
        $materia = Materia::findOrFail($request->id_materia);
        $curso = Curso::findOrFail($request->curso_id);
        $trimestre = $request->trimestre ?? 1;

        $estudiantes = Estudiante::where('curso_id', $curso->id)->get();

        return view('notas.ingresarnotas', compact('materia', 'curso', 'trimestre', 'estudiantes'));
    }

    // Guardar o actualizar notas
    public function guardar(Request $request)
    {
        $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'curso_id' => 'required|exists:cursos,id',
            'trimestre' => 'required|in:1,2,3',
            'notas' => 'required|array',
        ]);

        $trimestre = $request->trimestre ?? 1;
        $ciDocente = auth()->user()->personal_ci;

        // Buscar la asignación válida para ese docente, materia y curso
        $asignacion = \App\Models\pivot\AsignacionCursoMateria::where([
            ['materia_id', $request->materia_id],
            ['curso_id', $request->curso_id],
            ['docente_ci', $ciDocente],
        ])->first();

        if (!$asignacion) {
            return back()->with('error', 'No se encontró una asignación válida para registrar estas notas.');
        }

        // Registrar o actualizar notas
        foreach ($request->notas as $id_estudiante => $puntaje) {
            Nota::updateOrCreate(
                [
                    'estudiante_id' => $id_estudiante,
                    'asignatura_id' => $asignacion->id,
                    'trimestre' => $trimestre,
                ],
                [
                    'puntaje' => $puntaje
                ]
            );
        }

        return redirect()->route('notas.seleccionar')->with('success', 'Notas guardadas correctamente.');
    }

    // Ver notas por estudiante
    public function notaEstudiante(Estudiante $estudiante)
    {
        $notas = $estudiante->curso->asignaturas()->with([
            'materia',
            'notas' => function ($q) use ($estudiante) {
                $q->where('estudiante_id', $estudiante->id)->orderBy('trimestre');
            }
        ])->get();

        return view('notas.estudianteNotas', compact('estudiante', 'notas'));
    }

    // Ver notas por curso y estudiante
    public function verNotas(Request $request)
    {
        $cursos = Curso::all();
        $estudiantes = collect();
        $materias = collect();
        $notas = collect();
        $estudianteSeleccionado = null;

        if ($request->curso_id) {
            $estudiantes = Estudiante::where('curso_id', $request->curso_id)->get();
        }

        if ($request->id_estudiante) {
            $estudianteSeleccionado = Estudiante::find($request->id_estudiante);

            // Obtener asignaciones (materias asignadas al curso del estudiante)
            $materias = \App\Models\pivot\AsignacionCursoMateria::with('materia')
                ->where('curso_id', $estudianteSeleccionado->curso_id)
                ->get();

            // Traer las notas de ese estudiante agrupadas por asignatura_id
            $notas = \App\Models\Nota::where('estudiante_id', $estudianteSeleccionado->id)
                ->get()
                ->groupBy('asignatura_id');
        }

        return view('notas.vernotas', compact(
            'cursos',
            'estudiantes',
            'materias',
            'notas',
            'estudianteSeleccionado'
        ));
    }

    public function exportarPDF($id_estudiante)
    {
        $estudiante = Estudiante::findOrFail($id_estudiante);

        $materias = \App\Models\pivot\AsignacionCursoMateria::with('materia')
            ->where('curso_id', $estudiante->curso_id)
            ->get();

        $notas = \App\Models\Nota::where('estudiante_id', $estudiante->id)
            ->get()
            ->groupBy('asignatura_id');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reportes.pdf', [
            'estudiante' => $estudiante,
            'materias' => $materias,
            'notas' => $notas,
        ]);

        return $pdf->stream("Libreta_{$estudiante->nombres}_{$estudiante->apell_paterno}.pdf");
    }
}