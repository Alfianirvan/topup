@extends('layouts.app')

@section('content')
<h2 class="text-xl mb-3">Mini Game: Burung (Dapat Voucher)</h2>
<div class="bg-white p-4 rounded shadow max-w-xl mx-auto text-center">
  <canvas id="gameCanvas" width="320" height="480" class="mx-auto border"></canvas>
  <p class="mt-3">Klik atau tekan spasi untuk melompat. Dapat voucher jika skor >= 10</p>
</div>
@endsection

@section('script')
<script>
  // seluruh kode game kamu di sini
</script>
@endsection
