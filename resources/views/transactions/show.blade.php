@extends('layouts.app')
@section('content')
<h2>Detail Transaksi {{ $tx->order_id }}</h2>
<div class="bg-white p-4 rounded shadow">
  <p>Status: {{ $tx->status }}</p>
  <p>Amount: {{ $tx->amount }} {{ $tx->currency }}</p>
  <p>Player ID: {{ $tx->player_id }}</p>
  <pre>{{ json_encode($tx->meta, JSON_PRETTY_PRINT) }}</pre>
</div>
@endsection
