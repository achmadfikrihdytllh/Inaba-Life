<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stat extends Model
{
    protected $fillable = ['name', 'exp'];

    public function quests(): HasMany
    {
        return $this->hasMany(Quest::class);
    }

    public static function rankFor(int $exp): int
    {
        return min(config('inaba.max_stat_rank'), 1 + intdiv($exp, config('inaba.exp_per_stat_rank')));
    }

    protected function rank(): Attribute
    {
        return Attribute::get(fn () => static::rankFor($this->exp));
    }
}
