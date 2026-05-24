<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function formulario()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            $rol = Auth::user()->rol;
            if ($rol === 'alumno') {
                return redirect(route('alumno.dashboard'));
            } elseif ($rol === 'profesor') {
                return redirect(route('profesor.dashboard'));
            } elseif ($rol === 'administrador') {
                return redirect(route('admin.usuarios'));
            }
        }

        return back()->with('error', 'Credenciales incorrectas.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect(route('login'));
    }
}
