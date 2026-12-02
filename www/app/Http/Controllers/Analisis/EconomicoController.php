<?php

namespace App\Http\Controllers\Analisis;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Services\EconomicService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class EconomicController extends Controller
{
    public function __construct(private EconomicService $economia) {}

    // Pantalla de comparación A vs B
    public function index(Request $request)
    {
        $alternativas = Alternative::orderBy('id')->get();
        $tmar = $this->tmar($request);
        $resultado = null;

        if ($alternativas->count() >= 2) {
            [$a, $b] = $this->elegir($request, $alternativas);
            $resultado = $this->evaluar($a, $b, $tmar);
        }

        return view('analisis.evaluacion.index', compact('alternativas', 'tmar', 'resultado'));
    }

    // Detalle de una alternativa (depreciación, impuestos, evidencias)
    public function show(Request $request, Alternative $alternativa)
    {
        if (method_exists($alternativa, 'evidences')) {
            $alternativa->loadMissing('evidences');
        }
        $tmar = $this->tmar($request);
        $datos = $this->detalle($alternativa, $tmar / 100);

        return view('analisis.evaluacion.show', compact('alternativa', 'tmar', 'datos'));
    }

    // Resultados en JSON para la verificación cruzada de Reportes
    public function json(Request $request)
    {
        $alternativas = Alternative::orderBy('id')->get();
        abort_if($alternativas->count() < 2, 422, 'Se necesitan al menos 2 alternativas.');

        $tmar = $this->tmar($request);
        [$a, $b] = $this->elegir($request, $alternativas);
        $r = $this->evaluar($a, $b, $tmar);

        $resumen = fn ($x) => [
            'id'     => $x['modelo']->id,
            'nombre' => $x['modelo']->name,
            'vpn'    => $this->r($x['vpn']),
            'tir'    => $this->r($x['tir'], 6),
            'caue'   => $this->r($x['caue']),
            'bc'     => $this->r($x['bc'], 4),
            'vae'    => $this->r($x['vae']),
        ];

        return response()->json([
            'tmar'            => $tmar,
            'a'               => $resumen($r['a']),
            'b'               => $resumen($r['b']),
            'tir_incremental' => $this->r($r['tir_incremental'], 6),
            'recomendada'     => [
                'id'     => $r['recomendada']->id,
                'nombre' => $r['recomendada']->name,
            ],
        ]);
    }

    // TMAR en porcentaje (por defecto 12 %)
    private function tmar(Request $request): float
    {
        $request->validate(['tmar' => ['nullable', 'numeric', 'min:0', 'max:100']]);

        return (float) $request->input('tmar', 12);
    }

    // Alternativas elegidas en el formulario (por defecto las 2 primeras)
    private function elegir(Request $request, Collection $alternativas): array
    {
        $a = $alternativas->firstWhere('id', (int) $request->input('a')) ?? $alternativas[0];
        $b = $alternativas->firstWhere('id', (int) $request->input('b')) ?? $alternativas[1];

        return [$a, $b];
    }

    // Compara A vs B y elige la de mayor VPN
    private function evaluar(Alternative $a, Alternative $b, float $tmar): array
    {
        $i  = $tmar / 100;
        $ra = $this->detalle($a, $i);
        $rb = $this->detalle($b, $i);

        return [
            'a'               => ['modelo' => $a] + $ra,
            'b'               => ['modelo' => $b] + $rb,
            'tir_incremental' => $this->economia->tirIncremental($a, $b),
            'recomendada'     => $ra['vpn'] >= $rb['vpn'] ? $a : $b,
        ];
    }

    // ÚNICO lugar que llama al EconomicService: si tus métodos se llaman distinto, cámbialos aquí
    private function detalle(Alternative $x, float $i): array
    {
        $s = $this->economia;

        return [
            'vpn'  => $s->vpn($x, $i),
            'tir'  => $s->tir($x),
            'caue' => $s->caue($x, $i),
            'bc'   => $s->beneficioCosto($x, $i),
            'vae'  => $s->vae($x, $i),
            'depreciacion' => [
                'Línea recta'             => $s->depreciacion($x, 'linea_recta'),
                'Suma de dígitos'         => $s->depreciacion($x, 'suma_digitos'),
                'Saldo doble decreciente' => $s->depreciacion($x, 'saldo_doble'),
            ],
            'impuestos' => $s->despuesImpuestos($x, $i),
        ];
    }

    // Redondeo que respeta null (ej. TIR que no existe)
    private function r($valor, int $dec = 2)
    {
        return is_numeric($valor) ? round($valor, $dec) : null;
    }
}
