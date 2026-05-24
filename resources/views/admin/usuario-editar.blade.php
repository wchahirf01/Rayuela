@extends('layouts.app')
@section('titulo', 'Editar usuario')
@section('contenido')
<a href="{{ route('admin.usuarios') }}" class="back-link"><i class="bi bi-arrow-left"></i> Volver</a>
<h2>Editar usuario</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.usuarios.update', $usuario->id) }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-input" value="{{ old('nombre', $usuario->nombre) }}" required>
                </div>
                <div class="form-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" class="form-input" value="{{ old('apellidos', $usuario->apellidos) }}" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email', $usuario->email) }}" required>
                </div>
                <div class="form-group">
                    <label>Telefono</label>
                    <input type="text" name="telefono" class="form-input" value="{{ old('telefono', $usuario->telefono) }}">
                </div>
                <div class="form-group">
                    <label>Nueva contrasena (dejar en blanco para no cambiar)</label>
                    <input type="password" name="password" class="form-input">
                </div>

                @if($usuario->rol === 'alumno' && $usuario->alumno)
                    <div class="form-group">
                        <label>Curso</label>
                        <input type="text" name="curso" class="form-input" value="{{ $usuario->alumno->curso }}" required>
                    </div>
                @endif

                @if($usuario->rol === 'profesor' && $usuario->profesor)
                    <div class="form-group">
                        <label>Departamento</label>
                        <input type="text" name="departamento" class="form-input" value="{{ $usuario->profesor->departamento }}" required>
                    </div>
                @endif

                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
