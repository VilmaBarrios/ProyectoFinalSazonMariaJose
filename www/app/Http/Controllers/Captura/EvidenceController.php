<?php

namespace App\Http\Controllers\Captura;

use App\Http\Controllers\Controller;
use App\Http\Requests\EvidenciaRequest;
use App\Models\Evidence;
use App\Models\InvestmentAlternative;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EvidenceController extends Controller
{
    // Lista con filtros
    public function index(Request $request)
    {
        $tiposRegistro = [
            'partidas' => JournalEntry::class,
            'alternativas' => InvestmentAlternative::class,
        ];

        $evidencias = Evidence::with('evidenceable')
            ->when($request->buscar, fn ($q, $buscar) => $q->where(fn ($q) => $q
                ->where('title', 'ilike', "%$buscar%")
                ->orWhere('source', 'ilike', "%$buscar%")))
            ->when($request->tipo, fn ($q, $tipo) => $q->where('type', $tipo))
            ->when($tiposRegistro[$request->respalda] ?? null, fn ($q, $clase) => $q->where('evidenceable_type', $clase))
            ->when($request->archivo === 'sin', fn ($q) => $q->whereNull('file_path'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('captura.evidencias.index', compact('evidencias'));
    }

    // Formulario nuevo (puede venir con el destino ya elegido)
    public function create(Request $request)
    {
        return view('captura.evidencias.create', $this->opciones() + [
            'evidencia' => new Evidence([
                'field' => $request->query('field'),
                'date' => now(),
            ]),
            'respaldaElegido' => $request->query('respalda'),
        ]);
    }

    // Guarda la evidencia con su archivo
    public function store(EvidenciaRequest $request)
    {
        $evidencia = new Evidence($this->datos($request));
        $evidencia->file_path = $request->file('archivo')->store('evidences', 'public');
        $evidencia->save();

        return redirect()->route('captura.evidencias.index')
            ->with('success', "Evidencia \"{$evidencia->title}\" guardada.");
    }

    // Formulario para editar
    public function edit(Evidence $evidencia)
    {
        return view('captura.evidencias.edit', $this->opciones() + [
            'evidencia' => $evidencia,
            'respaldaElegido' => $evidencia->claveDestino(),
        ]);
    }

    // Guarda los cambios (y reemplaza el archivo si suben otro)
    public function update(EvidenciaRequest $request, Evidence $evidencia)
    {
        $evidencia->fill($this->datos($request));

        if ($request->hasFile('archivo')) {
            if ($evidencia->file_path) {
                Storage::disk('public')->delete($evidencia->file_path);
            }
            $evidencia->file_path = $request->file('archivo')->store('evidences', 'public');
        }

        $evidencia->save();

        return redirect()->route('captura.evidencias.index')
            ->with('success', "Evidencia \"{$evidencia->title}\" actualizada.");
    }

    // Elimina la evidencia y su archivo
    public function destroy(Evidence $evidencia)
    {
        if ($evidencia->file_path) {
            Storage::disk('public')->delete($evidencia->file_path);
        }
        $evidencia->delete();

        return redirect()->route('captura.evidencias.index')
            ->with('success', 'Evidencia eliminada.');
    }

    // Partidas y alternativas para el selector
    private function opciones(): array
    {
        return [
            'partidas' => JournalEntry::orderBy('number')->get(),
            'alternativas' => InvestmentAlternative::orderBy('code')->get(),
        ];
    }

    // Arma los datos a guardar
    private function datos(EvidenciaRequest $request): array
    {
        $esAlternativa = $request->respalda_tipo === 'alternativa';

        return [
            'evidenceable_type' => $esAlternativa ? InvestmentAlternative::class : JournalEntry::class,
            'evidenceable_id' => (int) $request->respalda_id,
            'field' => $esAlternativa ? $request->field : null,
            'title' => $request->title,
            'type' => $request->type,
            'source' => $request->source,
            'date' => $request->date,
            'annex' => $request->annex,
        ];
    }
}