@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detalle de Estudiante</h3>

    <div class="card p-3">
        <p><strong>Nombre:</strong> {{ $estudiante->nombre }} {{ $estudiante->apellido }}</p>
        <p><strong>CI:</strong> {{ $estudiante->ci }}</p>
        <p><strong>Email:</strong> {{ $estudiante->email }}</p>
        <p><strong>Carrera:</strong> {{ $estudiante->carrera->nombre }}</p>
    </div>

    <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>
@endsection
