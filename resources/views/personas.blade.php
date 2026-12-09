@extends('layouts.app')
@section('title', 'Koleksi Persona')

@section('content')
    <h1>Persona</h1>

    <div class="grid2">
        @foreach ($personas as $persona)
            @if ($persona->isUnlocked())
                <div class="pcard"><b>{{ $persona->name }}</b><span>{{ $persona->stat->name }}</span></div>
            @else
                <div class="pcard locked"><b>Terkunci</b><span>{{ $persona->stat->name }} rank {{ $persona->unlock_rank }}</span></div>
            @endif
        @endforeach
    </div>
@endsection
