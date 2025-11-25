@extends('layouts.app')
@section('content')
<h2>Riwayat Transaksi</h2>
<div class="space-y-3">
@foreach($txs as $tx)
  <div class="bg-white p-3 rounded shadow">
    <div><strong>{{ $tx->order_id }}</strong> - {{ $tx->status }}</div>
    <div>{{ $tx->amount }} {{ $tx->currency }} for game: {{ $tx->game->title ?? '-' }}</div>
    <a href="{{ route('transactions.show', $tx) }}" class="text-blue-600">Detail</a>
  </div>
@endforeach
</div>
{{ $txs->links() }}
@endsection
