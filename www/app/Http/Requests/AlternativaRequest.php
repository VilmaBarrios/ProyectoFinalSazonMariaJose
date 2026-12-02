<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Reglas para guardar una alternativa de inversión
class AlternativaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    // Limpia el código antes de validar (sin espacios y en mayúscula)
    protected function prepareForValidation(): void
    {
        $this->merge(['code' => strtoupper(trim((string) $this->code))]);
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required', 'string', 'max:5', 'regex:/^[A-Z0-9]+$/',
                Rule::unique('investment_alternatives', 'code')->ignore($this->route('alternativa')),
            ],
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'initial_cost' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'useful_life' => ['required', 'integer', 'min:1', 'max:50'],
            'salvage_value' => ['required', 'numeric', 'min:0', 'lt:initial_cost'],
            'annual_operating_cost' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'annual_income' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'tmar' => ['required', 'numeric', 'gt:0', 'lt:100'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'lt:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Escribe el código (ej: A).',
            'code.max' => 'El código puede tener máximo 5 caracteres.',
            'code.regex' => 'El código solo puede tener letras y números, sin espacios.',
            'code.unique' => 'Ya existe una alternativa con ese código.',
            'name.required' => 'Escribe el nombre de la alternativa.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'name.max' => 'El nombre es demasiado largo.',
            'description.max' => 'La descripción es demasiado larga.',
            'initial_cost.required' => 'Escribe la inversión inicial.',
            'initial_cost.gt' => 'La inversión inicial debe ser mayor que 0.',
            'useful_life.required' => 'Escribe la vida útil.',
            'useful_life.integer' => 'La vida útil debe ser un número entero de años.',
            'useful_life.min' => 'La vida útil debe ser de al menos 1 año.',
            'useful_life.max' => 'La vida útil no puede pasar de 50 años.',
            'salvage_value.required' => 'Escribe el valor de salvamento (puede ser 0).',
            'salvage_value.min' => 'El valor de salvamento no puede ser negativo.',
            'salvage_value.lt' => 'El valor de salvamento debe ser menor que la inversión inicial.',
            'annual_operating_cost.required' => 'Escribe el costo de operación anual.',
            'annual_operating_cost.min' => 'El costo de operación no puede ser negativo.',
            'annual_income.required' => 'Escribe el ingreso anual.',
            'annual_income.min' => 'El ingreso anual no puede ser negativo.',
            'tmar.required' => 'Escribe la TMAR.',
            'tmar.gt' => 'La TMAR debe ser mayor que 0 %.',
            'tmar.lt' => 'La TMAR debe ser menor que 100 %.',
            'tax_rate.required' => 'Escribe la tasa de impuesto (puede ser 0).',
            'tax_rate.min' => 'La tasa de impuesto no puede ser negativa.',
            'tax_rate.lt' => 'La tasa de impuesto debe ser menor que 100 %.',
            '*.numeric' => 'Este campo debe ser un número.',
            '*.max' => 'El valor es demasiado grande.',
        ];
    }
}