<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Persona extends Model
{
    protected $fillable = ['name', 'stat_id', 'unlock_rank'];

    public function stat(): BelongsTo
    {
        return $this->belongsTo(Stat::class);
    }

    public function isUnlocked(): bool
    {
        return $this->stat->rank >= $this->unlock_rank;
    }
}
