@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <form id="form-ed-curso">
                @csrf
                <div class="card-header">
                    <h1>Nueva Edición del curso {{ $curso->nombre_curso }}</h1>
                </div>
                <div  class="card-body">
                <div class="mb-3">
                    <input type="hidden" id="id_curso" name="id_curso" value="{{$curso->id_curso}}">
                    <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                </div>
                <div class="mb-3">
                    <label for="fecha_fin" class="form-label">Fecha Fin</label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                </div>
                    <button type="submit" class="btn btn-custom-secondary btn-sm"><h4>{{'Guardar'}}</h4></button>
                </div>  
        </form>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#form-ed-curso').submit(function(event) {
        event.preventDefault();

        $.ajax({
            url: '{{ route("crear.edicion") }}',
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
                $('#form-ed-curso')[0].reset();
                
            },
            error: function(xhr) {
                Swal.fire({
                    title: '¡Error!',
                    text: xhr.responseJSON.message || 'Hubo un problema al guardar la edición del curso',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });
    function limpiarFormulario() {
    $('#fecha_inicio').val('');
    $('#fecha_fin').val('');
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