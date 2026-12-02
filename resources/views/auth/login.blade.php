<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Rayon Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            colors: { brand: { 50: '#fff4ec', 500: '#ff7a1a', 600: '#f26a0a' } },
            fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] }
        } } }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-[#f6f7f9] font-sans text-slate-800 antialiased">
<div class="grid min-h-screen lg:grid-cols-[43%_1fr]">

    {{-- Panel kiri --}}
    <section class="relative hidden flex-col justify-between overflow-hidden bg-brand-500 p-10 text-white lg:flex">
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-20 h-[28rem] w-[28rem] rounded-full bg-black/5"></div>

        <div class="relative flex items-center gap-3">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-2xl font-bold text-brand-500">R</div>
            <div><div class="text-2xl font-semibold leading-tight">Rayon Hub</div><div class="text-sm text-white/80">Cicurug 7</div></div>
        </div>

        <div class="relative max-w-lg">
            <span class="mb-6 inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-xs font-semibold uppercase tracking-wider">
                <x-icon name="cap" class="h-4 w-4" /> Untuk pembimbing siswa
            </span>
            <h2 class="text-5xl font-bold leading-[1.1]">Mendampingi setiap siswa, lebih terarah.</h2>
            <p class="mt-5 text-lg leading-relaxed text-white/85">Kelola data, pantau perkembangan, dan koordinasikan pendampingan siswa dalam satu ruang kerja yang aman.</p>
        </div>

        <div class="relative flex items-center gap-3 text-sm text-white/90">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/15"><x-icon name="shield" class="h-5 w-5" /></span>
            Data sekolah terlindungi dan hanya dapat diakses oleh pengguna terverifikasi.
        </div>
    </section>

    {{-- Panel kanan --}}
    <section class="relative flex items-center justify-center p-6">
        <span class="absolute right-8 top-8 hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-slate-600 sm:inline-flex">
            <span class="h-2 w-2 rounded-full bg-brand-500"></span> Normal
        </span>

        <div class="w-full max-w-xl rounded-3xl bg-white p-8 shadow-xl shadow-slate-200/60 sm:p-12">
            <div class="mb-8 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-500 text-lg font-bold text-white">R</div>
                <span class="text-lg font-semibold">Rayon Hub</span>
            </div>

            <h1 class="text-3xl font-bold tracking-tight">Selamat Datang di Rayon Hub</h1>
            <p class="mt-2 text-slate-500">Pembimbing masuk dengan email, siswa dengan NIS</p>

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-8 space-y-5" x-data="{ lihat: false }">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold">Email / NIS</label>
                    <div class="relative">
                        <x-icon name="user" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                        <input id="email" name="email" type="text" value="{{ old('email') }}" autocomplete="username" autofocus
                               placeholder="Email pembimbing atau NIS siswa"
                               class="w-full rounded-xl border bg-white py-3.5 pl-12 pr-4 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 {{ $errors->has('email') ? 'border-red-400' : 'border-slate-200' }}">
                    </div>
                    @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold">Password</label>
                    <div class="relative">
                        <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                        <input id="password" name="password" :type="lihat ? 'text' : 'password'" autocomplete="current-password"
                               placeholder="Masukkan password"
                               class="w-full rounded-xl border bg-white py-3.5 pl-12 pr-12 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 {{ $errors->has('password') ? 'border-red-400' : 'border-slate-200' }}">
                        <button type="button" @click="lihat = !lihat" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-700" aria-label="Tampilkan password">
                            <x-icon name="eye" />
                        </button>
                    </div>
                    @error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex cursor-pointer items-center gap-2 text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-500 focus:ring-brand-500"> Ingat saya
                    </label>
                    <a href="{{ route('password.help') }}" class="font-semibold text-brand-500 hover:text-brand-600">Lupa Password?</a>
                </div>

                <button class="w-full rounded-xl bg-brand-500 py-3.5 font-semibold text-white shadow-lg shadow-brand-500/30 transition hover:bg-brand-600">Masuk</button>

                <p class="text-center text-sm text-slate-400">Mengalami masalah saat login?
                    <a href="{{ route('password.help') }}" class="font-semibold text-brand-500">Hubungi Admin Rayon</a></p>
            </form>
        </div>

        <p class="absolute bottom-6 text-xs text-slate-400">© {{ date('Y') }} Rayon Hub · Sistem Pendampingan Siswa</p>
    </section>
</div>
</body>
</html>
