@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-medium text-slate-500">Informasikan kabar dan agenda desa kepada warga.</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">Manajemen Pengumuman</h1></div>
        <a class="btn-primary" href="{{ route('admin.announcements.create') }}">＋ Buat Pengumuman</a>
    </div>
    <div class="mt-6">
        @if ($announcements->isEmpty())
            <x-app.empty-state title="Belum ada pengumuman" description="Buat pengumuman pertama untuk menyampaikan informasi kepada warga." action-url="{{ route('admin.announcements.create') }}" action-label="Buat Pengumuman" />
        @else
            <x-app.data-table>
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Judul</th><th class="px-5 py-4">Dibuat oleh</th><th class="px-5 py-4">Tanggal terbit</th><th class="px-5 py-4">Status</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($announcements as $announcement)
                        <tr>
                            <td class="px-5 py-4 font-bold text-slate-800">{{ $announcement->title }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $announcement->admin?->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $announcement->published_at?->format('d M Y') ?? '—' }}</td>
                            <td class="px-5 py-4"><x-app.status-badge :status="$announcement->status" /></td>
                            <td class="px-5 py-4 text-right"><a class="font-semibold text-secondary hover:underline" href="{{ route('admin.announcements.edit', $announcement) }}">Ubah</a><form class="ml-3 inline" method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600 hover:underline">Hapus</button></form></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-app.data-table>
            <x-app.pagination :paginator="$announcements" />
        @endif
    </div>
@endsection
