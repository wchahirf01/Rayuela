@extends('layouts.app')
@section('titulo', 'Clases')
@section('contenido')
<h2>Clases</h2>

<div class="col-tabla">
    <div>
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Curso</th>
                    <th>Ano escolar</th>
                    <th>Alumnos</th>
                    <th>Modulos</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($clases as $clase)
                    <tr>
                        <td><a href="{{ route('admin.clases.show', $clase->id) }}">{{ $clase->nombre }}</a></td>
                        <td>{{ $clase->curso }}</td>
                        <td>{{ $clase->curso_escolar }}</td>
                        <td>{{ count($clase->getAlumnos()) }}</td>
                        <td>{{ $clase->modulos->count() }}</td>
                        <td class="acciones">
                            <a href="{{ route('admin.clases.editar', $clase->id) }}" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.clases.destroy', $clase->id) }}" onsubmit="return confirm('Eliminar clase?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted text-center">Sin clases.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        <div class="card">
            <div class="card-header">Nueva clase</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.clases.store') }}">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="nombre" class="form-input" placeholder="Nombre (Ej: 2DAW A)" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="curso" class="form-input" placeholder="Curso (Ej: 2DAW)" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="curso_escolar" class="form-input" placeholder="Ano escolar (Ej: 2025-2026)" required>
                    </div>
                    <button type="submit" class="btn btn-sm btn-success">Crear clase</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
