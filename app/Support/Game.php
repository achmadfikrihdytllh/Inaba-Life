<?php

namespace App\Support;

use App\Models\Profile;
use App\Models\Stat;
use Illuminate\Support\Facades\DB;

/** Semua aturan EXP dan koin ada di sini, supaya mudah diubah. */
class Game
{
    /** Tambah EXP ke stat dan profil. Koin = EXP / coin_divider. Hasil negatif memotong. */
    public static function award(Stat $stat, int $exp, bool $withCoins = true): void
    {
        DB::transaction(function () use ($stat, $exp, $withCoins) {
            $stat->update(['exp' => max(0, $stat->exp + $exp)]);

            $profile = Profile::current();
            $coins = $withCoins ? intdiv(abs($exp), config('inaba.coin_divider')) * ($exp <=> 0) : 0;

            $profile->update([
                'total_exp' => max(0, $profile->total_exp + $exp),
                'coins' => max(0, $profile->coins + $coins),
            ]);
        });
    }

    public static function addCoins(int $coins): void
    {
        $profile = Profile::current();
        $profile->update(['coins' => max(0, $profile->coins + $coins)]);
    }
}
