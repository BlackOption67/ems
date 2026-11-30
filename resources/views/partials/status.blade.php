@php
    $map = [
        'menunggu' => 'bg-yellow-100 text-yellow-800',
        'dikonfirmasi' => 'bg-green-100 text-green-800',
        'ditolak' => 'bg-red-100 text-red-800',
        'publish' => 'bg-green-100 text-green-800',
        'draft' => 'bg-brand-100 text-gray-700',
    ];
@endphp
<span class="rounded-full px-2 py-0.5 text-xs font-bold {{ $map[$status] ?? 'bg-brand-50 text-gray-800' }}">{{ ucfirst($status) }}</span>
