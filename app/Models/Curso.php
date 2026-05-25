<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';
    protected $primaryKey = 'curso_id';

    protected $fillable = ['titulo', 'profesor_id'];

    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'profesor_id', 'profesor_id');
    }

    public function estudiantes()
    {
        return $this->belongsToMany(Estudiante::class, 'inscripciones', 'curso_id', 'estudiante_id');
    }
}
