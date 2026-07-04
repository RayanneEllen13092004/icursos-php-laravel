@extends('layouts.app')

@section('conteudo')
<div class="form-box">
    <h1>Inserir Novo Aluno</h1>
    
    <form method="POST" action="{{ route('alunos.store') }}">
        @csrf

        <label for="nome_aluno">Nome do Aluno</label>
        <input type="text" id="nome_aluno" name="nome_aluno" required>

        <label for="data_nasc">Data de Nascimento</label>
        <input type="date" id="data_nasc" name="data_nasc" required>

        <div class="button-group">
            <button type="submit" class="btn">Salvar Aluno</button>
            <a href="/alunos" class="btn-cancel">Cancelar</a>
        </div>
    </form>
</div>
@endsection