@extends('layouts.app')
@section('title', 'Editar alternativa')

@section('content')
    <h1 class="h4 mb-3">Editar alternativa {{ $alternativa->code }}</h1>

    <form method="POST" action="{{ route('captura.alternativas.update', $alternativa) }}" novalidate>
        @csrf
        @method('PUT')
        @include('captura.alternativas._form')
    </form>
@endsection