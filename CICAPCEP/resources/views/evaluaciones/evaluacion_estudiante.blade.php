@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <form action="{{ route('admin.evaluacionestd.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_estudiante" value="{{ $estudiante->id_estudiante}}">
            <div class="card-header">
                    <h3>Inscribir evaluación</h3>
                    <p>ID: {{ $estudiante->id_estudiante}}</p>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="id_evaluacion"><h4>Evaluación</h4></label>
                    <select name="id_evaluacion" class="form-control" required>
                        <option value="">Seleccione una evaluación</option>
                        @foreach ($evaluaciones as $evaluacion)
                            <option value="{{ $evaluacion->id_evaluacion }}">{{ $evaluacion->nombre_evaluacion }}</option>
                        @endforeach
                    </select>
                <div>
                <div class="mb-3">
                    <label for="fecha_realizada"><h4>Fecha de realización</h4></label>
                    <input type="date" name="fecha_realizada" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-custom-secondary btn-sm"><h4>Registrar</h4></button>
        </form>
    </div>
</div>


@endsection

  