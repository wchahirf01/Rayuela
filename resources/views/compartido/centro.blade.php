@extends('layouts.app')
@section('titulo', 'Datos del centro')
@section('contenido')
<div class="page-header">
    <h2>Datos del centro</h2>
    @if(Auth::user()->rol === 'administrador')
        <a href="{{ route('admin.centro.editar') }}" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i> Editar</a>
    @endif
</div>
<div class="col-estrecha">
    @if($centro)
        <div class="card">
            <div class="card-body">
                <p><strong>Nombre:</strong> {{ $centro->nombre }}</p>
                <p><strong>Direccion:</strong> {{ $centro->direccion }}</p>
                <p><strong>Telefono:</strong> {{ $centro->telefono }}</p>
                <p class="m-0"><strong>Email:</strong> {{ $centro->email }}</p>
            </div>
        </div>
    @else
        <p class="text-muted">No hay datos del centro todavia.</p>
    @endif
</div>
@endsection
