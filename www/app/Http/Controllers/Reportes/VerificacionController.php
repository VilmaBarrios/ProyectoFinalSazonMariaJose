<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\InvestmentAlternative;
use App\Services\Analisis\EconomicService;
use Illuminate\Http\Request;

class VerificacionController extends Controller
{
    /**
     * Compara los indicadores financieros calculados por el sistema contra los valores manuales.
     * Evalúa VPN, TIR, CAUE y Relación B/C por alternativa y determina su porcentaje de desviación.
     */
    public function index(Request $request, EconomicService $economic)
    {
        // Obtiene todas las alternativas de inversión ordenadas por código (A, B, etc.)
        $alternativas = InvestmentAlternative::orderBy('code')->get();
        $manuales = $request->input('manual', []);
        $comparaciones = [];

        foreach ($alternativas as $alt) {
            // Ejecuta la evaluación financiera mediante el servicio de Ingeniería Económica
            $ev = $economic->evaluar($alt->toEconomicArray());
            $id = $alt->id;

            // Normaliza los resultados del sistema (convierte TIR a porcentaje y redondea decimales)
            $sistema = [
                'vpn' => round((float) $ev['vpn'], 2),
                'tir' => $ev['tir'] !== null ? round((float) $ev['tir'] * 100, 2) : null,
                'caue' => round((float) $ev['caue'], 2),
                'bc' => round((float) $ev['bc']['razon'], 4),
            ];

            // Toma los valores ingresados por el usuario o usa los del sistema como base inicial
            $ingresado = [
                'vpn' => isset($manuales[$id]['vpn']) && $manuales[$id]['vpn'] !== '' ? (float) $manuales[$id]['vpn'] : $sistema['vpn'],
                'tir' => isset($manuales[$id]['tir']) && $manuales[$id]['tir'] !== '' ? (float) $manuales[$id]['tir'] : $sistema['tir'],
                'caue' => isset($manuales[$id]['caue']) && $manuales[$id]['caue'] !== '' ? (float) $manuales[$id]['caue'] : $sistema['caue'],
                'bc' => isset($manuales[$id]['bc']) && $manuales[$id]['bc'] !== '' ? (float) $manuales[$id]['bc'] : $sistema['bc'],
            ];

            // Calcula el porcentaje de variación relativa entre el cálculo manual y el del sistema
            $diferencias = [];
            foreach (['vpn', 'tir', 'caue', 'bc'] as $indicador) {
                $valSis = $sistema[$indicador];
                $valMan = $ingresado[$indicador];

                if ($valSis === null || $valMan === null) {
                    $diferencias[$indicador] = null;
                } elseif (abs($valSis) < 0.0001) {
                    // Evita división por cero cuando el valor de referencia tiende a 0
                    $diferencias[$indicador] = abs($valMan) < 0.0001 ? 0.0 : 100.0;
                } else {
                    $diferencias[$indicador] = round((abs($valMan - $valSis) / abs($valSis)) * 100, 2);
                }
            }

            $comparaciones[] = [
                'alternativa' => $alt,
                'sistema' => $sistema,
                'manual' => $ingresado,
                'diferencia' => $diferencias,
            ];
        }

        return view('reportes.verificacion', compact('comparaciones'));
    }
}