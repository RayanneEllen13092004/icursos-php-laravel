@extends('layouts.app')

@section('conteudo')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <a href="{{ route('alunos.criar') }}" class="btn">+ Cadastrar Novo Aluno</a>
        
        <a href="{{ route('alunos.pdf') }}" target="_blank" class="btn" style="background-color: #59c3bc; color: white;">
            <i class="fa-solid fa-file-pdf"></i> Gerar Relatório PDF
        </a>
    </div>
   
    <table id="alunos" class="tabela">
        <thead>
            <tr>
                <th>Nome do Aluno</th>
                <th>Data de Nascimento</th>
                <th>Editar</th>
                <th>Deletar</th>
            </tr>
        </thead>

        <tbody>
            @foreach($alunos as $aluno)
            <tr>
                <td>{{ $aluno->nome_aluno }}</td>
                <td>{{ \Carbon\Carbon::parse($aluno->data_nasc)->format('d/m/Y') }}</td>
                
                <td>
                    <a href="{{ route('alunos.editar', $aluno->id_aluno) }}" class="btn-edit" title="Editar Aluno">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                </td>
                
                <td>
                    @if(auth()->check() && auth()->user()->nivel === 'admin')
                        <form action="{{ route('alunos.deletar', $aluno->id_aluno) }}" method="POST" onsubmit="return confirm('⚠ ATENÇÃO!\n\nAo excluir este aluno, as matrículas vinculadas serão removidas.\nEsta ação NÃO poderá ser desfeita.\n\nDeseja continuar?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" title="Deletar Aluno" style="cursor: pointer; border: none;">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    @else
                        <span title="Apenas administradores podem excluir" style="color: #ccc; cursor: not-allowed;">
                            <i class="fa-solid fa-trash"></i>
                        </span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
</div>
@endsection