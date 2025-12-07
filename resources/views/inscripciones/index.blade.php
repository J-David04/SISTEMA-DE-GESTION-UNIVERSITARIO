@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Inscripciones</h2>

    <a href="{{ route('inscripciones.create') }}" class="btn btn-primary mb-3">Nueva Inscripción</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Estudiante</th>
                <th>Carrera</th>
                <th>Docente</th>
                <th>Fecha Inscripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inscripciones as $inscripcion)
            <tr>
                <td>{{ $inscripcion->id }}</td>
                <td>{{ $inscripcion->estudiante->nombre }} {{ $inscripcion->estudiante->apellido }}</td>
                <td>{{ $inscripcion->carrera->nombre }}</td>
                <td>{{ $inscripcion->docente->nombre }} {{ $inscripcion->docente->apellido }}</td>
                <td>{{ $inscripcion->fecha->format('d/m/Y') }}</td>

                <td>
                    <a href="{{ route('inscripciones.edit', $inscripcion->id) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('inscripciones.destroy', $inscripcion->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('¿Eliminar esta inscripción?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
