<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

// Reglas para guardar una partida del Libro Diario
class PartidaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'fecha' => ['required', 'date', 'before_or_equal:today'],
            'descripcion' => ['required', 'string', 'min:5', 'max:255'],
            'detalles' => ['required', 'array', 'min:2'],
            'detalles.*.cuenta_id' => ['required', 'integer', 'exists:accounts,id'],
            'detalles.*.debe' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'detalles.*.haber' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'respaldo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'respaldo_tipo' => ['required_with:respaldo', 'nullable', 'in:factura,recibo,ticket,cotizacion,foto,otro'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.required' => 'Escribe la fecha de la partida.',
            'fecha.date' => 'La fecha no es válida.',
            'fecha.before_or_equal' => 'La fecha no puede ser futura.',
            'descripcion.required' => 'Escribe el concepto de la partida.',
            'descripcion.min' => 'El concepto debe tener al menos 5 caracteres.',
            'descripcion.max' => 'El concepto es demasiado largo.',
            'detalles.required' => 'Agrega las líneas de la partida.',
            'detalles.min' => 'La partida necesita al menos 2 líneas (un cargo y un abono).',
            'detalles.*.cuenta_id.required' => 'Elige la cuenta en cada línea.',
            'detalles.*.cuenta_id.exists' => 'Una de las cuentas no existe.',
            'detalles.*.debe.numeric' => 'El debe debe ser un número.',
            'detalles.*.debe.min' => 'El debe no puede ser negativo.',
            'detalles.*.haber.numeric' => 'El haber debe ser un número.',
            'detalles.*.haber.min' => 'El haber no puede ser negativo.',
            'respaldo.mimes' => 'El respaldo debe ser JPG, PNG o PDF.',
            'respaldo.max' => 'El respaldo no puede pesar más de 5 MB.',
            'respaldo_tipo.required_with' => 'Elige qué tipo de documento es el respaldo.',
        ];
    }

    // Revisiones extra: partida doble
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $detalles = $this->input('detalles', []);
            if (! is_array($detalles) || $v->errors()->isNotEmpty()) {
                return;
            }

            $totalDebe = 0;
            $totalHaber = 0;

            foreach ($detalles as $i => $linea) {
                $debe = (float) ($linea['debe'] ?? 0);
                $haber = (float) ($linea['haber'] ?? 0);
                $n = $i + 1;

                if ($debe > 0 && $haber > 0) {
                    $v->errors()->add("detalles.$i.debe", "Línea $n: no puede tener debe y haber a la vez.");
                }
                if ($debe == 0 && $haber == 0) {
                    $v->errors()->add("detalles.$i.debe", "Línea $n: escribe un monto en debe o en haber.");
                }

                $totalDebe += $debe;
                $totalHaber += $haber;
            }

            if (round($totalDebe, 2) !== round($totalHaber, 2)) {
                $v->errors()->add('detalles', sprintf(
                    'La partida no cuadra: Debe $%s y Haber $%s.',
                    number_format($totalDebe, 2),
                    number_format($totalHaber, 2)
                ));
            }
        });
    }
}