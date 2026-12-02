<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password — Rayon Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{colors:{brand:{50:'#fff4ec',500:'#ff7a1a',600:'#f26a0a'}},fontFamily:{sans:['Inter','sans-serif']}}}}</script>
</head>
<body class="flex min-h-screen items-center justify-center bg-[#f6f7f9] p-6 font-sans text-slate-800 antialiased">
    <div class="w-full max-w-md rounded-3xl bg-white p-10 text-center shadow-xl shadow-slate-200/60">
        <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500"><x-icon name="lock" class="h-7 w-7" /></div>
        <h1 class="text-2xl font-bold">Lupa Password?</h1>
        <p class="mt-3 text-slate-500"><strong>Siswa:</strong> minta pembimbing mereset passwordmu. Passwordmu akan kembali menjadi <strong>NIS</strong>, lalu wajib diganti saat login.</p>
        <p class="mt-3 text-slate-500"><strong>Pembimbing:</strong> hubungi <strong>Admin Rayon</strong> dan sampaikan email akun Anda.</p>
        <a href="{{ route('login') }}" class="mt-8 inline-block w-full rounded-xl bg-brand-500 py-3.5 font-semibold text-white hover:bg-brand-600">Kembali ke halaman masuk</a>
    </div>
</body>
</html>
