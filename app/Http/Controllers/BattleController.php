<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Stat;
use App\Support\Game;
use Illuminate\Http\Request;

class BattleController extends Controller
{
    private const SHADOWS = ['Shadow Penunda', 'Shadow Scroll Tanpa Akhir', 'Shadow Besok Saja', 'Shadow Rebahan'];

    public function show(Request $request)
    {
        return view('battle', [
            'stats' => Stat::orderBy('id')->get(),
            'minutes' => max(1, min(90, (int) $request->query('menit', config('inaba.battle_minutes')))),
            'shadow' => self::SHADOWS[array_rand(self::SHADOWS)],
        ]);
    }

    /** Dipanggil browser saat timer habis. Waktu fokus belum diverifikasi server. */
    public function finish(Request $request)
    {
        $data = $request->validate(['stat_id' => ['required', 'exists:stats,id']]);

        Game::award(Stat::findOrFail($data['stat_id']), config('inaba.battle_exp'));
        $profile = Profile::current();
        $profile->increment('focus_sessions');

        session(['shuffle_ready' => true]);

        return redirect()->route('shuffle');
    }

    public function shuffle()
    {
        return view('shuffle', ['ready' => session('shuffle_ready', false)]);
    }

    public function draw()
    {
        if (! session()->pull('shuffle_ready')) {
            return redirect()->route('battle');
        }

        // Hadiah acak: koin, atau EXP bonus untuk stat acak.
        if (random_int(0, 1)) {
            $coins = random_int(10, 40);
            Game::addCoins($coins);
            $msg = "Kamu dapat $coins koin!";
        } else {
            $stat = Stat::inRandomOrder()->first();
            Game::award($stat, 15, false);
            $msg = "Bonus +15 EXP {$stat->name}!";
        }

        return redirect()->route('home')->with('status', $msg);
    }
}
