<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'profesion',
        'email'
    ];

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
}
