@extends('layouts.app')

@section('content')
<style>
    /* Contenedor principal */
    .container {
        min-height: 100vh;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 10px 20px 40px 20px; /* margen arriba, abajo y lados */
    }

    /* Tarjeta blanca con bordes morados */
    .card {
        background-color: #fff;
        color: #751D65;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(117, 29, 101, 0.2);
        width: 100%;
        max-width: none;
        padding: 30px;
        font-weight: 600;
        border: 2px solid #751D65; /* borde morado */
    }

    /* Labels morados */
    label {
        color: #751D65;
        font-weight: 600;
    }

    /* Bordes morados para inputs y selects */
    input.form-control,
    select.form-select {
        border: 2px solid #751D65;
        border-radius: 6px;
        color: #751D65;
        font-weight: 600;
    }

    input.form-control:focus,
    select.form-select:focus {
        border-color: #a14bc3;
        box-shadow: 0 0 5px #a14bc3;
        outline: none;
        color: #751D65;
    }

    /* Botón registrar blanco con borde morado */
    button.btn-primary {
        background-color: white;
        color: #751D65;
        border: 2px solid #751D65;
        font-weight: 700;
        padding: 10px 30px;
        transition: all 0.3s ease;
        border-radius: 6px;
    }

    /* Hover del botón registrar: fondo morado, texto blanco */
    button.btn-primary:hover {
        background-color: #751D65;
        color: white;
    }

    /* Botón subir arriba: */
    #scrollTopBtn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background-color: #751D65;
        color: white;
        border: none;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        font-size: 28px;
        cursor: pointer;
        box-shadow: 0 4px 8px rgba(117, 29, 101, 0.4);
        display: none; /* oculto al inicio */
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s ease;
        z-index: 1000;
    }

    #scrollTopBtn:hover {
        background-color: #a14bc3;
    }

    /* Mensajes de error */
    .invalid-feedback strong {
        color: #751D65;
        font-weight: 600;
    }
</style>

<div class="container">
    <div class="col-md-12">
        <div class="mb-3 text-end">
    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-primary" style="border-color: #751D65; color: #751D65; font-weight: 600;">
        &#8592; Regresar
    </a>
</div>

        <div class="card">
            <div class="card-header">{{ isset($user) ? 'Actualizar información del usuario' : 'Crear nuevo usuario' }}</div>
            <div class="card-body">
                <form id="form-user">
                    @csrf
                    @if(isset($user))
                        @method('PUT')
                    @endif
                    <div class="row mb-3">
                        <div class="col">
                            <label for="name" class="form-label">{{ __('Nombre de usuario') }}</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', isset($user) ? $user->name : '') }}" required autocomplete="name" autofocus>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col">
                            <label for="matricula" class="form-label">{{ __('Matricula') }}</label>
                            <input id="matricula" type="text" class="form-control @error('matricula') is-invalid @enderror" name="matricula" value="{{ old('matricula', isset($user) ? $user->matricula : '') }}" required autocomplete="matricula" autofocus>
                            @error('matricula')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label for="email" class="form-label">{{ __('Correo') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', isset($user) ? $user->email : '') }}" required autocomplete="email">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                       <div class="col">
    <label for="password" class="form-label">{{ __('Contraseña') }}</label>
    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
    <small class="form-text text-muted">
        La contraseña debe tener al menos 8 caracteres, una letra mayúscula, una minúscula, un número y un carácter especial (@$!%*?&#).
    </small>
    @error('password')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

                        <div class="col">
                            <label for="password-confirm" class="form-label">{{ __('Confirmar Contraseña') }}</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col">
                            <label for="rol" class="form-label">Seleccione el rol</label>
                            <select id="rol" name="rol" class="form-select" required>
                                <option value="profesor">Profesor</option>
                                <option value="estudiante">Estudiante</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Register') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<button id="scrollTopBtn" title="Ir arriba">&#8679;</button>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#form-user').submit(function(event) {
        event.preventDefault();

        $.ajax({
            url: '{{ isset($user) ? route("actualizar.usuario", $user->id) : route("registrar.usuario") }}',
            type: '{{ isset($user) ? "PUT" : "POST" }}',
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire({
                    title: '¡Éxito!',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    limpiarFormulario();
                    window.location.href = "{{ route('admin.usuarios.index') }}";
                });
                $('#form-user')[0].reset();

            },
            error: function(xhr) {
                Swal.fire({
                    title: '¡Error!',
                    text: xhr.responseJSON.message || 'Hubo un problema al guardar la información',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });

    function limpiarFormulario() {
        $('#name').val('');
        $('#matricula').val('');
        $('#email').val('');
        $('#password').val('');
        $('#rol').val('');
    }

    // Botón scroll to top
    const scrollTopBtn = document.getElementById('scrollTopBtn');

    window.onscroll = function() {
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollTopBtn.style.display = 'flex';
        } else {
            scrollTopBtn.style.display = 'none';
        }
    };

    scrollTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    const passwordFeedback = document.createElement('div');
    passwordFeedback.classList.add('text-danger', 'mt-1');

    passwordInput.parentNode.appendChild(passwordFeedback);

    passwordInput.addEventListener('input', function () {
        const value = passwordInput.value;

        const lengthOK = value.length >= 8;
        const upperOK = /[A-Z]/.test(value);
        const lowerOK = /[a-z]/.test(value);
        const numberOK = /[0-9]/.test(value);
        const specialOK = /[@$!%*?&#]/.test(value);

        if (!lengthOK || !upperOK || !lowerOK || !numberOK || !specialOK) {
            passwordInput.classList.add('is-invalid');
            passwordFeedback.innerHTML = `
                La contraseña debe contener:
                <ul class="mb-0">
                    <li>${lengthOK ? '✅' : '❌'} Al menos 8 caracteres</li>
                    <li>${upperOK ? '✅' : '❌'} Una letra mayúscula</li>
                    <li>${lowerOK ? '✅' : '❌'} Una letra minúscula</li>
                    <li>${numberOK ? '✅' : '❌'} Un número</li>
                    <li>${specialOK ? '✅' : '❌'} Un carácter especial (@$!%*?&#)</li>
                </ul>
            `;
        } else {
            passwordInput.classList.remove('is-invalid');
            passwordInput.classList.add('is-valid');
            passwordFeedback.innerHTML = '';
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('password-confirm');

    const confirmFeedback = document.createElement('div');
    confirmFeedback.classList.add('text-danger', 'mt-1');
    confirmPasswordInput.parentNode.appendChild(confirmFeedback);

    function validateConfirmPassword() {
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (confirmPassword === '') {
            confirmPasswordInput.classList.remove('is-invalid', 'is-valid');
            confirmFeedback.innerHTML = '';
        } else if (password !== confirmPassword) {
            confirmPasswordInput.classList.add('is-invalid');
            confirmPasswordInput.classList.remove('is-valid');
            confirmFeedback.innerText = 'Las contraseñas no coinciden.';
        } else {
            confirmPasswordInput.classList.remove('is-invalid');
            confirmPasswordInput.classList.add('is-valid');
            confirmFeedback.innerText = '';
        }
    }

    passwordInput.addEventListener('input', validateConfirmPassword);
    confirmPasswordInput.addEventListener('input', validateConfirmPassword);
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
