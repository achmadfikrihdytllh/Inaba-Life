@extends('layouts.app')
@section('title', 'Social Stats')

@section('content')
    <h1>Social Stats</h1>

    <section class="box">
        <svg class="radar" viewBox="0 0 320 290" role="img" aria-label="Grafik lima social stats">
            @foreach ($rings as $ring)
                <polygon points="{{ $ring }}" fill="none" stroke="currentColor" stroke-opacity=".3" />
            @endforeach
            <polygon points="{{ $shape }}" fill="#ff7a1a" fill-opacity=".75" stroke="currentColor" stroke-width="2" />
            @foreach ($axes as $axis)
                <text x="{{ $axis['label'][0] }}" y="{{ $axis['label'][1] }}" text-anchor="middle">{{ $axis['name'] }}</text>
            @endforeach
        </svg>
        <ul class="list">
            @foreach ($stats as $stat)
                <li><div>{{ $stat->name }}</div><b>Rank {{ $stat->rank }}, {{ $stat->exp }} EXP</b></li>
            @endforeach
        </ul>
    </section>

    <h2>Achievement</h2>
    @foreach ($achievements as [$name, $desc, $unlocked])
        <section @class(['box', 'locked' => ! $unlocked])>
            <b>{{ $name }}</b>
            <div>{{ $desc }} {{ $unlocked ? 'Terbuka.' : 'Belum terbuka.' }}</div>
        </section>
    @endforeach
@endsection
