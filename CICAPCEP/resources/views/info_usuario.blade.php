@extends('layouts.app')
@section('content')

<style>
    :root {
        --morado-principal: #751D65;
        --azul-acento: #0E4B74;
        --morado-hover: #5B154F;
    }

    .card-header {
        background-color: var(--morado-principal);
        color: white;
        text-align: center;
    }
    .btn-custom-primary {
        background-color: var(--morado-principal);
        color: white;
        border: none;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    .btn-custom-primary:hover {
        background-color: var(--morado-hover);
        color: white;
    }
    .profile-image {
        width: 220px;
        height: 220px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 0 15px rgba(117, 29, 101, 0.5);
    }
    .image-container {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="container mt-5">
    <div class="card mb-4 shadow">
        <div class="card-header">
            <h2 class="mb-0">Datos del Usuario</h2>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item"><strong>Nombre:</strong> {{ $usuario->user->name }}</li>
                <li class="list-group-item"><strong>Matrícula:</strong> {{ $usuario->user->matricula }}</li>
                <li class="list-group-item"><strong>Correo:</strong> {{ $usuario->user->email }}</li>
            </ul>

            <div class="image-container">
                @if ($user->foto && $user->foto->archivo)
                <img src="{{ asset('storage/imagenes/' . $user->foto->archivo->url) }}" 
                         alt="Foto de perfil" 
                         class="img-fluid profile-image">
                @else
                    <img src="{{ asset('storage/imagenes/avatar.png') }}" 
                         alt="Sin foto disponible" 
                         class="img-fluid profile-image mb-2">
                    <h5 class="text-muted">Sin foto</h5>
                    <button type="button" class="btn btn-custom-primary" id="btn-subir-foto">Agregar foto</button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="subirfotoModal" tabindex="-1" aria-labelledby="subirfotoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-foto" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="subirfotoModalLabel">Subir foto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <input type="file" class="form-control mb-2" id="imagen" name="imagen" accept="image/*">
                    <div class="text-center">
                        <img id="vista-previa" src="" style="max-width: 100%; display: none;" class="rounded shadow">
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        const modal = $('#subirfotoModal');
        const form = $('#form-foto');
        const vistaPrevia = $('#vista-previa');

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

        $('#btn-subir-foto').on('click', function () {
            $('#subirfotoModalLabel').text('Subir Foto');
            form.attr('action', '{{ route("usuario.foto.store") }}');
            modal.modal('show');
        });

        form.submit(function (e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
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
