@extends('layouts.app')

@section('conteudo')

    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=1.2">

    @if (session('sucesso') === 'curso_excluido')
        <div class="toast toast-success" id="toast">
            <span>Curso excluído com sucesso!</span>
            <button onclick="fecharToast()">OK</button>
        </div>
    @endif

    @if (session('sucesso') === 'curso_editado')
        <div class="toast toast-success" id="toast">
            <span>Curso atualizado com sucesso!</span>
            <button onclick="fecharToast()">OK</button>
        </div>
    @endif

    @if (session('sucesso') === 'curso_adicionado')
        <div class="toast toast-success" id="toast">
            <span>Curso inserido com sucesso!</span>
            <button onclick="fecharToast()">OK</button>
        </div>
    @endif

    @if(session('erro'))
        <div class="alerta-erro">
            <i class="fa-solid fa-circle-exclamation"></i>
            <strong>Atenção:</strong> {{ session('erro') }}
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    
    <a href="{{ url('/cursos/inserir') }}" class="btn" style="background-color: #44b874; color: white;">
        + Inserir Novo Curso
    </a>
    
    <a href="{{ route('cursos.pdf') }}" target="_blank" class="btn" style="background-color: #59c3bc; color: white;">
        <i class="fa-solid fa-file-pdf"></i> Gerar Relatório PDF
    </a>

</div>

    <table id="cursos" class="tabela">
        <thead>
            <tr>
                <th>Nome do curso</th>
                <th>Carga horária</th>
                <th>Editar</th>
                <th>Deletar</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($cursos as $curso)
                <tr>
                    <td>{{ $curso->nome_cursos }}</td>
                    <td>{{ $curso->carga_horaria }}h</td>
                    <td>
                        <a href="/cursos/editar/{{ $curso->id_curso }}" class="btn-edit" title="Editar Curso">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                    </td> 

                    <td>
                        @can('admin')
                            <form action="{{ route('cursos.deletar', $curso->id_curso) }}" method="POST" style="display: inline-block;">
                                @csrf 
                                @method('DELETE') 
                                
                                <button type="submit" class="btn-delete" onclick="return confirm('Tem certeza que deseja excluir este curso?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn-delete" disabled style="opacity: 0.5; cursor: not-allowed;" title="Apenas administradores podem excluir">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        @endcan
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        const toast = document.getElementById('toast');

        function fecharToast() {
            toast.classList.add('hide');

            setTimeout(() => {
                toast.remove();
                history.replaceState(null, '', '/cursos');
            }, 400);
        }

        setTimeout(() => {
            if (toast) fecharToast();
        }, 4000);
    </script>

@endsection