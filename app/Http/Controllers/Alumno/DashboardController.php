<?php

namespace App\Http\Controllers\Alumno;

use App\Http\Controllers\Controller;
use App\Models\Anuncio;
use App\Models\Modulo;
use App\Models\Tarea;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $alumno = Auth::user()->alumno;

        $idsClases = [];
        foreach ($alumno->getClases() as $clase) {
            $idsClases[] = $clase->id;
        }

        $idsModulos = [];
        $modulos = Modulo::whereIn('clase_id', $idsClases)->get();
        foreach ($modulos as $modulo) {
            $idsModulos[] = $modulo->id;
        }

        $tareas = Tarea::whereIn('modulo_id', $idsModulos)
            ->orderBy('fechalimiteentrega')
            ->get();

        $anuncios = Anuncio::whereIn('modulo_id', $idsModulos)
            ->orderBy('fechapublicacion', 'desc')
            ->get();

        return view('alumno.dashboard', compact('tareas', 'anuncios'));
    }
}
