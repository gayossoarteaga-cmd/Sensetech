@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <form id="form-curso">
                @csrf
                @if(isset($curso))
                    @method('PUT')
                @endif
                <div class="card-header">
                    <h3>{{ isset($curso) ? 'Actualizar información' : 'Nuevo Curso' }}</h3>
                </div>
                <div  class="card-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label "><h4>Nombre del curso</h4></label>
                        <input type="text" class="form-control form-control-lg" id="nombre_curso" name="nombre_curso" value="{{ $curso->nombre_curso ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label"><h4>Descripción</h4></label>
                        <textarea class="form-control form-control-lg" id="descripcion" name="descripcion" required>{{ $curso->descripcion ?? '' }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-custom-secondary btn-sm"><h4>{{ isset($curso) ? 'Actualizar' : 'Guardar' }}</h4></button>
                </div>  
        </form>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#form-curso').submit(function(event) {
        event.preventDefault();

        $.ajax({
            url: '{{ isset($curso) ? route("admin.cursos.update", $curso->id_curso) : route("admin.cursos.store") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire({
                    title: '¡Éxito!',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    // Redirigir a una vista específica después de un registro exitoso
                    limpiarFormulario();
                    window.location.href = "{{ route('admin.cursos.index') }}";
                });
                $('#form-curso')[0].reset();
                
            },
            error: function(xhr) {
                Swal.fire({
                    title: '¡Error!',
                    text: xhr.responseJSON.message || 'Hubo un problema al guardar el curso',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });
    function limpiarFormulario() {
    $('#curso_id').val('');
    $('#nombre_curso').val('');
    $('#descripcion').val('');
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