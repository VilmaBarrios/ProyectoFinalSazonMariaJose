<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Evidence;
use App\Models\InvestmentAlternative;
use App\Models\JournalEntry;
use Illuminate\Database\Seeder;

class ComedorSeeder extends Seeder
{
    public function run(): void
    {
        // Catálogo de cuentas: código, nombre, tipo, naturaleza, elemento del costo
        $c = [];
        foreach ([
            ['1101', 'Efectivo y equivalentes', 'activo', 'deudora', null],
            ['1102', 'Inventario de materia prima', 'activo', 'deudora', null],
            ['1201', 'Cocina industrial 3 quemadores', 'activo', 'deudora', null],
            ['1202', 'Refrigerador comercial', 'activo', 'deudora', null],
            ['1203', 'Mobiliario', 'activo', 'deudora', null],
            ['1204', 'Vajilla y utensilios', 'activo', 'deudora', null],
            ['1205', 'Cilindros de gas', 'activo', 'deudora', null],
            ['3101', 'Capital', 'patrimonio', 'acreedora', null],
            ['4101', 'Ventas de menús', 'ingreso', 'acreedora', null],
            ['5101', 'Materia prima directa', 'costo', 'deudora', 'MPD'],
            ['5102', 'Mano de obra directa', 'costo', 'deudora', 'MOD'],
            ['5103', 'Gas propano', 'costo', 'deudora', 'CIF'],
            ['5104', 'Energía eléctrica', 'costo', 'deudora', 'CIF'],
            ['5105', 'Agua potable', 'costo', 'deudora', 'CIF'],
            ['6101', 'Gastos de operación', 'gasto', 'deudora', null],
        ] as [$code, $name, $type, $nature, $element]) {
            $c[$code] = Account::updateOrCreate(
                ['code' => $code],
                compact('name', 'type', 'nature') + ['cost_element' => $element]
            );
        }

        // Partidas del Libro Diario: número, fecha, concepto, [cuenta, debe, haber]
        $partidas = [
            [1, '2026-09-01', 'Balance de apertura del comedor', [
                ['1101', 100, 0], ['1201', 350, 0], ['1202', 600, 0], ['1203', 450, 0],
                ['1204', 180, 0], ['1205', 100, 0], ['1102', 250, 0], ['3101', 0, 2030],
            ]],
            [2, '2026-09-30', 'Ventas del mes: 810 menús', [['1101', 6480, 0], ['4101', 0, 6480]]],
            [3, '2026-09-30', 'Compras de materia prima del mes', [['5101', 2916, 0], ['1101', 0, 2916]]],
            [4, '2026-09-30', 'Pago de mano de obra (1 empleada, $15/día)', [['5102', 450, 0], ['1101', 0, 450]]],
            [5, '2026-09-30', 'Pago de gas propano', [['5103', 120, 0], ['1101', 0, 120]]],
            [6, '2026-09-30', 'Pago de energía eléctrica y agua', [['5104', 90, 0], ['5105', 7, 0], ['1101', 0, 97]]],
            [7, '2026-09-30', 'Gastos de operación del mes', [['6101', 120, 0], ['1101', 0, 120]]],
        ];

        foreach ($partidas as [$num, $date, $desc, $lineas]) {
            $entry = JournalEntry::updateOrCreate(['number' => $num], ['date' => $date, 'description' => $desc]);
            $entry->details()->delete(); // evita duplicados si se corre dos veces
            foreach ($lineas as [$code, $debit, $credit]) {
                $entry->details()->create([
                    'account_id' => $c[$code]->id,
                    'debit' => $debit,
                    'credit' => $credit,
                ]);
            }
        }

        // Alternativas de inversión
        $a = InvestmentAlternative::updateOrCreate(['code' => 'A'], [
            'name' => 'Equipo nuevo',
            'description' => 'Compra de equipo de cocina nuevo',
            'initial_cost' => 950,
            'useful_life' => 10,
            'salvage_value' => 200,
            'annual_operating_cost' => 150,
            'annual_income' => 2927,
            'tmar' => 0.12,
            'tax_rate' => 0.25,
        ]);

        $b = InvestmentAlternative::updateOrCreate(['code' => 'B'], [
            'name' => 'Equipo usado',
            'description' => 'Compra de equipo de cocina usado',
            'initial_cost' => 480,
            'useful_life' => 4,
            'salvage_value' => 50,
            'annual_operating_cost' => 320,
            'annual_income' => 2927,
            'tmar' => 0.12,
            'tax_rate' => 0.25,
        ]);

        // Evidencias de cada dato (el archivo se sube después desde el sistema)
        $evidencia = fn ($modelo, $campo, $titulo, $tipo, $fuente, $anexo) => Evidence::updateOrCreate(
            [
                'evidenceable_type' => $modelo::class,
                'evidenceable_id' => $modelo->id,
                'field' => $campo,
                'title' => $titulo,
            ],
            ['type' => $tipo, 'source' => $fuente, 'annex' => $anexo]
        );

        $evidencia($a, 'initial_cost', 'Cotización equipo nuevo', 'cotizacion', 'Cotización de proveedor', '3');
        $evidencia($b, 'initial_cost', 'Cotización equipo usado', 'cotizacion', 'Cotización de vendedor', '4');

        foreach ([$a, $b] as $alt) {
            foreach (['useful_life', 'salvage_value', 'annual_operating_cost', 'annual_income'] as $campo) {
                $evidencia($alt, $campo, 'Entrevista a la propietaria', 'entrevista', 'Entrevista formal con la propietaria del comedor', '2');
            }
        }
    }
}