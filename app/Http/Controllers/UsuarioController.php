<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\User;
use App\Models\Personal;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // Asignacion de permisos para el controlador
    public function __construct()
    {
        $this->middleware('can:ver usuario')
            ->only(['index', 'show']);
        $this->middleware('can:crear usuario')
            ->only(['create', 'store']);
        $this->middleware('can:editar usuario')
            ->only(['edit', 'update']);
        $this->middleware('can:eliminar usuario')
            ->only(['destroy']);
    }
    public function index()
    {
        $usuarios = User::with('personal')->get();
        return view('usuarios.main', compact('usuarios'));
    }

    public function create()
    {
        $docentes = Personal::all();
        $roles = Rol::all();
        return view('usuarios.create', compact('docentes', 'roles'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required|string|min:6|confirmed',
            'personal_ci' => 'required|exists:personal,ci',
            'rol' => 'required|exists:roles,id',
        ]);

        $datos['password'] = bcrypt($datos['password']);
        $usuario = User::create($datos);
        $usuario->syncRoles(Rol::find($datos['rol']));

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $usuario)
    {
        $personal = Personal::all();
        $roles = Rol::all();
        return view('usuarios.edit', compact('usuario', 'personal','roles'));
    }

    public function update(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'email' => 'required|email|unique:usuarios,email,' . $usuario->id,
            'password' => 'nullable|string|min:6|confirmed',
            'personal_ci' => 'required|exists:personal,ci',
        ]);

        $rol = $request->validate([
            'rol' => 'exists:roles,id',
        ]);

        if ($request->filled('password')) {
            $datos['password'] = bcrypt($request->password);
        } else {
            unset($datos['password']);
        }

        $usuario->update($datos);
        $usuario->syncRoles(Rol::find($rol['rol']));

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}