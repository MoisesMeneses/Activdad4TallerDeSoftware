<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Horario;
use Illuminate\Http\Request;

class CursoHorarioController extends Controller
{
    // Asignacion de permisos para el controlador
    public function __construct()
    {
        $this->middleware('can:ver horario')
            ->only(['cursos', 'index']);
        $this->middleware('can:crear horario')
            ->only(['create', 'store']);
        $this->middleware('can:editar horario')
            ->only(['edit', 'update']);
        $this->middleware('can:eliminar horario')
            ->only(['destroy']);
    }
    /**
     * Display a listing of the resource.
     */
    // Vista para mostrar primero solamente los cursos
    public function cursos()
    {
        $cursos = Curso::all();
        return view('horarios.main', compact('cursos'));
    }
    
    public function index(Curso $curso)
    {
        // Obtener las materias con los horarios del curso
        $asignaturas = $curso->asignaturas()
            ->with(['horarios'])
            ->get();
            // Formatear el horario para que muestre el dia de la semana como texto
        // Retornar la vista con los horarios
        return view('horarios.index', compact('curso', 'asignaturas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Curso $curso)
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Curso $curso)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Curso $curso, Horario $horario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Curso $curso, Horario $horario)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Curso $curso, Horario $horario)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Curso $curso, Horario $horario)
    {
        //
    }
}
