@extends('layouts.app')
@section('title', 'Toko')

@section('content')
    <div class="row"><h1>Toko</h1><b>{{ $profile->coins }} koin</b></div>

    @forelse ($rewards as $reward)
        <section class="box row">
            <span><b>{{ $reward->title }}</b><br>{{ $reward->cost }} koin</span>
            <span class="actions">
                @if ($profile->coins >= $reward->cost)
                    <form method="POST" action="{{ route('shop.buy', $reward) }}">@csrf<button>Tukar</button></form>
                @else
                    <small>Kurang {{ $reward->cost - $profile->coins }} koin</small>
                @endif
                <form method="POST" action="{{ route('shop.destroy', $reward) }}">@csrf @method('DELETE')<button class="ghost">Hapus</button></form>
            </span>
        </section>
    @empty
        <section class="box">Belum ada hadiah. Tambahkan hadiah nyata yang kamu inginkan.</section>
    @endforelse

    <section class="box">
        <form method="POST" action="{{ route('shop.store') }}" class="form">
            @csrf
            <label class="full">Hadiah <input type="text" name="title" maxlength="120" required placeholder="Contoh: es krim"></label>
            <label>Harga (koin) <input type="number" name="cost" min="1" required></label>
            <button class="full">Tambah hadiah</button>
        </form>
    </section>
@endsection
