<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    protected $table = 'alunos';

    protected $primaryKey = 'id_aluno';

    protected $fillable = [
        'nome_aluno', 
        'data_nasc'
    ];

    public function cursos()
    {
        return $this->belongsToMany(Curso::class, 'alunos_cursos', 'id_aluno', 'id_curso');
    }
}
