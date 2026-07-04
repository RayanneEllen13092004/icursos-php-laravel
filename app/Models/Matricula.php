<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    use HasFactory;

    protected $table = 'alunos_cursos';

    protected $primaryKey = 'id_aluno_curso';

    protected $fillable = [
        'id_aluno',
        'id_curso'
    ];

    // ==========================================
    // RELACIONAMENTOS (As funções que a View usa)
    // ==========================================

    /**
     * Relacionamento: Uma Matrícula pertence a UM Aluno
     */
    public function aluno()
    {
        return $this->belongsTo(Aluno::class, 'id_aluno', 'id_aluno');
    }

    /**
     * Relacionamento: Uma Matrícula pertence a UM Curso
     */
    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso', 'id_curso');
    }
}