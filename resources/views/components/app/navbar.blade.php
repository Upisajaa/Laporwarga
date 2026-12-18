<nav class="relative z-20 border-b border-green-950/5 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-extrabold tracking-tight text-primary">
            <span class="grid size-9 place-items-center rounded-xl bg-green-100 text-secondary" aria-hidden="true">⌁</span>
            LaporWarga
        </a>
        <div class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
            <a class="hover:text-primary" href="{{ route('home') }}#fitur">Fitur</a>
            <a class="hover:text-primary" href="{{ route('announcements.index') }}">Pengumuman</a>
            <a class="hover:text-primary" href="{{ route('home') }}#statistik">Statistik</a>
            <a class="hover:text-primary" href="{{ route('home') }}#cara-kerja">Tentang</a>
        </div>
        <div class="flex items-center gap-2">
            @auth
                @php
                    $dashboardRoute = match (auth()->user()->role) {
                        'admin' => 'admin.dashboard',
                        'petugas' => 'officer.dashboard',
                        default => 'resident.dashboard',
                    };
                @endphp
                <a class="btn-primary px-4 py-2.5" href="{{ route($dashboardRoute) }}">Beranda</a>
            @else
                <a class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('login') }}">Masuk</a>
                <a class="btn-primary px-4 py-2.5" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</nav>
