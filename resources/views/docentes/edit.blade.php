@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Editar Docente</h3>

    <form method="POST" action="{{ route('docentes.update', $docente->id) }}">
        @csrf @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <label>Nombre</label>
                <input type="text" name="nombre" value="{{ $docente->nombre }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Apellido</label>
                <input type="text" name="apellido" value="{{ $docente->apellido }}" class="form-control" required>
            </div>
        </div>

        <div class="mt-3">
            <label>Profesión</label>
            <input type="text" name="profesion" value="{{ $docente->profesion }}" class="form-control">
        </div>

        <div class="mt-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $docente->email }}" class="form-control" required>
        </div>

        <button class="btn btn-primary mt-3">Guardar</button>
        <a href="{{ route('docentes.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>
@endsection
