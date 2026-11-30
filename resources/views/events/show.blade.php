@extends('layouts.app')
@section('title', $event->nama)
@section('content')
<a href="{{ route('events.index') }}" class="text-xs hover:underline">← Kembali ke Daftar Event</a>

{{-- Banner event --}}
<div class="card mt-3 flex h-64 items-center justify-center overflow-hidden bg-brand-50">
    @if ($event->bannerUrl())
        <img src="{{ $event->bannerUrl() }}" alt="{{ $event->nama }}" class="h-full w-full object-cover">
    @else
        <span class="text-5xl font-light text-gray-400">X</span>
    @endif
</div>

<h1 class="mt-5 text-2xl font-extrabold uppercase">{{ $event->nama }}</h1>
<p class="text-xs">Diselenggarakan oleh: <b>{{ $event->programStudi->nama }}</b> · Kode: <span class="font-mono">{{ $event->kode }}</span></p>

{{-- Ketersediaan kuota: tiga bagian sejajar --}}
<p class="label mt-6">Ketersediaan Kuota</p>
<div class="grid grid-cols-3 gap-3 text-center">
    <div class="card py-4"><div class="text-2xl font-bold">{{ number_format($event->kuota, 0, ',', '.') }}</div><div class="text-xs uppercase tracking-wider text-gray-500">Total Kuota</div></div>
    <div class="card py-4"><div class="text-2xl font-bold">{{ number_format($event->terisi(), 0, ',', '.') }}</div><div class="text-xs uppercase tracking-wider text-gray-500">Terisi</div></div>
    <div class="card py-4"><div class="text-2xl font-bold">{{ number_format($event->sisaKuota(), 0, ',', '.') }}</div><div class="text-xs uppercase tracking-wider text-gray-500">Tersisa</div></div>
</div>

<div class="mt-8 grid gap-8 lg:grid-cols-2">
    {{-- Kolom kiri: detail terkelompok --}}
    <div class="space-y-6">
        <section>
            <h3 class="label">Detail Jadwal Pelaksanaan</h3>
            <dl class="space-y-1 text-sm">
                <div><dt class="inline font-semibold">Tanggal Pelaksanaan:</dt>
                    <dd class="inline">{{ $event->tanggal_mulai->translatedFormat('d F Y') }}
                        @if (! $event->tanggal_mulai->isSameDay($event->tanggal_selesai)) s/d {{ $event->tanggal_selesai->translatedFormat('d F Y') }} @endif</dd></div>
                <div><dt class="inline font-semibold">Batas Registrasi:</dt> <dd class="inline">{{ $event->batas_daftar->translatedFormat('d F Y') }}</dd></div>
                <div><dt class="inline font-semibold">Batas Pembayaran:</dt> <dd class="inline">{{ $event->batas_bayar->translatedFormat('d F Y') }}</dd></div>
            </dl>
        </section>
        <section>
            <h3 class="label">Narasumber &amp; Pemateri</h3>
            <p class="text-sm">{{ $event->narasumber }}</p>
        </section>
        <section>
            <h3 class="label">Deskripsi Acara</h3>
            <p class="whitespace-pre-line text-sm">{{ $event->deskripsi }}</p>
        </section>
        <section>
            <h3 class="label">Ketentuan Venue</h3>
            <p class="text-sm font-semibold">{{ $event->venue }}</p>
            @if ($event->alamat_venue) <p class="text-sm text-gray-600">{{ $event->alamat_venue }}</p> @endif
            @if ($event->ketentuan_venue) <p class="mt-1 whitespace-pre-line text-sm">{{ $event->ketentuan_venue }}</p> @endif
        </section>
    </div>

    {{-- Kolom kanan: tiket + aksi --}}
    <div>
        <h3 class="label">Pilih Kategori Tiket</h3>
        <div class="space-y-2">
            @foreach ($event->tickets as $t)
                <div class="rounded-md bg-brand-100 px-4 py-3 text-center">
                    <div class="text-sm font-semibold">{{ $t->kategori }}</div>
                    <div class="text-lg font-bold">{{ $t->harga_format }}</div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            @guest
                <a class="btn btn-dark w-full" href="{{ route('registrations.create', $event->kode) }}">Masuk untuk Daftar</a>
            @else
                @if (auth()->user()->isAdmin())
                    <p class="text-xs text-gray-500">Anda login sebagai admin. Pendaftaran hanya untuk mahasiswa.</p>
                @elseif ($sudahDaftar)
                    <a class="btn btn-outline w-full" href="{{ route('registrations.index') }}">Anda sudah terdaftar — lihat pendaftaran</a>
                @elseif ($event->pendaftaranDibuka())
                    <a class="btn btn-dark w-full" href="{{ route('registrations.create', $event->kode) }}">Daftar Sekarang</a>
                @else
                    <span class="btn w-full cursor-not-allowed bg-gray-300 text-gray-600">Pendaftaran Ditutup / Kuota Penuh</span>
                @endif
            @endguest
        </div>
    </div>
</div>
@endsection
