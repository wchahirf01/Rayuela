<?php

namespace App\Http\Controllers\Profesor;

use App\Http\Controllers\Controller;
use App\Models\Anuncio;
use App\Models\Modulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnuncioController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'titulo'    => 'required|string|max:200',
            'contenido' => 'required|string',
            'modulo_id' => 'required|integer',
        ]);

        $profesor = Auth::user()->profesor;
        $modulo = Modulo::find($request->modulo_id);
        if (!$modulo) {
            return back()->with('error', 'Modulo no encontrado.');
        }
        if ($modulo->profesor_id !== $profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }

        $anuncio = new Anuncio();
        $anuncio->titulo = $request->titulo;
        $anuncio->contenido = $request->contenido;
        $anuncio->fechapublicacion = now();
        $anuncio->modulo_id = $modulo->id;
        $anuncio->profesor_id = $profesor->id;
        $anuncio->save();

        return redirect(route('profesor.modulo', $modulo->id))->with('ok', 'Anuncio publicado.');
    }

    public function editar($anuncio)
    {
        $anuncio = Anuncio::find($anuncio);
        if (!$anuncio) {
            return back()->with('error', 'Anuncio no encontrado.');
        }
        if ($anuncio->profesor_id !== Auth::user()->profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }
        return view('profesor.anuncio-editar', compact('anuncio'));
    }

    public function update(Request $request, $anuncio)
    {
        $anuncio = Anuncio::find($anuncio);
        if (!$anuncio) {
            return back()->with('error', 'Anuncio no encontrado.');
        }
        if ($anuncio->profesor_id !== Auth::user()->profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }

        $request->validate([
            'titulo'    => 'required|string|max:200',
            'contenido' => 'required|string',
        ]);

        $anuncio->titulo = $request->titulo;
        $anuncio->contenido = $request->contenido;
        $anuncio->save();

        return redirect(route('profesor.modulo', $anuncio->modulo_id))->with('ok', 'Anuncio actualizado.');
    }

    public function destroy($anuncio)
    {
        $anuncio = Anuncio::find($anuncio);
        if (!$anuncio) {
            return back()->with('error', 'Anuncio no encontrado.');
        }
        if ($anuncio->profesor_id !== Auth::user()->profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }
        $moduloId = $anuncio->modulo_id;
        $anuncio->delete();

        return redirect(route('profesor.modulo', $moduloId))->with('ok', 'Anuncio eliminado.');
    }
}
