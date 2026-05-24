@extends('layouts.app')
@section('titulo', 'Entregas: ' . $tarea->titulo)
@section('contenido')
<a href="{{ route('profesor.modulo', $tarea->modulo_id) }}" class="back-link"><i class="bi bi-arrow-left"></i> Volver al modulo</a>
<h2>Entregas: {{ $tarea->titulo }}</h2>

<table class="table">
    <thead>
        <tr>
            <th>Alumno</th>
            <th>Estado</th>
            <th>Fecha entrega</th>
            <th>Nota</th>
        </tr>
    </thead>
    <tbody>
        @foreach($entregas as $fila)
            <tr>
                <td>{{ $fila['alumno']->usuario->nombre }} {{ $fila['alumno']->usuario->apellidos }}</td>
                <td>
                    @if($fila['estado'] === 'Pendiente')
                        <span class="badge">Pendiente</span>
                    @elseif($fila['estado'] === 'Entregada')
                        <span class="badge badge-primary">Entregada</span>
                    @else
                        <span class="badge badge-success">Revisada</span>
                    @endif
                </td>
                <td>
                    @if($fila['entrega'])
                        {{ date('d/m/Y', strtotime($fila['entrega']->fechaentrega)) }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($fila['entrega'])
                        <div class="acciones">
                            <a href="{{ route('profesor.entrega.descargar', $fila['entrega']->id) }}" class="btn btn-sm btn-outline"><i class="bi bi-download"></i></a>
                            <form method="POST" action="{{ route('profesor.entrega.nota', $fila['entrega']->id) }}" class="acciones">
                                @csrf
                                <input type="number" name="nota" class="form-input form-input-sm"
                                    min="0" max="10" step="0.01"
                                    value="{{ $fila['entrega']->nota }}" placeholder="0-10" required>
                                <button type="submit" class="btn btn-sm btn-success">Guardar</button>
                            </form>
                        </div>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
