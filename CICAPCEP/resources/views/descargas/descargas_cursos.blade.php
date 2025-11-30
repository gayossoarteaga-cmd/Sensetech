@extends('layouts.app')
    <!--Aqui va la info de las descargas de todos los cursos y evaluaciones-->
@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-primary">Descargas de los cursos</h3>
        <a href="{{route('admin.descargas.index')}}" class="btn btn-custom-primary" aria-label="Crear una nueva evaluacion">
        <i class="fa-solid fa-arrow-left me-2"></i>Regresar
        </a>
        <a href="{{route('cursos.pdf')}}"class="btn btn-custom-secondary" target="_blank"><i class="fa-solid fa-file-pdf me-2"></i></i>Descargar</a>
    </div>
    <div class="table-responsive-custom">
        <table class="table table-custom table-bordered table-hover">
            <thead>
                <tr>
                    <th>Nombre del curso</th>
                    <th>Edición</th>
                    <th>Todos los documentos</th>
                    <th>Documentos asignados</th>
                    <th>Descargas</th>
                </tr>
            </thead>
            <tbody tbody class="table-group-divider">
                @foreach ($resumenEdiciones as $item)
                    <tr>
                        <td>{{ $item['curso'] }}</td>
                        <td>{{ $item['fecha_inicio'] }} a {{ $item['fecha_fin'] }}</td>
                        <td>{{ $item['total'] }}</td>
                        <td>{{ $item['asignados'] }}</td>
                        <td>{{ $item['descargados'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection




