@extends('layouts.app')
@section('content')
<h1 class="text-xl mb-4">Daftar Game</h1>
<div class="grid grid-cols-3 gap-4">
@foreach($games as $game)
  <div class="bg-white rounded p-4 shadow">
    <h3 class="font-bold">{{ $game->title }}</h3>
    <p class="text-sm">{{ $game->description }}</p>
    <a href="{{ route('topup.show', $game) }}" class="mt-2 inline-block bg-blue-500 text-white px-3 py-1 rounded">Top Up</a>
  </div>
@endforeach
</div>
{{ $games->links() }}
@endsection
