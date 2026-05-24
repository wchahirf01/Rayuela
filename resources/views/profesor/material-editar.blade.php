@extends('layouts.app')
@section('titulo', 'Editar material')
@section('contenido')
<a href="{{ route('profesor.modulo', $material->modulo_id) }}" class="back-link"><i class="bi bi-arrow-left"></i> Volver al modulo</a>
<h2>Editar material</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('profesor.material.update', $material->id) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Titulo</label>
                    <input type="text" name="titulo" class="form-input" value="{{ old('titulo', $material->titulo) }}" required>
                </div>
                <div class="form-group">
                    <label>Descripcion</label>
                    <input type="text" name="descripcion" class="form-input" value="{{ old('descripcion', $material->descripcion) }}">
                </div>
                <div class="form-group">
                    <label>Reemplazar archivo (opcional)</label>
                    <input type="file" name="archivo" class="form-input">
                    <p class="form-hint">Deja en blanco para mantener el archivo actual.</p>
                </div>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
