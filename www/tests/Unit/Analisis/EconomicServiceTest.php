<?php

namespace Tests\Unit\Analisis;

use App\Services\Analisis\EconomicService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class EconomicServiceTest extends TestCase
{
    private EconomicService $s;
    private array $a;
    private array $b;

    protected function setUp(): void
    {
        $this->s = new EconomicService;
        $base = ['annual_income' => 2927, 'tmar' => 0.12, 'tax_rate' => 0.25];
        $this->a = $base + ['code' => 'A', 'name' => 'Equipo nuevo', 'initial_cost' => 950, 'useful_life' => 10, 'salvage_value' => 200, 'annual_operating_cost' => 150];
        $this->b = $base + ['code' => 'B', 'name' => 'Equipo usado', 'initial_cost' => 480, 'useful_life' => 4, 'salvage_value' => 50, 'annual_operating_cost' => 320];
    }

    public function test_flujo_neto_coincide_con_el_plan(): void
    {
        $this->assertEquals(2777, $this->s->flujoNetoAnual($this->a));
        $this->assertEquals(2607, $this->s->flujoNetoAnual($this->b));
    }

    public function test_indicadores_alternativa_a(): void
    {
        $e = $this->s->evaluar($this->a);
        $this->assertEqualsWithDelta(14805.06, $e['vpn'], 0.01);
        $this->assertEqualsWithDelta(2.9232, $e['tir'], 0.0001);
        $this->assertEqualsWithDelta(306.74, $e['caue'], 0.01);
        $this->assertEqualsWithDelta(9.2363, $e['bc']['razon'], 0.0001);
        $this->assertEqualsWithDelta(10988.34, $e['despues_impuestos']['vpn'], 0.01);
    }

    public function test_indicadores_alternativa_b(): void
    {
        $e = $this->s->evaluar($this->b);
        $this->assertEqualsWithDelta(7470.15, $e['vpn'], 0.01);
        $this->assertEqualsWithDelta(5.4284, $e['tir'], 0.0001);
        $this->assertEqualsWithDelta(467.57, $e['caue'], 0.01);
        $this->assertEqualsWithDelta(6.1449, $e['bc']['razon'], 0.0001);
    }

    public function test_depreciacion_termina_en_valor_de_salvamento(): void
    {
        foreach (['linea_recta', 'suma_digitos', 'doble_saldo'] as $m) {
            $cuadro = $this->s->depreciacion($m, 480, 50, 4);
            $this->assertEquals(50, end($cuadro)['valor_libros'], $m);
        }
        $this->assertEquals(107.5, $this->s->depreciacionLineaRecta(480, 50, 4)[0]['depreciacion']);
        $this->assertEquals(172, $this->s->depreciacionSumaDigitos(480, 50, 4)[0]['depreciacion']);
    }

    public function test_recomienda_equipo_nuevo(): void
    {
        $r = $this->s->comparar([$this->a, $this->b]);
        $this->assertSame('A', $r['recomendada']);
        $this->assertSame(20, $r['horizonte']);
        $this->assertGreaterThan(0.12, $r['tir_incremental']);
    }

    public function test_rechaza_tmar_en_porcentaje(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('TMAR');
        $this->s->evaluar(array_merge($this->a, ['tmar' => 12]));
    }
}