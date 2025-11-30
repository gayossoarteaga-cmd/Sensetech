@extends('layouts.app')

@section('content')
<style>
    /* Contenedor con fondo blanco y bordes redondeados */
    .container {
        background-color: #FFFFFF;
        padding: 20px;
        border-radius: 10px;
        margin-top: 20px;
        color: #000; /* texto negro para contenido general */
    }

    /* Etiquetas y textos */
    label, p, h1 {
        color: #0E4B74; /* azul oscuro para títulos y etiquetas */
    }

    /* Select con borde y color personalizado */
    select.form-control {
        background-color: #751D65;
        color: white;
        border: 1px solid #751D65;
    }
    select.form-control option {
        color: black; /* opciones en negro para legibilidad */
    }
    select.form-control:focus {
        border-color: #0E4B74;
        box-shadow: 0 0 0 0.2rem rgba(14, 75, 116, 0.25);
        outline: none;
    }

    /* Botón primario morado */
    .btn-primary {
        background-color: #751D65;
        border: none;
        color: white;
        font-weight: bold;
    }
    .btn-primary:hover {
        background-color: #5a154d;
        color: white;
    }

    /* Espaciado entre campos */
    .mb-3 {
        margin-bottom: 1rem;
    }
</style>

<div class="container">
    <h1>Crear Inscripción</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Datos de estudiante -->
    <div class="mb-4">
        <h1>{{ $estudiante->name }}</h1>
        <p>ID: {{ $estudiante->id_estudiante }}</p>
        <p>{{ $estudiante->matricula }}</p>
    </div>

    <form action="{{ route('inscripciones.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_estudiante" value="{{ $estudiante->id_estudiante }}">

        <!-- Combo para seleccionar el curso -->
        <div class="mb-3">
            <label for="id_curso" class="form-label">Curso</label>
            <select name="id_curso" id="id_curso" class="form-control" required>
                <option value="">Seleccione un curso</option>
                @foreach ($cursos as $curso)
                    <option value="{{ $curso->id_curso }}">{{ $curso->nombre_curso }}</option>
                @endforeach
            </select>
        </div>

        <!-- Combo para seleccionar la edición -->
        <div class="mb-3">
            <label for="id_edicion_curso" class="form-label">Edición del Curso</label>
            <select name="id_edicion_curso" id="id_edicion_curso" class="form-control" required>
                <option value="">Seleccione una edición</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Guardar Inscripción</button>
    </form>
</div>

<script>
    document.getElementById('id_curso').addEventListener('change', function () {
        const cursoId = this.value;
        const edicionSelect = document.getElementById('id_edicion_curso');

        // Limpiar opciones anteriores
        edicionSelect.innerHTML = '<option value="">Seleccione una edición</option>';

        if (cursoId) {
            fetch(`/admin/ediciones/${cursoId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(edicion => {
                        const option = document.createElement('option');
                        option.value = edicion.id_edicion_curso;
                        option.textContent = `Inicio: ${edicion.fecha_inicio} - Fin: ${edicion.fecha_fin}`;
                        edicionSelect.appendChild(option);
                    });
                });
        }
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
