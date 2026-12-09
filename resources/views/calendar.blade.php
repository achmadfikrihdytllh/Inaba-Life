@extends('layouts.app')
@section('title', 'Kalender')

@section('content')
    <h1>{{ today()->translatedFormat('F Y') }}</h1>

    <div class="week">
        @foreach ($week as $day)
            @php($due = $dungeons->filter(fn ($d) => $d->due_on->isSameDay($day)))
            <div @class(['day', 'today' => $day->isToday()])>
                {{ $day->translatedFormat('D') }}<br><b>{{ $day->day }}</b>
                @if ($due->isNotEmpty())
                    <small title="{{ $due->pluck('title')->implode(', ') }}">Deadline</small>
                @endif
            </div>
        @endforeach
    </div>

    <p class="muted">Cuaca belum tersambung. Lihat bagian "Langkah berikutnya" di README.</p>

    @foreach (\App\Models\Quest::SLOTS as $slot => $label)
        <section class="box">
            <h2>{{ $label }}</h2>
            <ul class="list">
                @forelse ($quests[$slot] ?? [] as $quest)
                    <li @class(['done' => $quest->isDone()])>
                        <div><b>{{ $quest->title }}</b><small>{{ $quest->stat->name }}, {{ $quest->exp }} EXP</small></div>
                    </li>
                @empty
                    <li>Tidak ada quest di waktu ini.</li>
                @endforelse
            </ul>
        </section>
    @endforeach
@endsection
