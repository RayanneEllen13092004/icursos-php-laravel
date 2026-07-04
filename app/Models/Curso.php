<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $primaryKey = 'id_curso';
    
    public function alunos()
    {
        return $this->belongsToMany(Aluno::class, 'alunos_cursos', 'id_curso', 'id_aluno');
    }
}
