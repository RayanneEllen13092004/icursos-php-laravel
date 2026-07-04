@extends('layouts.app')

@section('conteudo')

<link rel="stylesheet" href="{{ asset('css/style.css') }}?v=1.2">

<div class="form-box">
    <h1>Inserir Novo Curso</h1>

    <form method="POST" action="/cursos/salvar">        
        @csrf 
        
        <label for="nome_curso">Nome do curso</label>
        <input type="text" id="nome_curso" name="nome_curso" placeholder="Ex: Curso de PHP" required>

        <label for="carga_horaria">Carga horária</label>
        <input type="number" id="carga_horaria" name="carga_horaria" placeholder="Ex: 40" required>

        <div class="button-group">
            <button type="submit" class="btn">Inserir Curso</button>
            <a href="/cursos" class="btn-cancel">Cancelar</a>
        </div>
        
    </form>
</div>

@endsection