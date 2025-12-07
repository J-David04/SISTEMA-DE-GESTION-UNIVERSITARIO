@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Detalle de Inscripción</h3>

    <div class="card p-3">
        <p><strong>Estudiante:</strong> {{ $inscripcion->estudiante->nombre }} {{ $inscripcion->estudiante->apellido }}</p>
        <p><strong>Carrera:</strong> {{ $inscripcion->carrera->nombre }}</p>
        <p><strong>Docente:</strong> {{ $inscripcion->docente->nombre }} {{ $inscripcion->docente->apellido }}</p>
        <p><strong>Fecha:</strong> {{ $inscripcion->fecha }}</p>
    </div>

    <a href="{{ route('inscripciones.index') }}" class="btn btn-secondary mt-3">Volver</a>

</div>
@endsection
