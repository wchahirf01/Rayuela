@extends('layouts.app')
@section('titulo', 'Nuevo usuario')
@section('contenido')
<a href="{{ route('admin.usuarios') }}" class="back-link"><i class="bi bi-arrow-left"></i> Volver</a>
<h2>Nuevo usuario</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.usuarios.store') }}">
                @csrf
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-input" value="{{ old('nombre') }}" required>
                </div>
                <div class="form-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" class="form-input" value="{{ old('apellidos') }}" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Contrasena</label>
                    <input type="password" name="password" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>Telefono</label>
                    <input type="text" name="telefono" class="form-input" value="{{ old('telefono') }}">
                </div>
                <div class="form-group">
                    <label>Rol</label>
                    <select name="rol" id="rol" class="form-input" required onchange="mostrarCampos()">
                        <option value="" disabled selected>Seleccionar...</option>
                        <option value="alumno" @if(old('rol') === 'alumno') selected @endif>Alumno</option>
                        <option value="profesor" @if(old('rol') === 'profesor') selected @endif>Profesor</option>
                        <option value="administrador" @if(old('rol') === 'administrador') selected @endif>Administrador</option>
                    </select>
                </div>

                <div id="campos-alumno" class="hidden">
                    <div class="form-group">
                        <label>Numero de expediente</label>
                        <input type="text" name="numeroexpediente" class="form-input" value="{{ old('numeroexpediente') }}">
                    </div>
                    <div class="form-group">
                        <label>Curso</label>
                        <input type="text" name="curso" class="form-input" placeholder="Ej: 2DAW" value="{{ old('curso') }}">
                    </div>
                </div>

                <div id="campos-profesor" class="hidden">
                    <div class="form-group">
                        <label>Numero de empleado</label>
                        <input type="text" name="numeroempleado" class="form-input" value="{{ old('numeroempleado') }}">
                    </div>
                    <div class="form-group">
                        <label>Departamento</label>
                        <input type="text" name="departamento" class="form-input" value="{{ old('departamento') }}">
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Crear usuario</button>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script src="{{ asset('js/usuario-crear.js') }}"></script>
@endpush
@endsection
