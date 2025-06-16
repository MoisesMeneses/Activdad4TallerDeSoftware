<?php

namespace App\Http\Controllers;

use App\Models\Ambiente;
use App\Models\Inventario;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AmbienteInventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function cursos(){
        $ambientes = Ambiente::all();
        return view('inventario.main', compact('ambientes'));
    }
    

    public function index(Ambiente $ambiente)
    {
        $items = $ambiente->inventarios()->get();
        return view('inventario.index', compact('ambiente', 'items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Ambiente $ambiente)
    {
        return view('inventario.create', compact('ambiente'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Ambiente $ambiente)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'cantidad' => 'required|integer|min:1',
        ]);

        $ambiente->inventarios()->create($request->all());

        return redirect()->route('ambiente.inventario.index', $ambiente)
                         ->with('success', 'Inventario creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ambiente $ambiente, Inventario $inventario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ambiente $ambiente, Inventario $inventario)
    {
        return view('inventario.edit', compact('ambiente', 'inventario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ambiente $ambiente, Inventario $inventario)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'cantidad' => 'required|integer|min:1',
        ]);

        $inventario->update($request->all());

        return redirect()->route('ambiente.inventario.index', $ambiente)
                         ->with('success', 'Inventario actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ambiente $ambiente, Inventario $inventario)
    {
        $inventario->delete();

        return redirect()->route('ambiente.inventario.index', $ambiente)
                         ->with('success', 'Inventario eliminado correctamente.');
    }

    public function exportarPDF($ambiente_id)
    {
        $ambiente = Ambiente::findOrFail($ambiente_id);
        $items = Inventario::where('ambiente_id', $ambiente->id)->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reportes.reporteinventario', compact('items', 'ambiente'));

        return $pdf->stream('Reporte_Inventario_' . $ambiente->codigo . '.pdf');
    }
}
