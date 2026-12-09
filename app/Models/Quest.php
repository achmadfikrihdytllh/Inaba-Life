<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quest extends Model
{
    public const SLOTS = ['pagi' => 'Pagi', 'siang' => 'Sepulang kuliah', 'malam' => 'Malam'];

    protected $fillable = ['title', 'stat_id', 'exp', 'is_daily', 'slot', 'completed_on'];

    protected function casts(): array
    {
        return ['is_daily' => 'boolean', 'completed_on' => 'date'];
    }

    public function stat(): BelongsTo
    {
        return $this->belongsTo(Stat::class);
    }

    /** Quest harian dianggap selesai hanya untuk hari ini; quest biasa tetap selesai. */
    public function isDone(): bool
    {
        if (! $this->completed_on) {
            return false;
        }

        return ! $this->is_daily || $this->completed_on->isToday();
    }
}
