@extends('layouts.app')
@section('titulo', $modulo->nombre)
@section('contenido')
<div class="col-principal">
    <div>
        <h2 class="mb-xs">{{ $modulo->nombre }}</h2>
        <p class="text-muted mb-lg">{{ $modulo->clase->nombre }}</p>

        <details>
            <summary><h5><i class="bi bi-megaphone"></i> Anuncios</h5><i class="bi bi-chevron-up chevron"></i></summary>
            <hr>
            @forelse($modulo->anuncios as $anuncio)
                <div class="card">
                    <div class="card-body">
                        <h6>{{ $anuncio->titulo }}</h6>
                        <p class="text-muted">{{ date('d/m/Y', strtotime($anuncio->fechapublicacion)) }}</p>
                        <p class="m-0">{{ $anuncio->contenido }}</p>
                    </div>
                </div>
            @empty
                <p class="text-muted">Sin anuncios.</p>
            @endforelse
        </details>

        <details>
            <summary><h5><i class="bi bi-file-earmark"></i> Materiales</h5><i class="bi bi-chevron-up chevron"></i></summary>
            <hr>
            @forelse($modulo->materiales as $material)
                <div class="card">
                    <div class="list-item">
                        <div>
                            <h6 class="m-0">{{ $material->titulo }}</h6>
                            @if($material->descripcion)
                                <p class="text-muted m-0">{{ $material->descripcion }}</p>
                            @endif
                            <span class="text-muted">{{ date('d/m/Y', strtotime($material->fechasubida)) }}</span>
                        </div>
                        <a href="{{ route('alumno.material.descargar', $material->id) }}" class="btn btn-sm btn-outline"><i class="bi bi-download"></i> Descargar</a>
                    </div>
                </div>
            @empty
                <p class="text-muted">Sin materiales.</p>
            @endforelse
        </details>

        <details>
            <summary><h5><i class="bi bi-list-task"></i> Tareas</h5><i class="bi bi-chevron-up chevron"></i></summary>
            <hr>
            @forelse($tareas as $tarea)
                <div class="card">
                    <div class="list-item">
                        <div>
                            <h6 class="m-0"><a href="{{ route('alumno.tarea', $tarea->id) }}">{{ $tarea->titulo }}</a></h6>
                            <span class="text-muted">Limite: {{ date('d/m/Y', strtotime($tarea->fechalimiteentrega)) }}</span>
                        </div>
                        @if($estadosTareas[$tarea->id] === 'Pendiente')
                            <span class="badge">Pendiente</span>
                        @elseif($estadosTareas[$tarea->id] === 'Entregada')
                            <span class="badge badge-primary">Entregada</span>
                        @else
                            <span class="badge badge-success">Revisada</span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-muted">Sin tareas.</p>
            @endforelse
        </details>
    </div>

    <div>
        <div class="card">
            <div class="card-body">
                <h6>Profesor</h6>
                <p class="m-0">{{ $modulo->profesor->usuario->nombre }} {{ $modulo->profesor->usuario->apellidos }}</p>
                <p class="text-muted m-0">{{ $modulo->profesor->usuario->email }}</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <p class="my-xs">{{ $modulo->materiales->count() }} material(es)</p>
                <p class="my-xs m-0">{{ $modulo->tareas->count() }} tarea(s)</p>
            </div>
        </div>
    </div>
</div>
@endsection
