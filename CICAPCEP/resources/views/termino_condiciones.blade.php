@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{route('login')}}" class="btn btn-custom-primary" aria-label="Crear una nueva evaluacion">
            <i class="fa-solid fa-arrow-left me-2"></i>Regresar
        </a>
    </div>
    <div class="card">
        <div class="card-header">
            <h1 class="text-center">Aviso de Privacidad</h1>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <div>
                        <h5>
                            <strong>CICACEP SAS DE CV</strong><br>
                            Centro Integral de Capacitación, Certificación y Profesionalización<br><br>

                            En CICACEP, viviendo el arte del conocimiento, somos parte de tu éxito y compromiso con la calidad.<br><br>

                            Somos responsables del tratamiento de los datos personales que nos proporciones. Tus datos serán utilizados exclusivamente para fines de registro, matriculación y emisión de la documentación correspondiente a los servicios contratados.<br><br>

                            De forma adicional, con tu autorización previa, podremos usar tus datos para fines de marketing y para establecer vínculos de colaboración con otras empresas u organizaciones.<br><br>

                            Tu privacidad y confianza son muy importantes para nosotros. Nos comprometemos a proteger tus datos personales con los más altos estándares de seguridad.
                        </h5>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
