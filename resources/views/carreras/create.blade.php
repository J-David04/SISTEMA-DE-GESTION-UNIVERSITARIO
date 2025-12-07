@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Crear Carrera</h2>

    <form action="{{ route('carreras.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre de la Carrera</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('carreras.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
