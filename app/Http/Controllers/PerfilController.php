<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function editar()
    {
        return view('compartido.perfil', ['usuario' => Auth::user()]);
    }

    public function actualizar(Request $request)
    {
        $usuario = Auth::user();

        $request->validate([
            'telefono' => 'nullable|string|max:13',
        ]);

        $usuario->telefono = $request->telefono;

        if ($request->password != null && $request->password != '') {
            $request->validate(['password' => 'min:6']);
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();

        return back()->with('ok', 'Perfil actualizado correctamente.');
    }
}
