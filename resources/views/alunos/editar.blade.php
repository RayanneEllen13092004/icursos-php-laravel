@extends('layouts.app')

@section('conteudo')
<div class="form-box">
    <h1>Editar Aluno</h1>

    <form method="POST" action="{{ route('alunos.atualizar', $aluno->id_aluno) }}">
        @csrf
        @method('PUT')

        <label for="nome_aluno">Nome do Aluno</label>
        <input 
            type="text" 
            id="nome_aluno" 
            name="nome_aluno" 
            value="{{ $aluno->nome_aluno }}" 
            required
        >

        <div class="button-group">
            <button type="submit" class="btn">Salvar Alterações</button>
            <a href="{{ route('alunos.index') }}" class="btn-cancel">Cancelar</a>
        </div>
    </form>
</div>
@endsection