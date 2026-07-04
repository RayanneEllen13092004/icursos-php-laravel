<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;                

class DashboardController extends Controller
{
    public function index()
    {
        $total_alunos = DB::table('alunos')->count();
        $total_cursos = DB::table('cursos')->count();
        $total_matriculas = DB::table('alunos_cursos')->count();

        $cursosStats = DB::table('alunos_cursos')
            ->join('cursos', 'alunos_cursos.id_curso', '=', 'cursos.id_curso')
            ->select('cursos.nome_cursos', DB::raw('count(alunos_cursos.id_aluno_curso) as quantidade'))
            ->groupBy('cursos.id_curso', 'cursos.nome_cursos')
            ->get();

        $nomes_cursos = $cursosStats->pluck('nome_cursos')->toArray();
        $quantidades = $cursosStats->pluck('quantidade')->toArray();

        $matriculasRecentes = DB::table('alunos_cursos')
            ->join('alunos', 'alunos_cursos.id_aluno', '=', 'alunos.id_aluno') 
            ->join('cursos', 'alunos_cursos.id_curso', '=', 'cursos.id_curso')
            ->select('alunos.nome_aluno as nome_aluno', 'cursos.nome_cursos', 'alunos_cursos.created_at')
            ->orderBy('alunos_cursos.created_at', 'desc')
            ->limit(4)
            ->get();

        $matriculasHoje = DB::table('alunos_cursos')
            ->whereDate('created_at', Carbon::today())
            ->count();

        $nome_usuario = auth()->check() ? auth()->user()->name : 'Administrador';

        return view('welcome', compact(
            'total_alunos', 
            'total_cursos', 
            'total_matriculas', 
            'nomes_cursos', 
            'quantidades',
            'matriculasRecentes',
            'matriculasHoje',
            'nome_usuario'
        ));
    }
}