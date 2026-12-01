<?php

namespace App\Services\Analisis;

use InvalidArgumentException;

class EconomicService
{
    /* Validación de datos */

    public function validar(array $alt): void
    {
        $nombre = $alt['code'] ?? '?';
        foreach (['code', 'name', 'initial_cost', 'useful_life', 'salvage_value', 'annual_operating_cost', 'annual_income', 'tmar', 'tax_rate'] as $campo) {
            if (! array_key_exists($campo, $alt) || $alt[$campo] === null || $alt[$campo] === '') {
                throw new InvalidArgumentException("Alternativa $nombre: falta el dato '$campo'.");
            }
        }
        foreach (['initial_cost', 'useful_life', 'salvage_value', 'annual_operating_cost', 'annual_income', 'tmar', 'tax_rate'] as $campo) {
            if (! is_numeric($alt[$campo])) {
                throw new InvalidArgumentException("Alternativa $nombre: '$campo' debe ser numérico.");
            }
        }

        $reglas = [
            [$alt['initial_cost'] > 0, 'la inversión inicial debe ser mayor que 0'],
            [(int) $alt['useful_life'] == $alt['useful_life'] && $alt['useful_life'] >= 1, 'la vida útil debe ser un número entero de años (mínimo 1)'],
            [$alt['salvage_value'] >= 0, 'el valor de salvamento no puede ser negativo'],
            [$alt['salvage_value'] < $alt['initial_cost'], 'el valor de salvamento debe ser menor que la inversión inicial'],
            [$alt['annual_operating_cost'] >= 0, 'el costo de operación no puede ser negativo'],
            [$alt['annual_income'] >= 0, 'el ingreso anual no puede ser negativo'],
            [$alt['tmar'] > 0 && $alt['tmar'] < 1, 'la TMAR debe ir en decimal entre 0 y 1 (12 % = 0.12)'],
            [$alt['tax_rate'] >= 0 && $alt['tax_rate'] < 1, 'la tasa de impuesto debe ir en decimal entre 0 y 1 (25 % = 0.25)'],
        ];
        foreach ($reglas as [$cumple, $mensaje]) {
            if (! $cumple) {
                throw new InvalidArgumentException("Alternativa $nombre: $mensaje.");
            }
        }
    }

    /* Factores de interés compuesto */

    public function fp(float $i, int $n): float   // (F/P,i,n)
    {
        return (1 + $i) ** $n;
    }

    public function pf(float $i, int $n): float   // (P/F,i,n)
    {
        return 1 / ((1 + $i) ** $n);
    }

    public function pa(float $i, int $n): float   // (P/A,i,n)
    {
        return ((1 + $i) ** $n - 1) / ($i * (1 + $i) ** $n);
    }

    public function ap(float $i, int $n): float   // (A/P,i,n)
    {
        return 1 / $this->pa($i, $n);
    }

    public function af(float $i, int $n): float   // (A/F,i,n)
    {
        return $i / ((1 + $i) ** $n - 1);
    }

    public function fa(float $i, int $n): float   // (F/A,i,n)
    {
        return ((1 + $i) ** $n - 1) / $i;
    }

    /*Depreciación*/

    /** Línea recta: D = (P - VS) / n */
    public function depreciacionLineaRecta(float $p, float $vs, int $n): array
    {
        $d = ($p - $vs) / $n;

        return $this->armarCuadro($p, array_fill(0, $n, $d));
    }

    /** Suma de dígitos de los años: D_t = (n - t + 1) / SDA * (P - VS) */
    public function depreciacionSumaDigitos(float $p, float $vs, int $n): array
    {
        $sda = $n * ($n + 1) / 2;
        $deps = [];
        for ($t = 1; $t <= $n; $t++) {
            $deps[] = ($n - $t + 1) / $sda * ($p - $vs);
        }

        return $this->armarCuadro($p, $deps);
    }

    public function depreciacionDobleSaldo(float $p, float $vs, int $n): array
    {
        $tasa = 2 / $n;
        $libros = $p;
        $deps = [];
        for ($t = 1; $t <= $n; $t++) {
            $d = $libros * $tasa;
            if ($libros - $d < $vs) {
                $d = $libros - $vs;
            }
            if ($t === $n) {
                $d = $libros - $vs;
            }
            $d = max($d, 0);
            $deps[] = $d;
            $libros -= $d;
        }

        return $this->armarCuadro($p, $deps);
    }

    public function depreciacion(string $metodo, float $p, float $vs, int $n): array
    {
        return match ($metodo) {
            'linea_recta' => $this->depreciacionLineaRecta($p, $vs, $n),
            'suma_digitos' => $this->depreciacionSumaDigitos($p, $vs, $n),
            'doble_saldo' => $this->depreciacionDobleSaldo($p, $vs, $n),
            default => throw new InvalidArgumentException("Método de depreciación no válido: $metodo"),
        };
    }

    private function armarCuadro(float $p, array $deps): array
    {
        $filas = [];
        $acum = 0;
        foreach ($deps as $k => $d) {
            $acum += $d;
            $filas[] = [
                'anio' => $k + 1,
                'depreciacion' => round($d, 2),
                'acumulada' => round($acum, 2),
                'valor_libros' => round($p - $acum, 2),
            ];
        }

        return $filas;
    }

    /* Flujos, VPN y TIR */

    /** Flujo neto anual antes de impuestos = ingreso - costo de operación */
    public function flujoNetoAnual(array $alt): float
    {
        return $alt['annual_income'] - $alt['annual_operating_cost'];
    }

    /** Flujos por año: [0 => -P, 1..n => flujo neto, n => + VS] */
    public function flujos(array $alt): array
    {
        $n = (int) $alt['useful_life'];
        $flujos = [-$alt['initial_cost']];
        for ($t = 1; $t <= $n; $t++) {
            $flujos[] = $this->flujoNetoAnual($alt);
        }
        $flujos[$n] += $alt['salvage_value'];

        return $flujos;
    }

    public function vpn(array $flujos, float $i): float
    {
        $total = 0;
        foreach ($flujos as $t => $f) {
            $total += $f / ((1 + $i) ** $t);
        }

        return $total;
    }

    public function tir(array $flujos): ?float
    {
        $bajo = -0.99;
        $alto = 1.0;
        while ($this->vpn($flujos, $alto) > 0 && $alto < 1000) {
            $alto *= 2;
        }
        if ($this->vpn($flujos, $bajo) * $this->vpn($flujos, $alto) > 0) {
            return null;
        }
        $medio = 0;
        for ($k = 0; $k < 200; $k++) {
            $medio = ($bajo + $alto) / 2;
            if ($this->vpn($flujos, $bajo) * $this->vpn($flujos, $medio) <= 0) {
                $alto = $medio;
            } else {
                $bajo = $medio;
            }
        }

        return $medio;
    }

    public function caue(array $alt): float
    {
        $i = $alt['tmar'];
        $n = (int) $alt['useful_life'];

        return $alt['initial_cost'] * $this->ap($i, $n)
            - $alt['salvage_value'] * $this->af($i, $n)
            + $alt['annual_operating_cost'];
    }

    public function vae(array $alt): float
    {
        return $this->vpn($this->flujos($alt), $alt['tmar']) * $this->ap($alt['tmar'], (int) $alt['useful_life']);
    }

  
    public function beneficioCosto(array $alt): array
    {
        $i = $alt['tmar'];
        $n = (int) $alt['useful_life'];
        $vpB = $alt['annual_income'] * $this->pa($i, $n) + $alt['salvage_value'] * $this->pf($i, $n);
        $vpC = $alt['initial_cost'] + $alt['annual_operating_cost'] * $this->pa($i, $n);

        return ['vp_beneficios' => $vpB, 'vp_costos' => $vpC, 'razon' => $vpB / $vpC];
    }

    /*Después de impuestos*/
    public function despuesImpuestos(array $alt, string $metodo = 'linea_recta'): array
    {
        $this->validar($alt);
        $n = (int) $alt['useful_life'];
        $t = $alt['tax_rate'];
        $cuadro = $this->depreciacion($metodo, $alt['initial_cost'], $alt['salvage_value'], $n);
        $feai = $this->flujoNetoAnual($alt);

        $filas = [];
        $flujos = [-$alt['initial_cost']];
        foreach ($cuadro as $fila) {
            $d = $fila['depreciacion'];
            $rg = $feai - $d;
            $imp = $rg * $t;
            $fedi = $feai - $imp;
            $filas[] = [
                'anio' => $fila['anio'],
                'feai' => round($feai, 2),
                'depreciacion' => $d,
                'renta_gravable' => round($rg, 2),
                'impuesto' => round($imp, 2),
                'fedi' => round($fedi, 2),
            ];
            $flujos[] = $fedi;
        }
        $flujos[$n] += $alt['salvage_value'];

        return [
            'metodo' => $metodo,
            'filas' => $filas,
            'flujos' => $flujos,
            'vpn' => $this->vpn($flujos, $alt['tmar']),
            'tir' => $this->tir($flujos),
        ];
    }

    /*Evaluación completa y comparación*/

    public function evaluar(array $alt): array
    {
        $this->validar($alt);
        $flujos = $this->flujos($alt);
        $p = $alt['initial_cost'];
        $vs = $alt['salvage_value'];
        $n = (int) $alt['useful_life'];

        return [
            'code' => $alt['code'],
            'name' => $alt['name'],
            'parametros' => $alt,
            'flujo_neto_anual' => $this->flujoNetoAnual($alt),
            'flujos' => $flujos,
            'vpn' => $this->vpn($flujos, $alt['tmar']),
            'tir' => $this->tir($flujos),
            'caue' => $this->caue($alt),
            'vae' => $this->vae($alt),
            'bc' => $this->beneficioCosto($alt),
            'depreciacion' => [
                'linea_recta' => $this->depreciacionLineaRecta($p, $vs, $n),
                'suma_digitos' => $this->depreciacionSumaDigitos($p, $vs, $n),
                'doble_saldo' => $this->depreciacionDobleSaldo($p, $vs, $n),
            ],
            'despues_impuestos' => $this->despuesImpuestos($alt, 'linea_recta'),
        ];
    }

    /** Mínimo común múltiplo de las vidas útiles (para comparar VPN con vidas distintas). */
    public function mcm(array $vidas): int
    {
        $mcd = function (int $a, int $b): int {
            while ($b !== 0) {
                [$a, $b] = [$b, $a % $b];
            }

            return $a;
        };

        return array_reduce($vidas, fn ($acc, $n) => intdiv($acc * $n, $mcd($acc, $n)), 1);
    }

    public function flujosHorizonte(array $alt, int $horizonte): array
    {
        $n = (int) $alt['useful_life'];
        $flujos = array_fill(0, $horizonte + 1, 0.0);
        for ($inicio = 0; $inicio < $horizonte; $inicio += $n) {
            $flujos[$inicio] -= $alt['initial_cost'];
            for ($t = 1; $t <= $n; $t++) {
                $flujos[$inicio + $t] += $this->flujoNetoAnual($alt);
            }
            $flujos[$inicio + $n] += $alt['salvage_value'];
        }

        return $flujos;
    }

    public function comparar(array $alternativas): array
    {
        if (count($alternativas) < 2) {
            throw new InvalidArgumentException('Se necesitan al menos 2 alternativas para comparar.');
        }
        $evaluaciones = array_map(fn ($a) => $this->evaluar($a), $alternativas);
        $horizonte = $this->mcm(array_map(fn ($a) => (int) $a['useful_life'], $alternativas));
        $tmar = $alternativas[0]['tmar'];

        foreach ($evaluaciones as $k => $ev) {
            $evaluaciones[$k]['vpn_horizonte'] = $this->vpn($this->flujosHorizonte($alternativas[$k], $horizonte), $tmar);
            $evaluaciones[$k]['viable'] = $ev['vpn'] > 0 && $ev['bc']['razon'] > 1 && ($ev['tir'] ?? -1) > $tmar;
        }

        $orden = $evaluaciones;
        usort($orden, fn ($a, $b) => $b['vae'] <=> $a['vae']);
        $mejor = $orden[0];
        $segunda = $orden[1] ?? null;

        // TIR incremental (mejor - segunda) en el horizonte MCM
        $tirIncremental = null;
        if ($segunda) {
            $fMejor = $this->flujosHorizonte($this->buscar($alternativas, $mejor['code']), $horizonte);
            $fSeg = $this->flujosHorizonte($this->buscar($alternativas, $segunda['code']), $horizonte);
            $delta = array_map(fn ($x, $y) => $x - $y, $fMejor, $fSeg);
            $tirIncremental = $this->tir($delta);
        }

        return [
            'tmar' => $tmar,
            'horizonte' => $horizonte,
            'evaluaciones' => $evaluaciones,
            'recomendada' => $mejor['code'],
            'tir_incremental' => $tirIncremental,
            'criterios' => [
                'mayor_vae' => $mejor['code'],
                'menor_caue' => $this->mejorPor($evaluaciones, fn ($e) => $e['caue'], false),
                'mayor_vpn_horizonte' => $this->mejorPor($evaluaciones, fn ($e) => $e['vpn_horizonte']),
                'mayor_bc' => $this->mejorPor($evaluaciones, fn ($e) => $e['bc']['razon']),
                'mayor_tir' => $this->mejorPor($evaluaciones, fn ($e) => $e['tir'] ?? -INF),
            ],
        ];
    }
    private function mejorPor(array $items, callable $valor, bool $mayor = true): string
    {
        usort($items, fn ($a, $b) => $mayor ? $valor($b) <=> $valor($a) : $valor($a) <=> $valor($b));

        return $items[0]['code'];
    }

    private function buscar(array $alternativas, string $code): array
    {
        foreach ($alternativas as $a) {
            if ($a['code'] === $code) {
                return $a;
            }
        }
        throw new InvalidArgumentException("Alternativa $code no encontrada");
    }
}