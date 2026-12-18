@props(['role'])

@php
    $items = match ($role) {
        'admin' => [
            ['route' => 'admin.dashboard', 'label' => 'Beranda', 'icon' => '⌂'],
            ['route' => 'admin.complaints.index', 'label' => 'Laporan', 'icon' => '▤'],
            ['route' => 'admin.reports.index', 'label' => 'Statistik', 'icon' => '▥'],
            ['route' => 'profile.edit', 'label' => 'Profil', 'icon' => '♙'],
        ],
        'officer' => [
            ['route' => 'officer.dashboard', 'label' => 'Beranda', 'icon' => '⌂'],
            ['route' => 'officer.tasks.index', 'label' => 'Tugas', 'icon' => '▤'],
            ['route' => 'notifications.index', 'label' => 'Notifikasi', 'icon' => '♧'],
            ['route' => 'profile.edit', 'label' => 'Profil', 'icon' => '♙'],
        ],
        default => [
            ['route' => 'resident.dashboard', 'label' => 'Beranda', 'icon' => '⌂'],
            ['route' => 'resident.complaints.index', 'label' => 'Laporan', 'icon' => '▤'],
            ['route' => 'resident.complaints.create', 'label' => 'Buat', 'icon' => '＋'],
            ['route' => 'notifications.index', 'label' => 'Notifikasi', 'icon' => '♧'],
            ['route' => 'profile.edit', 'label' => 'Profil', 'icon' => '♙'],
        ],
    };
@endphp

<nav class="fixed inset-x-0 bottom-0 z-30 grid border-t border-slate-200 bg-white px-2 pb-[env(safe-area-inset-bottom)] pt-2 lg:hidden" style="grid-template-columns: repeat({{ count($items) }}, minmax(0, 1fr))" aria-label="Navigasi bawah">
    @foreach ($items as $item)
        <a href="{{ route($item['route']) }}" @class([
            'flex flex-col items-center gap-1 rounded-xl py-1.5 text-[10px] font-semibold',
            'text-primary' => request()->routeIs($item['route']),
            'text-slate-400' => ! request()->routeIs($item['route']),
        ])>
            <span class="text-lg leading-none" aria-hidden="true">{{ $item['icon'] }}</span>
            {{ $item['label'] }}
        </a>
    @endforeach
</nav>
