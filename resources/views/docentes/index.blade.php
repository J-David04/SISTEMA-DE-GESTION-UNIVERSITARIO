@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Docentes</h3>
        <a href="{{ route('docentes.create') }}" class="btn btn-primary">Nuevo Docente</a>
    </div>

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Título</th>
                <th>Email</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($docentes as $doc)
            <tr>
                <td>{{ $doc->id }}</td>
                <td>{{ $doc->nombre }} {{ $doc->apellido }}</td>
                <td>{{ $doc->profesion }}</td>
                <td>{{ $doc->email }}</td>
                <td class="text-end">
                    <a href="{{ route('docentes.show', $doc->id) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('docentes.edit', $doc->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('docentes.destroy', $doc->id) }}" method="POST"
                          class="d-inline" onsubmit="return confirm('¿Eliminar docente?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">No hay docentes registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
