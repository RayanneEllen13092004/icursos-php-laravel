@extends('layouts.app')

@section('conteudo')
<div class="form-box">
    <h1>Inserir Matrícula</h1>

    <form method="POST" action="{{ route('matriculas.store') }}">
        {{-- O @csrf é obrigatório no Laravel para proteger seu formulário --}}
        @csrf

        <label for="id_aluno">Selecione o Aluno</label>
        <select name="id_aluno" id="id_aluno" required>
            <option value="">Selecione</option>
            {{-- Substituímos o while do PHP pelo @foreach do Blade --}}
            @foreach($alunos as $aluno)
                <option value="{{ $aluno->id_aluno }}">{{ $aluno->nome_aluno }}</option>
            @endforeach
        </select>

        <label for="id_curso">Selecione o Curso</label>
        <select name="id_curso" id="id_curso" required>
            <option value="">Selecione</option>
            @foreach($cursos as $curso)
                <option value="{{ $curso->id_curso }}">{{ $curso->nome_cursos }}</option>
            @endforeach
        </select>

        <div class="button-group">
            <button type="submit" class="btn">Matricular</button>
            <a href="{{ route('matriculas.index') }}" class="btn-cancel">Cancelar</a>
        </div>
    </form>
</div>
@endsection