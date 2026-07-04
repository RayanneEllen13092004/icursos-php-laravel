<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relatório de Cursos</title>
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
        }
        th {
            background-color: #2ecc71;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
            padding: 10px 8px;
            border-bottom: 2px solid #27ae60;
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
        @if($logoBase64)
            <img src="{{ $logoBase64 }}" class="logo" alt="Logo iCursos">
        @endif
        <h2 class="titulo-relatorio">Relatório de Cursos Disponíveis</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%" style="text-align: center;">ID do Curso</th>
                <th width="85%">Nome do Curso</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cursos as $curso)
                <tr>
                    <td class="col-id">#{{ $curso->id_curso }}</td>
                    <td>{{ $curso->nome_cursos }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 10px; color: #777; border-top: 1px solid #eee; padding-top: 5px;">
        Gerado em: {{ date('d/m/Y H:i') }} via Sistema iCursos
    </div>

</body>
</html>