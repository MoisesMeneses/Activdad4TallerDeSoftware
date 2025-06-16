<?php

namespace App\Http\Controllers;

use App\Models\pivot\AsignacionCursoMateria;
use Illuminate\Http\Request;

class AsignaturaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function docente($asignacionCursoMateria)
    {
        $docentes = \App\Models\Personal::all();
        return view('curso.asignatura.docente', compact('docentes', 'asignacionCursoMateria'));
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
    public function show($asignacionCursoMateria)
    {
        $asignatura = AsignacionCursoMateria::find($asignacionCursoMateria)
            ->load(['materia','curso','docente']);
        return view('curso.asignatura.show', compact('asignatura'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AsignacionCursoMateria $asignacionCursoMateria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$asignacionCursoMateria)
    {
        $asignatura = AsignacionCursoMateria::find($asignacionCursoMateria);
        $asignatura->update([
            'docente_ci' => $request->input('docente_ci'),
        ]);
        return redirect()->route('curso.asignatura.show', $asignacionCursoMateria)
            ->with('success', 'Docente asignado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($asignacionCursoMateria)
    {
        $asignatura = AsignacionCursoMateria::find($asignacionCursoMateria);
        $curso = $asignatura->curso;
        $asignatura->delete();
        return redirect()->route('curso.show', $curso->id)
            ->with('success', 'Asignatura eliminada correctamente.');
    }
}
