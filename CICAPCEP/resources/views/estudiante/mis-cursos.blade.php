@extends('layouts.app')

@section('title', 'Mis Cursos')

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
        --bg-card: #f8f9fa;
        --azul-boton: #0E4B74;
        --azul-hover: #0b3a59;
    }

    .btn-azul {
        background-color: var(--azul-boton);
        color: white;
        border: none;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .btn-azul:hover {
        background-color: var(--azul-hover);
        color: white;
    }

    .card-header {
        background: linear-gradient(90deg, var(--morado-principal), var(--azul-acento));
        color: white;
        font-weight: bold;
        font-size: 1.5rem;
        text-align: center;
        border-radius: 12px 12px 0 0;
    }

    .text-purple {
        color: var(--morado-principal);
    }

    .progress-bar {
        background-color: var(--morado-principal);
    }

    /* Accesibilidad */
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

    .high-contrast .card,
    .high-contrast .card-header,
    .high-contrast .btn,
    .high-contrast .text-purple {
        background-color: #fff !important;
        color: #000 !important;
        border: 2px solid #000 !important;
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
    <div class="card mb-5">
        <div class="card-header">Mis cursos</div>
        <div class="card-body">
            @if($inscripciones->isEmpty())
                <div class="text-center text-danger">
                    <i class="fa-solid fa-folder-open me-1"></i>
                    <h5>No tienes cursos inscritos</h5>
                </div>
            @else
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    @foreach ($inscripciones as $inscripcion)
                        @php
                            $curso = $inscripcion->edicionCurso->curso;
                            $progreso = $inscripcion->progreso ?? 0;
                        @endphp

                        <div class="col d-flex align-items-stretch">
                            <div class="card shadow-sm w-100 rounded-4 border-0 bg-light" tabindex="0">
                                @if ($curso->foto && $curso->foto->archivo)
                                    <img src="{{ asset('storage/' . $curso->foto->archivo->url) }}"
                                         alt="Imagen del curso"
                                         class="card-img-top rounded-top-4"
                                         style="height: 200px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('img/cursos.jpg') }}"
                                         alt="Sin imagen disponible"
                                         class="card-img-top rounded-top-4"
                                         style="height: 200px; object-fit: cover;">
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title text-purple">{{ $curso->nombre_curso }}</h5>

                                    <p class="card-text">
                                        <strong>Edición:</strong>
                                        {{ \Carbon\Carbon::parse($inscripcion->edicionCurso->fecha_inicio)->format('d M Y') }} -
                                        {{ \Carbon\Carbon::parse($inscripcion->edicionCurso->fecha_fin)->format('d M Y') }}
                                    </p>

                                    <div class="progress mb-3 rounded-pill" style="height: 15px;">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated"
                                             role="progressbar"
                                             style="width: {{ $progreso }}%;"
                                             aria-valuenow="{{ $progreso }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                            {{ $progreso }}%
                                        </div>
                                    </div>

                                    <div class="mt-auto">
                                        <a href="{{ route('estudiante.documentos.ver', ['id_usuario' => auth()->user()->id, 'id_origen' => $inscripcion->id_inscripcion, 'origen' => 'inscripcion']) }}"
                                           class="btn btn-azul w-100">
                                            Ver Documentos
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    let voiceEnabled = localStorage.getItem('voiceReading') !== 'false';

    document.getElementById('contrastToggle').addEventListener('click', function () {
        document.body.classList.toggle('high-contrast');
        localStorage.setItem('highContrast', document.body.classList.contains('high-contrast'));
        this.innerHTML = document.body.classList.contains('high-contrast')
            ? '<i class="bi bi-contrast me-1"></i> Bajo Contraste'
            : '<i class="bi bi-contrast me-1"></i> Alto Contraste';
        speak(document.body.classList.contains('high-contrast') ? 'Modo alto contraste activado' : 'Modo alto contraste desactivado');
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
                    const button = this.querySelector('a');
                    if (button) button.click();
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
