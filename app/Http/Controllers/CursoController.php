<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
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
            ->orderBy('nombre_materia')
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
