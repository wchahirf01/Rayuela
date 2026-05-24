@extends('layouts.app')
@section('titulo', 'Mi perfil')
@section('contenido')
<h2>Mi perfil</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('perfil') }}">
                @csrf
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" class="form-input form-input-readonly" value="{{ $usuario->nombre }}" readonly>
                </div>
                <div class="form-group">
                    <label>Apellidos</label>
                    <input type="text" class="form-input form-input-readonly" value="{{ $usuario->apellidos }}" readonly>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-input form-input-readonly" value="{{ $usuario->email }}" readonly>
                </div>
                <div class="form-group">
                    <label>Telefono</label>
                    <input type="text" name="telefono" class="form-input" value="{{ $usuario->telefono }}">
                </div>
                <hr>
                <p class="text-muted">Deja en blanco para no cambiar la contrasena.</p>
                <div class="form-group">
                    <label>Nueva contrasena</label>
                    <input type="password" name="password" class="form-input">
                </div>
                <button type="submit" class="btn btn-success">Guardar cambios</button>
            </form>
        </div>
    </div>
</div>
@endsection
