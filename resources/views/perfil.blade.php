@extends('layouts.app')

@section('conteudo')
<div class="container-perfil">
    <h2 class="titulo-sessao">Meu Perfil</h2>

    <div class="card-perfil">
        <form action="{{ url('/perfil/senha') }}" method="POST">
            @csrf
            
            <label>Usuário:</label>
            <input type="text" value="Administrador" disabled class="form-control-disabled">
            
            <label>Nova Senha:</label>
            <input type="password" name="nova_senha" required placeholder="Digite a nova senha" class="form-control">
            
            <label>Confirmar Nova Senha:</label>
            <input type="password" name="confirmar_senha" required placeholder="Repita a nova senha" class="form-control">

            <div class="botoes-lado-a-lado">
                <button type="submit" class="btn">Atualizar Senha</button>
                
                <a href="{{ url('/') }}" class="btn-cancelar">Cancelar</a>
            </div>
        </form>

        @if(session('erro'))
            <div style="color: red; margin-top: 10px;">{{ session('erro') }}</div>
        @endif

        @if(session('sucesso'))
            <div style="color: green; margin-top: 10px;">{{ session('sucesso') }}</div>
        @endif
    </div>
</div>
@endsection