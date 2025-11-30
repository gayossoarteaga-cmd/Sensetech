@extends('layouts.app')

@section('content')
<style>
    .container {
        min-height: 100vh;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 10px 20px 40px 20px;
    }

    .card {
        background-color: #fff;
        color: #751D65;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(117, 29, 101, 0.2);
        width: 100%;
        max-width: none;
        padding: 30px;
        font-weight: 600;
        border: 2px solid #751D65;
    }

    label {
        color: #751D65;
        font-weight: 600;
    }

    input.form-control,
    select.form-control,
    textarea.form-control {
        border: 2px solid #751D65;
        border-radius: 6px;
        color: #751D65;
        font-weight: 600;
    }

    input.form-control:focus,
    select.form-control:focus,
    textarea.form-control:focus {
        border-color: #a14bc3;
        box-shadow: 0 0 5px #a14bc3;
        outline: none;
        color: #751D65;
    }

    button.btn-primary {
        background-color: white;
        color: #751D65;
        border: 2px solid #751D65;
        font-weight: 700;
        padding: 10px 30px;
        transition: all 0.3s ease;
        border-radius: 6px;
    }

    button.btn-primary:hover {
        background-color: #751D65;
        color: white;
    }

    .btn-secondary {
        background-color: #f0f0f0;
        color: #751D65;
        border: 2px solid #751D65;
        font-weight: 700;
        padding: 10px 30px;
        border-radius: 6px;
    }

    .btn-secondary:hover {
        background-color: #751D65;
        color: white;
    }

</style>

<div class="container">
    <div class="col-md-8">
        <div class="mb-3 text-end">
            <a href="{{ route('notificaciones.index') }}" class="btn btn-outline-primary" style="border-color: #751D65; color: #751D65; font-weight: 600;">
                &#8592; Regresar
            </a>
        </div>

        <div class="card">
            <div class="card-header">Crear Notificación</div>

            <div class="card-body">
                <form method="POST" action="{{ route('notificaciones.store') }}">
                    @csrf

                    <div class="form-group mb-3">
                        <label for="titulo">Título</label>
                        <input type="text" class="form-control" name="titulo" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="mensaje">Mensaje</label>
                        <textarea class="form-control" name="mensaje" rows="4" required></textarea>
                    </div>

                    <div class="form-group mb-4">
                        <label for="tipo_destinatario">Destinatarios</label>
                        <select class="form-control" name="tipo_destinatario" required>
                            <option value="profesor">Solo Profesores</option>
                            <option value="estudiante">Solo Estudiantes</option>
                            <option value="ambos">Todos</option>
                        </select>
                    </div>

                    <div class="form-group d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">Crear</button>
                        <a href="{{ route('notificaciones.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
