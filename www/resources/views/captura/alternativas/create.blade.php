@extends('layouts.app')
@section('title', 'Nueva alternativa')

@section('content')
    <h1 class="h4 mb-3">Nueva alternativa de inversión</h1>

    <form method="POST" action="{{ route('captura.alternativas.store') }}" novalidate>
        @csrf
        @include('captura.alternativas._form')
    </form>
@endsection