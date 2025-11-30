@extends('layouts.app')  <!-- Usamos un layout de Bootstrap si ya lo tienes configurado -->

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        
        <h3 class="text-primary">Mis documentos</h3>
    </div>
    <div class="table-responsive-custom">
        <table class="table table-custom table-bordered table-hover">
            <thead>
                <tr>
                    <th>Nombre del archivo</th>
                    <th>Tipo</th>
                    <th>Fecha de Subida</th>
                    <th>Estado</th>
                    <th colspan="2">Ultima Descarga</th>
                </tr>
            </thead>
            <tbody>
            @if($documentos->isEmpty())
            <tr>
                <td colspan="5"> <i class="fa-solid fa-folder-open me-1"></i><h5 class="text-danger">No tienes documentos</h5></td>
            </tr>
              @else
                @foreach ($documentos as $documento)
                    <tr>
                        <td>{{ $documento->archivo->nombre_archivo }}</td>
                        <td>{{ $documento->tipo_documento }}</td>
                        <td>{{ $documento->created_at}}</td>
                        <td style="background-color: {{ $documento->estado == 0 ? '#ffcccc' : '#ccffcc' }}; color: {{ $documento->estado == 0 ? '#000' : '#000' }}">
                            {{ $documento->estado == 0 ? 'Descarga Pendiente' : 'Descargado' }}
                        </td>
                        <td>{{ $documento->ultima_descarga ? $documento->ultima_descarga : 'No descargado' }}</td>
                        <td>
                            <a href="{{ route('documentos.descargar', ['id' => $documento->id_documento]) }}"  class="btn btn-custom-secondary">
                            <i class="fa-solid fa-file-arrow-down me-1"></i> <h4>Descargar</h4>
                            </a>
                        </td>
                    </tr>
                @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
<script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js">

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
