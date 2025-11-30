@extends('layouts.app')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

<!-- Controles de accesibilidad visibles -->
<div class="accessibility-controls" style="position: fixed; top: 10px; right: 10px; z-index: 1000; display: flex; gap: 10px;">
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

<div class="container py-3" style="min-height: 90vh;">
  <div class="row d-flex justify-content-center align-items-center h-100">
    <div class="col col-xl-10">
      <div class="card" style="border-radius: 1rem;">
        <div class="row g-0">
          <div class="col-md-6 col-lg-5 d-none d-md-block">
            <img src="{{ asset('img/inicio_cicacep.png') }}" alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" />
          </div>
          <div class="col-md-6 col-lg-7 d-flex align-items-center">
            <div class="card-body p-4 p-lg-5 text-black">
              @if ($errors->any())
              <div class="alert alert-danger d-flex align-items-center gap-2 shadow-sm p-3 mb-4 rounded" role="alert">
                <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.5rem;"></i>
                <div class="flex-grow-1 text-center">
                  <strong>{{ $errors->first() }}</strong>
                </div>
              </div>
              @endif

              <form action='{{route("login")}}' method="post" id="loginForm">
                @csrf
                <div class="text-center mb-4">
                  <img src="{{ asset('img/cicacep.gif') }}" alt="cicacep" width="40" height="40" class="mb-2">
                  <h1 class="fw-bold mb-1" style="font-size: 1.8rem;">CICACEP EviTrack</h1>
                  <p class="text-muted" style="font-size: 1rem;"><em>Sistema Web Para Descarga de Evidencias Documentales</em></p>
                </div>

                <h3 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Inicia sesión en tu cuenta</h3>

                <div class="form-outline mb-4">
                  <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label" for="matricula"><h4>Matrícula</h4></label>
                    <button type="button" class="btn btn-sm btn-outline-secondary listen-btn" data-target="matricula" title="Escuchar matrícula">
                      <i class="bi bi-volume-up"></i>
                    </button>
                  </div>
                  <div class="input-group">
                    <input type="text" id="matricula" class="form-control form-control-lg" name="matricula" tabindex="1"/>
                    <span class="input-group-text bg-transparent border-0">
                      <i class="bi bi-person-fill text-secondary"></i>
                    </span>
                  </div>
                  <small id="matriculaHelp" class="form-text text-muted">Ingresa tu número de matrícula</small>
                </div>

                <div class="form-outline mb-4">
                  <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label" for="password"><h4>Contraseña</h4></label>
                    <button type="button" class="btn btn-sm btn-outline-secondary listen-btn" data-target="password" title="Escuchar contraseña">
                      <i class="bi bi-volume-up"></i>
                    </button>
                  </div>
                  <div class="input-group">
                    <input type="password" id="password" class="form-control form-control-lg" name="password" tabindex="2"/>
                    <span class="input-group-text bg-transparent border-0">
                      <i class="bi bi-lock-fill text-secondary"></i>
                    </span>
                  </div>
                  <small id="passwordHelp" class="form-text text-muted">Ingresa tu contraseña</small>
                </div>

                <div class="pt-1 mb-4 d-flex gap-3">
                  <button class="btn btn-custom-primary btn-sm" type="submit" tabindex="3"><h4 class="m-0">Login</h4></button>
                  <a href="{{ route('password.forgot') }}" class="btn btn-outline-secondary btn-sm align-self-center" tabindex="4">
                    <h6 class="m-0">¿Olvidaste tu contraseña?</h6>
                  </a>
                </div>

                <a href="/politicas" class="small text-muted" tabindex="5">Políticas de privacidad</a>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Flecha para volver arriba -->
<button id="btnScrollTop" style="position: fixed; bottom: 20px; right: 20px; background-color: #751D65; border: none; border-radius: 50%; width: 50px; height: 50px; color: white; font-size: 24px; cursor: pointer; display: none; align-items: center; justify-content: center; z-index: 1000;" title="Subir arriba" aria-label="Volver al inicio de la página" tabindex="6">
  &#8679;
</button>

<!-- Redes sociales -->
<div class="text-center mt-4">
  <h5>Síguenos en redes sociales</h5>
  <div class="d-flex justify-content-center gap-4 fs-3 mt-2">
    <a href="mailto:cicacep.oficial@gmail.com" target="_blank" class="text-decoration-none text-dark" title="Envíanos un correo" aria-label="Enviar correo" tabindex="7">
      <i class="bi bi-envelope-fill"></i>
    </a>
    <a href="https://www.facebook.com/cicacepmx?locale=es_LA" target="_blank" class="text-decoration-none text-primary" title="Facebook" aria-label="Visitar Facebook" tabindex="8">
      <i class="bi bi-facebook"></i>
    </a>
    <a href="https://www.instagram.com/cicacep/" target="_blank" class="text-decoration-none text-danger" title="Instagram" aria-label="Visitar Instagram" tabindex="9">
      <i class="bi bi-instagram"></i>
    </a>
    <a href="http://www.cicacep.com.mx/" target="_blank" class="text-decoration-none text-secondary" title="Sitio web" aria-label="Visitar sitio web" tabindex="10">
      <i class="bi bi-globe"></i>
    </a>
  </div>
</div>

<!-- Estilos -->
<style>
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
  }
  .high-contrast .card,
  .high-contrast .form-control,
  .high-contrast .input-group-text,
  .high-contrast .btn-custom-primary {
    background-color: #fff !important;
    color: #000 !important;
    border: 2px solid #000 !important;
  }
  .high-contrast .alert-danger {
    background-color: #ffdddd !important;
    border: 2px solid #ff0000 !important;
    color: #000 !important;
  }
  .font-large .form-control,
  .font-large .form-label,
  .font-large .btn,
  .font-large h1,
  .font-large h4,
  .font-large h5 {
    font-size: 1.1rem !important;
  }
  .font-xlarge .form-control,
  .font-xlarge .form-label,
  .font-xlarge .btn,
  .font-xlarge h1,
  .font-xlarge h4,
  .font-xlarge h5 {
    font-size: 1.3rem !important;
  }
</style>

<!-- Scripts -->
<script>
  let voiceEnabled = localStorage.getItem('voiceReading') !== 'false';

  function speak(text) {
    if (!voiceEnabled) return;
    if ('speechSynthesis' in window) {
      const utterance = new SpeechSynthesisUtterance(text);
      utterance.lang = 'es-ES';
      window.speechSynthesis.speak(utterance);
    }
  }

  document.querySelectorAll('.listen-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const target = document.getElementById(btn.dataset.target);
      if (btn.dataset.target === 'password') {
        speak('Contraseña');
      } else {
        speak('Matrícula: ' + target.value);
      }
    });
  });

  document.getElementById('matricula').addEventListener('focus', () => {
    speak('Campo de matrícula. Ingresa tu número de matrícula');
  });
  document.getElementById('password').addEventListener('focus', () => {
    speak('Campo de contraseña. Ingresa tu contraseña');
  });

  document.getElementById('toggleVoice').addEventListener('click', () => {
    voiceEnabled = !voiceEnabled;
    localStorage.setItem('voiceReading', voiceEnabled);
    document.getElementById('toggleVoice').innerHTML = voiceEnabled
      ? '<i class="bi bi-volume-up me-1"></i> Lectura Automática'
      : '<i class="bi bi-volume-mute me-1"></i> Lectura Desactivada';
    speak(voiceEnabled ? 'Lectura automática activada' : 'Lectura automática desactivada');
  });

  document.getElementById('contrastToggle').addEventListener('click', () => {
    document.body.classList.toggle('high-contrast');
    localStorage.setItem('highContrast', document.body.classList.contains('high-contrast'));
    speak(document.body.classList.contains('high-contrast') ? 'Modo alto contraste activado' : 'Modo alto contraste desactivado');
    document.getElementById('contrastToggle').innerHTML = document.body.classList.contains('high-contrast')
      ? '<i class="bi bi-contrast me-1"></i> Bajo Contraste'
      : '<i class="bi bi-contrast me-1"></i> Alto Contraste';
  });

  document.getElementById('fontIncrease').addEventListener('click', () => changeFontSize(1));
  document.getElementById('fontDecrease').addEventListener('click', () => changeFontSize(-1));

  function changeFontSize(direction) {
    const currentSize = parseInt(localStorage.getItem('fontSize')) || 0;
    let newSize = Math.max(-1, Math.min(2, currentSize + direction));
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

  document.addEventListener('DOMContentLoaded', () => {
    if (localStorage.getItem('highContrast') === 'true') {
      document.body.classList.add('high-contrast');
      document.getElementById('contrastToggle').innerHTML = '<i class="bi bi-contrast me-1"></i> Bajo Contraste';
    }
    const savedSize = localStorage.getItem('fontSize');
    if (savedSize === '1') document.body.classList.add('font-large');
    if (savedSize === '2') document.body.classList.add('font-xlarge');
    document.getElementById('toggleVoice').innerHTML = voiceEnabled
      ? '<i class="bi bi-volume-up me-1"></i> Lectura Automática'
      : '<i class="bi bi-volume-mute me-1"></i> Lectura Desactivada';
  });

  document.addEventListener('keydown', e => {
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

  window.onscroll = () => {
    const btn = document.getElementById('btnScrollTop');
    btn.style.display = (window.scrollY > 100) ? 'flex' : 'none';
  };

  document.getElementById('btnScrollTop').addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
    // Navegación por flechas del teclado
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
