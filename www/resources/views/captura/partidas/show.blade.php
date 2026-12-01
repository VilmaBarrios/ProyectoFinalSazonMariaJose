@extends('layouts.app')
@section('title', 'Partida N° '.$partida->number)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Partida N° {{ $partida->number }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('captura.partidas.edit', $partida) }}" class="btn btn-primary">
                 Editar
            </a>
            <a href="{{ route('captura.partidas.index') }}" class="btn btn-outline-secondary">
                Volver
            </a>
        </div>
    </div>

    <div class="card p-3 mb-3">
        <div class="row">
            <div class="col-md-3">
                <small class="text-secondary">Fecha</small>
                <div>{{ $partida->date->format('d/m/Y') }}</div>
            </div>
            <div class="col-md-9">
                <small class="text-secondary">Concepto</small>
                <div>{{ $partida->description }}</div>
            </div>
        </div>
    </div>

    <div class="card p-0 overflow-hidden mb-3">
        <table class="table mb-0">
            <thead>
                <tr><th>Código</th><th>Cuenta</th><th class="text-end">Debe</th><th class="text-end">Haber</th></tr>
            </thead>
            <tbody>
                @foreach ($partida->details as $d)
                    <tr>
                        <td>{{ $d->account->code }}</td>
                        {{-- Las cuentas del haber van con sangría, como en el libro --}}
                        <td class="{{ $d->credit > 0 ? 'ps-5' : '' }}">{{ $d->account->name }}</td>
                        <td class="text-end">{{ $d->debit > 0 ? '$'.number_format($d->debit, 2) : '' }}</td>
                        <td class="text-end">{{ $d->credit > 0 ? '$'.number_format($d->credit, 2) : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="fw-bold">
                <tr>
                    <td colspan="2" class="text-end">Totales</td>
                    <td class="text-end">${{ number_format($partida->details->sum('debit'), 2) }}</td>
                    <td class="text-end">${{ number_format($partida->details->sum('credit'), 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="card p-3">
        <h2 class="h6"> Respaldos</h2>
        @forelse ($partida->evidences as $ev)
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                <div>
                    <div>{{ $ev->title }}</div>
                    <small class="text-secondary">{{ ucfirst($ev->type) }} · {{ $ev->source }}</small>
                </div>
                @if ($ev->url())
                    <a href="{{ $ev->url() }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        Abrir
                    </a>
                @endif
            </div>
        @empty
            <p class="text-secondary mb-0">Esta partida no tiene documentos de respaldo.</p>
        @endforelse
    </div>
@endsection