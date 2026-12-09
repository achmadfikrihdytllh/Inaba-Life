<?php

namespace App\Http\Controllers;

use App\Models\Dungeon;
use App\Models\Quest;
use App\Models\Stat;
use App\Support\Game;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestController extends Controller
{
    public function index()
    {
        return view('quests', [
            'quests' => Quest::with('stat')->orderBy('id')->get(),
            'stats' => Stat::orderBy('id')->get(),
            'dungeons' => Dungeon::orderByRaw('cleared_at is not null')->orderBy('due_on')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'stat_id' => ['required', 'exists:stats,id'],
            'exp' => ['required', Rule::in([10, 20, 40])],
            'slot' => ['required', Rule::in(array_keys(Quest::SLOTS))],
        ]);

        Quest::create($data + ['is_daily' => $request->boolean('is_daily')]);

        return back()->with('status', 'Quest ditambahkan.');
    }

    public function toggle(Quest $quest)
    {
        $quest->load('stat');

        if ($quest->isDone()) {
            Game::award($quest->stat, -$quest->exp);
            $quest->update(['completed_on' => null]);

            return back()->with('status', 'Quest dibuka lagi, EXP dikembalikan.');
        }

        $before = $quest->stat->rank;
        Game::award($quest->stat, $quest->exp);
        $quest->update(['completed_on' => today()]);

        $after = Stat::rankFor($quest->stat->fresh()->exp);
        $msg = $after > $before
            ? "{$quest->stat->name} naik ke rank $after!"
            : "+{$quest->exp} EXP {$quest->stat->name}";

        return back()->with('status', $msg);
    }

    public function destroy(Quest $quest)
    {
        $quest->delete();

        return back()->with('status', 'Quest dihapus.');
    }

    public function storeDungeon(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'floors' => ['required', 'integer', 'between:1,20'],
            'due_on' => ['nullable', 'date'],
        ]);

        Dungeon::create($data);

        return back()->with('status', 'Dungeon dibuat.');
    }

    public function advanceDungeon(Dungeon $dungeon)
    {
        if ($dungeon->cleared_at) {
            return back();
        }

        $dungeon->increment('floor');

        if ($dungeon->floor >= $dungeon->floors) {
            $dungeon->update(['cleared_at' => now()]);
            Game::award(Stat::where('name', 'Diligence')->firstOrFail(), config('inaba.dungeon_bonus_exp'));

            return back()->with('status', 'Dungeon bersih! Bonus Diligence didapat.');
        }

        return back()->with('status', "Lantai {$dungeon->floor} dari {$dungeon->floors} selesai.");
    }

    public function destroyDungeon(Dungeon $dungeon)
    {
        $dungeon->delete();

        return back()->with('status', 'Dungeon dihapus.');
    }
}
