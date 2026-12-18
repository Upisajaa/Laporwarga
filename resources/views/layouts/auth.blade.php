<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akun') · LaporWarga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-background">
    <main class="grid min-h-screen lg:grid-cols-[1fr_1fr]">
        <section class="hidden flex-col justify-between bg-primary p-12 text-white lg:flex">
            <a class="flex items-center gap-3 text-xl font-extrabold" href="{{ route('home') }}">
                <span class="grid size-11 place-items-center rounded-2xl bg-white/15 text-2xl">⌁</span>LaporWarga
            </a>
            <div class="max-w-lg">
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-green-200">Suara warga, aksi nyata</p>
                <h1 class="mt-5 text-5xl font-extrabold leading-tight">Satu Laporan,<br>Perubahan Nyata.</h1>
                <p class="mt-5 max-w-md text-lg leading-8 text-green-100">Sampaikan keluhan lingkungan dengan mudah dan pantau tindak lanjutnya secara transparan.</p>
                <div class="mt-10 flex gap-3">
                    <span class="rounded-full bg-white/10 px-4 py-2 text-sm">✓ Mudah digunakan</span>
                    <span class="rounded-full bg-white/10 px-4 py-2 text-sm">✓ Transparan</span>
                </div>
            </div>
            <p class="text-sm text-green-200">© {{ now()->year }} LaporWarga · Layanan pengaduan masyarakat</p>
        </section>
        <section class="flex items-center justify-center px-4 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <a class="mb-8 inline-flex items-center gap-2 font-extrabold text-primary lg:hidden" href="{{ route('home') }}">
                    <span class="grid size-9 place-items-center rounded-xl bg-green-100 text-lg">⌁</span>LaporWarga
                </a>
                <div class="panel p-6 sm:p-9">
                    @yield('content')
                </div>
            </div>
        </section>
    </main>
    @stack('scripts')
</body>
</html>
