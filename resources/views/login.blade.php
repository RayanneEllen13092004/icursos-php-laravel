<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - iCursos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-login">
    <div class="login-container">
        <form action="{{ route('login.auth') }}" method="POST">@csrf
        
        <img src="{{ asset('img/logo.png') }}" alt="Logo">
        
        <label>Usuário:</label>
        <input type="text" name="name" placeholder="Nome do usuário" class="form-control" required>
        
        <label>Senha:</label>
        <input type="password" name="password" placeholder="Digite a senha" class="form-control" required>

        <input type="submit" value="Entrar" class="btn">

        {{-- Tratamento de erros do Laravel --}}
        @if($errors->any())
            <div class="alert-error" style="margin-top: 15px; color: red;">
                Usuário ou senha inválidos.
            </div>
        @endif
    </form>
    </div>
</body>
</html>