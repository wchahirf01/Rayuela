@extends('layouts.app')
@section('titulo', 'Editar modulo')
@section('contenido')
<a href="{{ route('admin.modulos') }}" class="back-link"><i class="bi bi-arrow-left"></i> Volver</a>
<h2>Editar modulo</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.modulos.update', $modulo->id) }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-input" value="{{ old('nombre', $modulo->nombre) }}" required>
                </div>
                <div class="form-group">
                    <label>Codigo</label>
                    <input type="text" name="codigo" class="form-input" value="{{ old('codigo', $modulo->codigo) }}" required>
                </div>
                <div class="form-group">
                    <label>Horas/semana</label>
                    <input type="number" name="horassemanales" class="form-input" value="{{ old('horassemanales', $modulo->horassemanales) }}" min="1" required>
                </div>
                <div class="form-group">
                    <label>Descripcion</label>
                    <textarea name="descripcion" class="form-input" rows="2">{{ old('descripcion', $modulo->descripcion) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Clase</label>
                    <select name="clase_id" class="form-input" required>
                        @foreach($clases as $clase)
                            <option value="{{ $clase->id }}" @if(old('clase_id', $modulo->clase_id) == $clase->id) selected @endif>{{ $clase->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Profesor</label>
                    <select name="profesor_id" class="form-input" required>
                        @foreach($profesores as $prof)
                            <option value="{{ $prof->id }}" @if(old('profesor_id', $modulo->profesor_id) == $prof->id) selected @endif>
                                {{ $prof->usuario->apellidos }}, {{ $prof->usuario->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-sm btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
