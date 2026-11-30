@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="card mx-auto max-w-md p-6">
    <h1 class="text-xl font-extrabold">Masuk</h1>
    <form method="POST" action="{{ route('login.attempt') }}" class="mt-4 space-y-4">
        @csrf
        <div>
            <label class="label" for="email">Email</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div>
            <label class="label" for="password">Password</label>
            <input class="input" id="password" type="password" name="password" required>
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
        <button class="btn btn-dark w-full" type="submit">Masuk</button>
    </form>
    <p class="mt-4 text-center text-sm">Belum punya akun? <a class="underline" href="{{ route('register') }}">Daftar sebagai mahasiswa</a></p>
</div>
@endsection
