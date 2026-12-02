<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rayon Hub') — Rayon Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            colors: { brand: { 50: '#fff4ec', 100: '#ffe6d2', 500: '#ff7a1a', 600: '#f26a0a', 700: '#d95a00' } },
            fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] }
        } } }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none!important} @media print{aside,header,.no-print{display:none!important} main{padding:0!important}}</style>
    @stack('head')
</head>
<body class="bg-[#f6f7f9] font-sans text-slate-800 antialiased" x-data="{ menu: false }">

<div class="flex min-h-screen">
    {{-- Overlay mobile --}}
    <div x-show="menu" x-cloak @click="menu=false" class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"></div>

    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
           :class="menu ? 'translate-x-0' : '-translate-x-full'">
        <div class="flex items-center gap-3 px-5 py-6">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-500 text-white shadow-sm shadow-brand-500/30">
                <x-icon name="cap" class="h-6 w-6" />
            </div>
            <div>
                <div class="text-lg font-semibold leading-tight">Rayon Hub</div>
                <div class="text-xs text-slate-400">{{ str_replace('Rayon ', '', $ctx['rayonNama'] ?? '') }}</div>
            </div>
        </div>

        <div class="px-5 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu Utama</div>
        <nav class="flex-1 space-y-1 overflow-y-auto px-3">
            @foreach ($ctx['nav'] as [$rute, $label, $ikon, $pola])
                @php $aktif = request()->routeIs($pola); @endphp
                <a href="{{ route($rute) }}"
                   class="relative flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ $aktif ? 'bg-brand-50 font-semibold text-brand-600' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                    <x-icon :name="$ikon" />
                    <span>{{ $label }}</span>
                    @if ($aktif)<span class="absolute right-3 h-5 w-1 rounded-full bg-brand-500"></span>@endif
                </a>
            @endforeach
        </nav>

        <div class="space-y-3 p-4">
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-500">
                <div class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>{{ $ctx['rayonNama'] }}</div>
                @if ($ctx['tahun'])<div class="mt-1 text-slate-400">Tahun ajaran {{ $ctx['tahun'] }}</div>@endif
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-red-500 hover:bg-red-50">
                    <x-icon name="logout" /> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200 bg-white/90 px-6 py-4 backdrop-blur">
            <div class="flex items-center gap-3">
                <button class="rounded-lg border border-slate-200 p-2 lg:hidden" @click="menu=true" aria-label="Buka menu"><x-icon name="menu" /></button>
                <div>
                    <h1 class="text-2xl font-semibold leading-tight">@yield('title')</h1>
                    <p class="text-sm text-slate-500">@yield('subtitle')</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                {{-- Notifikasi = aktivitas terbaru --}}
                <div class="relative" x-data="{ open: false }" @click.outside="open=false">
                    <button @click="open=!open" class="relative rounded-xl border border-slate-200 bg-white p-2.5 text-slate-600 hover:bg-slate-50" aria-label="Notifikasi">
                        <x-icon name="bell" />
                        @if ($ctx['adaBaru'])
                            <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-brand-500"></span>
                        @endif
                    </button>
                    <div x-show="open" x-cloak class="absolute right-0 mt-2 w-80 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                        <div class="px-3 py-2 text-sm font-semibold">{{ auth()->user()->role === 'siswa' ? 'Catatan terbaru' : 'Aktivitas terbaru' }}</div>
                        @forelse ($ctx['notifs'] as $n)
                            <div class="rounded-xl px-3 py-2 hover:bg-slate-50">
                                <div class="text-sm {{ $n['baru'] ? 'font-semibold' : '' }}">{{ $n['teks'] }}</div>
                                <div class="text-xs text-slate-400">{{ $n['waktu'] }}</div>
                            </div>
                        @empty
                            <div class="px-3 py-4 text-sm text-slate-400">Belum ada aktivitas.</div>
                        @endforelse
                    </div>
                </div>

                <a @if ($ctx['profilUrl']) href="{{ $ctx['profilUrl'] }}" @endif class="flex items-center gap-3 border-l border-slate-200 pl-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 text-sm font-semibold text-brand-600">{{ $ctx['inisial'] }}</div>
                    <div class="hidden text-left sm:block">
                        <div class="text-sm font-semibold leading-tight">{{ $ctx['nama'] }}</div>
                        <div class="text-xs text-slate-400">{{ $ctx['peran'] }}</div>
                    </div>
                </a>
            </div>
        </header>

        <main class="p-6">
            @if ($errors->any())
                <div class="no-print mb-5 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <div class="mb-1 flex items-center gap-2 font-semibold"><x-icon name="alert" class="h-4 w-4" /> Periksa kembali isian Anda</div>
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach (collect($errors->all())->unique()->take(6) as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@if (session('success'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition
         class="no-print fixed bottom-6 right-6 z-50 flex w-96 items-start gap-3 rounded-2xl border-2 border-emerald-500 bg-white p-4 shadow-xl">
        <x-icon name="check-circle" class="mt-0.5 h-6 w-6 shrink-0 text-emerald-500" />
        <div class="flex-1">
            <div class="text-sm font-semibold">Berhasil</div>
            <div class="text-sm text-slate-500">{{ session('success') }}</div>
        </div>
        <button @click="show=false" class="text-slate-400 hover:text-slate-600"><x-icon name="x" class="h-4 w-4" /></button>
    </div>
@endif
@stack('scripts')
</body>
</html>
