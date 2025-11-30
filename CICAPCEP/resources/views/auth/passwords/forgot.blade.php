@extends('layouts.app')

@section('content')
<style>
    .password-reset-container {
        background: linear-gradient(135deg, #751D61 0%, #0e4b74 100%);
        padding: 40px;
        border-radius: 12px;
        color: white;
        max-width: 450px;
        margin: 50px auto;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .password-reset-container h3 {
        margin-bottom: 30px;
        font-weight: 700;
        text-align: center;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }
    .form-label {
        font-weight: 600;
    }
    .form-control {
        border-radius: 8px;
        border: 2px solid #751D61;
        padding: 10px 15px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }
    .form-control:focus {
        border-color: #0e4b74;
        box-shadow: 0 0 8px #0e4b74;
        outline: none;
    }
    .btn-primary {
        background-color: #751D61;
        border: none;
        padding: 12px;
        width: 100%;
        font-weight: 700;
        font-size: 1.1rem;
        border-radius: 8px;
        transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #0e4b74;
    }
    .alert-success {
        background-color: #1b453d;
        border-color: #0e4b74;
        color: #cce5ff;
        font-weight: 600;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 25px;
        box-shadow: 0 0 10px #0e4b74;
    }
    .text-danger {
        font-weight: 700;
    }
</style>

<div class="password-reset-container">
    <h3>¿Olvidaste tu contraseña?</h3>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.send') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" name="email" id="email" class="form-control" required>
            @error('email')
                <span class="text-danger small">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Enviar enlace de restablecimiento</button>
    </form>
</div>
@endsection
