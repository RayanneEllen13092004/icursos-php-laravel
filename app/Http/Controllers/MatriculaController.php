<?php

namespace App\Http\Controllers;

use App\Models\Matricula;
use App\Models\Aluno;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Dompdf\Options;

class MatriculaController extends Controller
{
    public function index() {
        $matriculas = Matricula::with(['aluno', 'curso'])->get();
        
        return view('matriculas.index', compact('matriculas'));
    }

    public function create() {
        $alunos = Aluno::all();
        $cursos = Curso::all();
        
        return view('matriculas.inserir', compact('alunos', 'cursos'));
    }

    public function store(Request $request) {
        Matricula::create($request->all());
        
        return redirect()->route('matriculas.index')->with('success', 'Matrícula realizada com sucesso!');
    }

    public function destroy($id) {
        $matricula = Matricula::findOrFail($id);
        
        $matricula->delete();
        
        return redirect()->route('matriculas.index')->with('success', 'Matrícula cancelada com sucesso!');
    }

    public function gerarPdf()
    {
        $matriculas = DB::table('alunos_cursos')
            ->join('alunos', 'alunos_cursos.id_aluno', '=', 'alunos.id_aluno') 
            ->join('cursos', 'alunos_cursos.id_curso', '=', 'cursos.id_curso')
            ->select('alunos_cursos.*', 'alunos.nome_aluno as nome_aluno', 'cursos.nome_cursos as nome_curso')
            ->get();

        $caminhoImagem = public_path('img/logo.png');

        $logoBase64 = null;

        if (file_exists($caminhoImagem)) {
            $extensao = pathinfo($caminhoImagem, PATHINFO_EXTENSION);
            $dadosImagem = file_get_contents($caminhoImagem);
            $logoBase64 = 'data:image/' . $extensao . ';base64,' . base64_encode($dadosImagem);
        }

        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true); 
        
        $dompdf = new \Dompdf\Dompdf($options);

        $html = view('matriculas.pdf', compact('matriculas', 'logoBase64'))->render();
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream('relatorio-matriculas.pdf', ['Attachment' => false]);
    }
}