@extends('layouts.app')
@section('titulo', $clase->nombre)
@section('contenido')
<a href="{{ route('admin.clases') }}" class="back-link"><i class="bi bi-arrow-left"></i> Volver a clases</a>
<h2>{{ $clase->nombre }} | {{ $clase->curso_escolar }}</h2>

<div class="col-tabla">
    <div>
        <h5>Alumnos matriculados</h5>
        @forelse($alumnos as $alumno)
            <div class="list-item list-card">
                <span>{{ $alumno->usuario->apellidos }}, {{ $alumno->usuario->nombre }}</span>
                <form method="POST" action="{{ route('admin.clases.desmatricular', [$clase->id, $alumno->id]) }}" onsubmit="return confirm('Desmatricular alumno?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Desmatricular</button>
                </form>
            </div>
        @empty
            <p class="text-muted">Sin alumnos matriculados.</p>
        @endforelse
    </div>

    <div>
        <div class="card">
            <div class="card-header">Matricular alumno</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.clases.matricular', $clase->id) }}">
                    @csrf
                    <div class="form-group">
                        <select name="alumno_id" class="form-input" required>
                            <option value="" disabled selected>Seleccionar alumno...</option>
                            @foreach($alumnosNoMatriculados as $alumno)
                                <option value="{{ $alumno->id }}">{{ $alumno->usuario->apellidos }}, {{ $alumno->usuario->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-success">Matricular</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
