@extends('layouts.app')
@section('title', 'Battle')
@section('theme', 'dark')

@section('content')
    <section class="battle">
        <h1>{{ $shadow }}</h1>

        <svg viewBox="0 0 200 180" class="shadow-art" role="img" aria-label="Monster bayangan">
            <path d="M40 170 C10 110 40 20 100 20 C160 20 190 110 160 170 L140 150 L120 172 L100 150 L80 172 L60 150 Z" fill="#ff7a1a" />
            <circle cx="75" cy="80" r="12" fill="#17140a" /><circle cx="125" cy="80" r="12" fill="#17140a" />
        </svg>

        <div class="bar light"><i id="hp" style="width: 100%"></i></div>
        <div id="hptext">HP 100/100</div>
        <div class="timer" id="timer" data-minutes="{{ $minutes }}">{{ sprintf('%02d:00', $minutes) }}</div>

        <form id="startform" class="form center">
            <label>Fokus untuk stat
                <select id="stat_pick">
                    @foreach ($stats as $stat)
                        <option value="{{ $stat->id }}" @selected($stat->name === 'Diligence')>{{ $stat->name }}</option>
                    @endforeach
                </select>
            </label>
            <button type="button" id="start">Mulai Battle ({{ $minutes }} menit)</button>
        </form>

        <form id="finish" method="POST" action="{{ route('battle.finish') }}" hidden>
            @csrf
            <input type="hidden" name="stat_id" id="finish_stat">
        </form>

        <p class="muted">Tutup tab ini sebelum waktu habis dan sesi hangus. Tambah <code>?menit=1</code> di alamat untuk mencoba cepat.</p>
    </section>
@endsection

@push('scripts')
<script>
    const timerEl = document.getElementById('timer');
    const total = Number(timerEl.dataset.minutes) * 60;
    let running = false;

    function fmt(s) { return String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0'); }

    document.getElementById('start').addEventListener('click', () => {
        if (running) return;
        running = true;
        document.getElementById('startform').hidden = true;
        const end = Date.now() + total * 1000;

        const loop = setInterval(() => {
            const left = Math.max(0, Math.round((end - Date.now()) / 1000));
            const hp = Math.round(left / total * 100);
            timerEl.textContent = fmt(left);
            document.getElementById('hp').style.width = hp + '%';
            document.getElementById('hptext').textContent = `HP ${hp}/100`;
            if (left === 0) {
                clearInterval(loop);
                document.getElementById('finish_stat').value = document.getElementById('stat_pick').value;
                document.getElementById('finish').submit();
            }
        }, 250);
    });
</script>
@endpush
