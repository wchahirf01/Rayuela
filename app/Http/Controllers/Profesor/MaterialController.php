<?php

namespace App\Http\Controllers\Profesor;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Modulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'titulo'    => 'required|string',
            'archivo'   => 'required|file|max:10240',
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

        $ruta = $request->file('archivo')->store('uploads', 'public');

        $material = new Material();
        $material->titulo = $request->titulo;
        $material->descripcion = $request->descripcion;
        $material->archivo = $ruta;
        $material->fechasubida = now();
        $material->modulo_id = $modulo->id;
        $material->profesor_id = $profesor->id;
        $material->save();

        return redirect(route('profesor.modulo', $modulo->id))->with('ok', 'Material subido.');
    }

    public function destroy($material)
    {
        $material = Material::find($material);
        if (!$material) {
            return back()->with('error', 'Material no encontrado.');
        }
        $profesor = Auth::user()->profesor;
        if ($material->profesor_id !== $profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }

        $ruta = storage_path('app/public/' . $material->archivo);
        if (file_exists($ruta)) {
            unlink($ruta);
        }
        $moduloId = $material->modulo_id;
        $material->delete();

        return redirect(route('profesor.modulo', $moduloId))->with('ok', 'Material eliminado.');
    }

    public function editar($material)
    {
        $material = Material::find($material);
        if (!$material) {
            return back()->with('error', 'Material no encontrado.');
        }
        $profesor = Auth::user()->profesor;
        if ($material->profesor_id !== $profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }
        return view('profesor.material-editar', compact('material'));
    }

    public function update(Request $request, $material)
    {
        $material = Material::find($material);
        if (!$material) {
            return back()->with('error', 'Material no encontrado.');
        }
        $profesor = Auth::user()->profesor;
        if ($material->profesor_id !== $profesor->id) {
            return back()->with('error', 'Sin permiso.');
        }

        $request->validate([
            'titulo'      => 'required|string',
            'descripcion' => 'nullable|string',
            'archivo'     => 'nullable|file|max:10240',
        ]);

        $material->titulo      = $request->titulo;
        $material->descripcion = $request->descripcion;

        if ($request->hasFile('archivo')) {
            $rutaAnterior = storage_path('app/public/' . $material->archivo);
            if (file_exists($rutaAnterior)) {
                unlink($rutaAnterior);
            }
            $material->archivo    = $request->file('archivo')->store('uploads', 'public');
            $material->fechasubida = now();
        }

        $material->save();

        return redirect(route('profesor.modulo', $material->modulo_id))->with('ok', 'Material actualizado.');
    }

    public function descargar($material)
    {
        $material = Material::find($material);
        if (!$material) {
            return back()->with('error', 'Material no encontrado.');
        }
        $ruta = storage_path('app/public/' . $material->archivo);
        if (!file_exists($ruta)) {
            return back()->with('error', 'Archivo no encontrado en el servidor.');
        }
        $extension = pathinfo($material->archivo, PATHINFO_EXTENSION);
        $nombreDescarga = $material->titulo . ($extension ? '.' . $extension : '');
        return response()->download($ruta, $nombreDescarga);
    }
}
