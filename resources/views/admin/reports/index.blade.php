@extends('layouts.admin')

@section('title', 'Statistik & Laporan')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-slate-500">Analisis pengaduan dan kinerja penanganan berdasarkan data database.</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Statistik Pengaduan</h1>
        </div>
        <a class="btn-secondary" href="{{ route('admin.complaints.index') }}">Kelola Pengaduan</a>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="panel mt-6 p-4 sm:p-5">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-[1.1fr_1fr_1fr_auto] xl:items-end">
            <div>
                <label for="period" class="mb-1.5 block text-sm font-semibold text-slate-700">Periode laporan</label>
                <select id="period" name="period" class="field">
                    @foreach ($periodOptions as $value => $label)
                        <option value="{{ $value }}" @selected($selectedPeriod === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('period')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="date_from" class="mb-1.5 block text-sm font-semibold text-slate-700">Dari tanggal</label>
                <input id="date_from" name="date_from" type="date" class="field" value="{{ old('date_from', $dateFrom) }}" max="{{ now()->toDateString() }}" @required($selectedPeriod === 'custom')>
                @error('date_from')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="date_to" class="mb-1.5 block text-sm font-semibold text-slate-700">Sampai tanggal</label>
                <input id="date_to" name="date_to" type="date" class="field" value="{{ old('date_to', $dateTo) }}" max="{{ now()->toDateString() }}" @required($selectedPeriod === 'custom')>
                @error('date_to')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primary w-full sm:col-span-2 xl:col-span-1">Terapkan Filter</button>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-4 text-sm">
            <p class="text-slate-500">Periode data: <strong class="text-slate-800">{{ $periodLabel }}</strong></p>
            <p class="text-xs text-slate-400">Pengaduan dikelompokkan berdasarkan tanggal dibuat.</p>
        </div>
    </form>

    <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5" aria-label="Ringkasan pengaduan">
        <x-app.stat-card label="Total Pengaduan" :value="number_format($counts['total'], 0, ',', '.')" icon="▤" tone="green" />
        <x-app.stat-card label="Pengaduan Selesai" :value="number_format($counts['resolved'], 0, ',', '.')" icon="✓" tone="green" />
        <x-app.stat-card label="Sedang Diproses" :value="number_format($counts['processing'], 0, ',', '.')" icon="↻" tone="blue" />
        <x-app.stat-card label="Belum Ditangani" :value="number_format($counts['waiting'], 0, ',', '.')" icon="◷" tone="amber" />
        <x-app.stat-card label="Pengaduan Ditolak" :value="number_format($counts['rejected'], 0, ',', '.')" icon="×" tone="red" />
    </section>

    <div class="mt-6 grid gap-5 xl:grid-cols-12">
        <section class="panel p-5 sm:p-6 xl:col-span-7">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-extrabold text-slate-900">Tren Pengaduan {{ $trendGranularity === 'day' ? 'Harian' : 'Bulanan' }}</h2>
                    <p class="mt-1 text-sm text-slate-500">Jumlah laporan dibuat pada periode terpilih.</p>
                </div>
                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-secondary">{{ $periodLabel }}</span>
            </div>
            @if ($counts['total'] > 0)
                @php
                    $trendMaximum = max(1, (int) $trendCounts->max('aggregate'));
                    $trendCount = $trendCounts->count();
                    $axisStep = max(1, (int) ceil($trendMaximum / 4));
                    $axisMaximum = $axisStep * 4;
                    $chartTop = 30;
                    $chartBottom = 158;
                    $plotLeft = 42;
                    $plotRight = 608;
                    $plotHeight = $chartBottom - $chartTop;
                    $labelInterval = max(1, (int) ceil($trendCount / 8));
                    $trendPoints = [];

                    foreach ($trendCounts as $index => $point) {
                        $showLabel = $index % $labelInterval === 0 || $index === $trendCount - 1;
                        $trendPoints[] = [
                            'x' => $trendCount > 1 ? $plotLeft + ($index * ($plotRight - $plotLeft) / ($trendCount - 1)) : ($plotLeft + $plotRight) / 2,
                            'y' => $chartBottom - ((int) $point->aggregate / $axisMaximum * $plotHeight),
                            'label' => $point->label,
                            'count' => (int) $point->aggregate,
                            'showLabel' => $showLabel,
                            'showValue' => $trendGranularity === 'month' || $trendCount <= 10 || $showLabel,
                        ];
                    }

                    $trendPolyline = implode(' ', array_map(
                        static fn (array $point): string => $point['x'].','.$point['y'],
                        $trendPoints,
                    ));
                    $trendArea = $plotLeft.','.$chartBottom.' '.$trendPolyline.' '.$plotRight.','.$chartBottom;
                    $axisTicks = [];

                    for ($tick = 0; $tick <= $axisMaximum; $tick += $axisStep) {
                        $axisTicks[] = [
                            'value' => $tick,
                            'y' => $chartBottom - ($tick / $axisMaximum * $plotHeight),
                        ];
                    }
                @endphp
                <div class="mt-5">
                    <svg viewBox="0 0 640 202" class="h-52 w-full overflow-visible" role="img" aria-label="Grafik tren pengaduan">
                        <defs>
                            <linearGradient id="trendAreaFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#16A34A" stop-opacity="0.22" />
                                <stop offset="100%" stop-color="#16A34A" stop-opacity="0.02" />
                            </linearGradient>
                        </defs>
                        @foreach ($axisTicks as $tick)
                            <line x1="{{ $plotLeft }}" y1="{{ $tick['y'] }}" x2="{{ $plotRight }}" y2="{{ $tick['y'] }}" stroke="{{ $tick['value'] === 0 ? '#CBD5E1' : '#E2E8F0' }}" stroke-dasharray="{{ $tick['value'] === 0 ? '0' : '4 5' }}" />
                            <text x="{{ $plotLeft - 8 }}" y="{{ $tick['y'] + 4 }}" text-anchor="end" fill="#64748B" font-size="11">{{ $tick['value'] }}</text>
                        @endforeach
                        <polygon points="{{ $trendArea }}" fill="url(#trendAreaFill)" />
                        <polyline points="{{ $trendPolyline }}" fill="none" stroke="#15803D" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                        @foreach ($trendPoints as $point)
                            @if ($point['showValue'])
                                <rect x="{{ $point['x'] - 15 }}" y="{{ max(2, $point['y'] - 27) }}" width="30" height="18" rx="4" fill="#15803D" />
                                <text x="{{ $point['x'] }}" y="{{ max(2, $point['y'] - 27) + 13 }}" text-anchor="middle" fill="white" font-size="10" font-weight="700">{{ $point['count'] }}</text>
                            @endif
                            <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4" fill="white" stroke="#15803D" stroke-width="2">
                                <title>{{ $point['label'] }}: {{ $point['count'] }} pengaduan</title>
                            </circle>
                            @if ($point['showLabel'])
                                <text x="{{ $point['x'] }}" y="184" text-anchor="middle" fill="#64748B" font-size="10">{{ $point['label'] }}</text>
                            @endif
                        @endforeach
                    </svg>
                </div>
            @else
                <div class="mt-5 grid min-h-52 place-items-center rounded-xl bg-slate-50 px-4 text-center text-sm text-slate-500">
                    Belum ada pengaduan pada periode ini.
                </div>
            @endif
        </section>

        <section class="panel p-5 sm:p-6 xl:col-span-5">
            <h2 class="font-extrabold text-slate-900">Distribusi Status Pengaduan</h2>
            <p class="mt-1 text-sm text-slate-500">Status terkini setiap pengaduan.</p>
            @if ($counts['total'] > 0)
                <div class="mt-6 flex flex-col items-center gap-6 sm:flex-row sm:items-center">
                    <div class="relative grid size-40 shrink-0 place-items-center rounded-full" style="background: conic-gradient({{ $statusChart['gradient'] }})">
                        <div class="grid size-28 place-items-center rounded-full bg-white text-center">
                            <span><strong class="block text-2xl text-slate-900">{{ number_format($counts['total'], 0, ',', '.') }}</strong><small class="text-slate-500">pengaduan</small></span>
                        </div>
                    </div>
                    <div class="w-full min-w-0 space-y-2.5">
                        @foreach ($statusChart['items'] as $item)
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="flex min-w-0 items-center gap-2 text-slate-600"><i class="size-2.5 shrink-0 rounded-full" style="background: {{ $item['color'] }}"></i><span class="truncate">{{ $item['label'] }}</span></span>
                                <span class="shrink-0 text-right"><strong class="text-slate-800">{{ number_format($item['count'], 0, ',', '.') }}</strong><span class="ml-1 text-slate-400">({{ number_format($item['percentage'], 1, ',', '.') }}%)</span></span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="mt-5 grid min-h-52 place-items-center rounded-xl bg-slate-50 px-4 text-center text-sm text-slate-500">
                    Belum ada pengaduan untuk ditampilkan.
                </div>
            @endif
        </section>

        <section class="panel p-5 sm:p-6 xl:col-span-4">
            <h2 class="font-extrabold text-slate-900">Pengaduan Berdasarkan Kategori</h2>
            <p class="mt-1 text-sm text-slate-500">Jumlah laporan untuk setiap kategori.</p>
            @if ($categoryCounts->isNotEmpty())
                <div class="mt-5 max-h-72 space-y-4 overflow-y-auto pr-1">
                    @foreach ($categoryCounts as $category)
                        <div>
                            <div class="mb-1.5 flex items-center justify-between gap-3 text-sm">
                                <span class="min-w-0 truncate font-medium text-slate-700">{{ $category->name }}</span>
                                <strong class="shrink-0 text-slate-800">{{ number_format((int) $category->aggregate, 0, ',', '.') }}</strong>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-green-50">
                                <div class="h-full rounded-full bg-gradient-to-r from-secondary to-green-300" style="width: {{ (int) ($category->aggregate / $categoryMaximum * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-5 grid min-h-40 place-items-center rounded-xl bg-slate-50 px-4 text-center text-sm text-slate-500">
                    Belum ada data kategori pada periode ini.
                </div>
            @endif
        </section>

        <section class="panel p-5 sm:p-6 xl:col-span-4">
            <h2 class="font-extrabold text-slate-900">Tingkat Prioritas Pengaduan</h2>
            <p class="mt-1 text-sm text-slate-500">Komposisi laporan berdasarkan urgensi.</p>
            @if ($counts['total'] > 0)
                <div class="mt-5 flex flex-col items-center gap-5 sm:flex-row">
                    <div class="relative grid size-36 shrink-0 place-items-center rounded-full" style="background: conic-gradient({{ $priorityChart['gradient'] }})">
                        <div class="grid size-24 place-items-center rounded-full bg-white text-center">
                            <span><strong class="block text-xl text-slate-900">{{ number_format($counts['total'], 0, ',', '.') }}</strong><small class="text-slate-500">laporan</small></span>
                        </div>
                    </div>
                    <div class="w-full min-w-0 space-y-3">
                        @foreach ($priorityChart['items'] as $item)
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="flex items-center gap-2 text-slate-600"><i class="size-2.5 rounded-full" style="background: {{ $item['color'] }}"></i>{{ $item['label'] }}</span>
                                <span><strong class="text-slate-800">{{ number_format($item['count'], 0, ',', '.') }}</strong><span class="ml-1 text-slate-400">({{ number_format($item['percentage'], 1, ',', '.') }}%)</span></span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="mt-5 grid min-h-40 place-items-center rounded-xl bg-slate-50 px-4 text-center text-sm text-slate-500">
                    Belum ada data prioritas pada periode ini.
                </div>
            @endif
        </section>

        <section class="panel p-5 sm:p-6 xl:col-span-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-extrabold text-slate-900">Kinerja Petugas</h2>
                    <p class="mt-1 text-sm text-slate-500">Penugasan pada periode terpilih.</p>
                </div>
            </div>
            @if ($officerStats->isNotEmpty())
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-xs">
                        <thead class="bg-green-50 font-bold text-slate-600">
                            <tr>
                                <th class="rounded-l-lg px-3 py-3">Petugas</th>
                                <th class="px-3 py-3 text-right">Total</th>
                                <th class="px-3 py-3 text-right">Dikerjakan</th>
                                <th class="px-3 py-3 text-right">Selesai</th>
                                <th class="rounded-r-lg px-3 py-3 text-right">Revisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($officerStats as $officer)
                                <tr>
                                    <td class="max-w-36 truncate px-3 py-3 font-semibold text-slate-700">{{ $officer->name }}</td>
                                    <td class="px-3 py-3 text-right text-slate-600">{{ number_format((int) $officer->total_assignments, 0, ',', '.') }}</td>
                                    <td class="px-3 py-3 text-right text-slate-600">{{ number_format((int) $officer->in_progress, 0, ',', '.') }}</td>
                                    <td class="px-3 py-3 text-right text-slate-600">{{ number_format((int) $officer->completed, 0, ',', '.') }}</td>
                                    <td class="px-3 py-3 text-right text-slate-600">{{ number_format((int) $officer->needs_revision, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="mt-5 grid min-h-40 place-items-center rounded-xl bg-slate-50 px-4 text-center text-sm text-slate-500">
                    Belum ada penugasan petugas pada periode ini.
                </div>
            @endif
        </section>
    </div>

    <section class="panel mt-6 p-5 sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-slate-900">Peta Persebaran Pengaduan</h2>
                <p class="mt-1 text-sm text-slate-500">Lokasi pengaduan pada periode terpilih.</p>
            </div>
            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-secondary">{{ $mappedComplaints->count() }} titik</span>
        </div>
        @if ($mappedComplaints->isEmpty())
            <div class="mt-5 grid h-48 place-items-center rounded-xl bg-slate-50 px-4 text-center text-sm text-slate-500">
                Belum ada pengaduan berkoordinat pada periode ini.
            </div>
        @else
            <div id="report-map" class="mt-5 h-64 overflow-hidden rounded-xl border border-slate-200"></div>
            <div class="mt-3 max-h-36 space-y-2 overflow-y-auto">
                @foreach ($mappedComplaints as $complaint)
                    <a class="flex items-center justify-between gap-3 text-xs hover:text-secondary" href="{{ route('admin.complaints.show', $complaint) }}">
                        <span class="truncate">{{ $complaint->ticket_number }} · {{ $complaint->title }}</span>
                        <span class="shrink-0 text-slate-400">{{ $complaint->latitude }}, {{ $complaint->longitude }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection

@if ($mappedComplaints->isNotEmpty())
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    @endpush
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const points = {{ \Illuminate\Support\Js::from($mappedComplaints->map(fn ($complaint) => ['lat' => (float) $complaint->latitude, 'lng' => (float) $complaint->longitude, 'title' => $complaint->title])->values()) }};
                const map = L.map('report-map');
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
                const markers = points.map((point) => L.marker([point.lat, point.lng]).bindPopup(point.title).addTo(map));
                map.fitBounds(L.featureGroup(markers).getBounds().pad(0.15));
            });
        </script>
    @endpush
@endif
