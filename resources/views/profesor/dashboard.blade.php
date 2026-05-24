@extends('layouts.app')
@section('titulo', 'Mis modulos')
@section('contenido')
<h2>Mis modulos</h2>

<div class="dos-columnas">
    @forelse($modulos as $modulo)
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">{{ $modulo->nombre }}</h6>
                <p class="text-muted">{{ $modulo->clase->nombre }} | {{ $modulo->horassemanales }}h/semana</p>
                <a href="{{ route('profesor.modulo', $modulo->id) }}" class="btn btn-sm btn-success">Gestionar</a>
            </div>
        </div>
    @empty
        <p class="text-muted">No tienes modulos asignados.</p>
    @endforelse
</div>
@endsection
