<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    use HasFactory;

    // Forzar nombre correcto de la tabla
    protected $table = 'inscripciones';

    protected $fillable = [
        'estudiante_id',
        'carrera_id',
        'docente_id',
        'fecha',
    ];
    protected $casts = [
        'fecha' => 'date', // Para poder usar format() en las views
    ];
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function carrera()
    {
        return $this->belongsTo(Carrera::class);
    }

    public function docente()
    {
        return $this->belongsTo(Docente::class);
    }
}
