@extends('layouts.app')

@section('content')


<div class="container mt-4">
    <!-- Esta es la vista para que el administrador vea los documentos de un estudiante puede ser de cursos o evaluaciones-->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 >
        Documentos  
        </h3>
        <a href="{{ url()->previous() }}" class="btn btn-custom-primary"><i class="fa-solid fa-arrow-left me-2"></i>Regresar</a>
    </div>
    @if ($documentos->isEmpty())
        <div class="alert alert-warning">
            No hay documentos disponibles.
        </div>
    @else
    <div class="table-responsive-custom">
        <table class="table table-custom table-bordered table-hover">
            <thead>
                <tr>
                    <th>Nombre del archivo</th>
                    <th>Tipo</th>
                    <th>Fecha de Subida</th>
                    <th>Estado</th>
                    <th>Ultima Descarga</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($documentos as $documento)
                    <tr>
                        <td>{{ $documento->archivo->nombre_archivo }}</td>
                        <td>{{ $documento->tipo_documento}}</td>
                        <td>{{ $documento->created_at}}</td>
                        <td style="background-color: {{ $documento->estado == 0 ? '#ffcccc' : '#ccffcc' }}; color: {{ $documento->estado == 0 ? '#000' : '#000' }}">
                            {{ $documento->estado == 0 ? 'Descarga Pendiente' : 'Descargado' }}
                        </td>
                        <td>{{ $documento->ultima_descarga}}</td>
                        
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

</div>
@endsection
