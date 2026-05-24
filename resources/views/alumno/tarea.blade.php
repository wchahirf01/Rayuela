@extends('layouts.app')
@section('titulo', $tarea->titulo)
@section('contenido')
<div class="col-principal">
    <div>
        <a href="{{ route('alumno.modulo', $tarea->modulo_id) }}" class="back-link"><i class="bi bi-arrow-left"></i> Volver al modulo</a>
        <h2 class="mb-xs">{{ $tarea->titulo }}</h2>
        <p class="text-muted mb-lg">Fecha limite: {{ date('d/m/Y', strtotime($tarea->fechalimiteentrega)) }}</p>

        <div class="card">
            <div class="card-body">
                <p class="m-0">{{ $tarea->descripcion }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span>Tu entrega</span>
                @if($estado === 'Pendiente')
                    <span class="badge">Pendiente</span>
                @elseif($estado === 'Entregada')
                    <span class="badge badge-primary">Entregada</span>
                @else
                    <span class="badge badge-success">Revisada | {{ $entrega->nota }}</span>
                @endif
            </div>
            <div class="card-body">
                @if($entrega)
                    <p class="text-muted">Entregado el {{ date('d/m/Y', strtotime($entrega->fechaentrega)) }}</p>
                @endif
                @if($estado !== 'Revisada')
                    <form method="POST" action="{{ route('alumno.tarea.entregar', $tarea->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Archivo</label>
                            <input type="file" name="archivo" class="form-input" required>
                            <p class="form-hint">Maximo 10 MB.</p>
                        </div>
                        <button type="submit" class="btn btn-success">
                            @if($estado === 'Entregada') Reemplazar entrega @else Entregar @endif
                        </button>
                    </form>
                @else
                    <p class="text-muted m-0">Calificado. No puedes modificar esta entrega.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
