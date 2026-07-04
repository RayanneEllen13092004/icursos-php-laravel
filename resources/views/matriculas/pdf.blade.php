<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Matrículas</title>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }
        .header-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            width: 200px;
            height: auto;
            margin-bottom: 15px;
        }
        h2.titulo-relatorio {
            text-align: center;
            color: #2c3e50;
            font-size: 22px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e0e0e0;
            margin-top: 20px;
        }
        th {
            background-color: #2ecc71;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
            padding: 10px 8px;
            border-bottom: 2px solid #27ae60;
            text-align: left;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        td.col-id {
            font-weight: bold;
            color: #555;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header-container">
        @if(isset($logoBase64) && $logoBase64)
            <img src="{{ $logoBase64 }}" class="logo" alt="Logo iCursos">
        @endif
        <h2 class="titulo-relatorio">Relatório Geral de Matrículas</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%" style="text-align: center;">ID</th>
                <th width="40%">Nome do Aluno</th>
                <th width="30%">Curso Matriculado</th>
                <th width="20%">Data</th>
            </tr>
        </thead>
        <tbody>
            @foreach($matriculas as $matricula)
                <tr>
                    <td class="col-id">#{{ $matricula->id_aluno_curso }}</td>
                    <td>{{ $matricula->nome_aluno }}</td>
                    <td>{{ $matricula->nome_curso }}</td>
                    <td>{{ date('d/m/Y', strtotime($matricula->created_at)) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 10px; color: #777; border-top: 1px solid #eee; padding-top: 5px;">
        Gerado em: {{ date('d/m/Y H:i') }} via Sistema iCursos
    </div>

</body>
</html>