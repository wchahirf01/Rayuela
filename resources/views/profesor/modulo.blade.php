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
            <div class="card">
                <div class="card-header">Nuevo anuncio</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profesor.anuncio.store') }}">
                        @csrf
                        <input type="hidden" name="modulo_id" value="{{ $modulo->id }}">
                        <div class="form-group">
                            <input type="text" name="titulo" class="form-input" placeholder="Titulo" required>
                        </div>
                        <div class="form-group">
                            <textarea name="contenido" class="form-input" rows="3" placeholder="Contenido" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-success">Publicar</button>
                    </form>
                </div>
            </div>

            @forelse($modulo->anuncios as $anuncio)
                <div class="card">
                    <div class="card-header">
                        <span>{{ $anuncio->titulo }}</span>
                        <div class="acciones">
                            <a href="{{ route('profesor.anuncio.editar', $anuncio->id) }}" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('profesor.anuncio.destroy', $anuncio->id) }}" onsubmit="return confirm('Eliminar este anuncio?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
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
            <div class="card">
                <div class="card-header">Subir material</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profesor.material.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="modulo_id" value="{{ $modulo->id }}">
                        <div class="form-group">
                            <input type="text" name="titulo" class="form-input" placeholder="Titulo" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="descripcion" class="form-input" placeholder="Descripcion (opcional)">
                        </div>
                        <div class="form-group">
                            <input type="file" name="archivo" class="form-input" required>
                        </div>
                        <button type="submit" class="btn btn-sm btn-success">Subir</button>
                    </form>
                </div>
            </div>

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
                        <div class="acciones">
                            <a href="{{ route('profesor.material.descargar', $material->id) }}" class="btn btn-sm btn-outline"><i class="bi bi-download"></i></a>
                            <a href="{{ route('profesor.material.editar', $material->id) }}" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('profesor.material.destroy', $material->id) }}" onsubmit="return confirm('Eliminar este material?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Sin materiales.</p>
            @endforelse
        </details>

        <details>
            <summary><h5><i class="bi bi-list-task"></i> Tareas</h5><i class="bi bi-chevron-up chevron"></i></summary>
            <hr>
            <div class="card">
                <div class="card-header">Nueva tarea</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profesor.tarea.store') }}">
                        @csrf
                        <input type="hidden" name="modulo_id" value="{{ $modulo->id }}">
                        <div class="form-group">
                            <input type="text" name="titulo" class="form-input" placeholder="Titulo" required>
                        </div>
                        <div class="form-group">
                            <textarea name="descripcion" class="form-input" rows="2" placeholder="Descripcion" required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="text-muted">Fecha limite</label>
                            <input type="date" name="fechalimiteentrega" class="form-input" required>
                        </div>
                        <button type="submit" class="btn btn-sm btn-success">Crear</button>
                    </form>
                </div>
            </div>

            @forelse($modulo->tareas as $tarea)
                <div class="card">
                    <div class="list-item">
                        <div>
                            <h6 class="m-0">{{ $tarea->titulo }}</h6>
                            <span class="text-muted">Limite: {{ date('d/m/Y', strtotime($tarea->fechalimiteentrega)) }}</span>
                        </div>
                        <div class="acciones">
                            <a href="{{ route('profesor.tarea.entregas', $tarea->id) }}" class="btn btn-sm btn-outline"><i class="bi bi-people"></i> Entregas</a>
                            <a href="{{ route('profesor.tarea.editar', $tarea->id) }}" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('profesor.tarea.destroy', $tarea->id) }}" onsubmit="return confirm('Eliminar esta tarea?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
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
                <p><strong>Clase:</strong> {{ $modulo->clase->nombre }}</p>
                <p><strong>Codigo:</strong> {{ $modulo->codigo }}</p>
                <p class="m-0"><strong>Horas/semana:</strong> {{ $modulo->horassemanales }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
