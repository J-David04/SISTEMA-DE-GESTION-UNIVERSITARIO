@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Estudiantes</h3>
        <a href="{{ route('estudiantes.create') }}" class="btn btn-primary">Nuevo Estudiante</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>CI</th>
                <th>Email</th>
                <th>Carrera</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($estudiantes as $est)
            <tr>
                <td>{{ $est->id }}</td>
                <td>{{ $est->nombre }} {{ $est->apellido }}</td>
                <td>{{ $est->ci }}</td>
                <td>{{ $est->email }}</td>
                <td>{{ $est->carrera->nombre }}</td>
                <td class="text-end">
                    <a href="{{ route('estudiantes.show', $est->id) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('estudiantes.edit', $est->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('estudiantes.destroy', $est->id) }}" method="POST"
                          class="d-inline" onsubmit="return confirm('¿Eliminar estudiante?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No hay estudiantes registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
