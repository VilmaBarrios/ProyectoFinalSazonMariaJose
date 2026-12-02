<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Evidence extends Model
{
    protected $table = 'evidences';

    protected $fillable = ['evidenceable_type', 'evidenceable_id', 'field', 'title', 'type', 'file_path', 'source', 'date', 'annex'];

    protected $casts = ['date' => 'date'];

    // Tipos de documento permitidos
    public const TIPOS = [
        'factura' => 'Factura',
        'cotizacion' => 'Cotización',
        'recibo' => 'Recibo',
        'ticket' => 'Ticket',
        'entrevista' => 'Entrevista',
        'foto' => 'Fotografía',
        'estado_financiero' => 'Estado financiero',
        'otro' => 'Otro',
    ];

    // Registro al que respalda (partida, alternativa o cuenta)
    public function evidenceable(): MorphTo
    {
        return $this->morphTo();
    }

    // Enlace para abrir el archivo
    public function url(): ?string
    {
        return $this->file_path ? asset('storage/'.$this->file_path) : null;
    }

    // Texto que dice qué respalda, ej: "Alternativa A · Inversión inicial"
    public function destino(): string
    {
        $registro = $this->evidenceable;

        return match (true) {
            $registro instanceof JournalEntry => "Partida N° {$registro->number}",
            $registro instanceof InvestmentAlternative => "Alternativa {$registro->code}"
                .($this->field ? ' · '.(InvestmentAlternative::CAMPOS[$this->field] ?? $this->field) : ''),
            $registro instanceof Account => "Cuenta {$registro->code}",
            default => 'Registro eliminado',
        };
    }

    // Valor para el selector del formulario, ej: "alternativa:1"
    public function claveDestino(): ?string
    {
        return match ($this->evidenceable_type) {
            JournalEntry::class => 'partida:'.$this->evidenceable_id,
            InvestmentAlternative::class => 'alternativa:'.$this->evidenceable_id,
            default => null,
        };
    }
}