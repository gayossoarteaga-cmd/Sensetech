@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <!-- Datos de estudiante -->
    <div class="card mb-4">
        <div class="card-header">
            Datos del estudiante
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Nombre:</strong> {{ $estudiante->name }}</li>
                <li class="list-group-item"><strong>Matrícula:</strong> {{ $estudiante->matricula }}</li>
                <li class="list-group-item"><strong>Correo:</strong> {{ $estudiante->correo }}</li>
            </ul>
        </div>
    </div>

    <!-- Botones de acción -->
    <div class="mb-4">
        <a href="{{ route('admin.evaluacionestd.create', ['id_estudiante' => $estudiante->id]) }}" class="btn btn-success me-2">
            Inscribir Evaluación
        </a>
        <a href="{{ route('inscripciones.create', ['id_estudiante' => $estudiante->id]) }}" class="btn btn-primary me-2">
            Inscribir Curso
        </a>
        <a href="{{ route('descargas.estudiante', ['id_estudiante' => $estudiante->id]) }}" class="btn btn-info">
            Descargas del estudiante
        </a>
    </div>

    <!-- Cursos -->
    <h3>Cursos del estudiante</h3>
    @foreach($cursos as $curso)
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Curso:</strong> {{ $curso->edicionCurso->curso->nombre_curso }}</p>
            <p><strong>Edición:</strong> {{ $curso->edicionCurso->fecha_inicio }} - {{ $curso->edicionCurso->fecha_fin }}</p>
            <!-- Botón para subir documento -->
            <button class="btn btn-outline-primary" onclick="mostrarModal('curso', {{ $curso->id }})">
                Subir Documento
            </button>
            <!-- Ver Documentos -->
            <a href="{{ route('documentos.ver', ['id_origen' => $curso->id_inscripcion, 'tipo_origen' => 'curso']) }}" class="btn btn-outline-secondary">
                Ver Documentos
            </a>
        </div>
    </div>
    @endforeach

    <!-- Evaluaciones -->
    <h3>Evaluaciones del estudiante</h3>
    @foreach($evaluaciones as $evaluacion)
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Evaluación:</strong> {{ $evaluacion->evaluacion->nombre_evaluacion }}</p>
            <p><strong>Fecha realizada:</strong> {{ $evaluacion->fecha_realizada }}</p>
            <!-- Botón para subir documento -->
            <button class="btn btn-outline-primary" onclick="mostrarModal('evaluacion', {{ $evaluacion->id_evaluacion_estudiante }})">
                Subir Documento
            </button>
            <!-- Ver Documentos -->
            <a href="{{ route('documentos.ver', ['id_origen' => $evaluacion->id_evaluacion_estudiante, 'tipo_origen' => 'evaluacion']) }}" class="btn btn-outline-secondary">
                Ver Documentos
            </a>
        </div>
    </div>
    @endforeach
</div>

<!-- Modal para subir documento -->
<div class="modal fade" id="modalSubirDocumento" tabindex="-1" aria-labelledby="modalSubirDocumentoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formSubirDocumento" action="{{ route('documentos.subir') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id_estudiante" value="{{ $estudiante->id }}">
                <input type="hidden" id="id_origen" name="id_origen">
                <input type="hidden" id="tipo_origen" name="tipo_origen">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalSubirDocumentoLabel">Subir Documento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tipo_documento" class="form-label">Tipo de Documento</label>
                        <select name="tipo_documento" class="form-select" required>
                            <option value="Contrato">Certificación CICACEP</option>
                            <option value="Evaluación">Certificación SEP CONOCER</option>
                            <option value="Certificado">Carta de acreditación</option>
                            <option value="Certific">Carta de derechos</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="archivo" class="form-label">Seleccionar archivo</label>
                        <input type="file" name="archivo" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Subir Documento</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script para abrir el modal -->
<script>
    function mostrarModal(tipo, idOrigen) {
        document.getElementById('id_origen').value = idOrigen;
        document.getElementById('tipo_origen').value = tipo;

        // Abre el modal usando Bootstrap
        let modal = new bootstrap.Modal(document.getElementById('modalSubirDocumento'));
        modal.show();
    }



    document.addEventListener('keydown', function (e) {
  const focusable = Array.from(document.querySelectorAll(
    'a, button, input, textarea, select, [tabindex]:not([tabindex="-1"])'
  )).filter(el =>
    !el.disabled && el.offsetParent !== null
  );

  const index = focusable.indexOf(document.activeElement);

  if (e.key === 'ArrowDown' || e.key === 'ArrowRight') {
    e.preventDefault();
    const next = focusable[index + 1] || focusable[0];
    next.focus();
  }

  if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') {
    e.preventDefault();
    const prev = focusable[index - 1] || focusable[focusable.length - 1];
    prev.focus();
  }
});

</script>

@endsection
