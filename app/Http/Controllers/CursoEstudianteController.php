<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEstudianteRequest;
use App\Http\Requests\UpdateEstudianteRequest;
use App\Models\Curso;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class CursoEstudianteController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:ver estudiante')
            ->only(['index', 'show']);
        $this->middleware('can:crear estudiante')
            ->only(['create', 'store']);
        $this->middleware('can:editar estudiante')
            ->only(['edit', 'update']);
        $this->middleware('can:eliminar estudiante')
            ->only(['destroy']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Curso $curso)
    {
        $estudiantes = $curso->estudiantes()
            ->orderBy('apell_paterno')
            ->orderBy('apell_materno')
            ->orderBy('nombres')
            ->get();
        $cursos = Curso::all();
        return view('estudiantes.main', compact('curso', 'estudiantes', 'cursos'));	
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Curso $curso)
    {
        return view('estudiantes.create', compact('curso'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEstudianteRequest $request, Curso $curso)
    {
        $datos = $request->validated();
        //return $datos;
        $estudiante = $curso->estudiantes()->create($datos);
        return redirect()->route('curso.estudiantes.index', $curso)
            ->with('success', 'Estudiante creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Curso $curso, Estudiante $estudiante)
    {
        return view('estudiantes.show', compact('curso', 'estudiante'));    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Curso $curso, Estudiante $estudiante)
    {
        return view('estudiantes.edit', compact('curso', 'estudiante'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEstudianteRequest $request, Curso $curso, Estudiante $estudiante)
    {
        $estudiante->update($request->validated());
        return redirect()->route('curso.estudiantes.index', $curso)
            ->with('success', 'Estudiante actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Curso $curso, Estudiante $estudiante)
    {
        $estudiante->delete();
        return redirect()->route('curso.estudiantes.index', $curso)
            ->with('success', 'Estudiante eliminado correctamente.');
    }

    public function generarReportePDF()
    {
        $estudiantes = Estudiante::with('curso')->get();
        $fecha = now()->format('d/m/Y');

        $pdf = Pdf::loadView('reportes.estudiantes', compact('estudiantes', 'fecha'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('reporte_estudiantes.pdf');
    }
}
