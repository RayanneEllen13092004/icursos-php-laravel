<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\Request;
use Dompdf\Dompdf;
use Dompdf\Options;

class AlunoController extends Controller
{
    public function index() {
        $alunos = Aluno::all();
        return view('alunos.index', compact('alunos'));
    }

    public function create() {
        return view('alunos.inserir');
    }

    public function store(Request $request) {
        Aluno::create($request->all());
        return redirect()->route('alunos.index')->with('success', 'Aluno inserido!');
    }

    public function edit($id) {
        $aluno = Aluno::findOrFail($id);
        return view('alunos.editar', compact('aluno'));
    }

    public function update(Request $request, $id) {
        $aluno = Aluno::findOrFail($id);
        $aluno->update($request->all());
        return redirect()->route('alunos.index')->with('success', 'Aluno atualizado!');
    }

    public function destroy($id) {
        $aluno = Aluno::findOrFail($id);
        $aluno->delete();
        return redirect()->route('alunos.index')->with('success', 'Aluno deletado!');
    }

    public function gerarPdf() 
    {
        $alunos = Aluno::select('id_aluno', 'nome_aluno')->limit(200)->get();

        $logoPath = public_path('img/logo.png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'Helvetica');
        
        $dompdf = new Dompdf($options);

        $html = view('alunos.pdf', compact('alunos', 'logoBase64'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="lista_alunos_icursos.pdf"');
    }
}