@extends('layouts.app')
@section('titulo', 'Editar datos del centro')
@section('contenido')
<h2>Datos del centro</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.centro.update') }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-input" value="{{ old('nombre', $centro ? $centro->nombre : '') }}" required>
                </div>
                <div class="form-group">
                    <label>Direccion</label>
                    <input type="text" name="direccion" class="form-input" value="{{ old('direccion', $centro ? $centro->direccion : '') }}" required>
                </div>
                <div class="form-group">
                    <label>Telefono</label>
                    <input type="text" name="telefono" class="form-input" value="{{ old('telefono', $centro ? $centro->telefono : '') }}" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email', $centro ? $centro->email : '') }}" required>
                </div>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
