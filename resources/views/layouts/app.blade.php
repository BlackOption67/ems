<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EMS') · Event Management System</title>
    <script>
        /* Terapkan tema sebelum render agar tidak berkedip */
        (function () {
            var t = null;
            try { t = localStorage.getItem('ems-theme'); } catch (e) {}
            if (!t) t = window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.classList.toggle('dark', t === 'dark');
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        /* Palet warna EMS (biru UNPAM + aksen kuning). Ubah di sini untuk menyesuaikan seluruh tampilan. */
        tailwind.config = {
            theme: { extend: { colors: {
                brand:  { 50:'#eef4ff', 100:'#d9e6ff', 200:'#b6cdff', 500:'#2f63c9', 600:'#1d4fb3', 700:'#143f95', 800:'#0f3076', 900:'#0a2259' },
                accent: { 100:'#fff4cc', 400:'#fbbf24', 500:'#f5a800', 600:'#d98f00' }
            } } }
        }
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .btn { @apply inline-flex items-center justify-center rounded-md px-4 py-2 text-xs font-bold uppercase tracking-wider transition; }
            .btn-dark { @apply bg-brand-700 text-white hover:bg-brand-800; }
            .btn-outline { @apply border border-brand-700 bg-white text-brand-700 hover:bg-brand-50; }
            .btn-accent { @apply bg-accent-500 text-brand-900 hover:bg-accent-400; }
            .chip { @apply inline-flex rounded-full border border-brand-700 px-3 py-1 text-xs font-medium text-brand-700 hover:bg-brand-50; }
            .chip-on { @apply bg-brand-700 text-white hover:bg-brand-700; }
            .input { @apply w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200; }
            .label { @apply mb-1 block text-xs font-bold uppercase tracking-wider text-brand-800; }
            .card { @apply rounded-lg border border-brand-100 bg-white shadow-sm; }
            .th { @apply px-3 py-2 text-left text-xs font-bold uppercase tracking-wider; }
            .td { @apply px-3 py-2 text-sm; }
        }
    </style>
    <style>
        /* ===== Mode malam ===== */
        html.dark body { background:#0b1220; color:#e5e7eb; }
        html.dark .card { background:#111a2e; border-color:#24324f; box-shadow:none; }
        html.dark .input { background:#0f172a; border-color:#2c3b5c; color:#e5e7eb; }
        html.dark .input::placeholder { color:#6b7a99; }
        html.dark .label { color:#93b4ff; }
        html.dark .btn-outline { background:transparent; color:#9db9ff; border-color:#4f7ee0; }
        html.dark .btn-outline:hover, html.dark .chip:hover { background:#1c2c4e; }
        html.dark .chip { color:#9db9ff; border-color:#4f7ee0; }
        html.dark .chip-on { background:#2f63c9; color:#fff; border-color:#2f63c9; }
        html.dark .bg-white { background:#111a2e; }
        html.dark .bg-brand-50 { background:#16233f; }
        html.dark .bg-brand-100 { background:#1c2c4e; }
        html.dark [class*="has-[:checked]:bg-brand-50"]:has(:checked) { background:#1c2c4e; }
        html.dark .border-gray-300, html.dark .border-gray-400, html.dark .border-b, html.dark .border-t { border-color:#24324f; }
        html.dark .border-brand-700 { border-color:#4f7ee0; }
        html.dark .divide-y > :not([hidden]) ~ :not([hidden]) { border-color:#24324f; }
        html.dark .text-gray-900, html.dark .text-gray-800, html.dark .text-gray-700 { color:#e5e7eb; }
        html.dark .text-gray-600, html.dark .text-gray-500, html.dark .text-gray-400 { color:#9ca3af; }
        html.dark .bg-green-50 { background:#10281d; } html.dark .text-green-800 { color:#86efac; } html.dark .border-green-300 { border-color:#1f6b45; }
        html.dark .bg-red-50 { background:#2d1417; }   html.dark .text-red-800 { color:#fca5a5; }   html.dark .border-red-300 { border-color:#7f2a31; }
        html.dark header { background:#0a1a45; }
        html.dark .theme-sun { display:inline; } html.dark .theme-moon { display:none; }
        .theme-sun { display:none; }
    </style>
</head>
<body class="min-h-screen bg-brand-50/40 text-gray-900">
<header class="border-b-4 border-accent-500 bg-brand-700 text-white">
    <div class="flex w-full items-center justify-between px-4 py-3 sm:px-6">
        <div class="flex items-center gap-3">
            <button type="button" id="menu-toggle" aria-label="Buka menu" aria-controls="side-menu" aria-expanded="false"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-md hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-accent-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <a href="{{ route('events.index') }}" class="text-sm font-extrabold tracking-widest">EMS</a>
        </div>
        <nav class="flex items-center gap-3 text-xs font-bold uppercase tracking-wider">
            {{-- Mode siang / malam --}}
            <button type="button" id="theme-toggle" aria-label="Ganti mode siang/malam" title="Ganti mode siang/malam"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-md hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-accent-400">
                <svg class="theme-moon h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                <svg class="theme-sun h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
            </button>
            @auth
                {{-- Profil --}}
                <div class="relative">
                    <button type="button" id="profile-toggle" aria-label="Profil" aria-expanded="false" aria-haspopup="true"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-accent-500 text-brand-900 hover:bg-accent-400 focus:outline-none focus:ring-2 focus:ring-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4 21a8 8 0 0 1 16 0"/></svg>
                    </button>
                    <div id="profile-menu" class="card absolute right-0 z-50 mt-2 hidden w-64 p-3 text-left normal-case tracking-normal text-gray-900">
                        <p class="text-sm font-bold">{{ auth()->user()->name }}</p>
                        <p class="text-xs font-normal text-gray-500">{{ auth()->user()->email }}</p>
                        <p class="mt-1 text-xs font-normal text-gray-500">
                            {{ auth()->user()->isAdmin() ? 'Administrator' : 'Mahasiswa' }}@if (auth()->user()->nim) · {{ auth()->user()->nim }}@endif
                        </p>
                        <div class="my-2 border-t border-gray-300"></div>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block rounded-md px-2 py-1.5 text-sm font-medium hover:bg-brand-50">Dashboard</a>
                        @else
                            <a href="{{ route('registrations.index') }}" class="block rounded-md px-2 py-1.5 text-sm font-medium hover:bg-brand-50">Pendaftaran Saya</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="mt-1 block w-full rounded-md px-2 py-1.5 text-left text-sm font-medium text-red-600 hover:bg-brand-50">Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hover:text-accent-400">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-accent">Daftar Akun</a>
            @endauth
        </nav>
    </div>
</header>

{{-- Menu samping (burger) --}}
<div id="menu-overlay" class="fixed inset-0 z-40 hidden bg-black/40"></div>
<aside id="side-menu" class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full bg-brand-900 text-white shadow-xl transition-transform duration-200">
    <div class="flex items-center justify-between border-b border-brand-700 px-4 py-3">
        <span class="text-sm font-extrabold tracking-widest">EMS</span>
        <button type="button" id="menu-close" aria-label="Tutup menu" class="h-8 w-8 rounded-md text-xl leading-none hover:bg-brand-800">&times;</button>
    </div>
    <nav class="flex flex-col gap-1 p-3 text-xs font-bold uppercase tracking-wider">
        <a href="{{ route('events.index') }}" class="rounded-md px-3 py-2 hover:bg-brand-800">Daftar Event</a>
        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="rounded-md px-3 py-2 hover:bg-brand-800">Dashboard</a>
                <a href="{{ route('admin.events.index') }}" class="rounded-md px-3 py-2 hover:bg-brand-800">Kelola Event</a>
            @else
                <a href="{{ route('registrations.index') }}" class="rounded-md px-3 py-2 hover:bg-brand-800">Pendaftaran Saya</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="rounded-md px-3 py-2 hover:bg-brand-800">Masuk</a>
            <a href="{{ route('register') }}" class="rounded-md px-3 py-2 hover:bg-brand-800">Daftar Akun</a>
        @endauth
    </nav>
</aside>

<main class="w-full px-4 py-6 sm:px-6">
    @if (session('success'))
        <div class="mb-4 rounded-md border border-green-300 bg-green-50 px-4 py-2 text-sm text-green-800">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-md border border-red-300 bg-red-50 px-4 py-2 text-sm text-red-800">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-md border border-red-300 bg-red-50 px-4 py-2 text-sm text-red-800">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

{{-- Ikon bantuan minimalis (tidak menutupi konten) --}}
<a href="mailto:bantuan@ems.test" title="Pusat Bantuan"
   class="fixed bottom-4 right-4 flex h-10 w-10 items-center justify-center rounded-full bg-accent-500 text-brand-900 shadow hover:bg-accent-400">🎧</a>

<script>
    (function () {
        var menu = document.getElementById('side-menu'),
            overlay = document.getElementById('menu-overlay'),
            toggle = document.getElementById('menu-toggle');
        function setOpen(open) {
            menu.classList.toggle('-translate-x-full', !open);
            overlay.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        toggle.addEventListener('click', function () { setOpen(menu.classList.contains('-translate-x-full')); });
        document.getElementById('menu-close').addEventListener('click', function () { setOpen(false); });
        overlay.addEventListener('click', function () { setOpen(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
    })();

    document.getElementById('theme-toggle').addEventListener('click', function () {
        var dark = !document.documentElement.classList.contains('dark');
        document.documentElement.classList.toggle('dark', dark);
        try { localStorage.setItem('ems-theme', dark ? 'dark' : 'light'); } catch (e) {}
    });

    (function () {
        var btn = document.getElementById('profile-toggle'), box = document.getElementById('profile-menu');
        if (!btn) return;
        function setOpen(o) { box.classList.toggle('hidden', !o); btn.setAttribute('aria-expanded', o ? 'true' : 'false'); }
        btn.addEventListener('click', function (e) { e.stopPropagation(); setOpen(box.classList.contains('hidden')); });
        document.addEventListener('click', function (e) { if (!box.contains(e.target)) setOpen(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
    })();
</script>
@stack('scripts')
</body>
</html>