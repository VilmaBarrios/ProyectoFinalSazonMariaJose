<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class JournalEntry extends Model
{
    protected $fillable = ['number', 'date', 'description', 'user_id'];

    protected $casts = ['date' => 'date'];

    public function details(): HasMany
    {
        return $this->hasMany(EntryDetail::class);
    }

    public function evidences(): MorphMany
    {
        return $this->morphMany(Evidence::class, 'evidenceable');
    }

    // Revisa que el debe sea igual al haber
    public function isBalanced(): bool
    {
        return round($this->details->sum('debit'), 2) === round($this->details->sum('credit'), 2);
    }
}