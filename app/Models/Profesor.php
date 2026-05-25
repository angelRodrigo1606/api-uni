<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profesor extends Model
{
    protected $table = 'profesores';
    protected $primaryKey = 'profesor_id';

    protected $fillable = ['nombre'];

    public function cursos()
    {
        return $this->hasMany(Curso::class, 'profesor_id', 'profesor_id');
    }
}
