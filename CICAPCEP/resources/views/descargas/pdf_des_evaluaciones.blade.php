<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Descargas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #00496d;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header img {
            width: 60px;
            height: 60px;
        }
        .header .date {
            font-size: 16px;
            color: #00496d;
            font-weight: bold;
        }
        h2 {
            text-align: center;
            color: #6a205c;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #00496d;
            color: white;
        }
        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tbody tr:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>

    <div class="header">
    <img src="{{ asset('img/cur.png') }}" alt="Logo" width="50px" height="50px">
    <div class="date">{{ \Carbon\Carbon::now()->format('d/m/Y') }}</div>
    </div>

    <h2>Lista de Descargas de Evaluaciones</h2>

    <table>
        <thead>
            <tr>
                <th>Nombre de la evaluación</th>
                <th>Fecha realizada</th>
                <th>Todos los documentos</th>
                <th>Documentos asignados</th>
                <th>Descargas</th>
            </tr>
        </thead>
        @foreach ($resumenEvaluaciones as $resumen)
                <tr>
                    <td>{{ $resumen['evaluacion'] }}</td>
                    <td>{{ $resumen['fecha_realizada'] ?? 'Fecha no disponible' }}</td>
                    <td>{{ $resumen['total'] }}</td>
                    <td>{{ $resumen['asignados'] }}</td>
                    <td>{{ $resumen['descargados'] }}</td>
                </tr>
         @endforeach
    </table>

</body>
</html>
