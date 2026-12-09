@extends('layouts.app')
@section('title', 'Shuffle Time')
@section('theme', 'orange')

@section('content')
    <section class="center">
        <h1>Shuffle Time!</h1>

        @if ($ready)
            <p>Shadow kalah. Pilih satu kartu hadiah.</p>
            <form method="POST" action="{{ route('shuffle.draw') }}" class="cards">
                @csrf
                @foreach ([1, 2, 3] as $n)
                    <button class="card" aria-label="Kartu {{ $n }}">?</button>
                @endforeach
            </form>
        @else
            <p>Belum ada kartu. Menangkan satu sesi Battle dulu.</p>
            <a class="btn" href="{{ route('battle') }}">Ke Battle</a>
        @endif
    </section>
@endsection
