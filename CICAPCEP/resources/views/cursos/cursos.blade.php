@extends('layouts.app')

@section('content')

<!-- Controles de accesibilidad junto al botón Administrador -->
<div class="d-flex justify-content-end align-items-center gap-2 mt-2 me-3">
    <button id="toggleVoice" class="btn btn-sm btn-accessibility">
    <i class="bi bi-volume-up me-1"></i> Lectura Automática
</button>
    <button id="contrastToggle" class="btn btn-sm btn-accessibility">
        <i class="bi bi-contrast me-1"></i> Alto Contraste
    </button>
    <button id="fontIncrease" class="btn btn-sm btn-accessibility">
        <i class="bi bi-text-indent-left me-1"></i> A+
    </button>
    <button id="fontDecrease" class="btn btn-sm btn-accessibility">
        <i class="bi bi-text-indent-right me-1"></i> A-
    </button>
</div>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Listado de Cursos</h3>
        <form action="{{ route('cursos.buscar') }}" method="GET" class="d-flex mb-3">
            <input type="text" name="search" class="form-control me-2" placeholder="Buscar curso por nombre" value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-primary">Buscar</button>
        </form>
        <button type="button" class="btn btn-custom-primary" id="btn-nuevo-curso">Crear nuevo curso</button>
    </div>
    
    @if(request('search') && $cursos->isEmpty())
    <div class="alert" role="alert" style="color: purple; background-color: #f3e6ff; border-color: #d6b3ff;">
        No se encontraron cursos con ese nombre.
    </div>
    @endif
    
    <div class="table-responsive-custom">
        <table class="table table-custom table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                    <th>Ediciones</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                @foreach($cursos as $curso)
                <tr>
                    <td>{{ $curso->id_curso }}</td>
                    <td>{{ $curso->nombre_curso }}</td>
                    <td>{{ $curso->descripcion }}</td>
                    <td>
                        <button class="btn btn-custom-primary btn-editar-curso btn-sm"
                                data-curso='@json($curso)'
                                data-imagen="{{ $curso->foto->archivo->url ?? '' }}">
                                <i class="fas fa-edit me-1"></i>Editar
                        </button>
                        <button class="btn btn-custom-secondary btn-sm eliminar-evaluacion" data-id="{{ $curso->id_curso }}">
                            <i class="fas fa-trash-alt me-1"></i>Eliminar
                        </button>
                    </td>
                    <td>
                        <a href="{{ route('curso.ediciones', $curso->id_curso) }}" class="btn btn-custom-secondary btn-sm">
                            <i class="fas fa-layer-group me-1"></i>Ediciones
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="crearCursoModal" tabindex="-1" aria-labelledby="crearCursoModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="form-curso" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="_method" id="_method" value="POST">
      <input type="hidden" id="id_curso" name="id_curso">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="crearCursoModalLabel">Nuevo Curso</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nombre del Curso</label>
            <input type="text" class="form-control" id="nombre_curso" name="nombre_curso" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Imagen del Curso</label>
            <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
            <div class="mt-2">
              <img id="vista-previa" src="" style="max-width: 100%; display: none;">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </div>
    </form>
  </div>
</div>
<!-- Modal Curso -->

<style>
    .bg-morado {
        background-color: #751D65 !important;
    }

    .btn-accessibility {
        background-color: #751D65;
        color: white;
        border: 1px solid #5a1650;
        padding: 5px 10px;
        font-size: 0.9rem;
    }

    .btn-accessibility:hover {
        background-color: #5a1650;
        color: white;
    }

    .high-contrast {
        --bs-body-color: #000 !important;
        --bs-body-bg: #fff !important;
        filter: contrast(150%);
    }

    .high-contrast .card {
        border: 3px solid #000 !important;
        background-color: #fff !important;
    }

    .high-contrast .card-header {
        background-color: #000 !important;
        color: #fff !important;
    }

    .high-contrast .btn-custom-primary,
    .high-contrast .btn-custom-secondary {
        background-color: #000 !important;
        color: #fff !important;
        border: 2px solid #fff !important;
    }

    .font-large .btn,
    .font-large .card-title,
    .font-large .card-text,
    .font-large h3,
    .font-large td,
    .font-large th,
    .font-large label,
    .font-large input,
    .font-large textarea {
        font-size: 1.1rem;
    }

    .font-xlarge .btn,
    .font-xlarge .card-title,
    .font-xlarge .card-text,
    .font-xlarge h3,
    .font-xlarge td,
    .font-xlarge th,
    .font-xlarge label,
    .font-xlarge input,
    .font-xlarge textarea {
        font-size: 1.3rem;
    }

    .high-contrast .table {
        border: 2px solid #000 !important;
    }

    .high-contrast .table th,
    .high-contrast .table td {
        border: 2px solid #000 !important;
    }

    .high-contrast .modal-content {
        border: 3px solid #000 !important;
    }

    .high-contrast .alert {
        border: 2px solid #000 !important;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="//cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">

<script>
    $(document).ready(function () {
        const modal = $('#crearCursoModal');
        const form = $('#form-curso');
        const methodInput = $('#_method');
        const vistaPrevia = $('#vista-previa');
        const rutaImagenes = "{{ asset('storage') }}/";
    
        // Mostrar imagen seleccionada antes de subir
        $('#imagen').on('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    vistaPrevia.attr('src', e.target.result).show();
                };
                reader.readAsDataURL(file);
            }
        });

        // Crear curso
        $('#btn-nuevo-curso').on('click', function () {
            limpiarFormulario();
            $('#crearCursoModalLabel').text('Nuevo Curso');
            form.attr('action', '{{ route("admin.cursos.store") }}');
            methodInput.val('POST');
            modal.modal('show');
        });

        // Editar curso
        $('.btn-editar-curso').on('click', function () {
            let curso = $(this).data('curso');
            let imagen = $(this).data('imagen');

            limpiarFormulario();

            $('#crearCursoModalLabel').text('Editar Curso');
            $('#id_curso').val(curso.id_curso);
            $('#nombre_curso').val(curso.nombre_curso);
            $('#descripcion').val(curso.descripcion);

            methodInput.val('PUT');
            form.attr('action', `/admin/cursos/${curso.id_curso}`);

            if (imagen) {
                vistaPrevia.attr('src', rutaImagenes + imagen).show();
            }

            modal.modal('show');
        });

        // Envío del formulario
        form.submit(function (e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: form.attr('action'),
                method: methodInput.val() === 'PUT' ? 'POST' : 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    Swal.fire('¡Éxito!', response.message, 'success').then(() => {
                        modal.modal('hide');
                        location.reload();
                    });
                },
                error: function (xhr) {
                    Swal.fire('Error', xhr.responseJSON.message || 'Algo salió mal', 'error');
                }
            });
        });

        // Limpiar el formulario
        function limpiarFormulario() {
            form[0].reset();
            $('#id_curso').val('');
            methodInput.val('POST');
            vistaPrevia.hide().attr('src', '');
        }
    });
</script>

<script>
$(document).ready(function() {
    $('.eliminar-evaluacion').on('click', function(e) {
        e.preventDefault();
        const id = $(this).data('id');

        Swal.fire({
            title: '¿Estás seguro?',
            text: "Esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/admin/cursos/${id}`, // Ruta al controlador destroy
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Eliminado!',
                            text: response.message
                        }).then(() => {
                            // Recargar o redireccionar después de eliminar
                            window.location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo eliminar la evaluación.'
                        });
                    }
                });
            }
        });
    });
});
</script>

<script>
    let voiceEnabled = localStorage.getItem('voiceReading') !== 'false'; // activado por defecto

    document.getElementById('contrastToggle').addEventListener('click', function () {
        document.body.classList.toggle('high-contrast');
        localStorage.setItem('highContrast', document.body.classList.contains('high-contrast'));

        if (document.body.classList.contains('high-contrast')) {
            speak('Modo alto contraste activado');
            this.innerHTML = '<i class="bi bi-contrast me-1"></i> Bajo Contraste';
        } else {
            speak('Modo alto contraste desactivado');
            this.innerHTML = '<i class="bi bi-contrast me-1"></i> Alto Contraste';
        }
    });

    document.getElementById('fontIncrease').addEventListener('click', () => changeFontSize(1));
    document.getElementById('fontDecrease').addEventListener('click', () => changeFontSize(-1));

    document.getElementById('toggleVoice').addEventListener('click', () => {
        voiceEnabled = !voiceEnabled;
        localStorage.setItem('voiceReading', voiceEnabled);
        document.getElementById('toggleVoice').innerHTML = voiceEnabled
            ? '<i class="bi bi-volume-up me-1"></i> Lectura Automática'
            : '<i class="bi bi-volume-mute me-1"></i> Lectura Desactivada';
        speak(voiceEnabled ? 'Lectura automática activada' : 'Lectura automática desactivada');
    });

    function changeFontSize(direction) {
        const currentSize = localStorage.getItem('fontSize') || 0;
        let newSize = parseInt(currentSize) + direction;
        newSize = Math.max(-1, Math.min(2, newSize));

        document.body.classList.remove('font-large', 'font-xlarge');

        if (newSize === 1) {
            document.body.classList.add('font-large');
            speak('Tamaño de fuente aumentado');
        } else if (newSize === 2) {
            document.body.classList.add('font-xlarge');
            speak('Tamaño de fuente máximo');
        } else if (newSize === -1) {
            speak('Tamaño de fuente disminuido');
        } else {
            speak('Tamaño de fuente normal');
        }

        localStorage.setItem('fontSize', newSize);
    }

    function speak(text) {
        if (!voiceEnabled) return;
        if ('speechSynthesis' in window) {
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'es-ES';
            window.speechSynthesis.speak(utterance);
        }
    }

    function setupKeyboardNavigation() {
        const focusableElements = document.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
        let currentIndex = 0;

        focusableElements.forEach((element, index) => {
            element.setAttribute('tabindex', '0');

            element.addEventListener('focus', function () {
                if (voiceEnabled) {
                    let text = this.textContent || this.value || this.getAttribute('aria-label') || '';
                    if (text.trim() === '' && this.tagName === 'INPUT') {
                        text = this.placeholder || '';
                    }
                    if (text.trim() !== '') {
                        speak(text);
                    }
                }
            });

            element.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.click();
                }

                if (['ArrowRight', 'ArrowDown'].includes(e.key)) {
                    e.preventDefault();
                    currentIndex = (index + 1) % focusableElements.length;
                    focusableElements[currentIndex].focus();
                }

                if (['ArrowLeft', 'ArrowUp'].includes(e.key)) {
                    e.preventDefault();
                    currentIndex = (index - 1 + focusableElements.length) % focusableElements.length;
                    focusableElements[currentIndex].focus();
                }
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.altKey && e.key.toLowerCase() === 'c') {
                e.preventDefault();
                document.getElementById('contrastToggle').click();
            }
            if (e.altKey && (e.key === '+' || e.key === '=')) {
                e.preventDefault();
                document.getElementById('fontIncrease').click();
            }
            if (e.altKey && e.key === '-') {
                e.preventDefault();
                document.getElementById('fontDecrease').click();
            }
            if (e.altKey && e.key.toLowerCase() === 'v') {
                e.preventDefault();
                document.getElementById('toggleVoice').click();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (localStorage.getItem('highContrast') === 'true') {
            document.body.classList.add('high-contrast');
            document.getElementById('contrastToggle').innerHTML = '<i class="bi bi-contrast me-1"></i> Bajo Contraste';
        }

        const savedSize = localStorage.getItem('fontSize');
        if (savedSize === '1') {
            document.body.classList.add('font-large');
        } else if (savedSize === '2') {
            document.body.classList.add('font-xlarge');
        }

        voiceEnabled = localStorage.getItem('voiceReading') !== 'false';
        document.getElementById('toggleVoice').innerHTML = voiceEnabled
            ? '<i class="bi bi-volume-up me-1"></i> Lectura Automática'
            : '<i class="bi bi-volume-mute me-1"></i> Lectura Desactivada';

        setupKeyboardNavigation();
    });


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