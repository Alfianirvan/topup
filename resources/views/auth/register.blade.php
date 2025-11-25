@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div style="
    height: 100vh;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #a1c4fd, #c2e9fb);
    font-family: 'Poppins', sans-serif;
">
    <div class="max-w-md w-full bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4 text-center text-blue-700">Create an Account</h1>

        {{-- Tampilkan Error --}}
        @if ($errors->any())
            <div class="bg-red-100 p-3 mb-4 text-red-700 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold mb-1">Full Name</label>
                <input type="text" name="name" class="w-full border p-2 rounded" placeholder="Your Name" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Email</label>
                <input type="email" name="email" class="w-full border p-2 rounded" placeholder="example@mail.com" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Password</label>
                <input type="password" name="password" class="w-full border p-2 rounded" placeholder="******" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700 font-semibold">
                Register
            </button>
        </form>

        <p class="mt-4 text-center text-gray-600">
            Already have an account?
            <a class="text-blue-600 hover:underline" href="{{ route('login') }}">Login here</a>
        </p>
    </div>
</div>
@endsection
