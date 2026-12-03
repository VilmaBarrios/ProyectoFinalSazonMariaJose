<?php

namespace App\Http\Controllers\Analisis;

use App\Http\Controllers\Controller;
use App\Models\InvestmentAlternative;
use App\Services\Analisis\EconomicService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class EconomicoController extends Controller
{
    // Columnas de la alternativa que se muestran en el detalle
    const CAMPOS = [
        'inversion' => 'initial_cost',
        'ingresos'  => 'annual_income',
        'costos'    => 'annual_operating_cost',
        'rescate'   => 'salvage_value',
        'vida'      => 'useful_life',
        'impuesto'  => 'tax_rate',
    ];

    public function __construct(private EconomicService $economia) {}

    // Pantalla para comparar la alternativa A con la B
    public function index(Request $request)
    {
        $alternativas = InvestmentAlternative::orderBy('id')->get();
        $tmar = $this->tmar($request);
        $resultado = null;
        $error = null;
        $seleccion = ['a' => null, 'b' => null];

        if ($alternativas->count() >= 2) {
            [$a, $b] = $this->elegir($request, $alternativas);
            $seleccion = ['a' => $a->id, 'b' => $b->id];

            try {
                $resultado = $this->comparar($a, $b, $tmar);
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        return view('Analisis.Evaluacion.index', compact('alternativas', 'tmar', 'resultado', 'error', 'seleccion'));
    }

    // Detalle de una alternativa con depreciación, impuestos y evidencias
    public function show(Request $request, InvestmentAlternative $alternativa)
    {
        if (method_exists($alternativa, 'evidences')) {
            $alternativa->loadMissing('evidences');
        }
        $tmar = $this->tmar($request);

        try {
            $datos = $this->detalle($this->economia->evaluar($this->arreglo($alternativa, $tmar)));
        } catch (InvalidArgumentException $e) {
            abort(422, $e->getMessage());
        }

        $campos = self::CAMPOS;

        return view('Analisis.Evaluacion.show', compact('alternativa', 'tmar', 'datos', 'campos'));
    }

    // Resultados en JSON para que Reportes pueda comparar
    public function json(Request $request)
    {
        $alternativas = InvestmentAlternative::orderBy('id')->get();
        abort_if($alternativas->count() < 2, 422, 'Se necesitan al menos 2 alternativas.');

        $tmar = $this->tmar($request);
        [$a, $b] = $this->elegir($request, $alternativas);

        try {
            $c = $this->economia->comparar([$this->arreglo($a, $tmar), $this->arreglo($b, $tmar)]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        $resumen = fn ($ev) => [
            'code'          => $ev['code'],
            'nombre'        => $ev['name'],
            'vpn'           => $this->r($ev['vpn']),
            'tir'           => $this->r($ev['tir'], 6),
            'caue'          => $this->r($ev['caue']),
            'bc'            => $this->r($ev['bc']['razon'], 4),
            'vae'           => $this->r($ev['vae']),
            'vpn_horizonte' => $this->r($ev['vpn_horizonte']),
            'viable'        => $ev['viable'],
        ];

        return response()->json([
            'tmar'            => $tmar,
            'horizonte'       => $c['horizonte'],
            'a'               => $resumen($c['evaluaciones'][0]),
            'b'               => $resumen($c['evaluaciones'][1]),
            'tir_incremental' => $this->r($c['tir_incremental'], 6),
            'recomendada'     => $c['recomendada'],
            'criterios'       => $c['criterios'],
        ]);
    }

    // TMAR en porcentaje, si no la mandan se usa la que está guardada (0.12 = 12)
    private function tmar(Request $request): float
    {
        $request->validate(['tmar' => ['nullable', 'numeric', 'gt:0', 'lt:100']]);
        $defecto = (float) (InvestmentAlternative::value('tmar') ?? 0.12) * 100;

        return (float) $request->input('tmar', $defecto);
    }

    // Busca las alternativas elegidas, si no hay usa la A y la B
    private function elegir(Request $request, Collection $alternativas): array
    {
        $a = $alternativas->firstWhere('id', (int) $request->input('a'))
            ?? $alternativas->firstWhere('code', 'A') ?? $alternativas->get(0);
        $b = $alternativas->firstWhere('id', (int) $request->input('b'))
            ?? $alternativas->firstWhere('code', 'B') ?? $alternativas->get(1);

        return [$a, $b];
    }

    // Pasa la alternativa a arreglo como lo pide el EconomicService, con la TMAR elegida
    private function arreglo(InvestmentAlternative $x, float $tmar): array
    {
        $alt = $x->only([
            'code', 'name', 'initial_cost', 'useful_life', 'salvage_value',
            'annual_operating_cost', 'annual_income', 'tmar', 'tax_rate',
        ]);
        $alt['tmar'] = $tmar / 100;

        return $alt;
    }

    // Compara A y B con el EconomicService y lo deja listo para la vista
    private function comparar(InvestmentAlternative $a, InvestmentAlternative $b, float $tmar): array
    {
        $c = $this->economia->comparar([$this->arreglo($a, $tmar), $this->arreglo($b, $tmar)]);

        return [
            'a'               => ['modelo' => $a] + $this->detalle($c['evaluaciones'][0]),
            'b'               => ['modelo' => $b] + $this->detalle($c['evaluaciones'][1]),
            'tir_incremental' => $c['tir_incremental'],
            'horizonte'       => $c['horizonte'],
            'recomendada'     => $c['recomendada'] === $a->code ? $a : $b,
        ];
    }

    // Acomoda lo que devuelve evaluar() para mostrarlo en las vistas
    private function detalle(array $ev): array
    {
        $di = $ev['despues_impuestos'];

        return [
            'vpn'           => $ev['vpn'],
            'tir'           => $ev['tir'],
            'caue'          => $ev['caue'],
            'bc'            => $ev['bc']['razon'],
            'vae'           => $ev['vae'],
            'vpn_horizonte' => $ev['vpn_horizonte'] ?? null,
            'depreciacion'  => [
                'Línea recta'             => $ev['depreciacion']['linea_recta'],
                'Suma de dígitos'         => $ev['depreciacion']['suma_digitos'],
                'Saldo doble decreciente' => $ev['depreciacion']['doble_saldo'],
            ],
            'impuestos' => [
                'filas'                    => $di['filas'],
                'vpn_despues_de_impuestos' => '$' . number_format($di['vpn'], 2),
                'tir_despues_de_impuestos' => $di['tir'] !== null ? number_format($di['tir'] * 100, 2) . ' %' : 'N/D',
            ],
        ];
    }

    // Redondea, pero si no hay valor deja null
    private function r($valor, int $dec = 2)
    {
        return is_numeric($valor) ? round($valor, $dec) : null;
    }
}