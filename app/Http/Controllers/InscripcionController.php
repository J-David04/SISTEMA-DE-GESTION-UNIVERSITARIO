<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\Estudiante;
use App\Models\Carrera;
use App\Models\Docente;
use Illuminate\Http\Request;

class InscripcionController extends Controller
{
    public function index()
    {
        $inscripciones = Inscripcion::with(['estudiante', 'carrera', 'docente'])->get();
        return view('inscripciones.index', compact('inscripciones'));
    }

    public function create()
    {
        $estudiantes = Estudiante::all();
        $carreras = Carrera::all();
        $docentes = Docente::all();

        return view('inscripciones.create', compact('estudiantes', 'carreras', 'docentes'));
    }

    public function store(Request $request)
    {
        Inscripcion::create([
            'estudiante_id' => $request->estudiante_id,
            'carrera_id' => $request->carrera_id,
            'docente_id' => $request->docente_id,
            'fecha' => $request->fecha, // <- corregido
        ]);

        return redirect()->route('inscripciones.index')
                         ->with('success', 'Inscripción creada');
    }

    public function edit(Inscripcion $inscripcion)
    {
        $estudiantes = Estudiante::all();
        $carreras = Carrera::all();
        $docentes = Docente::all();

        return view('inscripciones.edit', compact('inscripcion', 'estudiantes', 'carreras', 'docentes'));
    }

    public function update(Request $request, Inscripcion $inscripcion)
    {
        $inscripcion->update([
            'estudiante_id' => $request->estudiante_id,
            'carrera_id' => $request->carrera_id,
            'docente_id' => $request->docente_id,
            'fecha' => $request->fecha, // <- corregido
        ]);

        return redirect()->route('inscripciones.index')
                         ->with('success', 'Inscripción actualizada');
    }

    public function destroy(Inscripcion $inscripcion)
    {
        $inscripcion->delete();
        return redirect()->route('inscripciones.index')
                         ->with('success', 'Inscripción eliminada');
    }

    public function show(Inscripcion $inscripcion)
    {
        return view('inscripciones.show', compact('inscripcion'));
    }
}
