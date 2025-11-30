@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">Estudiantes Aceptados</h2>

    @if($solicitudes->isEmpty())
        <div class="alert alert-info text-center">
            No hay solicitudes aceptadas.
        </div>
    @else
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nombre del Estudiante</th>
                    <th>Curso</th>
                    <th>Edición</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($solicitudes as $inscripcion)
                    <tr>
                        <td>{{ $inscripcion->estudiante->nombre ?? 'N/A' }}</td>
                        <td>{{ $inscripcion->edicionCurso->curso->nombre ?? 'N/A' }}</td>
                        <td>{{ $inscripcion->edicionCurso->nombre_edicion ?? 'N/A' }}</td>
                        <td>
                            <form method="POST" action="{{ route('inscripciones.inscribirCurso', $inscripcion->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary">Inscribir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
