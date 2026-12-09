<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/** Social Link. Dinamai Friend supaya tidak bentrok dengan kata "link" di Laravel. */
class Friend extends Model
{
    protected $fillable = ['name', 'interactions', 'last_met_on'];

    protected function casts(): array
    {
        return ['last_met_on' => 'date'];
    }

    protected function rank(): Attribute
    {
        return Attribute::get(fn () => min(
            config('inaba.max_link_rank'),
            1 + intdiv($this->interactions, config('inaba.interactions_per_rank'))
        ));
    }
}
