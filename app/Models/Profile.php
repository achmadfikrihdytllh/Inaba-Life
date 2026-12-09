<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/** Satu baris saja: level dan koin pemain. Belum ada login. */
class Profile extends Model
{
    protected $fillable = ['total_exp', 'coins', 'focus_sessions'];

    public static function current(): self
    {
        return static::first() ?? static::create([]);
    }

    protected function level(): Attribute
    {
        return Attribute::get(fn () => 1 + intdiv($this->total_exp, config('inaba.exp_per_level')));
    }

    protected function levelProgress(): Attribute
    {
        return Attribute::get(fn () => $this->total_exp % config('inaba.exp_per_level'));
    }
}
