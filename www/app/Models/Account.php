<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Account extends Model
{
    protected $fillable = ['code', 'name', 'type', 'nature', 'cost_element'];

    // Movimientos de la cuenta
    public function details(): HasMany
    {
        return $this->hasMany(EntryDetail::class);
    }

    public function evidences(): MorphMany
    {
        return $this->morphMany(Evidence::class, 'evidenceable');
    }
}