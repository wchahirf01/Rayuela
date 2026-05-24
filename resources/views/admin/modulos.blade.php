@extends('layouts.app')
@section('titulo', 'Modulos')
@section('contenido')
<h2>Modulos</h2>

<div class="col-tabla">
    <div>
        <table class="table">
            <thead>
                <tr>
                    <th>Modulo</th>
                    <th>Codigo</th>
                    <th>Clase</th>
                    <th>Profesor</th>
                    <th>H/sem</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($modulos as $modulo)
                    <tr>
                        <td>{{ $modulo->nombre }}</td>
                        <td>{{ $modulo->codigo }}</td>
                        <td>{{ $modulo->clase->nombre }}</td>
                        <td>{{ $modulo->profesor->usuario->apellidos }}, {{ $modulo->profesor->usuario->nombre }}</td>
                        <td>{{ $modulo->horassemanales }}</td>
                        <td class="acciones">
                            <a href="{{ route('admin.modulos.editar', $modulo->id) }}" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.modulos.destroy', $modulo->id) }}" onsubmit="return confirm('Eliminar modulo?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted text-center">Sin modulos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        <div class="card">
            <div class="card-header">Nuevo modulo</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.modulos.store') }}">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="nombre" class="form-input" placeholder="Nombre del modulo" value="{{ old('nombre') }}" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="codigo" class="form-input" placeholder="Codigo (Ej: DWES)" value="{{ old('codigo') }}" required>
                    </div>
                    <div class="form-group">
                        <input type="number" name="horassemanales" class="form-input" placeholder="Horas/semana" value="{{ old('horassemanales') }}" min="1" required>
                    </div>
                    <div class="form-group">
                        <textarea name="descripcion" class="form-input" rows="2" placeholder="Descripcion (opcional)">{{ old('descripcion') }}</textarea>
                    </div>
                    <div class="form-group">
                        <select name="clase_id" class="form-input" required>
                            <option value="" disabled selected>Clase...</option>
                            @foreach($clases as $clase)
                                <option value="{{ $clase->id }}" @if(old('clase_id') == $clase->id) selected @endif>{{ $clase->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <select name="profesor_id" class="form-input" required>
                            <option value="" disabled selected>Profesor...</option>
                            @foreach($profesores as $prof)
                                <option value="{{ $prof->id }}" @if(old('profesor_id') == $prof->id) selected @endif>
                                    {{ $prof->usuario->apellidos }}, {{ $prof->usuario->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-success">Crear modulo</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
