@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 >Listado de Evaluaciones</h3>
        
           
    </div>
    <div class="table-responsive-custom">
        <table class="table table-custom table-bordered table-hover">
            <thead>
                <tr>
                    <th>Nombre de usuario</th>
                    <th>Matricula</th>
                    <th>Correo</th>
                    <th colspan="2">Acciones</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                @foreach($estudiantes as $estudiante)
                <tr>
                    <td>{{ $estudiante->name }}</td>
                    <td>{{ $estudiante->matricula}}</td>
                    <td>{{ $estudiante->email}}</td>
                    <td>
                        <a href="{{ route('admin.verunestudiante', $estudiante->id) }}"  class="btn btn-custom-secondary btn-sm"><i class="fa-solid fa-eye  me-2"></i>Ver Estudiante</a>
                        
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
   
    


<div class="container mt-4">
    <div class="table-responsive ">
    <table class="table table-bordered mt-4  table-hover  border border-primary">
    
    
</table>
    </div>

    
</div>
@endsection