@extends('layouts.auth')
@section('title', 'Crear cuenta')

@section('form')
    <h1 class="h3 fw-bold mb-1 titulo-form">Crear cuenta</h1>
    <p class="text-secondary mb-4">Completa tus datos para registrarte.</p>

    <form method="POST" action="{{ route('registro.guardar') }}" novalidate>
        @csrf

        {{-- Nombre --}}
        <div class="mb-3">
            <label class="form-label fw-medium">Nombre completo</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Ej: María José López" autofocus>
            </div>
            @error('name')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Correo --}}
        <div class="mb-3">
            <label class="form-label fw-medium">Correo electrónico</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="correo@ejemplo.com">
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
                       placeholder="Mínimo 8 caracteres">
                <span class="input-group-text ver-clave" data-campo="clave" title="Mostrar contraseña">
                    <i class="bi bi-eye"></i>
                </span>
            </div>
            <small class="text-secondary">Debe tener al menos 8 caracteres, con letras y números.</small>
            @error('password')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Confirmar contraseña --}}
        <div class="mb-4">
            <label class="form-label fw-medium">Confirmar contraseña</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="password_confirmation" id="clave2"
                       class="form-control" placeholder="Repite la contraseña">
                <span class="input-group-text ver-clave" data-campo="clave2" title="Mostrar contraseña">
                    <i class="bi bi-eye"></i>
                </span>
            </div>
        </div>

        <button type="submit" class="btn btn-principal w-100">
            Crear cuenta <i class="bi bi-person-plus"></i>
        </button>
    </form>

    <p class="text-center small mt-4 mb-0">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="enlace">Inicia sesión</a>
    </p>
@endsection