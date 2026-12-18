@extends('layouts.resident')

@section('title', 'Beranda Masyarakat')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-slate-500">Selamat datang, {{ auth()->user()->name }}</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Pantau perubahan di lingkungan Anda</h1>
        </div>
        <a class="btn-primary" href="{{ route('resident.complaints.create') }}">＋ Buat Pengaduan</a>
    </div>

    <div class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-app.stat-card label="Total Pengaduan" :value="$counts['total']" icon="▤" tone="green" :href="route('resident.complaints.index')" />
        <x-app.stat-card label="Sedang Diproses" :value="$counts['processing']" icon="◷" tone="blue" />
        <x-app.stat-card label="Selesai" :value="$counts['resolved']" icon="✓" tone="green" />
        <x-app.stat-card label="Ditolak" :value="$counts['rejected']" icon="!" tone="red" />
    </div>

    <div class="mt-7 grid gap-6 xl:grid-cols-[1.4fr_0.8fr]">
        <section>
            <div class="mb-4 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Pengaduan Terbaru</h2>
                    <p class="mt-1 text-sm text-slate-500">Perkembangan laporan yang Anda kirim.</p>
                </div>
                <a href="{{ route('resident.complaints.index') }}" class="text-sm font-bold text-secondary hover:underline">Lihat Semua →</a>
            </div>
            @if ($complaints->isEmpty())
                <x-app.empty-state title="Belum ada pengaduan" description="Mulai sampaikan masalah di lingkungan Anda agar dapat ditindaklanjuti." action-url="{{ route('resident.complaints.create') }}" action-label="Buat Pengaduan" />
            @else
                <x-app.data-table>
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500">
                        <tr><th class="px-5 py-4">Pengaduan</th><th class="px-5 py-4">Tanggal</th><th class="px-5 py-4">Status</th><th class="px-5 py-4"></th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($complaints as $complaint)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4"><span class="block font-bold text-slate-800">{{ $complaint->title }}</span><span class="mt-1 block text-xs text-slate-500">{{ $complaint->ticket_number }} · {{ $complaint->category?->name }}</span></td>
                                <td class="px-5 py-4 text-slate-600">{{ $complaint->created_at?->format('d M Y') }}</td>
                                <td class="px-5 py-4"><x-app.status-badge :status="$complaint->status" /></td>
                                <td class="px-5 py-4 text-right"><a href="{{ route('resident.complaints.show', $complaint) }}" class="font-bold text-secondary hover:underline">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-app.data-table>
            @endif
        </section>

        <section>
            <div class="mb-4 flex items-center justify-between">
                <div><h2 class="text-lg font-extrabold text-slate-900">Pengumuman Terbaru</h2><p class="mt-1 text-sm text-slate-500">Informasi dari pemerintah desa.</p></div>
                <a href="{{ route('announcements.index') }}" class="text-sm font-bold text-secondary hover:underline">Semua →</a>
            </div>
            <div class="panel divide-y divide-slate-100">
                @forelse ($announcements as $announcement)
                    <a href="{{ route('announcements.show', $announcement) }}" class="flex gap-3 p-4 hover:bg-slate-50">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-green-50 text-lg text-secondary">▣</span>
                        <span class="min-w-0"><span class="block truncate text-sm font-bold text-slate-800">{{ $announcement->title }}</span><span class="mt-1 block text-xs text-slate-500">{{ $announcement->published_at?->format('d M Y') }}</span></span>
                    </a>
                @empty
                    <div class="p-5 text-sm text-slate-500">Belum ada pengumuman yang diterbitkan.</div>
                @endforelse
            </div>
            <a href="{{ route('notifications.index') }}" class="mt-5 flex items-center justify-between rounded-2xl border border-green-100 bg-green-50 p-4">
                <span><span class="block text-sm font-bold text-primary">Notifikasi Anda</span><span class="mt-1 block text-xs text-slate-600">Periksa kabar terbaru tentang laporan.</span></span>
                <span class="grid size-9 place-items-center rounded-full bg-white text-sm font-bold text-primary">{{ $unreadNotifications }}</span>
            </a>
        </section>
    </div>
@endsection
