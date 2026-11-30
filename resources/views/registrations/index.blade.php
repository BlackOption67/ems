@extends('layouts.app')
@section('title', 'Pendaftaran Saya')
@section('content')
<h1 class="text-2xl font-extrabold">Pendaftaran Saya</h1>

@if ($registrations->isEmpty())
    <p class="mt-8 text-center text-sm text-gray-500">Belum ada pendaftaran. <a class="underline" href="{{ route('events.index') }}">Cari event</a></p>
@else
    <div class="card mt-4 overflow-x-auto">
        <table class="w-full">
            <thead class="border-b bg-brand-50">
                <tr><th class="th">Kode</th><th class="th">Event</th><th class="th">Model</th><th class="th">Total</th><th class="th">Batas Bayar</th><th class="th">Status</th><th class="th"></th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($registrations as $r)
                    <tr>
                        <td class="td font-mono text-xs">{{ $r->kode }}</td>
                        <td class="td font-bold"><a class="hover:underline" href="{{ route('events.show', $r->event->kode) }}">{{ $r->event->nama }}</a></td>
                        <td class="td">{{ $r->kategori }}</td>
                        <td class="td">{{ $r->total_format }}</td>
                        <td class="td">{{ $r->total_biaya > 0 ? $r->event->batas_bayar->translatedFormat('d M Y') : '—' }}</td>
                        <td class="td">@include('partials.status', ['status' => $r->status])</td>
                        <td class="td">
                            @if ($r->status === 'menunggu')
                                <form method="POST" action="{{ route('registrations.destroy', $r) }}" onsubmit="return confirm('Batalkan pendaftaran ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline !py-1" type="submit">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="mt-3 text-xs text-gray-500">Status "Menunggu" berarti pembayaran belum dikonfirmasi admin.</p>
@endif
@endsection
