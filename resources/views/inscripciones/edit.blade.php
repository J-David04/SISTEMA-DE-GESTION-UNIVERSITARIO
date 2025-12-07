@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Editar Inscripción</h2>

    <form action="{{ route('inscripciones.update', $inscripcion->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Estudiante</label>
            <select name="estudiante_id" class="form-control" required>
                <option value="">Seleccionar estudiante...</option>
                @foreach ($estudiantes as $estudiante)
                    <option value="{{ $estudiante->id }}" 
                        {{ $inscripcion->estudiante_id == $estudiante->id ? 'selected' : '' }}>
                        {{ $estudiante->nombre }} {{ $estudiante->apellido }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Carrera</label>
            <select name="carrera_id" class="form-control" required>
                <option value="">Seleccionar carrera...</option>
                @foreach ($carreras as $carrera)
                    <option value="{{ $carrera->id }}" 
                        {{ $inscripcion->carrera_id == $carrera->id ? 'selected' : '' }}>
                        {{ $carrera->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Docente Asignado</label>
            <select name="docente_id" class="form-control" required>
                <option value="">Seleccionar docente...</option>
                @foreach ($docentes as $docente)
                    <option value="{{ $docente->id }}" 
                        {{ $inscripcion->docente_id == $docente->id ? 'selected' : '' }}>
                        {{ $docente->nombre }} {{ $docente->apellido }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de Inscripción</label>
            <input type="date" name="fecha" class="form-control" 
       value="{{ $inscripcion->fecha }}" required>


        <button type="submit" class="btn btn-primary">Actualizar Inscripción</button>
        <a href="{{ route('inscripciones.index') }}" class="btn btn-secondary">Volver</a>

    </form>
</div>
@endsection
