<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumno;
use App\Models\Clase;
use App\Models\Profesor;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::orderBy('apellidos')->get();
        return view('admin.usuarios', compact('usuarios'));
    }

    public function crear()
    {
        $clases = Clase::orderBy('nombre')->get();
        return view('admin.usuario-crear', compact('clases'));
    }

    public function store(Request $request)
    {
        $rules = [
            'nombre'    => 'required|string',
            'apellidos' => 'required|string',
            'email'     => 'required|email|unique:usuarios,email',
            'password'  => 'required|min:6',
            'rol'       => 'required|string',
            'telefono'  => 'nullable|string|max:13',
        ];

        if ($request->rol === 'alumno') {
            $rules['numeroexpediente'] = 'required|string';
            $rules['curso']            = 'required|string';
        } elseif ($request->rol === 'profesor') {
            $rules['numeroempleado'] = 'required|string';
            $rules['departamento']   = 'required|string';
        }

        $request->validate($rules);

        $usuario = new Usuario();
        $usuario->nombre        = $request->nombre;
        $usuario->apellidos     = $request->apellidos;
        $usuario->email         = $request->email;
        $usuario->password      = Hash::make($request->password);
        $usuario->telefono      = $request->telefono;
        $usuario->fecharegistro = now();
        $usuario->rol           = $request->rol;
        $usuario->save();

        if ($request->rol === 'alumno') {
            $alumno = new Alumno();
            $alumno->usuario_id        = $usuario->id;
            $alumno->numeroexpediente  = $request->numeroexpediente;
            $alumno->curso             = $request->curso;
            $alumno->save();
        } elseif ($request->rol === 'profesor') {
            $prof = new Profesor();
            $prof->usuario_id     = $usuario->id;
            $prof->numeroempleado = $request->numeroempleado;
            $prof->departamento   = $request->departamento;
            $prof->save();
        }

        return redirect(route('admin.usuarios'))->with('ok', 'Usuario creado correctamente.');
    }

    public function editar($usuario)
    {
        $usuario = Usuario::find($usuario);
        if (!$usuario) {
            return back()->with('error', 'Usuario no encontrado.');
        }
        return view('admin.usuario-editar', compact('usuario'));
    }

    public function update(Request $request, $usuario)
    {
        $usuario = Usuario::find($usuario);
        if (!$usuario) {
            return back()->with('error', 'Usuario no encontrado.');
        }

        $request->validate([
            'nombre'    => 'required|string',
            'apellidos' => 'required|string',
            'email'     => 'required|email|unique:usuarios,email,' . $usuario->id,
            'telefono'  => 'nullable|string|max:13',
        ]);

        $usuario->nombre    = $request->nombre;
        $usuario->apellidos = $request->apellidos;
        $usuario->email     = $request->email;
        $usuario->telefono  = $request->telefono;

        if ($request->password != null && $request->password != '') {
            $request->validate(['password' => 'min:6']);
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();

        if ($usuario->rol === 'alumno' && $usuario->alumno) {
            $usuario->alumno->curso = $request->curso;
            $usuario->alumno->save();
        }

        if ($usuario->rol === 'profesor' && $usuario->profesor) {
            $usuario->profesor->departamento = $request->departamento;
            $usuario->profesor->save();
        }

        return redirect(route('admin.usuarios'))->with('ok', 'Usuario actualizado.');
    }

    public function destroy($usuario)
    {
        $usuario = Usuario::find($usuario);
        if (!$usuario) {
            return back()->with('error', 'Usuario no encontrado.');
        }

        if ($usuario->rol === 'profesor' && $usuario->profesor) {
            if ($usuario->profesor->modulos()->count() > 0) {
                return back()->with('error', 'No se puede eliminar un profesor con modulos asignados. Reasigna o elimina sus modulos primero.');
            }
        }

        if ($usuario->alumno) {
            foreach ($usuario->alumno->entregas as $entrega) {
                $ruta = storage_path('app/public/' . $entrega->archivo);
                if (file_exists($ruta)) unlink($ruta);
            }
        }

        $usuario->delete();
        return redirect(route('admin.usuarios'))->with('ok', 'Usuario eliminado.');
    }
}
