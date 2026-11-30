@extends('layouts.app')
@section('title', 'Daftar Akun')
@section('content')
<div class="card mx-auto max-w-md p-6">
    <h1 class="text-xl font-extrabold">Daftar Akun Mahasiswa</h1>
    <form method="POST" action="{{ route('register.store') }}" class="mt-4 space-y-4">
        @csrf
        <div>
            <label class="label" for="name">Nama Lengkap</label>
            <input class="input" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label class="label" for="nim">NIM</label>
            <input class="input" id="nim" name="nim" value="{{ old('nim') }}" required>
        </div>
        <div>
            <label class="label" for="email">Email</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label class="label" for="program_studi_id">Program Studi</label>
            <select class="input" id="program_studi_id" name="program_studi_id" required>
                <option value="">— Pilih —</option>
                @foreach ($prodis as $p)
                    <option value="{{ $p->id }}" @selected(old('program_studi_id') == $p->id)>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label" for="password">Password</label>
            <input class="input" id="password" type="password" name="password" required>
        </div>
        <div>
            <label class="label" for="password_confirmation">Konfirmasi Password</label>
            <input class="input" id="password_confirmation" type="password" name="password_confirmation" required>
        </div>
        <button class="btn btn-dark w-full" type="submit">Buat Akun</button>
    </form>
    <p class="mt-4 text-center text-sm">Sudah punya akun? <a class="underline" href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
