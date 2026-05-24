<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumno;
use App\Models\Clase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClaseController extends Controller
{
    public function index()
    {
        $clases = Clase::orderBy('nombre')->get();
        return view('admin.clases', compact('clases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'        => 'required|string',
            'curso'         => 'required|string',
            'curso_escolar' => 'required|string',
        ]);

        $clase               = new Clase();
        $clase->nombre       = $request->nombre;
        $clase->curso        = $request->curso;
        $clase->curso_escolar = $request->curso_escolar;
        $clase->save();

        return redirect(route('admin.clases'))->with('ok', 'Clase creada.');
    }

    public function show($clase)
    {
        $clase = Clase::find($clase);
        if (!$clase) {
            return back()->with('error', 'Clase no encontrada.');
        }

        $alumnos = $clase->getAlumnos();

        $idsMatriculados = [];
        foreach ($alumnos as $alumno) {
            $idsMatriculados[] = $alumno->id;
        }

        $todosAlumnos = Alumno::all();
        $alumnosNoMatriculados = [];
        foreach ($todosAlumnos as $alumno) {
            if (!in_array($alumno->id, $idsMatriculados)) {
                $alumnosNoMatriculados[] = $alumno;
            }
        }

        return view('admin.clase-detalle', compact('clase', 'alumnos', 'alumnosNoMatriculados'));
    }

    public function editar($clase)
    {
        $clase = Clase::find($clase);
        if (!$clase) {
            return back()->with('error', 'Clase no encontrada.');
        }
        return view('admin.clase-editar', compact('clase'));
    }

    public function update(Request $request, $clase)
    {
        $clase = Clase::find($clase);
        if (!$clase) {
            return back()->with('error', 'Clase no encontrada.');
        }

        $request->validate([
            'nombre'        => 'required|string',
            'curso'         => 'required|string',
            'curso_escolar' => 'required|string',
        ]);

        $clase->nombre        = $request->nombre;
        $clase->curso         = $request->curso;
        $clase->curso_escolar = $request->curso_escolar;
        $clase->save();

        return redirect(route('admin.clases'))->with('ok', 'Clase actualizada.');
    }

    public function destroy($clase)
    {
        $clase = Clase::find($clase);
        if (!$clase) {
            return back()->with('error', 'Clase no encontrada.');
        }

        foreach ($clase->modulos as $modulo) {
            foreach ($modulo->materiales as $material) {
                $ruta = storage_path('app/public/' . $material->archivo);
                if (file_exists($ruta)) unlink($ruta);
            }
            foreach ($modulo->tareas as $tarea) {
                foreach ($tarea->entregas as $entrega) {
                    $ruta = storage_path('app/public/' . $entrega->archivo);
                    if (file_exists($ruta)) unlink($ruta);
                }
            }
        }

        $clase->delete();
        return redirect(route('admin.clases'))->with('ok', 'Clase eliminada.');
    }

    public function matricular(Request $request, $clase)
    {
        $clase = Clase::find($clase);
        if (!$clase) {
            return back()->with('error', 'Clase no encontrada.');
        }

        $request->validate(['alumno_id' => 'required|integer']);

        $alumno = Alumno::find($request->alumno_id);
        if (!$alumno) {
            return back()->with('error', 'Alumno no encontrado.');
        }

        $yaMatriculado = false;
        foreach ($alumno->getClases() as $c) {
            if ($c->id == $clase->id) {
                $yaMatriculado = true;
                break;
            }
        }

        if (!$yaMatriculado) {
            DB::table('matriculas')->insert([
                'alumno_id'  => $alumno->id,
                'clase_id'   => $clase->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect(route('admin.clases.show', $clase->id))->with('ok', 'Alumno matriculado.');
    }

    public function desmatricular($clase, $alumno)
    {
        $clase = Clase::find($clase);
        $alumno = Alumno::find($alumno);
        if (!$clase || !$alumno) {
            return back()->with('error', 'No encontrado.');
        }
        DB::table('matriculas')->where('alumno_id', $alumno->id)->where('clase_id', $clase->id)->delete();
        return redirect(route('admin.clases.show', $clase->id))->with('ok', 'Alumno desmatriculado.');
    }
}
