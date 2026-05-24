<?php

namespace App\Http\Controllers\Alumno;

use App\Http\Controllers\Controller;
use App\Models\Entrega;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TareaController extends Controller
{
    public function show($tarea)
    {
        $tarea = Tarea::find($tarea);
        if (!$tarea) {
            return back()->with('error', 'Tarea no encontrada.');
        }

        $alumno = Auth::user()->alumno;

        $perteneceAlAlumno = false;
        foreach ($alumno->getClases() as $clase) {
            if ($clase->id == $tarea->modulo->clase_id) {
                $perteneceAlAlumno = true;
                break;
            }
        }
        if (!$perteneceAlAlumno) {
            return back()->with('error', 'Sin permiso.');
        }

        $entrega = Entrega::where('tarea_id', $tarea->id)->where('alumno_id', $alumno->id)->first();

        if (!$entrega) {
            $estado = 'Pendiente';
        } elseif ($entrega->nota === null) {
            $estado = 'Entregada';
        } else {
            $estado = 'Revisada';
        }

        return view('alumno.tarea', compact('tarea', 'entrega', 'estado'));
    }

    public function entregar(Request $request, $tarea)
    {
        $tarea = Tarea::find($tarea);
        if (!$tarea) {
            return back()->with('error', 'Tarea no encontrada.');
        }

        $alumno = Auth::user()->alumno;

        $perteneceAlAlumno = false;
        foreach ($alumno->getClases() as $clase) {
            if ($clase->id == $tarea->modulo->clase_id) {
                $perteneceAlAlumno = true;
                break;
            }
        }
        if (!$perteneceAlAlumno) {
            return back()->with('error', 'Sin permiso.');
        }

        $existente = Entrega::where('tarea_id', $tarea->id)->where('alumno_id', $alumno->id)->first();

        if ($existente && $existente->nota !== null) {
            return back()->with('error', 'Esta tarea ya ha sido calificada.');
        }

        $request->validate([
            'archivo' => 'required|file|max:10240',
        ]);

        $ruta = $request->file('archivo')->store('uploads', 'public');

        if ($existente) {
            $rutaAnterior = storage_path('app/public/' . $existente->archivo);
            if (file_exists($rutaAnterior)) {
                unlink($rutaAnterior);
            }
            $existente->archivo      = $ruta;
            $existente->fechaentrega = now();
            $existente->save();
        } else {
            $entrega              = new Entrega();
            $entrega->archivo     = $ruta;
            $entrega->fechaentrega = now();
            $entrega->nota        = null;
            $entrega->tarea_id    = $tarea->id;
            $entrega->alumno_id   = $alumno->id;
            $entrega->save();
        }

        return back()->with('ok', 'Tarea entregada correctamente.');
    }
}
