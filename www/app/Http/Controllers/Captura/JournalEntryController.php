<?php

namespace App\Http\Controllers\Captura;

use App\Http\Controllers\Controller;
use App\Http\Requests\PartidaRequest;
use App\Models\Account;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JournalEntryController extends Controller
{
    // Lista de partidas con búsqueda y filtros
    public function index(Request $request)
    {
        $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ], [
            'hasta.after_or_equal' => 'La fecha final debe ser igual o mayor a la inicial.',
        ]);

        $partidas = JournalEntry::query()
            ->withSum('details as total', 'debit')
            ->withCount('evidences')
            ->when($request->buscar, function ($q, $buscar) {
                $q->where(fn ($q) => $q->where('description', 'ilike', "%$buscar%")
                    ->orWhere('number', is_numeric($buscar) ? (int) $buscar : 0));
            })
            ->when($request->desde, fn ($q, $desde) => $q->whereDate('date', '>=', $desde))
            ->when($request->hasta, fn ($q, $hasta) => $q->whereDate('date', '<=', $hasta))
            ->orderBy('date')
            ->orderBy('number')
            ->paginate(10)
            ->withQueryString();

        return view('captura.partidas.index', compact('partidas'));
    }

    // Formulario para nueva partida
    public function create()
    {
        return view('captura.partidas.create', [
            'cuentas' => $this->cuentas(),
            'siguiente' => (JournalEntry::max('number') ?? 0) + 1,
        ]);
    }

    // Guarda la partida nueva
    public function store(PartidaRequest $request)
    {
        $partida = DB::transaction(function () use ($request) {
            $partida = JournalEntry::create([
                'number' => (JournalEntry::max('number') ?? 0) + 1,
                'date' => $request->fecha,
                'description' => $request->descripcion,
                'user_id' => $request->user()->id,
            ]);

            $this->guardarDetalles($partida, $request->detalles);
            $this->guardarRespaldo($partida, $request);

            return $partida;
        });

        return redirect()->route('captura.partidas.show', $partida)
            ->with('success', "Partida N° {$partida->number} guardada correctamente.");
    }

    // Detalle de una partida
    public function show(JournalEntry $partida)
    {
        $partida->load(['details.account', 'evidences']);

        return view('captura.partidas.show', compact('partida'));
    }

    // Formulario para editar
    public function edit(JournalEntry $partida)
    {
        $partida->load('details');

        return view('captura.partidas.edit', [
            'partida' => $partida,
            'cuentas' => $this->cuentas(),
        ]);
    }

    // Guarda los cambios
    public function update(PartidaRequest $request, JournalEntry $partida)
    {
        DB::transaction(function () use ($request, $partida) {
            $partida->update([
                'date' => $request->fecha,
                'description' => $request->descripcion,
            ]);

            $partida->details()->delete(); // se reemplazan todas las líneas
            $this->guardarDetalles($partida, $request->detalles);
            $this->guardarRespaldo($partida, $request);
        });

        return redirect()->route('captura.partidas.show', $partida)
            ->with('success', "Partida N° {$partida->number} actualizada.");
    }

    // Elimina la partida, sus líneas y sus archivos
    public function destroy(JournalEntry $partida)
    {
        DB::transaction(function () use ($partida) {
            foreach ($partida->evidences as $evidencia) {
                if ($evidencia->file_path) {
                    Storage::disk('public')->delete($evidencia->file_path);
                }
                $evidencia->delete();
            }
            $partida->delete();
        });

        return redirect()->route('captura.partidas.index')
            ->with('success', "Partida N° {$partida->number} eliminada.");
    }

    // Cuentas agrupadas por tipo para el selector
    private function cuentas()
    {
        return Account::orderBy('code')->get()->groupBy('type');
    }

    // Guarda cada línea (debe / haber)
    private function guardarDetalles(JournalEntry $partida, array $detalles): void
    {
        foreach ($detalles as $linea) {
            $partida->details()->create([
                'account_id' => $linea['cuenta_id'],
                'debit' => (float) ($linea['debe'] ?? 0),
                'credit' => (float) ($linea['haber'] ?? 0),
            ]);
        }
    }

    // Guarda el archivo de respaldo como evidencia
    private function guardarRespaldo(JournalEntry $partida, Request $request): void
    {
        if (! $request->hasFile('respaldo')) {
            return;
        }

        $partida->evidences()->create([
            'title' => "Respaldo de la partida N° {$partida->number}",
            'type' => $request->respaldo_tipo,
            'file_path' => $request->file('respaldo')->store('evidences', 'public'),
            'source' => $request->file('respaldo')->getClientOriginalName(),
            'date' => $request->fecha,
        ]);
    }
}