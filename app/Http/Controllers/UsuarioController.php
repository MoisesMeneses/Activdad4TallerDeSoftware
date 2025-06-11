<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Personal;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('personal')->get();
        return view('usuarios.main', compact('usuarios'));
    }

    public function create()
    {
        $docentes = Personal::all();
        return view('usuarios.create', compact('docentes'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required|string|min:6|confirmed',
            'personal_ci' => 'required|exists:personal,ci',
        ]);

        $datos['password'] = bcrypt($datos['password']);
        User::create($datos);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $usuario)
    {
        $docentes = Personal::all();
        return view('usuarios.edit', compact('usuario', 'docentes'));
    }

    public function update(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'email' => 'required|email|unique:usuarios,email,' . $usuario->id,
            'password' => 'nullable|string|min:6|confirmed',
            'personal_ci' => 'required|exists:personal,ci',
        ]);

        if ($request->filled('password')) {
            $datos['password'] = bcrypt($request->password);
        } else {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}