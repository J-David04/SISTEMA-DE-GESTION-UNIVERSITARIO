@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Editar Estudiante</h3>

    <form method="POST" action="{{ route('estudiantes.update', $estudiante->id) }}">
        @csrf @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <label>Nombre</label>
                <input type="text" name="nombre" value="{{ $estudiante->nombre }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Apellido</label>
                <input type="text" name="apellido" value="{{ $estudiante->apellido }}" class="form-control" required>
            </div>
        </div>

        <div class="mt-3">
            <label>CI</label>
            <input type="text" name="ci" value="{{ $estudiante->ci }}" class="form-control" required>
        </div>

        <div class="mt-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $estudiante->email }}" class="form-control" required>
        </div>

        <div class="mt-3">
            <label>Carrera</label>
            <select name="carrera_id" class="form-control" required>
                @foreach($carreras as $carrera)
                    <option value="{{ $carrera->id }}" {{ $carrera->id == $estudiante->carrera_id ? 'selected' : '' }}>
                        {{ $carrera->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary mt-3">Guardar</button>
        <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>
@endsection
