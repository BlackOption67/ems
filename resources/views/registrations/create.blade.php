@extends('layouts.app')
@section('title', 'Formulir Pendaftaran')
@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('events.show', $event->kode) }}" class="text-xs hover:underline">← Kembali ke detail event</a>
    <h1 class="mt-2 text-2xl font-extrabold">Formulir Pendaftaran</h1>

    <form method="POST" action="{{ route('registrations.store', $event->kode) }}" class="card mt-4 space-y-6 p-6">
        @csrf

        {{-- Info event sebelum mengisi --}}
        <div class="rounded-md border border-gray-300 p-4 text-sm">
            <div class="font-bold uppercase">{{ $event->nama }}</div>
            <div class="mt-1 text-gray-600">{{ $event->programStudi->nama }} · {{ $event->tanggal_mulai->translatedFormat('d F Y') }}</div>
            <div class="text-gray-600">{{ $event->venue }}</div>
        </div>

        <div class="grid gap-3 text-sm sm:grid-cols-2">
            <div><span class="label">Nama</span>{{ auth()->user()->name }}</div>
            <div><span class="label">NIM</span>{{ auth()->user()->nim }}</div>
        </div>

        {{-- Model pelaksanaan: pilihan langsung terlihat --}}
        <div>
            <p class="label">Model Pelaksanaan</p>
            <div class="space-y-2">
                @foreach ($event->tickets as $t)
                    <label class="flex cursor-pointer items-center justify-between rounded-md border border-gray-400 px-3 py-2 text-sm has-[:checked]:border-brand-700 has-[:checked]:bg-brand-50">
                        <span class="flex items-center gap-2">
                            <input type="radio" name="event_ticket_id" value="{{ $t->id }}"
                                   data-harga="{{ $t->harga }}" @checked(old('event_ticket_id') == $t->id) required>
                            {{ $t->kategori }}
                        </span>
                        <span class="font-bold">{{ $t->harga_format }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-between border-t pt-3">
            <span class="label !mb-0">Total Biaya</span>
            <span id="total" class="text-lg font-bold">Rp 0</span>
        </div>

        <div>
            <p class="label">Syarat dan Ketentuan</p>
            <ol class="list-decimal space-y-1 pl-5 text-sm">
                <li>Bersedia mengikuti aturan dan ketentuan selama pelaksanaan event.</li>
                <li>Bersedia hadir dalam event sesuai model pelaksanaan yang dipilih dengan melakukan presensi kehadiran pada hari H.</li>
                <li>Siap menerima konsekuensi dari tidak melakukannya poin 1 dan 2, yaitu TIDAK AKAN mendapatkan sertifikat pada event ini.</li>
            </ol>
            <label class="mt-3 flex items-center gap-2 text-sm">
                <input type="checkbox" name="setuju" value="1" @checked(old('setuju')) required>
                Saya setuju dengan syarat &amp; ketentuan
            </label>
        </div>

        <div>
            <button type="submit" class="btn btn-dark w-full !py-3">Daftar Sekarang</button>
            <a href="{{ route('events.show', $event->kode) }}" class="mt-2 block text-center text-xs underline">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const fmt = n => n === 0 ? 'GRATIS' : 'Rp ' + n.toLocaleString('id-ID');
    const total = document.getElementById('total');
    document.querySelectorAll('input[name=event_ticket_id]').forEach(r => {
        r.addEventListener('change', () => total.textContent = fmt(parseInt(r.dataset.harga, 10)));
    });
    const dipilih = document.querySelector('input[name=event_ticket_id]:checked');
    if (dipilih) total.textContent = fmt(parseInt(dipilih.dataset.harga, 10));
</script>
@endpush
