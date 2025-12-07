@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Carreras</h3>
        <a href="{{ route('carreras.create') }}" class="btn btn-primary">Nueva Carrera</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($carreras as $carrera)
            <tr>
                <td>{{ $carrera->id }}</td>
                <td>{{ $carrera->nombre }}</td>
                <td>{{ $carrera->descripcion }}</td>
                <td class="text-end">
                    <a href="{{ route('carreras.show', $carrera->id) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('carreras.edit', $carrera->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('carreras.destroy', $carrera->id) }}" method="POST"
                          class="d-inline" onsubmit="return confirm('¿Eliminar carrera?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">No hay carreras registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
