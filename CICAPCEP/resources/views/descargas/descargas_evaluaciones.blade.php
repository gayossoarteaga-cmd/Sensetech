@extends('layouts.app')
    <!--Aqui va la info de las descargas de todos los cursos y evaluaciones-->
@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-primary">Listado de Evaluaciones</h3>
        <a href="{{route('admin.descargas.index')}}"class="btn btn-custom-primary"><i class="fa-solid fa-arrow-left me-2"></i>Regresar</a>
        <a href="{{route('evaluaciones.pdf')}}"class="btn btn-custom-secondary" target="_blank"><i class="fa-solid fa-file-pdf me-2"></i></i>Descargar</a>
    </div>
    <div class="table-responsive-custom">
    <table class="table table-custom table-bordered table-hover">
            <thead>
                <tr>
                    <th>Nombre de evaluación</th>
                    <th>Fecha realizada</th>
                    <th>Todos los documentos</th>
                    <th>Documentos asignados</th>
                    <th>Descargas</th>
                </tr>
            </thead>
           
            <tbody tbody class="table-group-divider">
            @foreach ($resumenEvaluaciones as $resumen)
                <tr>
                    <td>{{ $resumen['evaluacion'] }}</td>
                    <td>{{ $resumen['fecha_realizada'] ?? 'Fecha no disponible' }}</td>
                    <td>{{ $resumen['total'] }}</td>
                    <td>{{ $resumen['asignados'] }}</td>
                    <td>{{ $resumen['descargados'] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>


<div class="container mt-4">
    <!--Descargas Evaluaciones-->
    <div>
        
       
    </div>
</div>

@endsection