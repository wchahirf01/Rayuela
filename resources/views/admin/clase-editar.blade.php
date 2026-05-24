@extends('layouts.app')
@section('titulo', 'Editar clase')
@section('contenido')
<a href="{{ route('admin.clases') }}" class="back-link"><i class="bi bi-arrow-left"></i> Volver</a>
<h2>Editar clase</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.clases.update', $clase->id) }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-input" value="{{ old('nombre', $clase->nombre) }}" required>
                </div>
                <div class="form-group">
                    <label>Curso</label>
                    <input type="text" name="curso" class="form-input" value="{{ old('curso', $clase->curso) }}" required>
                </div>
                <div class="form-group">
                    <label>Ano escolar</label>
                    <input type="text" name="curso_escolar" class="form-input" value="{{ old('curso_escolar', $clase->curso_escolar) }}" required>
                </div>
                <button type="submit" class="btn btn-sm btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
