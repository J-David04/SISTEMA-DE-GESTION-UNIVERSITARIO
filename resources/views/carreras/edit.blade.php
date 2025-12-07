@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Editar Carrera</h3>

    <form method="POST" action="{{ route('carreras.update', $carrera->id) }}">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" value="{{ $carrera->nombre }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control">{{ $carrera->descripcion }}</textarea>
        </div>

        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('carreras.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
