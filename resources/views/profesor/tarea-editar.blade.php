@extends('layouts.app')
@section('titulo', 'Editar tarea')
@section('contenido')
<a href="{{ route('profesor.modulo', $tarea->modulo_id) }}" class="back-link"><i class="bi bi-arrow-left"></i> Volver al modulo</a>
<h2>Editar tarea</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('profesor.tarea.update', $tarea->id) }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Titulo</label>
                    <input type="text" name="titulo" class="form-input" value="{{ old('titulo', $tarea->titulo) }}" required>
                </div>
                <div class="form-group">
                    <label>Descripcion</label>
                    <textarea name="descripcion" class="form-input" rows="4" required>{{ old('descripcion', $tarea->descripcion) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Fecha limite</label>
                    <input type="date" name="fechalimiteentrega" class="form-input" value="{{ old('fechalimiteentrega', date('Y-m-d', strtotime($tarea->fechalimiteentrega))) }}" required>
                </div>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
