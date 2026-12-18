@extends('layouts.admin')

@section('title', 'Beranda Admin Desa')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-slate-500">Selamat datang, {{ auth()->user()->name }}</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Ringkasan Pengaduan Desa</h1>
        </div>
        <a class="btn-secondary" href="{{ route('admin.reports.index') }}">Lihat Laporan</a>
    </div>

    <div class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-app.stat-card label="Total Pengaduan" :value="$counts['total']" icon="▤" tone="green" />
        <x-app.stat-card label="Menunggu Verifikasi" :value="$counts['waiting']" icon="◷" tone="amber" :href="route('admin.complaints.index', ['status' => 'menunggu_verifikasi'])" />
        <x-app.stat-card label="Sedang Diproses" :value="$counts['processing']" icon="↻" tone="blue" />
        <x-app.stat-card label="Selesai" :value="$counts['resolved']" icon="✓" tone="green" />
    </div>

    <div class="mt-7 grid gap-5 xl:grid-cols-[1.4fr_0.8fr]">
        <section class="panel p-5 sm:p-6">
            <div class="flex items-start justify-between gap-4">
                <div><h2 class="font-extrabold text-slate-900">Statistik Pengaduan</h2><p class="mt-1 text-sm text-slate-500">Enam bulan terakhir · berdasarkan data pengaduan</p></div>
                <span class="rounded-lg bg-green-50 px-3 py-1 text-xs font-bold text-secondary">Data terbaru</span>
            </div>
            @php
                $maxMonthly = max(1, (int) $monthlyCounts->max('aggregate'));
            @endphp
            <div class="mt-8 flex h-48 items-end gap-3 border-b border-l border-slate-200 px-3">
                @foreach ($monthlyCounts as $month)
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-xs font-semibold text-slate-500">{{ $month->aggregate }}</span>
                        <div class="w-full max-w-12 rounded-t-lg bg-gradient-to-t from-secondary to-green-300" style="height: {{ max(4, (int) ($month->aggregate / $maxMonthly * 100)) }}%"></div>
                        <span class="pb-2 text-[10px] text-slate-500">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month->month)->translatedFormat('M') }}</span>
                    </div>
                @endforeach
                @if ($monthlyCounts->isEmpty())
                    <div class="mb-12 w-full text-center text-sm text-slate-400">Belum ada data untuk periode ini.</div>
                @endif
            </div>
        </section>

        @php
            $colors = ['#15803D', '#F59E0B', '#3B82F6', '#EF4444', '#8B5CF6', '#64748B', '#F97316', '#14B8A6', '#EC4899'];
            $chartTotal = max(1, (int) $statusCounts->sum());
            $chartParts = [];
            $chartStart = 0;
            foreach ($statusCounts as $status => $count) {
                $chartEnd = $chartStart + ((int) $count / $chartTotal * 100);
                $chartParts[] = ($colors[count($chartParts) % count($colors)]).' '.$chartStart.'% '.$chartEnd.'%';
                $chartStart = $chartEnd;
            }
        @endphp
        <section class="panel p-5 sm:p-6">
            <h2 class="font-extrabold text-slate-900">Distribusi Status</h2>
            <p class="mt-1 text-sm text-slate-500">Komposisi semua pengaduan</p>
            <div class="mt-6 flex items-center gap-6">
                <div class="grid size-36 shrink-0 place-items-center rounded-full" style="background: conic-gradient({{ implode(', ', $chartParts) ?: '#e2e8f0 0% 100%' }})">
                    <div class="grid size-24 place-items-center rounded-full bg-white text-center"><span><strong class="block text-2xl text-slate-900">{{ $counts['total'] }}</strong><small class="text-slate-500">laporan</small></span></div>
                </div>
                <div class="min-w-0 space-y-2.5">
                    @foreach ($statusCounts as $status => $count)
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="flex items-center gap-2 text-slate-600"><i class="size-2.5 rounded-full" style="background: {{ $colors[$loop->index % count($colors)] }}"></i>{{ str($status)->replace('_', ' ')->title() }}</span>
                            <strong class="text-slate-800">{{ $count }}</strong>
                        </div>
                    @endforeach
                    @if ($statusCounts->isEmpty())<p class="text-sm text-slate-400">Belum ada data pengaduan.</p>@endif
                </div>
            </div>
        </section>
    </div>

    <section class="mt-7">
        <div class="mb-4 flex items-center justify-between gap-3">
            <div><h2 class="text-lg font-extrabold text-slate-900">Pengaduan Terbaru</h2><p class="mt-1 text-sm text-slate-500">{{ $officersCount }} petugas aktif tersedia</p></div>
            <a href="{{ route('admin.complaints.index') }}" class="text-sm font-bold text-secondary hover:underline">Kelola Semua →</a>
        </div>
        @if ($complaints->isEmpty())
            <x-app.empty-state title="Belum ada pengaduan masuk" description="Pengaduan baru dari masyarakat akan muncul di halaman ini." action-url="{{ route('admin.complaints.index') }}" action-label="Buka Pengaduan" />
        @else
            <x-app.data-table>
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Nomor / Judul</th><th class="px-5 py-4">Pelapor</th><th class="px-5 py-4">Kategori</th><th class="px-5 py-4">Prioritas</th><th class="px-5 py-4">Status</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($complaints as $complaint)
                        <tr>
                            <td class="px-5 py-4"><span class="block font-bold text-slate-800">{{ $complaint->title }}</span><span class="mt-1 block text-xs text-slate-500">{{ $complaint->ticket_number }}</span></td>
                            <td class="px-5 py-4 text-slate-600">{{ $complaint->is_anonymous ? 'Anonim' : $complaint->user?->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $complaint->category?->name }}</td>
                            <td class="px-5 py-4 capitalize text-slate-600">{{ $complaint->priority }}</td>
                            <td class="px-5 py-4"><x-app.status-badge :status="$complaint->status" /></td>
                            <td class="px-5 py-4 text-right"><a class="font-bold text-secondary hover:underline" href="{{ route('admin.complaints.show', $complaint) }}">Tinjau</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-app.data-table>
        @endif
    </section>
@endsection
