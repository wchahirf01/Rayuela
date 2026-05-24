@extends('layouts.app')
@section('titulo', 'Editar anuncio')
@section('contenido')
<a href="{{ route('profesor.modulo', $anuncio->modulo_id) }}" class="back-link"><i class="bi bi-arrow-left"></i> Volver al modulo</a>
<h2>Editar anuncio</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('profesor.anuncio.update', $anuncio->id) }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Titulo</label>
                    <input type="text" name="titulo" class="form-input" value="{{ old('titulo', $anuncio->titulo) }}" required>
                </div>
                <div class="form-group">
                    <label>Contenido</label>
                    <textarea name="contenido" class="form-input" rows="5" required>{{ old('contenido', $anuncio->contenido) }}</textarea>
                </div>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
