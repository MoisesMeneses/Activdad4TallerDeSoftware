<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AsistenciaDocente;
use App\Models\Personal;
use Barryvdh\DomPDF\Facade\Pdf;

class AsistenciaDocenteController extends Controller
{
    public function index($ci)
    {
        $personal = Personal::where('ci', $ci)->firstOrFail();
        $asistencias = AsistenciaDocente::where('id_personal', $ci)->orderByDesc('fecha')->get();

        return view('docentes.asistencias', compact('personal', 'asistencias'));
    }

    public function registrarEntrada($id)
    {
        $hoy = now()->toDateString();

        $yaExiste = AsistenciaDocente::where('id_personal', $id)
            ->whereDate('fecha', $hoy)
            ->first();

        if ($yaExiste) {
            return back()->with('warning', 'Ya se registró la entrada hoy.');
        }

        AsistenciaDocente::create([
            'id_personal' => $id,
            'fecha' => $hoy,
            'hora_ingreso' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Entrada registrada correctamente.');
    }

    public function registrarSalida($id)
    {
        $hoy = now()->toDateString();

        $asistencia = AsistenciaDocente::where('id_personal', $id)
            ->whereDate('fecha', $hoy)
            ->first();

        if (!$asistencia) {
            return back()->with('error', 'No se puede registrar salida sin haber registrado entrada.');
        }

        if ($asistencia->hora_salida) {
            return back()->with('warning', 'Ya se registró la salida hoy.');
        }

        $asistencia->hora_salida = now()->format('H:i:s');
        $asistencia->save();

        return back()->with('success', 'Salida registrada correctamente.');
    }

    public function exportarPDF(Request $request)
    {
        $request->validate([
            'desde' => 'required|date',
            'hasta' => 'required|date|after_or_equal:desde',
        ]);

        $asistencias = AsistenciaDocente::whereBetween('fecha', [$request->desde, $request->hasta])
            ->whereHas('personal.rol', function ($q) {
                $q->where('name', 'docente');
            })
            ->with(['personal.rol'])
            ->orderBy('fecha')
            ->get();

        $pdf = PDF::loadView('reportes.asistencias_docentes', [
            'asistencias' => $asistencias,
            'desde' => $request->desde,
            'hasta' => $request->hasta
        ])->setPaper('A4', 'landscape');

        return $pdf->download('asistencias_docentes.pdf');
    }
}