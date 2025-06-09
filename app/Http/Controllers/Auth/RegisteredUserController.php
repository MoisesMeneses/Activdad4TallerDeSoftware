<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Personal;
use App\Models\Rol;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // Retornar la vista register con lista de personal
        $personas = Personal::all();
        $roles = Role::all();
        return view('auth.register', [
            'personas' => $personas,
            'roles' => $roles,
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'personal_ci' => ['required', 'string', 'exists:personal,ci'],
            'rol_id' => ['required', 'exists:roles,id'],	
        ]);

        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'personal_ci' => $request->personal_ci,
        ]);
        // Asignar el rol al usuario
        $user->assignRole(Role::findById($request->rol_id));

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
