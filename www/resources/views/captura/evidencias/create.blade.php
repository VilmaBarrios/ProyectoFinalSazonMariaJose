@extends('layouts.app')
@section('title', 'Subir evidencia')

@section('content')
    <h1 class="h4 mb-3">Subir evidencia</h1>

    <form method="POST" action="{{ route('captura.evidencias.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('captura.evidencias._form')
    </form>
@endsection