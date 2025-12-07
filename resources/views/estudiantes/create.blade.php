@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Registrar Estudiante</h2>

    <form action="{{ route('estudiantes.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Apellido</label>
                <input type="text" name="apellido" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Cédula de Identidad (CI)</label>
            <input type="text" name="ci" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control" required>
        </div>


        <div class="mb-3">
            <label class="form-label">Carrera</label>
            <select name="carrera_id" class="form-control" required>
                <option value="">Seleccione una Carrera...</option>
                @foreach ($carreras as $carrera)
                    <option value="{{ $carrera->id }}">{{ $carrera->nombre }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Registrar</button>
        <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
