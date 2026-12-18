@extends('layouts.admin')

@section('title', 'Manajemen Pengaduan')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-medium text-slate-500">Tinjau, verifikasi, dan tugaskan laporan.</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">Manajemen Pengaduan</h1></div>
    </div>
    <form class="panel mt-6 grid gap-3 p-4 sm:grid-cols-[1fr_240px_auto]" method="GET">
        <input class="field" name="q" value="{{ request('q') }}" placeholder="Cari nomor tiket atau judul">
        <select class="field" name="status"><option value="">Semua status</option>
            @foreach (['menunggu_verifikasi', 'diverifikasi', 'ditugaskan', 'sedang_diproses', 'menunggu_validasi', 'perlu_revisi', 'selesai', 'ditolak', 'dibatalkan'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ str($status)->replace('_', ' ')->title() }}</option>
            @endforeach
        </select>
        <button class="btn-primary">Filter</button>
    </form>
    <div class="mt-5">
        @if ($complaints->isEmpty())
            <x-app.empty-state title="Belum ada pengaduan" description="Pengaduan yang dikirim masyarakat akan muncul di sini." />
        @else
            <x-app.data-table>
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Pengaduan</th><th class="px-5 py-4">Pelapor</th><th class="px-5 py-4">Kategori</th><th class="px-5 py-4">Prioritas</th><th class="px-5 py-4">Status</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($complaints as $complaint)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4"><span class="block font-bold text-slate-800">{{ $complaint->title }}</span><span class="mt-1 block text-xs text-slate-500">{{ $complaint->ticket_number }} · {{ $complaint->created_at?->format('d M Y') }}</span></td>
                            <td class="px-5 py-4 text-slate-600">{{ $complaint->is_anonymous ? 'Anonim' : $complaint->user?->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $complaint->category?->name }}</td>
                            <td class="px-5 py-4 capitalize text-slate-600">{{ $complaint->priority }}</td>
                            <td class="px-5 py-4"><x-app.status-badge :status="$complaint->status" /></td>
                            <td class="px-5 py-4 text-right"><a href="{{ route('admin.complaints.show', $complaint) }}" class="font-bold text-secondary hover:underline">Tinjau →</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-app.data-table>
            <x-app.pagination :paginator="$complaints" />
        @endif
    </div>
@endsection
