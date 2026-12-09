@extends('layouts.app')
@section('title', 'Quest')

@section('content')
    <h1>Quest</h1>

    <section class="box">
        <form method="POST" action="{{ route('quests.store') }}" class="form">
            @csrf
            <label class="full">Nama quest
                <input type="text" name="title" value="{{ old('title') }}" maxlength="120" required placeholder="Contoh: baca buku 15 menit">
            </label>
            <label>Stat
                <select name="stat_id">
                    @foreach ($stats as $stat)
                        <option value="{{ $stat->id }}">{{ $stat->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Kesulitan
                <select name="exp">
                    <option value="10">Mudah (10 EXP)</option>
                    <option value="20">Sedang (20 EXP)</option>
                    <option value="40">Sulit (40 EXP)</option>
                </select>
            </label>
            <label>Waktu
                <select name="slot">
                    @foreach (\App\Models\Quest::SLOTS as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="check"><input type="checkbox" name="is_daily" value="1"> Ulangi tiap hari</label>
            <button class="full">Tambah quest</button>
        </form>
    </section>

    <section class="box">
        <ul class="list">
            @forelse ($quests as $quest)
                <li @class(['done' => $quest->isDone()])>
                    <form method="POST" action="{{ route('quests.toggle', $quest) }}">
                        @csrf
                        <button class="check-btn" aria-label="{{ $quest->isDone() ? 'Buka lagi' : 'Selesaikan' }}: {{ $quest->title }}">{{ $quest->isDone() ? '✓' : '' }}</button>
                    </form>
                    <div>
                        <b>{{ $quest->title }}</b>
                        <small>{{ $quest->stat->name }}, {{ $quest->exp }} EXP{{ $quest->is_daily ? ', harian' : '' }}</small>
                    </div>
                    <form method="POST" action="{{ route('quests.destroy', $quest) }}">
                        @csrf @method('DELETE')
                        <button class="ghost">Hapus</button>
                    </form>
                </li>
            @empty
                <li>Belum ada quest. Tambahkan satu di atas.</li>
            @endforelse
        </ul>
    </section>

    <h2>Deadline Dungeon</h2>
    @foreach ($dungeons as $dungeon)
        <section class="box">
            <div class="row">
                <b>{{ $dungeon->title }}</b>
                <form method="POST" action="{{ route('dungeons.destroy', $dungeon) }}">@csrf @method('DELETE')<button class="ghost">Hapus</button></form>
            </div>
            <div class="bar"><i style="width: {{ $dungeon->percent() }}%"></i></div>
            <div class="row">
                <small>
                    Lantai {{ $dungeon->floor }} dari {{ $dungeon->floors }}.
                    @if ($dungeon->cleared_at) Bersih!
                    @elseif (! is_null($dungeon->daysLeft()))
                        {{ $dungeon->daysLeft() >= 0 ? 'Kabut turun '.$dungeon->daysLeft().' hari lagi.' : 'Kabut sudah turun.' }}
                    @endif
                </small>
                @unless ($dungeon->cleared_at)
                    <form method="POST" action="{{ route('dungeons.advance', $dungeon) }}">@csrf<button>Naik lantai</button></form>
                @endunless
            </div>
        </section>
    @endforeach

    <section class="box">
        <form method="POST" action="{{ route('dungeons.store') }}" class="form">
            @csrf
            <label class="full">Nama dungeon
                <input type="text" name="title" maxlength="120" required placeholder="Contoh: Laporan praktikum">
            </label>
            <label>Jumlah lantai <input type="number" name="floors" min="1" max="20" value="5" required></label>
            <label>Batas waktu <input type="date" name="due_on"></label>
            <button class="full">Buat dungeon</button>
        </form>
    </section>
@endsection
