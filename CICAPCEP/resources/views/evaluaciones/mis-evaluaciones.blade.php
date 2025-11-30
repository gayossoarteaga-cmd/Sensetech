@extends('layouts.app')

@section('title', 'Mis Evaluaciones')

@section('content')
<style>
    :root {
        --morado-oscuro: #751D65;
        --azul-oscuro: #0E4B74;
        --morado-bg: #F3E8FF; /* opcional para fondo */
        --btn-morado: #751D65;
        --btn-morado-hover: #5B154F;
        --btn-azul: #0E4B74;
        --btn-azul-hover: #0A3454;
    }

    .btn-morado {
        background-color: var(--btn-morado);
        color: white;
        border: none;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    .btn-morado:hover {
        background-color: var(--btn-morado-hover);
        color: white;
    }

    .card-header {
        background: linear-gradient(90deg, var(--btn-morado), var(--btn-azul));
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
        border-radius: 12px 12px 0 0;
        text-align: center;
    }

    .text-purple {
        color: var(--btn-morado);
    }
</style>

<div class="container py-4">

    {{-- Evaluaciones --}}
    <div class="card">
        <div class="card-header">
            Mis evaluaciones
        </div>
        <div class="card-body">
            @if($evaluaciones->isEmpty())
                <div class="text-center text-danger">
                    <i class="fa-solid fa-folder-open me-1"></i>
                    <h5>No tienes evaluaciones disponibles</h5>
                </div>
            @else
                <div class="row row-cols-1 row-cols-md-3 g-4"> 
                    @foreach ($evaluaciones as $evaluacion)
                        <div class="col d-flex align-items-stretch">
                            <div class="card shadow-sm w-100 rounded-4 border-0">
                                @if ($evaluacion->foto && $evaluacion->foto->archivo)
                                    <img src="{{ asset('storage/' . $evaluacion->foto->archivo->url) }}" alt="Imagen de la evaluación" class="card-img-top rounded-top-4" style="height: 200px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('img/evaluacion.jpg') }}" alt="Sin imagen disponible" class="card-img-top rounded-top-4" style="height: 200px; object-fit: cover;">
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title text-purple">{{ $evaluacion->nombre_evaluacion }}</h5>
                                    <p class="card-text">{{ \Carbon\Carbon::parse($evaluacion->pivot->fecha_realizada)->format('d M Y') }}</p>
                                    <div class="mt-auto">
                                        <a href="{{ route('estudiante.documentos.ver.eva', ['id_estudiante' => auth()->user()->id, 'id_origen' => $evaluacion->pivot->id_evaluacion_estudiante, 'origen' => 'evaluacion']) }}" class="btn btn-morado w-100">Ver Documentos</a>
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
@endsection
