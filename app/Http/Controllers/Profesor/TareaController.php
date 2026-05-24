<?php

namespace App\Http\Controllers\Profesor;

use App\Http\Controllers\Controller;
use App\Models\Entrega;
use App\Models\Modulo;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TareaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'titulo'             => 'required|string|max:200',
            'descripcion'        => 'required|string',
            'fechalimiteentrega' => 'required|date',
            'modulo_id'          => 'required|integer',
        ]);

        $profesor = Auth::user()->profesor;
        $modulo = Modulo::find($request->modulo_id);
        if (!$modulo) {
            return back()->with('error', 'Modulo no encontrado.');
        }
        if ($modulo->profesor_id != $profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }

        $tarea                     = new Tarea();
        $tarea->titulo             = $request->titulo;
        $tarea->descripcion        = $request->descripcion;
        $tarea->fechaasignacion    = now();
        $tarea->fechalimiteentrega = $request->fechalimiteentrega;
        $tarea->modulo_id          = $modulo->id;
        $tarea->profesor_id        = $profesor->id;
        $tarea->save();

        return redirect(route('profesor.modulo', $modulo->id))->with('ok', 'Tarea creada.');
    }

    public function editar($tarea)
    {
        $tarea = Tarea::find($tarea);
        if (!$tarea) {
            return back()->with('error', 'Tarea no encontrada.');
        }
        if ($tarea->profesor_id != Auth::user()->profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }
        return view('profesor.tarea-editar', compact('tarea'));
    }

    public function update(Request $request, $tarea)
    {
        $tarea = Tarea::find($tarea);
        if (!$tarea) {
            return back()->with('error', 'Tarea no encontrada.');
        }
        if ($tarea->profesor_id != Auth::user()->profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }

        $request->validate([
            'titulo'             => 'required|string|max:200',
            'descripcion'        => 'required|string',
            'fechalimiteentrega' => 'required|date',
        ]);

        $tarea->titulo             = $request->titulo;
        $tarea->descripcion        = $request->descripcion;
        $tarea->fechalimiteentrega = $request->fechalimiteentrega;
        $tarea->save();

        return redirect(route('profesor.modulo', $tarea->modulo_id))->with('ok', 'Tarea actualizada.');
    }

    public function destroy($tarea)
    {
        $tarea = Tarea::find($tarea);
        if (!$tarea) {
            return back()->with('error', 'Tarea no encontrada.');
        }
        if ($tarea->profesor_id != Auth::user()->profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }
        foreach ($tarea->entregas as $entrega) {
            $ruta = storage_path('app/public/' . $entrega->archivo);
            if (file_exists($ruta)) {
                unlink($ruta);
            }
        }

        $idModulo = $tarea->modulo_id;
        $tarea->delete();

        return redirect(route('profesor.modulo', $idModulo))->with('ok', 'Tarea eliminada.');
    }

    public function entregas($tarea)
    {
        $tarea = Tarea::find($tarea);
        if (!$tarea) {
            return back()->with('error', 'Tarea no encontrada.');
        }
        if ($tarea->profesor_id != Auth::user()->profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }

        $modulo   = $tarea->modulo;
        $clase    = $modulo->clase;
        $alumnos  = $clase->getAlumnos();
        $entregas = [];

        foreach ($alumnos as $alumno) {
            $entrega = Entrega::where('tarea_id', $tarea->id)->where('alumno_id', $alumno->id)->first();

            if (!$entrega) {
                $estado = 'Pendiente';
            } elseif ($entrega->nota === null) {
                $estado = 'Entregada';
            } else {
                $estado = 'Revisada';
            }

            $entregas[] = ['alumno' => $alumno, 'entrega' => $entrega, 'estado' => $estado];
        }

        return view('profesor.tarea-entregas', compact('tarea', 'entregas'));
    }

    public function descargarEntrega($entrega)
    {
        $entrega = Entrega::find($entrega);
        if (!$entrega) {
            return back()->with('error', 'Entrega no encontrada.');
        }
        $profesor = Auth::user()->profesor;
        if ($entrega->tarea->profesor_id != $profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }
        $ruta = storage_path('app/public/' . $entrega->archivo);
        if (!file_exists($ruta)) {
            return back()->with('error', 'Archivo no encontrado en el servidor.');
        }
        $alumno = $entrega->alumno->usuario;
        $extension = pathinfo($entrega->archivo, PATHINFO_EXTENSION);
        $nombre = $alumno->apellidos . '_' . $alumno->nombre . ($extension ? '.' . $extension : '');
        return response()->download($ruta, $nombre);
    }

    public function ponerNota(Request $request, $entrega)
    {
        $entrega = Entrega::find($entrega);
        if (!$entrega) {
            return back()->with('error', 'Entrega no encontrada.');
        }

        $profesor = Auth::user()->profesor;
        if ($entrega->tarea->profesor_id != $profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }

        $request->validate(['nota' => 'required|numeric|min:0|max:10']);

        $entrega->nota = $request->nota;
        $entrega->save();

        return back()->with('ok', 'Nota guardada.');
    }
}
