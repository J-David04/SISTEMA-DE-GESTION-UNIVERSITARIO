@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Registrar Docente</h2>

    <form action="{{ route('docentes.store') }}" method="POST">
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
            <label class="form-label">Profesión</label>
            <input type="text" name="profesion" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('docentes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
