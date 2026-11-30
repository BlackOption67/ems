@extends('layouts.app')
@section('title', 'Peserta Event')
@section('content')
<a href="{{ route('admin.events.index') }}" class="text-xs hover:underline">← Kelola Event</a>
<div class="mt-2 flex flex-wrap items-center justify-between gap-2">
    <div>
        <h1 class="text-2xl font-extrabold">Peserta: {{ $event->nama }}</h1>
        <p class="text-xs text-gray-500">Terisi {{ $event->terisi() }} dari {{ $event->kuota }} kursi</p>
    </div>
    <a class="btn btn-outline" href="{{ route('admin.registrations.export', $event->id) }}">Ekspor CSV</a>
</div>

<div class="card mt-4 overflow-x-auto">
    <table class="w-full">
        <thead class="border-b bg-brand-50">
            <tr><th class="th">Kode</th><th class="th">Nama</th><th class="th">NIM</th><th class="th">Prodi</th><th class="th">Model</th><th class="th">Total</th><th class="th">Status</th></tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($registrations as $r)
                <tr>
                    <td class="td font-mono text-xs">{{ $r->kode }}</td>
                    <td class="td font-bold">{{ $r->user->name }}</td>
                    <td class="td">{{ $r->user->nim }}</td>
                    <td class="td">{{ $r->user->programStudi?->nama }}</td>
                    <td class="td">{{ $r->kategori }}</td>
                    <td class="td">{{ $r->total_format }}</td>
                    <td class="td">
                        <form method="POST" action="{{ route('admin.registrations.update', $r) }}" class="flex gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="input !w-auto !py-1">
                                @foreach (\App\Models\Registration::STATUS as $s)
                                    <option value="{{ $s }}" @selected($r->status === $s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-dark !py-1" type="submit">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td class="td text-center text-gray-500" colspan="7">Belum ada peserta.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $registrations->links() }}</div>
@endsection
