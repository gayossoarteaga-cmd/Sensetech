@extends('layouts.app')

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

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('img/evalua.png') }}" class="card-img-top" alt="Curso braille" height="250px">
                <div class="card-header bg-morado text-white"><h2 class="card-title h5">Evaluaciones</h2></div>
                <div class="card-body">
                    <p class="card-text">Consulta las descargas de las distintas evaluaciones aquí</p>
                    <a href="{{ route('descargas.evaluaciones.index') }}" class="btn btn-custom-secondary btn-sm" aria-label="Ir a descargas de evaluaciones">
                        <h5>Ver Descargas</h5>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('img/cur.png') }}" class="card-img-top" alt="Curso de desarrollo" height="250px">
                <div class="card-header bg-morado text-white"><h2 class="card-title h5">Cursos</h2></div>
                <div class="card-body">
                    <p class="card-text">Consulta las descargas de los distintos cursos aquí</p>
                    <a href="{{ route('descargas.cursos.index') }}" class="btn btn-custom-primary btn-sm" aria-label="Ir a descargas de cursos">
                        <h5>Ver Descargas</h5>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Botones de accesibilidad */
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

    /* Color morado para los headers */
    .bg-morado {
        background-color: #751D65 !important;
    }

    /* Estilos de la tarjeta */
    .card-header {
        color: white;
        font-weight: bold;
    }

    .card-title {
        color: white !important;
        margin: 0;
    }

    .card-text {
        color: #333;
    }

    .card {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        border-radius: 8px;
        transition: transform 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    /* Botones personalizados */
    .btn-custom-primary {
        background-color: #751d65;
        color: white;
    }

    .btn-custom-primary:hover {
        background-color: #5e1752;
        color: white;
    }

    .btn-custom-secondary {
        background-color: #0E4B74;
        color: white;
    }

    .btn-custom-secondary:hover {
        background-color: #0b3a5a;
        color: white;
    }

    /* Accesibilidad: alto contraste */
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

    .high-contrast .card-title {
        color: #fff !important;
    }

    .high-contrast .btn-custom-primary,
    .high-contrast .btn-custom-secondary {
        background-color: #000 !important;
        color: #fff !important;
        border: 2px solid #fff !important;
    }

    /* Tamaño de fuente accesible */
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

<script>
    let voiceEnabled = localStorage.getItem('voiceReading') !== 'false';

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