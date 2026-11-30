```php
@extends('layouts.app')

@section('title', 'Daftar Event')

@section('content')
    @php
        $mode = request('view') === 'table' ? 'table' : 'card';
        $base = request()->except(['page']);
    @endphp

    {{-- Judul Halaman --}}
    <h1 class="text-2xl font-extrabold">
        Daftar Event
    </h1>

    {{-- Filter Program Studi --}}
    <div class="mt-4">
        <p class="label">Program Studi</p>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('events.index', collect($base)->except('prodi')->all()) }}"
               class="chip {{ request('prodi') ? '' : 'chip-on' }}">
                Semua Prodi
            </a>

            @foreach ($prodis as $p)
                <a href="{{ route('events.index', array_merge($base, ['prodi' => $p->id])) }}"
                   class="chip {{ (string) request('prodi') === (string) $p->id ? 'chip-on' : '' }}">
                    {{ $p->nama }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Tab Card View / Table View --}}
    <div class="mt-4 flex gap-6 border-b border-gray-300 text-xs font-bold uppercase tracking-wider">
        <a href="{{ route('events.index', collect($base)->except('view')->all()) }}"
           class="pb-2 {{ $mode === 'card' ? 'border-b-2 border-brand-700' : 'text-gray-500' }}">
            Card View
        </a>

        <a href="{{ route('events.index', array_merge($base, ['view' => 'table'])) }}"
           class="pb-2 {{ $mode === 'table' ? 'border-b-2 border-brand-700' : 'text-gray-500' }}">
            Table View
        </a>
    </div>

    {{-- Search Filters --}}
    <form method="GET"
          action="{{ route('events.index') }}"
          class="card mt-4 grid gap-4 p-4 md:grid-cols-2">

        @if (request('prodi'))
            <input type="hidden" name="prodi" value="{{ request('prodi') }}">
        @endif

        @if ($mode === 'table')
            <input type="hidden" name="view" value="table">
        @endif

        <div class="text-sm font-bold md:col-span-2">
            Search Filters
        </div>

        <div>
            <label class="label" for="q">Pencarian</label>
            <input
                class="input"
                id="q"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari nama event atau nama pembicara"
            >
        </div>

        <div>
            <label class="label" for="kode">Kode Main Event</label>
            <input
                class="input"
                id="kode"
                name="kode"
                value="{{ request('kode') }}"
                placeholder="Contoh: EVT-AIPE27"
            >
        </div>

        <div class="flex gap-2 md:col-span-2">
            <button class="btn btn-dark" type="submit">
                Cari
            </button>

            <a href="{{ route('events.index') }}" class="btn btn-outline">
                Reset
            </a>
        </div>
    </form>

    {{-- Daftar Event --}}
    @if ($events->isEmpty())

        <p class="mt-8 text-center text-sm text-gray-500">
            Tidak ada event yang cocok dengan filter.
        </p>

    {{-- Card View --}}
    @elseif ($mode === 'card')

        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

            @foreach ($events as $event)
                <a href="{{ route('events.show', $event->kode) }}"
                   class="card block overflow-hidden transition hover:shadow-md">

                    {{-- Banner Event --}}
                    <div class="flex h-44 items-center justify-center bg-brand-100">

                        @if ($event->bannerUrl())
                            <img
                                src="{{ $event->bannerUrl() }}"
                                alt="{{ $event->nama }}"
                                class="h-full w-full object-cover"
                            >
                        @else
                            <span class="text-xs tracking-widest text-gray-500">
                                IMAGE PLACEHOLDER
                            </span>
                        @endif

                    </div>

                    {{-- Informasi Event --}}
                    <div class="p-4">

                        <span class="chip">
                            {{ $event->programStudi?->nama ?? 'Program Studi belum tersedia' }}
                        </span>

                        <h2 class="mt-2 text-base font-extrabold uppercase leading-tight">
                            {{ $event->nama }}
                        </h2>

                        <p class="mt-2 text-sm text-gray-600">
                            📅 {{ $event->tanggal_mulai->translatedFormat('d F Y') }}

                            @if (! $event->tanggal_mulai->isSameDay($event->tanggal_selesai))
                                – {{ $event->tanggal_selesai->translatedFormat('d F Y') }}
                            @endif
                        </p>

                        <p class="text-sm text-gray-600">
                            📍 {{ $event->venue }}
                        </p>

                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                Sisa kuota:
                                {{ number_format($event->sisaKuota(), 0, ',', '.') }}
                            </span>

                            <span class="btn btn-outline !py-1">
                                Detail
                            </span>
                        </div>

                    </div>
                </a>
            @endforeach

        </div>

    {{-- Table View --}}
    @else

        <div class="card mt-4 overflow-x-auto">

            <table class="w-full">

                <thead class="border-b bg-brand-50">
                    <tr>
                        <th class="th">Kode</th>
                        <th class="th">Nama Event</th>
                        <th class="th">Prodi</th>
                        <th class="th">Tanggal</th>
                        <th class="th">Sisa Kuota</th>
                        <th class="th"></th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @foreach ($events as $event)
                        <tr>
                            <td class="td font-mono text-xs">
                                {{ $event->kode }}
                            </td>

                            <td class="td font-bold">
                                {{ $event->nama }}
                            </td>

                            <td class="td">
                                {{ $event->programStudi?->nama ?? 'Belum tersedia' }}
                            </td>

                            <td class="td">
                                {{ $event->tanggal_mulai->translatedFormat('d M Y') }}
                            </td>

                            <td class="td">
                                {{ number_format($event->sisaKuota(), 0, ',', '.') }}
                            </td>

                            <td class="td">
                                <a class="btn btn-outline !py-1"
                                   href="{{ route('events.show', $event->kode) }}">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

    @endif

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $events->links() }}
    </div>

@endsection
```