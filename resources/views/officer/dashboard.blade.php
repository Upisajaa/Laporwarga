@extends('layouts.officer')

@section('title', 'Beranda Petugas')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-medium text-slate-500">Selamat bertugas, {{ auth()->user()->name }}</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Tugas Lapangan Anda</h1></div>
        <a class="btn-secondary" href="{{ route('officer.tasks.index') }}">Riwayat & Semua Tugas</a>
    </div>
    <div class="mt-7 grid gap-4 sm:grid-cols-3">
        <x-app.stat-card label="Tugas Aktif" :value="$counts['active']" icon="▤" tone="green" />
        <x-app.stat-card label="Menunggu Validasi" :value="$counts['validation']" icon="◷" tone="amber" />
        <x-app.stat-card label="Tugas Selesai" :value="$counts['completed']" icon="✓" tone="green" />
    </div>
    <section class="mt-7">
        <div class="mb-4"><h2 class="text-lg font-extrabold text-slate-900">Tugas Terbaru</h2><p class="mt-1 text-sm text-slate-500">Perbarui progres dan dokumentasikan pekerjaan Anda.</p></div>
        @if ($assignments->isEmpty())
            <x-app.empty-state title="Belum ada tugas aktif" description="Tugas yang diberikan admin desa akan muncul di sini." action-url="{{ route('officer.tasks.index') }}" action-label="Lihat Riwayat Tugas" />
        @else
            <x-app.data-table>
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Tugas</th><th class="px-5 py-4">Lokasi</th><th class="px-5 py-4">Tenggat</th><th class="px-5 py-4">Status</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($assignments as $assignment)
                        <tr>
                            <td class="px-5 py-4"><span class="block font-bold text-slate-800">{{ $assignment->complaint->title }}</span><span class="mt-1 block text-xs text-slate-500">{{ $assignment->complaint->ticket_number }} · {{ $assignment->complaint->category?->name }}</span></td>
                            <td class="max-w-56 truncate px-5 py-4 text-slate-600">{{ $assignment->complaint->address }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $assignment->due_date?->format('d M Y') ?? '—' }}</td>
                            <td class="px-5 py-4"><x-app.status-badge :status="$assignment->status" /></td>
                            <td class="px-5 py-4 text-right"><a class="font-bold text-secondary hover:underline" href="{{ route('officer.tasks.show', $assignment) }}">Buka Tugas</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-app.data-table>
        @endif
    </section>
@endsection
