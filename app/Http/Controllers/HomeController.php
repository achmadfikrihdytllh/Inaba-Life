<?php

namespace App\Http\Controllers;

use App\Models\Dungeon;
use App\Models\Persona;
use App\Models\Quest;
use App\Models\Stat;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function home()
    {
        $next = Quest::with('stat')->get()->first(fn (Quest $q) => ! $q->isDone());

        return view('home', [
            'next' => $next,
            'release' => Carbon::parse(config('inaba.release_date'))->startOfDay(),
        ]);
    }

    public function stats()
    {
        $stats = Stat::orderBy('id')->get();

        // Titik segilima untuk grafik: pusat (160,145), jari-jari penuh 110.
        $point = fn (int $i, float $r) => round(160 + $r * cos(-M_PI / 2 + $i * 2 * M_PI / 5), 1)
            .','.round(145 + $r * sin(-M_PI / 2 + $i * 2 * M_PI / 5), 1);

        $max = config('inaba.exp_per_stat_rank') * config('inaba.max_stat_rank');
        $axes = [];
        foreach ($stats as $i => $s) {
            $axes[] = [
                'name' => $s->name,
                'label' => explode(',', $point($i, 128)),
            ];
        }

        return view('stats', [
            'stats' => $stats,
            'rings' => collect([0.33, 0.66, 1])->map(fn ($f) => collect(range(0, 4))->map(fn ($i) => $point($i, 110 * $f))->implode(' ')),
            'shape' => $stats->map(fn ($s, $i) => $point($i, max(10, min(110, $s->exp / $max * 110))))->implode(' '),
            'axes' => $axes,
            'achievements' => $this->achievements($stats),
        ]);
    }

    public function calendar()
    {
        $week = collect(range(0, 6))->map(fn ($i) => today()->startOfWeek()->addDays($i));
        $dungeons = Dungeon::whereNull('cleared_at')->whereNotNull('due_on')->get();
        $quests = Quest::with('stat')->get()->groupBy('slot');

        return view('calendar', compact('week', 'dungeons', 'quests'));
    }

    public function personas()
    {
        return view('personas', ['personas' => Persona::with('stat')->orderBy('unlock_rank')->get()]);
    }

    public function midnight()
    {
        $done = Quest::with('stat')->whereDate('completed_on', today())->get();

        return view('midnight', [
            'done' => $done,
            'exp' => $done->sum('exp'),
            'best' => $done->groupBy('stat.name')->map->sum('exp')->sortDesc()->keys()->first(),
        ]);
    }

    private function achievements($stats): array
    {
        $max = config('inaba.max_stat_rank');

        return [
            ['Langkah Pertama', 'Selesaikan 1 quest.', Quest::whereNotNull('completed_on')->exists()],
            ['Kutu Buku', "Knowledge rank $max.", ($stats->firstWhere('name', 'Knowledge')?->rank ?? 0) >= $max],
            ['Pejuang Fokus', 'Selesaikan 5 sesi Battle.', \App\Models\Profile::current()->focus_sessions >= 5],
            ['Penakluk Dungeon', 'Bersihkan 1 Dungeon.', Dungeon::whereNotNull('cleared_at')->exists()],
        ];
    }
}
