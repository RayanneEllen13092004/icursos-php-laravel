<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Dompdf\Options;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = DB::table('cursos')->get();

        return view('cursos.index', ['cursos' => $cursos]);
    }

    public function create()
    {
        return view('cursos.inserir'); 
    }

    public function store(Request $request)
    {
        DB::table('cursos')->insert([
            'nome_cursos' => $request->input('nome_curso'),
            'carga_horaria' => $request->input('carga_horaria')
        ]);

        return redirect('/cursos')->with('sucesso', 'curso_adicionado');
    }

    public function edit($id)
    {
        $curso = DB::table('cursos')->where('id_curso', $id)->first();

        if (!$curso) {
            return redirect('/cursos')->with('erro', 'Curso não encontrado.');
        }

        return view('cursos.editar', compact('curso'));
    }

    public function update(Request $request, $id)
    {
        DB::table('cursos')
            ->where('id_curso', $id)
            ->update([
                'nome_cursos'   => $request->input('nome_curso'),
                'carga_horaria' => $request->input('carga_horaria'),
                'updated_at'    => now()
            ]);

        return redirect('/cursos')->with('sucesso', 'curso_editado');
    }

    public function destroy($id)
    {
        $temMatricula = DB::table('alunos_cursos')->where('id_curso', $id)->exists();

        if ($temMatricula) {
            return redirect('/cursos')->with('erro', 'Não é possível excluir: existem alunos matriculados neste curso!');
        }

        DB::table('cursos')->where('id_curso', $id)->delete();

        return redirect('/cursos')->with('sucesso', 'curso_excluido');
    }

    public function gerarPdf() 
    {
        $cursos = DB::table('cursos')->select('id_curso', 'nome_cursos')->limit(200)->get();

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

        $html = view('cursos.pdf', compact('cursos', 'logoBase64'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="lista_cursos_icursos.pdf"');
    }
}