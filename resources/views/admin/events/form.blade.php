@extends('layouts.app')
@section('title', $event->exists ? 'Edit Event' : 'Event Baru')
@section('content')
@php
    $v = fn ($f) => old($f, $event->$f);
    $d = fn ($f) => old($f, $event->$f?->format('Y-m-d'));
    $harga = $event->tickets->pluck('harga', 'kategori');
@endphp

<h1 class="text-2xl font-extrabold">{{ $event->exists ? 'Edit Event' : 'Event Baru' }}</h1>

<form method="POST" enctype="multipart/form-data"
      action="{{ $event->exists ? route('admin.events.update', $event->id) : route('admin.events.store') }}"
      class="card mt-4 space-y-5 p-6">
    @csrf
    @if ($event->exists) @method('PUT') @endif

    <div class="grid gap-4 md:grid-cols-2">
        <div><label class="label">Kode Event</label><input class="input" name="kode" value="{{ $v('kode') }}" placeholder="EVT-XXXX27" required></div>
        <div><label class="label">Penyelenggara (Prodi)</label>
            <select class="input" name="program_studi_id" required>
                <option value="">— Pilih —</option>
                @foreach ($prodis as $p)
                    <option value="{{ $p->id }}" @selected($v('program_studi_id') == $p->id)>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div><label class="label">Nama Event</label><input class="input" name="nama" value="{{ $v('nama') }}" required></div>
    <div><label class="label">Narasumber &amp; Pemateri</label><input class="input" name="narasumber" value="{{ $v('narasumber') }}" required></div>
    <div><label class="label">Deskripsi Acara</label><textarea class="input" name="deskripsi" rows="4" required>{{ $v('deskripsi') }}</textarea></div>

    <div class="grid gap-4 md:grid-cols-2">
        <div><label class="label">Nama Venue</label><input class="input" name="venue" value="{{ $v('venue') }}" required></div>
        <div><label class="label">Alamat Venue</label><input class="input" name="alamat_venue" value="{{ $v('alamat_venue') }}"></div>
    </div>
    <div><label class="label">Ketentuan Venue</label><textarea class="input" name="ketentuan_venue" rows="2">{{ $v('ketentuan_venue') }}</textarea></div>

    <div class="grid gap-4 md:grid-cols-4">
        <div><label class="label">Tanggal Mulai</label><input class="input" type="date" name="tanggal_mulai" value="{{ $d('tanggal_mulai') }}" required></div>
        <div><label class="label">Tanggal Selesai</label><input class="input" type="date" name="tanggal_selesai" value="{{ $d('tanggal_selesai') }}" required></div>
        <div><label class="label">Batas Registrasi</label><input class="input" type="date" name="batas_daftar" value="{{ $d('batas_daftar') }}" required></div>
        <div><label class="label">Batas Pembayaran</label><input class="input" type="date" name="batas_bayar" value="{{ $d('batas_bayar') }}" required></div>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div><label class="label">Kuota</label><input class="input" type="number" min="1" name="kuota" value="{{ $v('kuota') }}" required></div>
        <div><label class="label">Status</label>
            <select class="input" name="status">
                <option value="publish" @selected($v('status') === 'publish')>Publish</option>
                <option value="draft" @selected($v('status') === 'draft')>Draft</option>
            </select>
        </div>
        <div><label class="label">Banner (maks 2 MB)</label><input class="input" type="file" name="banner" accept="image/*"></div>
    </div>
    @if ($event->banner)
        <img src="{{ $event->bannerUrl() }}" alt="Banner saat ini" class="h-24 rounded border">
    @endif

    <div>
        <p class="label">Harga Tiket (Rp) — kosongkan jika kategori tidak tersedia, isi 0 untuk gratis</p>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach (['Online', 'Offline', 'Pemakalah'] as $k)
                <div><label class="text-xs">{{ $k }}</label>
                    <input class="input" type="number" min="0" name="tickets[{{ $k }}]" value="{{ old('tickets.'.$k, $harga[$k] ?? '') }}"></div>
            @endforeach
        </div>
    </div>

    <div class="flex gap-2">
        <button class="btn btn-dark" type="submit">Simpan</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
@endsection
