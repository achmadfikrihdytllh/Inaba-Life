@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
    <section class="tv">
        <div class="screen">
            <div>Persona 4 Revival rilis dalam</div>
            <div class="count" id="count" data-target="{{ $release->toIso8601String() }}">{{ max(0, (int) today()->diffInDays($release, false)) }} hari</div>
            <div>{{ $release->translatedFormat('j F Y') }}</div>
        </div>
    </section>

    <section class="box">
        <div class="row"><b>Level {{ $profile->level }}</b><span>{{ $profile->level_progress }}/{{ config('inaba.exp_per_level') }} EXP</span></div>
        <div class="bar"><i style="width: {{ $profile->level_progress }}%"></i></div>
    </section>

    <section class="box">
        <h2>Quest berikutnya</h2>
        @if ($next)
            <div class="row"><span>{{ $next->title }}</span><span>+{{ $next->exp }} {{ $next->stat->name }}</span></div>
        @else
            <p>Semua quest selesai. <a href="{{ route('quests') }}">Tambah quest baru</a>.</p>
        @endif
    </section>

    <div class="grid2">
        <a class="box tile" href="{{ route('stats') }}">Social Stats</a>
        <a class="box tile" href="{{ route('calendar') }}">Kalender</a>
        <a class="box tile" href="{{ route('personas') }}">Koleksi Persona</a>
        <a class="box tile" href="{{ route('shop') }}">Toko</a>
    </div>
    <a class="box tile" href="{{ route('midnight') }}">Tonton Midnight Channel</a>
@endsection

@push('scripts')
<script>
    // Hitung mundur: hari, jam, menit, detik. Jam dihitung di browser.
    const el = document.getElementById('count');
    const target = new Date(el.dataset.target).getTime();
    function tick() {
        let s = Math.max(0, Math.floor((target - Date.now()) / 1000));
        el.textContent = s
            ? `${Math.floor(s / 86400)} hari ${Math.floor(s / 3600) % 24} jam ${Math.floor(s / 60) % 60} mnt ${s % 60} dtk`
            : 'Sudah rilis!';
    }
    tick(); setInterval(tick, 1000);
</script>
@endpush
