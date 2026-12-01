<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Evidence extends Model
{
    protected $table = 'evidences';

    protected $fillable = ['evidenceable_type', 'evidenceable_id', 'field', 'title', 'type', 'file_path', 'source', 'date', 'annex'];

    protected $casts = ['date' => 'date'];

    public function evidenceable(): MorphTo
    {
        return $this->morphTo();
    }

    // Enlace para abrir el archivo
      // Enlace para abrir el archivo
    public function url(): ?string
    {
        return $this->file_path ? asset('storage/'.$this->file_path) : null;
    }
}