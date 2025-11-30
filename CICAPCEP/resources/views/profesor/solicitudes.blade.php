@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Solicitudes Aceptadas por el Admin</h3>
    </div>

    {{-- Mostrar mensaje si no hay resultados --}}
    @if(request('search') && $solicitudes->isEmpty())
        <div class="alert" role="alert" style="color: purple; background-color: #f3e6ff; border-color: #d6b3ff;">
            No se encontraron estudiantes con ese nombre.
        </div>
    @endif

    <div class="table-responsive-custom">
        <table class="table table-custom table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre del Estudiante</th>
                    <th>Curso Solicitado</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                @forelse($solicitudes as $solicitud)
                    <tr>
                        <td>{{ $solicitud->id }}</td>
                        <td>{{ $solicitud->estudiante->name ?? 'Desconocido' }}</td>
                        <td>{{ $solicitud->curso->nombre_curso ?? 'No disponible' }}</td>
                        <td>
                            @if(strtolower($solicitud->estado) === 'aceptado')
                                <span class="badge bg-success">{{ ucfirst($solicitud->estado) }}</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($solicitud->estado) }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.verunestudiante', $solicitud->estudiante->id) }}" class="btn btn-custom-secondary btn-sm">
                                <i class="fa-solid fa-eye me-2"></i> Inscribir
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted fst-italic">No hay solicitudes aceptadas pendientes por inscribir.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

