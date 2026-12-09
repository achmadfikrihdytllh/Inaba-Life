<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Reward;
use App\Support\Game;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function index()
    {
        return view('shop', ['rewards' => Reward::orderBy('cost')->get()]);
    }

    public function store(Request $request)
    {
        Reward::create($request->validate([
            'title' => ['required', 'string', 'max:120'],
            'cost' => ['required', 'integer', 'between:1,100000'],
        ]));

        return back()->with('status', 'Hadiah ditambahkan.');
    }

    public function buy(Reward $reward)
    {
        if (Profile::current()->coins < $reward->cost) {
            return back()->with('status', 'Koinmu belum cukup.');
        }

        Game::addCoins(-$reward->cost);

        return back()->with('status', "Ditukar: {$reward->title}. Nikmati!");
    }

    public function destroy(Reward $reward)
    {
        $reward->delete();

        return back()->with('status', 'Hadiah dihapus.');
    }
}
