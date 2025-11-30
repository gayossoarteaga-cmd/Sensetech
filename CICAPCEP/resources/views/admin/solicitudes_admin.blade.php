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
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Solicitudes de Cursos</h1>

        {{-- Formulario de búsqueda --}}
        <form action="{{ route('admin.solicitudes.index') }}" method="GET" class="d-flex mb-0">
            <input type="text" name="busqueda" class="form-control me-2" placeholder="Buscar por nombre del estudiante" 
                   value="{{ request('busqueda', $busqueda ?? '') }}" aria-label="Buscar solicitudes por nombre de estudiante">
            <button type="submit" class="btn btn-outline-primary">Buscar</button>
        </form>
    </div>

    @if(session('mensaje'))
        <div class="alert alert-success text-center" role="alert">
            {{ session('mensaje') }}
        </div>
    @endif

    @if(request('busqueda') && $solicitudes->isEmpty())
        <div class="alert alert-warning text-center" role="alert">
            No se encontraron solicitudes con ese nombre.
        </div>
    @endif

    <div class="table-responsive-custom">
        <table class="table table-custom table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Estudiante</th>
                    <th scope="col">Curso</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                @forelse ($solicitudes as $solicitud)
                    <tr>
                        <td>{{ $solicitud->id }}</td>
                        <td>{{ $solicitud->estudiante->name ?? 'Desconocido' }}</td>
                        <td>{{ $solicitud->curso->nombre_curso ?? 'No disponible' }}</td>
                        <td>
                            @if($solicitud->estado === 'pendiente')
                                <span class="badge bg-warning text-dark">Pendiente</span>
                            @elseif($solicitud->estado === 'aceptado')
                                <span class="badge bg-success">Aceptado</span>
                            @else
                                <span class="badge bg-danger">Rechazado</span>
                            @endif
                        </td>
                        <td>
                            @if($solicitud->estado === 'pendiente')
                                <form action="{{ route('admin.solicitudes.aceptar', $solicitud->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-custom-primary btn-sm me-1" aria-label="Aceptar solicitud de {{ $solicitud->estudiante->name ?? 'estudiante' }}">
                                        Aceptar
                                    </button>
                                </form>
                                <form action="{{ route('admin.solicitudes.rechazar', $solicitud->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-custom-secondary btn-sm" aria-label="Rechazar solicitud de {{ $solicitud->estudiante->name ?? 'estudiante' }}">
                                        Rechazar
                                    </button>
                                </form>
                            @else
                                <em>Sin acciones</em>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No hay solicitudes registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .btn-custom-primary {
        background-color: #751d65;
        color: white;
        border: none;
    }
    .btn-custom-primary:hover {
        background-color: #5c154d;
        color: white;
    }
    .btn-custom-secondary {
        background-color: #6c757d;
        color: white;
        border: none;
    }
    .btn-custom-secondary:hover {
        background-color: #565e64;
        color: white;
    }
    .table-responsive-custom {
        overflow-x: auto;
    }
    .table-custom {
        background-color: white;
    }
    .table-custom thead th {
        background-color: white !important;
        color: black;
        border-bottom: 2px solid #dee2e6;
    }

    /* Estilos de accesibilidad */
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
    .high-contrast .table-custom {
        border: 2px solid #000 !important;
    }
    .high-contrast .table-custom th,
    .high-contrast .table-custom td {
        border: 2px solid #000 !important;
    }
    .high-contrast .alert {
        border: 2px solid #000 !important;
    }
    .font-large .btn,
    .font-large h3,
    .font-large td,
    .font-large th,
    .font-large label,
    .font-large input {
        font-size: 1.1rem;
    }
    .font-xlarge .btn,
    .font-xlarge h3,
    .font-xlarge td,
    .font-xlarge th,
    .font-xlarge label,
    .font-xlarge input {
        font-size: 1.3rem;
    }
    .high-contrast .btn-custom-primary,
    .high-contrast .btn-custom-secondary {
        background-color: #000 !important;
        color: #fff !important;
        border: 2px solid #fff !important;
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
        const focusableElements = document.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
        let currentIndex = 0;

        focusableElements.forEach((element, index) => {
            element.setAttribute('tabindex', '0');

            element.addEventListener('focus', function () {
                if (voiceEnabled) {
                    let text = this.textContent || this.value || this.getAttribute('aria-label') || '';
                    if (text.trim() === '' && this.tagName === 'INPUT') {
                        text = this.placeholder || '';
                    }
                    if (text.trim() !== '') {
                        speak(text);
                    }
                }
            });

            element.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.click();
                }

                if (['ArrowRight', 'ArrowDown'].includes(e.key)) {
                    e.preventDefault();
                    currentIndex = (index + 1) % focusableElements.length;
                    focusableElements[currentIndex].focus();
                }

                if (['ArrowLeft', 'ArrowUp'].includes(e.key)) {
                    e.preventDefault();
                    currentIndex = (index - 1 + focusableElements.length) % focusableElements.length;
                    focusableElements[currentIndex].focus();
                }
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