<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Centro;
use Illuminate\Http\Request;

class CentroAdminController extends Controller
{
    public function editar()
    {
        $centro = Centro::first();
        return view('admin.centro', ['centro' => $centro]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string',
            'direccion' => 'required|string',
            'telefono'  => 'required|string|min:9|max:13',
            'email'     => 'required|email',
        ]);

        $centro = Centro::first();
        if (!$centro) {
            $centro = new Centro();
        }
        $centro->nombre = $request->nombre;
        $centro->direccion = $request->direccion;
        $centro->telefono = $request->telefono;
        $centro->email = $request->email;
        $centro->save();

        return redirect(route('admin.centro.editar'))->with('ok', 'Datos del centro actualizados.');
    }
}
