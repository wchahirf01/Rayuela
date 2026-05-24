<?php

namespace App\Http\Controllers\Profesor;

use App\Http\Controllers\Controller;
use App\Models\Modulo;
use Illuminate\Support\Facades\Auth;

class ModuloController extends Controller
{
    public function show($modulo)
    {
        $modulo = Modulo::find($modulo);
        if (!$modulo) {
            return back()->with('error', 'Modulo no encontrado.');
        }

        $profesor = Auth::user()->profesor;
        if ($modulo->profesor_id !== $profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }

        return view('profesor.modulo', compact('modulo'));
    }
}
