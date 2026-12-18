@props(['role'])

@php
    $items = match ($role) {
        'admin' => [
            ['route' => 'admin.dashboard', 'label' => 'Beranda', 'icon' => '⌂'],
            ['route' => 'admin.complaints.*', 'label' => 'Pengaduan', 'icon' => '▤'],
            ['route' => 'admin.users.*', 'label' => 'Masyarakat & Petugas', 'icon' => '♙'],
            ['route' => 'admin.categories.*', 'label' => 'Kategori', 'icon' => '◈'],
            ['route' => 'admin.announcements.*', 'label' => 'Pengumuman', 'icon' => '▣'],
            ['route' => 'admin.reports.*', 'label' => 'Statistik & Laporan', 'icon' => '▥'],
            ['route' => 'admin.settings.*', 'link' => 'admin.settings.edit', 'label' => 'Pengaturan Desa', 'icon' => '⚙'],
        ],
        'officer' => [
            ['route' => 'officer.dashboard', 'label' => 'Beranda', 'icon' => '⌂'],
            ['route' => 'officer.tasks.*', 'label' => 'Tugas Saya', 'icon' => '▤'],
        ],
        default => [
            ['route' => 'resident.dashboard', 'label' => 'Beranda', 'icon' => '⌂'],
            ['route' => 'resident.complaints.create', 'label' => 'Buat Pengaduan', 'icon' => '＋'],
            ['route' => 'resident.complaints.index', 'label' => 'Daftar Pengaduan', 'icon' => '▤'],
        ],
    };
@endphp

<aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white lg:flex lg:flex-col">
    <a href="{{ route('home') }}" class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
        <span class="grid size-10 place-items-center rounded-xl bg-green-100 font-bold text-primary">⌁</span>
        <span>
            <span class="block font-extrabold text-primary">LaporWarga</span>
            <span class="block text-xs text-slate-500">{{ $role === 'admin' ? 'Admin Desa' : ($role === 'officer' ? 'Petugas' : 'Masyarakat') }}</span>
        </span>
    </a>
    <nav class="flex-1 space-y-1 px-3 py-5">
        @foreach ($items as $item)
            <a href="{{ route($item['link'] ?? str_replace('.*', '.index', $item['route'])) }}"
               @class([
                    'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition',
                    'bg-primary text-white shadow-sm' => request()->routeIs($item['route']),
                    'text-slate-600 hover:bg-green-50 hover:text-primary' => ! request()->routeIs($item['route']),
               ])>
                <span class="w-5 text-center text-base" aria-hidden="true">{{ $item['icon'] }}</span>
                {{ $item['label'] }}
            </a>
        @endforeach
        <a href="{{ route('notifications.index') }}" @class([
            'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition',
            'bg-primary text-white' => request()->routeIs('notifications.*'),
            'text-slate-600 hover:bg-green-50 hover:text-primary' => ! request()->routeIs('notifications.*'),
        ])>
            <span class="w-5 text-center" aria-hidden="true">♧</span> Notifikasi
        </a>
        <a href="{{ route('profile.edit') }}" @class([
            'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition',
            'bg-primary text-white' => request()->routeIs('profile.*'),
            'text-slate-600 hover:bg-green-50 hover:text-primary' => ! request()->routeIs('profile.*'),
        ])>
            <span class="w-5 text-center" aria-hidden="true">♙</span> Profil
        </a>
    </nav>
    <div class="border-t border-slate-100 p-4">
        <div class="mb-3 truncate px-2 text-sm font-semibold text-slate-700">{{ auth()->user()->name }}</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full rounded-xl px-4 py-2.5 text-left text-sm font-semibold text-slate-500 hover:bg-red-50 hover:text-red-700">Keluar</button>
        </form>
    </div>
</aside>
