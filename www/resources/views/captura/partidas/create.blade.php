@extends('layouts.app')
@section('title', 'Nueva partida')

@section('content')
    <h1 class="h4 mb-3">
        Nueva partida
        <small class="text-secondary">N° {{ $siguiente }}</small>
    </h1>

    <form method="POST" action="{{ route('captura.partidas.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('captura.partidas._form')
    </form>
@endsection