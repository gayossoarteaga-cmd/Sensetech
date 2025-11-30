@extends('layouts.app')


@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-primary">Ediciones del curso: {{$curso->nombre_curso}}</h3>
        <a href="{{route('edicion.crear', $curso->id_curso)}}" class="btn btn-custom-primary" aria-label="Crear una nueva evaluacion">
            <i class="fas fa-plus me-2"></i>Crear una nueva edición
        </a>
    </div>
    <div class="table-responsive-custom">
        <table class="table table-custom table-bordered table-hover">
        <thead>
            <th>Numero de edición</th>
            <th>Fecha de inicio</th>
            <th>Fecha Fin</th>
        </thead>
        <tbody>
            @if($ediciones->isEmpty())
                <tr>
                    <td colspan="3"><h4 class="text-danger"><b>Este curso no tiene inscripciones</b></h4></td>
                </tr> 
            @else
            @foreach ($ediciones as $edicion)
            <tr>
                <td>{{ $edicion->numero_edicion}}</td>
                <td>{{ $edicion->fecha_inicio}}</td>
                <td>{{ $edicion->fecha_fin}}</td>
            
           </tr>
           @endforeach
           @endif
        </tbody>
        </table>
    </div>
</div>
@endsection