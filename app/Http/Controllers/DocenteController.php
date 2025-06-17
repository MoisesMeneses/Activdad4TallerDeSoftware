<?php

namespace App\Http\Controllers;

use App\Models\AsistenciaDocente;
use App\Models\Personal;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DocenteController extends Controller
{
    // Asignacion de permisos para el controlador
    public function __construct()
    {
        $this->middleware('can:ver personal')
            ->only(['index', 'show']);
        $this->middleware('can:crear personal')
            ->only(['create', 'store']);
        $this->middleware('can:editar personal')
            ->only(['edit', 'update']);
        $this->middleware('can:eliminar personal')
            ->only(['destroy']);
    }
    /**
     * Mostrar la lista de docentes (por ahora, todo el personal).
     */
    public function index()
    {
        // Mostrar todo el personal por ahora
        $docentes = Personal::orderBy('apell_paterno')
            ->orderBy('apell_materno')
            ->orderBy('nombres')
            ->get();

        return view('docentes.main', compact('docentes'));
    }

    /**
     * Mostrar el formulario para crear docente.
     */
    public function create()
    {
        $roles = \App\Models\Rol::all();
        return view('docentes.create', compact('roles'));
    }

    /**
     * Guardar un nuevo docente en la base de datos.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'ci' => 'required|unique:personal,ci',
            'nombres' => 'required|string|max:255',
            'apell_paterno' => 'required|string|max:255',
            'apell_materno' => 'required|string|max:255',
            'carga_horaria' => 'nullable|integer',
            'horarios_libres' => 'nullable|string',
            'rol_id' => 'required|exists:roles,id',
        ]);

        Personal::create($datos);
        return redirect()->route('docentes.index')->with('success', 'Docente creado correctamente.');
    }

    /**
     * Mostrar el formulario para editar un docente.
     */
    public function edit($ci)
    {
        $docente = Personal::where('ci', $ci)->firstOrFail();
        $roles = \App\Models\Rol::all();
        return view('docentes.edit', compact('docente', 'roles'));
    }
    /**
     * Actualizar la información de un docente.
     */
    public function update(Request $request, $ci)
    {
        $docente = Personal::where('ci', $ci)->firstOrFail();

        $datos = $request->validate([
            'nombres' => 'required|string|max:255',
            'apell_paterno' => 'required|string|max:255',
            'apell_materno' => 'required|string|max:255',
            'carga_horaria' => 'nullable|integer',
            'horarios_libres' => 'nullable|string',
            'rol_id' => 'required|exists:roles,id',
        ]);

        $docente->update($datos);
        return redirect()->route('docentes.index')->with('success', 'Docente actualizado correctamente.');
    }
    /**
     * Eliminar un docente.
     */
    public function destroy($docente)
    {
        $docente = Personal::where('ci', $docente)->firstOrFail();
        $docente->delete();
        return redirect()->route('docentes.index')->with('success', 'Docente eliminado correctamente.');
    }

    public function exportarDocentesPDF()
    {
       $docentes = Personal::all();

        $pdf = PDF::loadView('reportes.docentes', compact('docentes'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('personal_docente.pdf');
    }
}
