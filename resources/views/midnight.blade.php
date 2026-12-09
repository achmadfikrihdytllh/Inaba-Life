@extends('layouts.app')
@section('title', 'Midnight Channel')
@section('theme', 'dark')

@section('content')
    <section class="center">
        <div>00:00</div>
        <h1>Midnight Channel</h1>
        <div class="crt">
            <b>Rangkuman harimu</b>
            <p>
                {{ $done->count() }} quest selesai<br>
                +{{ $exp }} EXP<br>
                {{ $profile->focus_sessions }} sesi fokus (total)<br>
                @if ($best) Stat terbaik hari ini: {{ $best }} @else Belum ada stat naik hari ini @endif
            </p>
        </div>
        <a class="btn" href="{{ route('home') }}">Matikan TV</a>
    </section>
@endsection
