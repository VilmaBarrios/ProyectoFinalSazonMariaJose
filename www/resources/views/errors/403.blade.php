@extends('layouts.app')
@section('title', 'Sin permiso')

@section('content')
    <div class="card p-5 text-center mx-auto" style="max-width: 520px">
        <i class="bi bi-shield-lock display-1 text-warning"></i>
        <h1 class="h4 mt-3">Acceso restringido</h1>
        <p class="text-secondary">
            {{ $exception->getMessage() ?: 'No tienes permiso para ver esta página.' }}
        </p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">
            <i class="bi bi-house-door"></i> Volver al inicio
        </a>
    </div>
@endsection