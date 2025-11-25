@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Featured Games</h1>
<div class="grid grid-cols-3 gap-4">
    @foreach($games as $g)
        <div class="bg-white p-4 rounded shadow">
            <h3 class="font-semibold">{{ $g->title }}</h3>
            <p class="text-sm">{{ $g->description }}</p>
            <a class="text-blue-600" href="{{ route('games.show', $g) }}">Detail</a>
        </div>
    @endforeach
</div>
@endsection
