@extends('layouts.app')

@section('content')
<style>
    /* Contenedor principal */
    .container {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px 15px 40px 15px;
    }

    /* Título */
    h1 {
        color: #751D65;
        font-weight: 700;
        margin-bottom: 30px;
    }

    /* Tarjeta blanca con bordes morados */
    .card {
        background-color: #fff;
        color: #751D65;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(117, 29, 101, 0.2);
        width: 100%;
        max-width: 600px;
        padding: 30px;
        font-weight: 600;
        border: 2px solid #751D65;
    }

    /* Labels morados */
    label {
        color: #751D65;
        font-weight: 600;
    }

    /* Bordes morados para inputs y selects */
    input.form-control,
    textarea.form-control,
    select.form-control {
        border: 2px solid #751D65;
        border-radius: 6px;
        color: #751D65;
        font-weight: 600;
    }

    input.form-control:focus,
    textarea.form-control:focus,
    select.form-control:focus {
        border-color: #a14bc3;
        box-shadow: 0 0 5px #a14bc3;
        outline: none;
        color: #751D65;
    }

    /* Botones */
    button.btn-primary, a.btn-secondary {
        font-weight: 700;
        padding: 10px 30px;
        border-radius: 6px;
        transition: all 0.3s ease;
        border: 2px solid #751D65;
        cursor: pointer;
    }

    button.btn-primary {
        background-color: white;
        color: #751D65;
    }

    button.btn-primary:hover {
        background-color: #751D65;
        color: white;
    }

    a.btn-secondary {
        background-color: white;
        color: #751D65;
        text-decoration: none;
        display: inline-block;
        margin-left: 10px;
        line-height: 1.5;
    }

    a.btn-secondary:hover {
        background-color: #751D65;
        color: white;
        text-decoration: none;
    }

    /* Espaciados entre campos */
    .form-group {
        margin-bottom: 20px;
    }
</style>

<div class="container">
    <h1>Editar Notificación</h1>
    <div class="card">
        <form method="POST" action="{{ route('notificaciones.update', $notificacion->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" class="form-control" name="titulo" value="{{ $notificacion->titulo }}" required>
            </div>

            <div class="form-group">
                <label for="mensaje">Mensaje</label>
                <textarea class="form-control" name="mensaje" rows="4" required>{{ $notificacion->mensaje }}</textarea>
            </div>

            <div class="form-group">
                <label for="tipo_destinatario">Destinatarios</label>
                <select class="form-control" name="tipo_destinatario" required>
                    <option value="profesor" {{ $notificacion->tipo_destinatario == 'profesor' ? 'selected' : '' }}>Solo Profesores</option>
                    <option value="estudiante" {{ $notificacion->tipo_destinatario == 'estudiante' ? 'selected' : '' }}>Solo Estudiantes</option>
                    <option value="ambos" {{ $notificacion->tipo_destinatario == 'ambos' ? 'selected' : '' }}>Todos</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('notificaciones.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
