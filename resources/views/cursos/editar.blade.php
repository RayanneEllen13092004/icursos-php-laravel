@extends('layouts.app')

@section('conteudo')
<div class="form-box">
    <h1>Editar Curso</h1> 
    <form method="POST" action="{{ route('cursos.atualizar', $curso->id_curso) }}">
        @csrf 
        @method('PUT')
        <label for="nome_curso">Nome do curso</label>
        <input type="text" id="nome_curso" name="nome_curso" value="{{ $curso->nome_cursos }}" required>

        <label for="carga_horaria">Carga horária</label>
        <input type="number" id="carga_horaria" name="carga_horaria" value="{{ $curso->carga_horaria }}" required>

        <div class="button-group">
            <button type="submit" class="btn">Salvar Alterações</button>
            <a href="/cursos" class="btn-cancel">Cancelar</a>
        </div>
    </form>
</div>
@endsection