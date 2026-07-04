@extends('layouts.app')

@section('conteudo')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <a href="{{ route('matriculas.criar') }}" class="btn">+ Criar Nova Matrícula</a>
    
    <a href="{{ route('matriculas.pdf') }}" target="_blank" class="btn" style="background-color: #59c3bc; color: white;">
        <i class="fa-solid fa-file-pdf"></i> Gerar Relatório PDF
    </a>
</div>

    <table id="matriculas" class="tabela">
        <thead>
            <tr>
                <th>Nome do Aluno</th>
                <th>Nome do Curso</th>
                <th>Cancelar</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($matriculas as $matricula)
                <tr>
                    {{-- Acessando os dados através dos relacionamentos do Eloquent --}}
                    <td>{{ $matricula->aluno->nome_aluno ?? 'Aluno não encontrado' }}</td>
                    <td>{{ $matricula->curso->nome_cursos ?? 'Curso não encontrado' }}</td>
                    <td>
                        <form action="{{ route('matriculas.deletar', $matricula->id_aluno_curso) }}" method="POST" onsubmit="return confirm('Deseja realmente cancelar esta matrícula?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" title="Cancelar Matrícula" style="cursor: pointer; border: none; background: transparent; color: red;">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>    
@endsection