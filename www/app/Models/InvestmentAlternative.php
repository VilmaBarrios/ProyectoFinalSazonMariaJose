<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class InvestmentAlternative extends Model
{
    protected $fillable = [
        'code', 'name', 'description', 'initial_cost', 'useful_life', 'salvage_value',
        'annual_operating_cost', 'annual_income', 'tmar', 'tax_rate',
    ];

    public function evidences(): MorphMany
    {
        return $this->morphMany(Evidence::class, 'evidenceable');
    }

    // Convierte los datos al formato que usa EconomicService
    public function toEconomicArray(): array
    {
        return [
            'code' => $this->code,
            'name' => $this->name,
            'initial_cost' => (float) $this->initial_cost,
            'useful_life' => (int) $this->useful_life,
            'salvage_value' => (float) $this->salvage_value,
            'annual_operating_cost' => (float) $this->annual_operating_cost,
            'annual_income' => (float) $this->annual_income,
            'tmar' => (float) $this->tmar,
            'tax_rate' => (float) $this->tax_rate,
        ];
    }
    public const CAMPOS = [
        'initial_cost' => 'Inversión inicial',
        'useful_life' => 'Vida útil',
        'salvage_value' => 'Valor de salvamento',
        'annual_operating_cost' => 'Costo de operación anual',
        'annual_income' => 'Ingreso anual',
        'tmar' => 'TMAR',
        'tax_rate' => 'Tasa de impuesto',
    ];
}