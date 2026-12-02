@extends('layouts.app')
@section('title', 'Editar evidencia')

@section('content')
    <h1 class="h4 mb-3">Editar evidencia</h1>

    <form method="POST" action="{{ route('captura.evidencias.update', $evidencia) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('captura.evidencias._form')
    </form>
@endsection