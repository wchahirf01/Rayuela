<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clase;
use App\Models\Modulo;
use App\Models\Profesor;
use Illuminate\Http\Request;

class ModuloController extends Controller
{
    public function index()
    {
        $modulos    = Modulo::orderBy('nombre')->get();
        $clases     = Clase::orderBy('nombre')->get();
        $profesores = Profesor::all();

        return view('admin.modulos', compact('modulos', 'clases', 'profesores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'         => 'required|string',
            'codigo'         => 'required|string|unique:modulos,codigo',
            'horassemanales' => 'required|integer|min:1',
            'descripcion'    => 'nullable|string',
            'clase_id'       => 'required|integer',
            'profesor_id'    => 'required|integer',
        ]);

        $modulo = new Modulo();
        $modulo->nombre = $request->nombre;
        $modulo->codigo = $request->codigo;
        $modulo->horassemanales = $request->horassemanales;
        $modulo->descripcion = $request->descripcion;
        $modulo->clase_id = $request->clase_id;
        $modulo->profesor_id = $request->profesor_id;
        $modulo->save();

        return redirect(route('admin.modulos'))->with('ok', 'Modulo creado.');
    }

    public function editar($modulo)
    {
        $modulo     = Modulo::find($modulo);
        if (!$modulo) {
            return back()->with('error', 'Modulo no encontrado.');
        }
        $clases     = Clase::orderBy('nombre')->get();
        $profesores = Profesor::all();
        return view('admin.modulo-editar', compact('modulo', 'clases', 'profesores'));
    }

    public function update(Request $request, $modulo)
    {
        $modulo = Modulo::find($modulo);
        if (!$modulo) {
            return back()->with('error', 'Modulo no encontrado.');
        }

        $request->validate([
            'nombre'         => 'required|string',
            'codigo'         => 'required|string|unique:modulos,codigo,' . $modulo->id,
            'horassemanales' => 'required|integer|min:1',
            'descripcion'    => 'nullable|string',
            'clase_id'       => 'required|integer',
            'profesor_id'    => 'required|integer',
        ]);

        $modulo->nombre = $request->nombre;
        $modulo->codigo = $request->codigo;
        $modulo->horassemanales = $request->horassemanales;
        $modulo->descripcion = $request->descripcion;
        $modulo->clase_id = $request->clase_id;
        $modulo->profesor_id = $request->profesor_id;
        $modulo->save();

        return redirect(route('admin.modulos'))->with('ok', 'Modulo actualizado.');
    }

    public function destroy($modulo)
    {
        $modulo = Modulo::find($modulo);
        if (!$modulo) {
            return back()->with('error', 'Modulo no encontrado.');
        }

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

        $modulo->delete();
        return redirect(route('admin.modulos'))->with('ok', 'Modulo eliminado.');
    }
}
