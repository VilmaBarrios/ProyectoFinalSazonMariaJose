<?php

namespace App\Http\Controllers\Captura;

use App\Http\Controllers\Controller;
use App\Http\Requests\AlternativaRequest;
use App\Models\InvestmentAlternative;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AlternativeController extends Controller
{
    // Lista de alternativas
    public function index()
    {
        $alternativas = InvestmentAlternative::withCount('evidences')->orderBy('code')->get();

        return view('captura.alternativas.index', compact('alternativas'));
    }

    // Formulario nuevo
    public function create()
    {
        return view('captura.alternativas.create');
    }

    // Guarda la alternativa nueva
    public function store(AlternativaRequest $request)
    {
        $alternativa = InvestmentAlternative::create($this->datos($request));

        return redirect()->route('captura.alternativas.show', $alternativa)
            ->with('success', "Alternativa {$alternativa->code} guardada correctamente.");
    }

    // Detalle con sus evidencias
    public function show(InvestmentAlternative $alternativa)
    {
        $alternativa->load('evidences');

        return view('captura.alternativas.show', compact('alternativa'));
    }

    // Formulario para editar
    public function edit(InvestmentAlternative $alternativa)
    {
        return view('captura.alternativas.edit', compact('alternativa'));
    }

    // Guarda los cambios
    public function update(AlternativaRequest $request, InvestmentAlternative $alternativa)
    {
        $alternativa->update($this->datos($request));

        return redirect()->route('captura.alternativas.show', $alternativa)
            ->with('success', "Alternativa {$alternativa->code} actualizada.");
    }

    // Elimina la alternativa y sus archivos
    public function destroy(InvestmentAlternative $alternativa)
    {
        DB::transaction(function () use ($alternativa) {
            foreach ($alternativa->evidences as $evidencia) {
                if ($evidencia->file_path) {
                    Storage::disk('public')->delete($evidencia->file_path);
                }
                $evidencia->delete();
            }
            $alternativa->delete();
        });

        return redirect()->route('captura.alternativas.index')
            ->with('success', "Alternativa {$alternativa->code} eliminada.");
    }

    // Pasa la TMAR y el impuesto de porcentaje a decimal (12 → 0.12)
    private function datos(AlternativaRequest $request): array
    {
        $datos = $request->validated();
        $datos['tmar'] = $datos['tmar'] / 100;
        $datos['tax_rate'] = $datos['tax_rate'] / 100;

        return $datos;
    }
}