<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','TopUp')</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <nav class="bg-white shadow">
    <div class="container mx-auto px-4 py-3 flex justify-between">
      <a href="{{ route('layouts.home') }}" class="font-bold text-xl">TopUpDemo</a>
      <div>
        <a href="{{ route('games.index') }}" class="mr-4">Games</a>
        <a href="{{ route('mini.index') }}" class="mr-4">Mini Game</a>
        @auth
          <a href="{{ route('transactions.index') }}" class="mr-4">Transaksi</a>
          <span class="mr-4">Hi, {{ auth()->user()->name }}</span>
          <form style="display:inline" method="POST" action="{{ route('logout') }}">@csrf<button class="text-red-600">Logout</button></form>
        @else
          <a href="{{ route('login') }}" class="mr-4">Login</a>
          <a href="{{ route('register') }}" class="bg-blue-500 text-white px-3 py-1 rounded">Register</a>
        @endauth
      </div>
    </div>
  </nav>

  <div class="container mx-auto px-4 py-8">
    @if(session('success'))<div class="bg-green-100 p-3 mb-4">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="bg-red-100 p-3 mb-4">{{ session('error') }}</div>@endif
    @yield('content')
  </div>
</body>
</html>
