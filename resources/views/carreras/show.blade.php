@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detalle de Carrera</h3>

    <div class="card p-3">
        <p><strong>ID:</strong> {{ $carrera->id }}</p>
        <p><strong>Nombre:</strong> {{ $carrera->nombre }}</p>
        <p><strong>Descripción:</strong> {{ $carrera->descripcion }}</p>
    </div>

    <a class="btn btn-secondary mt-3" href="{{ route('carreras.index') }}">Volver</a>
</div>
@endsection
