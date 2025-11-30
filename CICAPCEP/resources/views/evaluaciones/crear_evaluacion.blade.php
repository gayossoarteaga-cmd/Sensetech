@extends('layouts.app')

@section('content')
<style>
    .card {
        background-color: #fff;
        border-radius: 1rem;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        padding: 1.5rem;
    }

    .form-control {
        border: 2px solid #751D65;
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #A64C93;
    }

    .btn-custom-secondary {
        background-color: #751D65;
        color: white;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-custom-secondary:hover {
        background-color: white;
        color: #751D65;
        border: 2px solid #751D65;
    }

    #scroll-top {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #751D65;
        color: white;
        border: none;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        font-size: 24px;
        cursor: pointer;
        z-index: 999;
        transition: background-color 0.3s ease;
    }

    #scroll-top:hover {
        background-color: #A64C93;
    }
</style>

<div class="container mt-4">
    <!-- Botón Regresar -->
    <div class="mb-2 text-end">
        <a href="{{ route('admin.evaluaciones.index') }}" class="btn btn-outline-primary"
            style="border-color: #751D65; color: #751D65; font-weight: 600;">
            &#8592; Regresar
        </a>
    </div>

    <div class="card mt-2">
        <form id="form-evaluacion">
            @csrf
            @if(isset($evaluacion))
                @method('PUT')
            @endif

            <div class="card-header">
                <h3 class="text-center">{{ isset($evaluacion) ? 'Actualizar información' : 'Nueva Evaluación' }}</h3>
            </div>

            <div class="card-body">
                <div class="mb-2">
                    <label for="nombre" class="form-label">Nombre de la evaluación</label>
                    <input type="text" class="form-control" id="nombre_evaluacion" name="nombre_evaluacion"
                        value="{{ $evaluacion->nombre_evaluacion ?? '' }}" required>
                </div>

                <div class="mb-2">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" required>{{ $evaluacion->descripcion ?? '' }}</textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-custom-secondary btn-sm">
                        {{ isset($evaluacion) ? 'Actualizar' : 'Guardar' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Botón flotante para subir -->
<button id="scroll-top" onclick="scrollToTop()">↑</button>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#form-evaluacion').submit(function(event) {
        event.preventDefault();

        $.ajax({
            url: '{{ isset($evaluacion) ? route("admin.evaluaciones.update", $evaluacion->id_evaluacion) : route("admin.evaluaciones.store") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire({
                    title: '¡Éxito!',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    limpiarFormulario();
                    window.location.href = "{{ route('admin.evaluaciones.index') }}";
                });
                $('#form-evaluacion')[0].reset();
            },
            error: function(xhr) {
                Swal.fire({
                    title: '¡Error!',
                    text: xhr.responseJSON.message || 'Hubo un problema al guardar la evaluación',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });

    function limpiarFormulario() {
        $('#nombre_evaluacion').val('');
        $('#descripcion').val('');
    }

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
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
