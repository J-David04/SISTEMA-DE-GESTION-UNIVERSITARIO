@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detalle Docente</h3>

    <div class="card p-3">
        <p><strong>Nombre:</strong> {{ $docente->nombre }} {{ $docente->apellido }}</p>
        <p><strong>Título:</strong> {{ $docente->profesion }}</p>
        <p><strong>Email:</strong> {{ $docente->email }}</p>
    </div>

    <a href="{{ route('docentes.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>
@endsection
