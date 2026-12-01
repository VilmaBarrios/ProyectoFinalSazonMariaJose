@extends('layouts.app')
@section('title', 'Editar partida')

@section('content')
    <h1 class="h4 mb-3"> Editar partida N° {{ $partida->number }}</h1>

    <form method="POST" action="{{ route('captura.partidas.update', $partida) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('captura.partidas._form')
    </form>
@endsection