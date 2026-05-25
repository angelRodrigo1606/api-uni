<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    protected $primaryKey = 'estudiante_id';

    protected $fillable = ['nombre'];

    public function direccion()
    {
        return $this->hasOne(Direccion::class, 'estudiante_id', 'estudiante_id');
    }

    public function cursos()
    {
        return $this->belongsToMany(Curso::class, 'inscripciones', 'estudiante_id', 'curso_id');
    }
}
