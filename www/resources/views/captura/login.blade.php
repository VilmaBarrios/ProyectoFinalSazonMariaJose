@extends('layouts.auth')
@section('title', 'Iniciar sesión')

@section('form')
    <h1 class="h3 fw-bold mb-1 titulo-form">¡Bienvenido!</h1>
    <p class="text-secondary mb-4">Ingresa tus datos para continuar.</p>

    {{-- Mensaje después de registrarse o salir --}}
    @if (session('success'))
        <div class="alert alert-success py-2 small">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.entrar') }}" novalidate>
        @csrf

        {{-- Correo --}}
        <div class="mb-3">
            <label class="form-label fw-medium">Correo electrónico</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="correo@ejemplo.com" autofocus>
            </div>
            @error('email')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Contraseña --}}
        <div class="mb-3">
            <label class="form-label fw-medium">Contraseña</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" id="clave"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••">
                <span class="input-group-text ver-clave" data-campo="clave" title="Mostrar contraseña">
                    <i class="bi bi-eye"></i>
                </span>
            </div>
            @error('password')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="recordar" id="recordar" class="form-check-input">
            <label for="recordar" class="form-check-label small">Recordarme</label>
        </div>

        <button type="submit" class="btn btn-principal w-100">
            Iniciar sesión <i class="bi bi-arrow-right"></i>
        </button>
    </form>

    <p class="text-center small mt-4 mb-0">
        ¿No tienes cuenta?
        <a href="{{ route('registro') }}" class="enlace">Regístrate aquí</a>
    </p>
@endsection