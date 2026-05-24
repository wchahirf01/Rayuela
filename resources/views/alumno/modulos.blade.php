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
                <p class="text-muted">Profesor: {{ $modulo->profesor->usuario->nombre }} {{ $modulo->profesor->usuario->apellidos }}</p>
                <a href="{{ route('alumno.modulo', $modulo->id) }}" class="btn btn-sm btn-outline">Ver modulo</a>
            </div>
        </div>
    @empty
        <p class="text-muted">No estas matriculado en ningun modulo.</p>
    @endforelse
</div>
@endsection
