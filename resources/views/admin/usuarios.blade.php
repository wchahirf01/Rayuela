@extends('layouts.app')
@section('titulo', 'Usuarios')
@section('contenido')
<div class="page-header">
    <h2>Usuarios</h2>
    <a href="{{ route('admin.usuarios.crear') }}" class="btn btn-success">Nuevo usuario</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Registro</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->apellidos }}, {{ $usuario->nombre }}</td>
                <td>{{ $usuario->email }}</td>
                <td><span class="badge">{{ $usuario->rol }}</span></td>
                <td>{{ date('d/m/Y', strtotime($usuario->fecharegistro)) }}</td>
                <td class="acciones">
                    <a href="{{ route('admin.usuarios.editar', $usuario->id) }}" class="btn btn-sm btn-outline">Editar</a>
                    <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario->id) }}" onsubmit="return confirm('Eliminar usuario?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted text-center">Sin usuarios.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
