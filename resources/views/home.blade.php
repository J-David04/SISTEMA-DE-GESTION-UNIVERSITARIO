@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">

        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header text-center fw-bold" style="font-size: 22px;">
                    Sistema de Gestión Académica - Universidad
                </div>

                <div class="card-body">

                    <div class="row text-center">

                        {{-- CARRERAS --}}
                        <div class="col-md-3 mb-4">
                            <a href="{{ route('carreras.index') }}" class="text-decoration-none">
                                <div class="card border-warning shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold text-warning">Carreras</h5>
                                        <p class="card-text text-secondary">
                                            Administración de programas académicos.
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- ESTUDIANTES --}}
                        <div class="col-md-3 mb-4">
                            <a href="{{ route('estudiantes.index') }}" class="text-decoration-none">
                                <div class="card border-primary shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold text-primary">Estudiantes</h5>
                                        <p class="card-text text-secondary">
                                            Registrar y gestionar estudiantes.
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- DOCENTES --}}
                        <div class="col-md-3 mb-4">
                            <a href="{{ route('docentes.index') }}" class="text-decoration-none">
                                <div class="card border-success shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold text-success">Docentes</h5>
                                        <p class="card-text text-secondary">
                                            Gestión de docentes universitarios.
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- INSCRIPCIONES --}}
                        <div class="col-md-3 mb-4">
                            <a href="{{ route('inscripciones.index') }}" class="text-decoration-none">
                                <div class="card border-danger shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold text-danger">Inscripciones</h5>
                                        <p class="card-text text-secondary">
                                            Registrar inscripciones académicas.
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
