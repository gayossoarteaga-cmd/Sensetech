@extends('layouts.app')


@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-primary">Descargas del estudiante</h3>
    </div>
    <!--tabla para cursos-->
    <div class="table-responsive-custom">
        <table class="table table-custom table-bordered table-hover">
        <thead>
            <tr>
                <th colspan="6">Cursos</th>
            </tr>
                <th>Nombre del curso</th>
                <th>Edición</th>
                <th>Nombre del archivo</th>
                <th>Tipo</th>
                <th colspan="2">Descargado</th>
            </thead>
            <tbody>
            @if($documentosCurso->isEmpty())
            <tr>
                <td colspan="5"> <i class="fa-solid fa-folder-open me-1"></i><h5 class="text-danger">No tiene documentos</h5></td>
            </tr>
              @else
                @foreach ($documentosCurso as $documentoCurso)
                <tr>
                    <td>{{ $documentoCurso->nombre_curso}}</td>
                    <td>{{ $documentoCurso->edicion}}</td>
                    <td>{{ $documentoCurso->nombre_archivo}}</td>
                    <td>{{ $documentoCurso->tipo}}</td>
                    <td style="background-color: {{ $documentoCurso->estado == 0 ? '#ffcccc' : '#ccffcc' }}; color: {{ $documentoCurso->estado == 0 ? '#000' : '#000' }}">
                            {{ $documentoCurso->estado == 0 ? 'Descarga Pendiente' : 'Descargado' }}
                        </td>
                    <td>{{ $documentoCurso->ultima_descarga}}</td>
                </tr>
                @endforeach
            @endif
            </tbody>
        </table>
    </div>
    <!--tabla para cursos-->
    <!--tabla para evaluaciones-->
    <div class="table-responsive-custom">
        <table class="table table-custom table-bordered table-hover">
        <thead>
            <tr>
                <th colspan="6">Evaluaciones</th>
            </tr>
            <tr>
            <th>Nombre de la evaluacion</th>
                <th>Fecha realizada</th>
                <th>Nombre del archivo</th>
                <th>Tipo</th>
                <th colspan="2">Descargado</th>
            </tr>
        </thead>
            <tbody>
            @if($documentosEvaluacion->isEmpty())
            <tr>
                <td colspan="5"> <i class="fa-solid fa-folder-open me-1"></i><h5 class="text-danger">No tiene documentos</h5></td>
            </tr>
              @else
                @foreach ($documentosEvaluacion as $documentoEvaluacion)
                <tr>
                    <td>{{ $documentoEvaluacion->nombre_evaluacion}}</td>
                    <td>{{ $documentoEvaluacion->fecha_realizada}}</td>
                    <td>{{ $documentoEvaluacion->nombre_archivo}}</td>
                    <td>{{ $documentoEvaluacion->tipo}}</td>
                    <td style="background-color: {{ $documentoEvaluacion->estado == 0 ? '#ffcccc' : '#ccffcc' }}; color: {{ $documentoEvaluacion->estado == 0 ? '#000' : '#000' }}">
                            {{ $documentoEvaluacion->estado == 0 ? 'Descarga Pendiente' : 'Descargado' }}
                        </td>
                    <td>{{ $documentoEvaluacion->ultima_descarga}}</td>
                </tr>
                @endforeach
            @endif
            </tbody>
        </table>
    </div>
    <!--tabla para evaluaciones-->
</div>
@endsection
