@extends('layouts.app')
@section('titulo', 'Inicio')
@section('contenido')
<h2>Hola, {{ Auth::user()->nombre }}</h2>

<div class="col-principal">
    <div>
        <div class="card">
            <div class="card-header"><i class="bi bi-list-check"></i> Mis tareas</div>
            @forelse($tareas as $tarea)
                <div class="list-item">
                    <div>
                        <a href="{{ route('alumno.tarea', $tarea->id) }}">{{ $tarea->titulo }}</a>
                        <div class="text-muted">{{ $tarea->modulo->nombre }}</div>
                    </div>
                    <span class="text-danger">{{ date('d/m/Y', strtotime($tarea->fechalimiteentrega)) }}</span>
                </div>
            @empty
                <div class="list-item"><span class="text-muted">Sin tareas.</span></div>
            @endforelse
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-header"><i class="bi bi-megaphone"></i> Ultimos anuncios</div>
            @forelse($anuncios as $anuncio)
                <div class="list-item list-item-col">
                    <strong>{{ $anuncio->titulo }}</strong>
                    <span class="text-muted">{{ $anuncio->modulo->nombre }} | {{ date('d/m/Y', strtotime($anuncio->fechapublicacion)) }}</span>
                </div>
            @empty
                <div class="list-item"><span class="text-muted">Sin anuncios recientes.</span></div>
            @endforelse
        </div>
    </div>
</div>
@endsection
