<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dungeon extends Model
{
    protected $fillable = ['title', 'floors', 'floor', 'due_on', 'cleared_at'];

    protected function casts(): array
    {
        return ['due_on' => 'date', 'cleared_at' => 'datetime'];
    }

    public function percent(): int
    {
        return $this->floors ? (int) round($this->floor / $this->floors * 100) : 0;
    }

    /** Sisa hari sebelum "kabut turun". Negatif berarti lewat. */
    public function daysLeft(): ?int
    {
        return $this->due_on ? (int) today()->diffInDays($this->due_on, false) : null;
    }
}
