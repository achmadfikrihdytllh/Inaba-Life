@extends('layouts.app')
@section('title', 'Social Link')

@section('content')
    <h1>Social Link</h1>

    @forelse ($friends as $friend)
        <section class="box">
            <div class="row">
                <b>{{ $friend->name }}</b><b>Rank {{ $friend->rank }}</b>
            </div>
            <div class="bar"><i style="width: {{ $friend->rank / config('inaba.max_link_rank') * 100 }}%"></i></div>
            <div class="row">
                <small>Terakhir: {{ $friend->last_met_on ? $friend->last_met_on->diffForHumans() : 'belum pernah' }}</small>
                <span class="actions">
                    <form method="POST" action="{{ route('friends.meet', $friend) }}">@csrf<button>Catat interaksi</button></form>
                    <form method="POST" action="{{ route('friends.destroy', $friend) }}">@csrf @method('DELETE')<button class="ghost">Hapus</button></form>
                </span>
            </div>
        </section>
    @empty
        <section class="box">Belum ada Social Link. Tambahkan orang pertama di bawah.</section>
    @endforelse

    <section class="box">
        <form method="POST" action="{{ route('friends.store') }}" class="form">
            @csrf
            <label class="full">Nama
                <input type="text" name="name" maxlength="80" required>
            </label>
            <button class="full">Buka Social Link</button>
        </form>
    </section>
@endsection
