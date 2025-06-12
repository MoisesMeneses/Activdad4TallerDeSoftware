<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AsistenciaDocente;
use App\Models\Personal;

class AsistenciaDocenteController extends Controller
{
    public function index($ci)
    {
        $personal = Personal::where('ci', $ci)->firstOrFail();
        $asistencias = AsistenciaDocente::where('id_personal', $ci)->orderByDesc('fecha')->get();

        return view('docentes.asistencias', compact('personal', 'asistencias'));
    }
}