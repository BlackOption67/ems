@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h1 class="text-2xl font-extrabold">Dashboard Admin</h1>

<div class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
    @foreach ($stats as $label => $value)
        <div class="card p-4">
            <div class="text-3xl font-bold">{{ number_format($value, 0, ',', '.') }}</div>
            <div class="text-xs uppercase tracking-wider text-gray-500">{{ $label }}</div>
        </div>
    @endforeach
</div>

<div class="mt-6 flex items-center justify-between">
    <h2 class="text-lg font-bold">Pendaftaran Terbaru</h2>
    <a href="{{ route('admin.events.create') }}" class="btn btn-dark">+ Event Baru</a>
</div>
<div class="card mt-3 overflow-x-auto">
    <table class="w-full">
        <thead class="border-b bg-brand-50"><tr><th class="th">Kode</th><th class="th">Mahasiswa</th><th class="th">Event</th><th class="th">Model</th><th class="th">Status</th></tr></thead>
        <tbody class="divide-y">
            @forelse ($terbaru as $r)
                <tr>
                    <td class="td font-mono text-xs">{{ $r->kode }}</td>
                    <td class="td">{{ $r->user->name }}</td>
                    <td class="td">{{ $r->event->nama }}</td>
                    <td class="td">{{ $r->kategori }}</td>
                    <td class="td">@include('partials.status', ['status' => $r->status])</td>
                </tr>
            @empty
                <tr><td class="td text-center text-gray-500" colspan="5">Belum ada pendaftaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
