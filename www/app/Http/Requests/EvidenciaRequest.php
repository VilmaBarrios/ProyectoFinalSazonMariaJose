<?php

namespace App\Http\Requests;

use App\Models\Evidence;
use App\Models\InvestmentAlternative;
use App\Models\JournalEntry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

// Reglas para subir o editar una evidencia
class EvidenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    // Separa "alternativa:1" en tipo y número
    protected function prepareForValidation(): void
    {
        [$tipo, $id] = array_pad(explode(':', (string) $this->respalda, 2), 2, null);

        $this->merge(['respalda_tipo' => $tipo, 'respalda_id' => $id]);
    }

    public function rules(): array
    {
        $nueva = $this->isMethod('post');

        return [
            'respalda' => ['required', 'regex:/^(partida|alternativa):\d+$/'],
            'field' => ['nullable', 'required_if:respalda_tipo,alternativa', 'in:'.implode(',', array_keys(InvestmentAlternative::CAMPOS))],
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'type' => ['required', 'in:'.implode(',', array_keys(Evidence::TIPOS))],
            'source' => ['nullable', 'string', 'max:255'],
            'date' => ['nullable', 'date', 'before_or_equal:today'],
            'annex' => ['nullable', 'string', 'max:10'],
            'archivo' => [$nueva ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'respalda.required' => 'Elige qué registro respalda esta evidencia.',
            'respalda.regex' => 'La opción elegida no es válida.',
            'field.required_if' => 'Elige qué dato de la alternativa respalda.',
            'field.in' => 'El dato elegido no es válido.',
            'title.required' => 'Escribe un título para la evidencia.',
            'title.min' => 'El título debe tener al menos 3 caracteres.',
            'title.max' => 'El título es demasiado largo.',
            'type.required' => 'Elige el tipo de documento.',
            'type.in' => 'El tipo de documento no es válido.',
            'source.max' => 'La fuente es demasiado larga.',
            'date.date' => 'La fecha no es válida.',
            'date.before_or_equal' => 'La fecha no puede ser futura.',
            'annex.max' => 'El número de anexo es demasiado largo.',
            'archivo.required' => 'Selecciona el archivo.',
            'archivo.mimes' => 'El archivo debe ser JPG, PNG o PDF.',
            'archivo.max' => 'El archivo no puede pesar más de 5 MB.',
        ];
    }

    // Revisa que la partida o alternativa elegida exista
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->has('respalda')) {
                return;
            }

            $modelo = $this->respalda_tipo === 'partida' ? JournalEntry::class : InvestmentAlternative::class;

            if (! $modelo::whereKey($this->respalda_id)->exists()) {
                $v->errors()->add('respalda', 'El registro elegido ya no existe.');
            }
        });
    }
}