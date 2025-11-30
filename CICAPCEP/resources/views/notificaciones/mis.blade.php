@extends('layouts.app')

@section('content')

<!-- Botones de accesibilidad -->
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
    .notificaciones-container {
        background-color: #fff;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        margin-top: 2rem;
    }

    .notificaciones-container h2 {
        color: #751D65;
        font-weight: bold;
        margin-bottom: 1.5rem;
    }

    .list-group-item {
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        margin-bottom: 1rem;
        padding: 1.2rem;
        transition: transform 0.3s ease;
    }

    .list-group-item:hover {
        transform: translateY(-3px);
    }

    .fw-bold {
        color: #751D65;
    }

    .btn-marcar {
        background-color: #0E4B74;
        color: white;
        border: none;
        transition: 0.3s;
    }

    .btn-marcar:hover {
        background-color: #093752;
        color: white;
    }

    .badge-leida {
        background-color: #751D65;
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 12px;
        font-size: 0.85rem;
    }

    .text-muted {
        font-size: 0.85rem;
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
    }

    .high-contrast {
        --bs-body-color: #000 !important;
        --bs-body-bg: #fff !important;
        filter: contrast(150%);
    }

    .high-contrast .notificaciones-container,
    .high-contrast .list-group-item,
    .high-contrast .btn-marcar {
        background-color: #fff !important;
        color: #000 !important;
        border: 2px solid #000 !important;
    }

    .font-large .btn,
    .font-large .list-group-item,
    .font-large h5,
    .font-large p {
        font-size: 1.1rem;
    }

    .font-xlarge .btn,
    .font-xlarge .list-group-item,
    .font-xlarge h5,
    .font-xlarge p {
        font-size: 1.3rem;
    }
</style>

<div class="container notificaciones-container">
    <h2>Mis Notificaciones</h2>

    @if($notificaciones->isEmpty())
        <div class="alert alert-info mt-4">No tienes notificaciones nuevas.</div>
    @else
        <ul class="list-group mt-4">
            @foreach($notificaciones as $vista)
                <li class="list-group-item d-flex justify-content-between align-items-center" tabindex="0">
                    <div>
                        <h5 class="{{ $vista->leido ? '' : 'fw-bold' }}">
                            {{ $vista->notificacion->titulo }}
                        </h5>
                        <p>{{ $vista->notificacion->mensaje }}</p>
                        <small class="text-muted">
                            Enviado el {{ $vista->notificacion->created_at->format('d/m/Y H:i') }}
                        </small>
                    </div>
                    <div class="text-end">
                        @if(!$vista->leido)
                            <form action="{{ route('notificaciones.leer', $vista->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-marcar">Marcar como leída</button>
                            </form>
                        @else
                            <span class="badge-leida">Leída</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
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
        const items = document.querySelectorAll('.list-group-item');
        let currentIndex = 0;

        items.forEach((item, index) => {
            item.setAttribute('tabindex', '0');

            item.addEventListener('focus', function () {
                if (voiceEnabled) {
                    const title = this.querySelector('h5')?.textContent || '';
                    const text = this.querySelector('p')?.textContent || '';
                    speak(`${title}. ${text}`);
                }
            });

            item.addEventListener('keydown', function (e) {
                if (['Enter', ' '].includes(e.key)) {
                    e.preventDefault();
                    const button = this.querySelector('button');
                    if (button) button.click();
                }

                if (['ArrowDown', 'ArrowRight'].includes(e.key)) {
                    e.preventDefault();
                    currentIndex = (index + 1) % items.length;
                    items[currentIndex].focus();
                }

                if (['ArrowUp', 'ArrowLeft'].includes(e.key)) {
                    e.preventDefault();
                    currentIndex = (index - 1 + items.length) % items.length;
                    items[currentIndex].focus();
                }
            });

            item.addEventListener('mouseenter', function () {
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
