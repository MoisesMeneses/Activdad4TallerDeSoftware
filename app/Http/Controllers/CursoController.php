<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function createAsignatura(Curso $curso)
    {
        // Mostrar formulario para asignar asignatura a un curso
        $materias = \App\Models\Materia::all();
        return view('curso.asignatura.create', compact('curso', 'materias'));
    }

    public function storeAsignatura(Request $request, Curso $curso)
    {
        // Validar y almacenar la asignatura en el curso
        $data = $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'docente_ci' => 'nullable|exists:personal,ci',
        ]);

        // Asignar la materia al curso
        $asignacion = $curso->asignaturas()->create([
            'materia_id' => $data['materia_id'],
            // Docente puede ser nulo si no se asigna
            'docente_ci' => $data['docente_ci'] ?? null,
        ]);

        return redirect()->route('curso.show', $curso)->with('success', 'Asignatura agregada correctamente.');
    }

    public function index()
    {
        // Contar total de asignaturas y asignaturas sin docente
        $cursos = Curso::withCount([
            'asignaturas as asignaturas',
            'asignaturas as asignaturas_sin_docente' => function ($query) {
                $query->whereNull('docente_ci');
            }
        ])->get();

        return view('curso.index', compact('cursos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Curso $curso)
    {
        // Mostrar el curso con sus asignaturas y docentes
        $asignaturas = $curso->asignaturas()
            ->with('docente')
            //->orderBy('nombre_materia')
            ->get();
        return view('curso.show', compact('curso', 'asignaturas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Curso $curso)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Curso $curso)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Curso $curso)
    {
        //
    }
}
