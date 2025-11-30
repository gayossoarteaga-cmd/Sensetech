@extends('layouts.app')

@section('title', 'Panel de Estudiante')

@section('content')

<!-- Controles de accesibilidad -->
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

<style>
    :root {
        --morado-principal: #751D65;
        --azul-acento: #0E4B74;
    }

    .card-custom {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
        height: 100%;
    }

    .card-custom:hover {
        transform: translateY(-5px);
    }

    .card-img-top {
        border-radius: 1rem 1rem 0 0;
        height: 250px;
        object-fit: cover;
    }

    .btn-ir {
        background-color: var(--azul-acento);
        color: white;
        font-weight: bold;
        transition: background-color 0.3s ease;
        border: none;
        padding: 0.75rem 1rem;
        font-size: 1rem;
    }

    .btn-ir:hover {
        background-color: var(--morado-principal);
    }

    .card-title {
        color: var(--morado-principal);
        font-weight: bold;
        text-align: center;
        font-size: 1.3rem;
    }

    .welcome-title {
        color: var(--morado-principal);
        font-size: 2rem;
        font-weight: bold;
    }

    .welcome-subtitle {
        color: var(--azul-acento);
        font-size: 1.2rem;
    }

    @media (min-width: 768px) {
        .col-lg-3 {
            flex: 0 0 auto;
            width: 25%;
        }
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

    .high-contrast .card-custom {
        border: 3px solid #000 !important;
        background-color: #fff !important;
    }

    .high-contrast .card-title,
    .high-contrast .btn-ir {
        color: #000 !important;
    }

    .font-large .btn,
    .font-large .card-title,
    .font-large .card-text {
        font-size: 1.1rem;
    }

    .font-xlarge .btn,
    .font-xlarge .card-title,
    .font-xlarge .card-text {
        font-size: 1.3rem;
    }
</style>

<div class="container py-4">
    <div class="mb-5 text-center">
        <h2 class="welcome-title">Hola, {{ auth()->user()->name }}</h2>
        <p class="welcome-subtitle">Viviendo el arte del conocimiento, CICACEP parte de tu éxito</p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

        {{-- Solicitud --}}
        <div class="col">
            <div class="card card-custom h-100" tabindex="0">
                <img src="{{ asset('img/Solicitud.png') }}" class="card-img-top" alt="Solicitud">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Solicitud</h5>
                    <a href="{{ route('estudiante.cursos') }}" class="btn btn-ir mt-auto" aria-label="Ir a Solicitud">Ir a Solicitud</a>
                </div>
            </div>
        </div>

        {{-- Mis Cursos --}}
        <div class="col">
            <div class="card card-custom h-100" tabindex="0">
                <img src="{{ asset('img/Miscursos.png') }}" class="card-img-top" alt="Mis Cursos">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Mis Cursos</h5>
                    <a href="{{ route('estudiante.mis-cursos') }}" class="btn btn-ir mt-auto" aria-label="Ver Cursos">Ver Cursos</a>
                </div>
            </div>
        </div>

        {{-- Evaluación --}}
        <div class="col">
            <div class="card card-custom h-100" tabindex="0">
                <img src="{{ asset('img/Evaluacion.png') }}" class="card-img-top" alt="Evaluación">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Evaluación</h5>
                    <a href="{{ route('estudiante.mis-evaluaciones') }}" class="btn btn-ir mt-auto" aria-label="Ir a Evaluaciones">Ir a Evaluaciones</a>
                </div>
            </div>
        </div>

        {{-- Notificaciones --}}
        <div class="col">
            <div class="card card-custom h-100" tabindex="0">
                <img src="{{ asset('img/Notificaciones.png') }}" class="card-img-top" alt="Notificaciones">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Notificaciones</h5>
                    <a href="{{ route('mis.notificaciones') }}" class="btn btn-ir mt-auto" aria-label="Ver Notificaciones">Ver Notificaciones</a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    let voiceEnabled = localStorage.getItem('voiceReading') !== 'false';

    document.getElementById('contrastToggle').addEventListener('click', function () {
        document.body.classList.toggle('high-contrast');
        localStorage.setItem('highContrast', document.body.classList.contains('high-contrast'));
        speak(document.body.classList.contains('high-contrast') ? 'Modo alto contraste activado' : 'Modo alto contraste desactivado');
        this.innerHTML = document.body.classList.contains('high-contrast')
            ? '<i class="bi bi-contrast me-1"></i> Bajo Contraste'
            : '<i class="bi bi-contrast me-1"></i> Alto Contraste';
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
        const cards = document.querySelectorAll('.card-custom');
        let currentIndex = 0;

        cards.forEach((card, index) => {
            card.setAttribute('tabindex', '0');

            card.addEventListener('focus', function () {
                if (voiceEnabled) {
                    const title = this.querySelector('.card-title')?.textContent || '';
                    const text = this.querySelector('.card-text')?.textContent || '';
                    speak(`${title}. ${text}`);
                }
            });

            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    const link = this.querySelector('a');
                    if (link) link.click();
                }

                if (['ArrowRight', 'ArrowDown'].includes(e.key)) {
                    e.preventDefault();
                    currentIndex = (index + 1) % cards.length;
                    cards[currentIndex].focus();
                }

                if (['ArrowLeft', 'ArrowUp'].includes(e.key)) {
                    e.preventDefault();
                    currentIndex = (index - 1 + cards.length) % cards.length;
                    cards[currentIndex].focus();
                }
            });

            card.addEventListener('mouseenter', function () {
                this.focus();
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
