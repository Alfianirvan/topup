@extends('layouts.app')
@section('content')
<h2 class="text-xl mb-4">Top Up {{ $game->title }}</h2>
<form method="POST" action="{{ route('topup.process', $game) }}" class="bg-white p-4 rounded shadow max-w-md">
  @csrf
  <label class="block mb-2">Player ID<input name="player_id" required class="w-full border p-2"></label>
  <label class="block mb-2">Nominal (IDR)<input name="amount" type="number" required class="w-full border p-2"></label>
  <label class="block mb-2">Voucher Code (opsional)<input name="voucher_code" class="w-full border p-2"></label>
  <button class="mt-2 bg-green-500 text-white px-4 py-2 rounded">Bayar & Topup</button>
</form>
@endsection
