<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('alunos_cursos', function (Blueprint $table) {
        $table->id('id_aluno_curso'); 

        $table->foreignId('id_aluno')->constrained('alunos');

        $table->foreignId('id_curso')->constrained('cursos');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alunos_cursos');
    }

    
};


