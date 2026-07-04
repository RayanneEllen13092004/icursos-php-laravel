<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <title>iCursos</title>
        <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="//cdn.datatables.net/2.3.6/css/dataTables.dataTables.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    </head>

    <body>

        <header>
            <div class="container header-flex">
                <div class="logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('img/logo.png') }}" title="Logo" alt="Logo">
                    </a>
                </div>

                <nav class="menu">
                    <a href="{{ url('/cursos') }}">Cursos</a>
                    <a href="{{ url('/alunos') }}">Alunos</a>
                    <a href="{{ url('/matriculas') }}">Matrículas</a>

                    @if(session('nivel') == 'admin')
                        <a href="{{ url('/cadastrar_usuario') }}" class="btn btn-primary">Cadastrar Usuário</a>
                    @endif
            
                    <a href="{{ url('/perfil') }}" title="Meu Perfil">
                        <i class="fa-solid fa-user-gear"></i>
                    </a>

                    <a href="{{ url('/logout') }}" class="btn-logout">Sair
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </a>
                </nav>
            </div>
        </header>

        <div id="conteudo" class="container conteudo-principal">
            @yield('conteudo')
        </div>

        <footer>
            <div class="footer-center">
                <p>&copy; {{ date('Y') }} iCursos - Todos os direitos reservados.</p>
            </div>
        </footer>

    </body>
</html>