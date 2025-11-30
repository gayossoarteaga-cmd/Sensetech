@extends('layouts.app')

@section('content')
<style>
    /* Colores personalizados */
    .btn-custom-secondary {
        background-color: #751D65;
        color: white;
        border: none;
    }
    .btn-custom-secondary:hover {
        background-color: #5a154d;
        color: white;
    }
    .btn-custom-primary {
        background-color: #0E4B74;
        color: white;
        border: none;
    }
    .btn-custom-primary:hover {
        background-color: #09334a;
        color: white;
    }

    /* Títulos con letras blancas */
    h2, h3, .card-header h2 {
        color: white;
    }

    /* Pero los títulos específicos "Cursos de ..." y "Evaluaciones de ..." en negro */
    #titulo-cursos, #titulo-evaluaciones {
        color: black !important;
    }

    /* Fondo morado para headers de card para resaltar */
    .card-header {
        background-color: #751D65;
    }

    /* Fondo azul oscuro para los contenedores de cursos y evaluaciones */
    .card {
        background-color: #0E4B74;
        color: white; /* texto blanco dentro de las cards */
        border: none;
    }

    /* Botones con letras blancas */
    .btn-outline-primary {
        color: white;
        border-color: white;
    }
    .btn-outline-primary:hover {
        background-color: #751D65;
        border-color: #751D65;
        color: white;
    }

    .btn-outline-secondary {
        color: white;
        border-color: white;
    }
    .btn-outline-secondary:hover {
        background-color: #0E4B74;
        border-color: #0E4B74;
        color: white;
    }

    /* Fondo del contenedor principal un poco oscuro para contraste */
    .container {
        background-color: #FFFFFF;
        padding: 20px;
        border-radius: 10px;
    }

    /* Modal custom */
    #modalSubirDocumento .modal-content {
        background-color: #0E4B74;
        color: white;
    }
    #modalSubirDocumento .form-label,
    #modalSubirDocumento label {
        color: white;
    }
    #modalSubirDocumento .form-select,
    #modalSubirDocumento input[type="file"],
    #modalSubirDocumento input[type="text"] {
        background-color: #751D65;
        color: white;
        border: 1px solid white;
    }
    #modalSubirDocumento .btn-success {
        background-color: #751D65;
        border: none;
        color: white;
    }
    #modalSubirDocumento .btn-success:hover {
        background-color: #5a154d;
    }
    #modalSubirDocumento .btn-secondary {
        background-color: #0E4B74;
        border: none;
        color: white;
    }
    #modalSubirDocumento .btn-secondary:hover {
        background-color: #09334a;
    }
</style>

<div class="container mt-4">
    <!-- Datos de estudiante -->
    <div class="card mb-4">
        <div class="card-header">
            <h2>Datos del estudiante</h2>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item bg-transparent text-white"><strong>Nombre:</strong> {{ $estudiante->name }}</li>
                <li class="list-group-item bg-transparent text-white"><strong>Matrícula:</strong> {{ $estudiante->matricula }}</li>
                <li class="list-group-item bg-transparent text-white"><strong>Correo:</strong> {{ $estudiante->email }}</li>
            </ul>
        </div>
    </div>

    <!-- Botones de acción -->
    <div class="mb-4">
        <a href="{{ route('admin.evaluacionestd.create', ['id_estudiante' =>$estudiante->estudiante->id_estudiante]) }}" class="btn btn-custom-secondary btn-sm">
            <h4>Inscribir Evaluación</h4>
        </a>
        <a href="{{ route('inscripciones.create', ['id_estudiante' =>$estudiante->estudiante->id_estudiante]) }}" class="btn btn-custom-primary btn-sm">
            <h4>Inscribir Curso</h4>
        </a>
    </div>

    <!-- Cursos -->
    <h3 id="titulo-cursos">Cursos de {{ $estudiante->name }}</h3>
    @if ($cursos->isEmpty())
        <div class="alert alert-warning">
            Aún no tiene cursos.
        </div>
    @else
    
    @foreach($cursos as $curso)
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Curso:</strong> {{ $curso->edicionCurso->curso->nombre_curso }}</p>
            <p><strong>Edición:</strong> {{ $curso->edicionCurso->fecha_inicio }} - {{ $curso->edicionCurso->fecha_fin }}</p>
            <!-- Botón para subir documento -->
            <button class="btn btn-outline-primary" onclick="mostrarModal('inscripcion', {{ $curso->id_inscripcion}})">
                <i class="fa-solid fa-upload"></i> Subir Documento
            </button>
            <!-- Ver Documentos -->
            <a href="{{ route('documentos.ver', ['nombre'=> $curso->edicionCurso->curso->nombre_curso,'id_estudiante' => $estudiante->estudiante->id_estudiante,'id_origen' => $curso->id_inscripcion, 'tipo_origen' => 'inscripcion']) }}" class="btn btn-outline-secondary">
                Ver Documentos
            </a>
        </div>
    </div>
    @endforeach
    @endif

    <!-- Evaluaciones -->
    <h3 id="titulo-evaluaciones">Evaluaciones de {{ $estudiante->name }}</h3>
    @if ($evaluaciones->isEmpty())
        <div class="alert alert-warning">
            Aún no tiene evaluaciones.
        </div>
    @else
    
    @foreach($evaluaciones as $evaluacion)
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Evaluación:</strong> {{ $evaluacion->evaluacion->nombre_evaluacion }}</p>
            <p><strong>Fecha realizada:</strong> {{ $evaluacion->fecha_realizada }}</p>
            <!-- Botón para subir documento -->
            <button class="btn btn-outline-primary" onclick="mostrarModal('evaluacion', {{ $evaluacion->id_evaluacion_estudiante }})">
                <i class="fa-solid fa-upload"></i> Subir Documento
            </button>
            <!-- Ver Documentos -->
            <a href="{{ route('documentos.ver', ['id_estudiante' => $estudiante->estudiante->id_estudiante, 'id_origen' => $evaluacion->id_evaluacion_estudiante, 'tipo_origen' => 'evaluacion']) }}" class="btn btn-outline-secondary">
                Ver Documentos
            </a>
        </div>
    </div>
    @endforeach
    @endif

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
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tipo_documento" class="form-label">Tipo de Documento</label>
                        <select name="tipo_documento" id="tipo_documento" class="form-select" onchange="mostrarInputOtro()" required>
                            <option value="Certificación CICACEP">Certificación CICACEP</option>
                            <option value="Certificación SEP CONOCER">Certificación SEP CONOCER</option>
                            <option value="Carta de acreditación">Carta de acreditación</option>
                            <option value="Carta de derechos">Carta de derechos</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                    <div id="inputOtroContainer" style="display: none; margin-top: 10px;">
                        <label for="otra_opcion">Especifica otra opción:</label>
                        <input type="text" name="otra_opcion" id="otra_opcion" placeholder="Escribe tu opción">
                    </div>

                    <div class="mb-3">
                        <label for="archivo" class="form-label">Seleccionar archivo</label>
                        <input type="file" class="form-control" id="archivo" name="archivo" accept=".pdf">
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
    // Mostrar input para agregar otro
    function mostrarInputOtro() {
        const select = document.getElementById('tipo_documento');
        const container = document.getElementById('inputOtroContainer');

        if (select.value === 'otro') {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
            document.getElementById('otra_opcion').value = '';
        }
    }

    // Mostrar modal y llenar campos ocultos según tipo y id
    function mostrarModal(tipo, idOrigen) {
        const modal = new bootstrap.Modal(document.getElementById('modalSubirDocumento'));
        document.getElementById('tipo_origen').value = tipo;
        document.getElementById('id_origen').value = idOrigen;
        mostrarInputOtro();  // para ocultar el campo otro si no es necesario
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
