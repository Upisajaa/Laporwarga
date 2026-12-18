<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') · LaporWarga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-slate-50">
    <div class="flex min-h-screen">
        <x-app.sidebar :role="$role" />
        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-7">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-extrabold text-primary lg:hidden">
                    <span class="grid size-8 place-items-center rounded-lg bg-green-100">⌁</span>LaporWarga
                </a>
                <div class="hidden lg:block">
                    <p class="text-xs font-medium text-slate-500">{{ $role === 'admin' ? 'Panel Admin Desa' : ($role === 'officer' ? 'Panel Petugas' : 'Ruang Masyarakat') }}</p>
                    <p class="text-sm font-bold text-slate-800">@yield('title', 'Beranda')</p>
                </div>
                <div class="ml-auto flex items-center gap-3">
                    <a href="{{ route('notifications.index') }}" class="relative grid size-10 place-items-center rounded-xl text-slate-500 hover:bg-green-50 hover:text-primary" aria-label="Notifikasi">
                        ♧
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-xl p-1.5 pr-3 hover:bg-slate-50">
                        <span class="grid size-8 place-items-center rounded-full bg-green-100 text-sm font-bold text-primary">{{ str(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                        <span class="hidden max-w-32 truncate text-sm font-semibold text-slate-700 sm:block">{{ auth()->user()->name }}</span>
                    </a>
                </div>
            </header>
            <main class="mx-auto max-w-7xl px-4 py-6 pb-24 sm:px-7 sm:py-8 lg:pb-10">
                <x-app.notification />
                @yield('content')
            </main>
        </div>
    </div>
    <x-app.bottom-nav :role="$role" />
    @stack('scripts')
</body>
</html>
