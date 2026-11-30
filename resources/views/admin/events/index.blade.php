@extends('layouts.app')
@section('title', 'Kelola Event')
@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-extrabold">Kelola Event</h1>
    <a href="{{ route('admin.events.create') }}" class="btn btn-dark">+ Event Baru</a>
</div>

<div class="card mt-4 overflow-x-auto">
    <table class="w-full">
        <thead class="border-b bg-brand-50">
            <tr><th class="th">Kode</th><th class="th">Nama</th><th class="th">Prodi</th><th class="th">Tanggal</th><th class="th">Kuota</th><th class="th">Status</th><th class="th">Aksi</th></tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($events as $e)
                <tr>
                    <td class="td font-mono text-xs">{{ $e->kode }}</td>
                    <td class="td font-bold">{{ $e->nama }}</td>
                    <td class="td">{{ $e->programStudi->nama }}</td>
                    <td class="td">{{ $e->tanggal_mulai->translatedFormat('d M Y') }}</td>
                    <td class="td">{{ $e->terisi() }} / {{ $e->kuota }}</td>
                    <td class="td">@include('partials.status', ['status' => $e->status])</td>
                    <td class="td">
                        <div class="flex flex-wrap gap-2">
                            <a class="btn btn-outline !py-1" href="{{ route('admin.registrations.index', $e->id) }}">Peserta</a>
                            <a class="btn btn-outline !py-1" href="{{ route('admin.events.edit', $e->id) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.events.destroy', $e->id) }}" onsubmit="return confirm('Hapus event beserta data pendaftarannya?')">
                                @csrf @method('DELETE')
                                <button class="btn !py-1 bg-red-600 text-white hover:bg-red-700" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td class="td text-center text-gray-500" colspan="7">Belum ada event.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $events->links() }}</div>
@endsection
