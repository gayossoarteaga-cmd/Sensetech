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
    <div class="row">
        {{-- Evaluaciones --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('img/evalua.png') }}" class="card-img-top" alt="Icono de evaluaciones con gráficas y documentos" height="250px">
                <div class="card-header bg-morado text-white"><h2 class="card-title h5">Evaluaciones</h2></div>
                <div class="card-body">
                    <p class="card-text">Consulta las descargas de las distintas evaluaciones aquí</p>
                    <a href="{{ route('descargas.evaluaciones.index') }}" class="btn btn-custom-secondary btn-sm" aria-label="Ir a descargas de evaluaciones">
                        <span class="h5">Ver Descargas</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Cursos --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('img/cur.png') }}" class="card-img-top" alt="Icono de cursos con libros y materiales educativos" height="250px">
                <div class="card-header bg-morado text-white"><h2 class="card-title h5">Cursos</h2></div>
                <div class="card-body">
                    <p class="card-text">Consulta las descargas de los distintos cursos aquí</p>
                    <a href="{{ route('descargas.cursos.index') }}" class="btn btn-custom-primary btn-sm" aria-label="Ir a descargas de cursos">
                        <span class="h5">Ver Descargas</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Usuarios --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('img/usuarios.jpg') }}" class="card-img-top" alt="Icono de usuarios con siluetas de personas" height="250px">
                <div class="card-header bg-morado text-white"><h2 class="card-title h5">Usuarios</h2></div>
                <div class="card-body">
                    <p class="card-text">Administra los usuarios registrados en la plataforma</p>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-custom-primary btn-sm" aria-label="Ir a administración de usuarios">
                        <span class="h5">Ver Usuarios</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Solicitudes --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('img/solicitudes.jpg') }}" class="card-img-top" alt="Icono de solicitudes con formularios y documentos" height="250px">
                <div class="card-header bg-morado text-white"><h2 class="card-title h5">Solicitudes</h2></div>
                <div class="card-body">
                    <p class="card-text">Revisa las solicitudes enviadas por los alumnos para cursos</p>
                    <a href="{{ route('admin.solicitudes.index') }}" class="btn btn-custom-secondary btn-sm" aria-label="Ir a revisión de solicitudes">
                        <span class="h5">Ver Solicitudes</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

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
    .font-large .card-text {
        font-size: 1.1rem;
    }

    .font-xlarge .btn,
    .font-xlarge .card-title,
    .font-xlarge .card-text {
        font-size: 1.3rem;
    }

    .card {
        transition: transform 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
</style>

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
        const cards = document.querySelectorAll('.card');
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

</script>

@endsection
