<?php

namespace App\Http\Controllers\Alumno;

use App\Http\Controllers\Controller;
use App\Models\Entrega;
use App\Models\Modulo;
use Illuminate\Support\Facades\Auth;

class ModuloController extends Controller
{
    public function index()
    {
        $alumno = Auth::user()->alumno;

        $idsClases = [];
        foreach ($alumno->getClases() as $clase) {
            $idsClases[] = $clase->id;
        }

        $modulos = Modulo::whereIn('clase_id', $idsClases)->get();

        return view('alumno.modulos', compact('modulos'));
    }

    public function show($modulo)
    {
        $modulo = Modulo::find($modulo);
        if (!$modulo) {
            return back()->with('error', 'Modulo no encontrado.');
        }

        $alumno = Auth::user()->alumno;

        $perteneceAlAlumno = false;
        foreach ($alumno->getClases() as $clase) {
            if ($clase->id == $modulo->clase_id) {
                $perteneceAlAlumno = true;
                break;
            }
        }
        if (!$perteneceAlAlumno) {
            return back()->with('error', 'Sin permiso.');
        }

        $tareas = $modulo->tareas;

        $estadosTareas = [];
        foreach ($tareas as $tarea) {
            $entrega = Entrega::where('tarea_id', $tarea->id)->where('alumno_id', $alumno->id)->first();
            if (!$entrega) {
                $estadosTareas[$tarea->id] = 'Pendiente';
            } elseif ($entrega->nota === null) {
                $estadosTareas[$tarea->id] = 'Entregada';
            } else {
                $estadosTareas[$tarea->id] = 'Revisada';
            }
        }

        return view('alumno.modulo', compact('modulo', 'tareas', 'estadosTareas'));
    }
}
