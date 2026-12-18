@extends('layouts.officer')

@section('title', 'Tugas Saya')

@section('content')
    <div><p class="text-sm font-medium text-slate-500">Penugasan yang diberikan admin desa.</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">Tugas Saya</h1></div>
    <div class="mt-6">
        @if ($assignments->isEmpty())
            <x-app.empty-state title="Belum ada tugas" description="Tugas baru akan muncul setelah admin desa menugaskan pengaduan kepada Anda." />
        @else
            <x-app.data-table>
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Pengaduan</th><th class="px-5 py-4">Lokasi</th><th class="px-5 py-4">Ditugaskan</th><th class="px-5 py-4">Status</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($assignments as $assignment)
                        <tr>
                            <td class="px-5 py-4"><span class="block font-bold text-slate-800">{{ $assignment->complaint->title }}</span><span class="mt-1 block text-xs text-slate-500">{{ $assignment->complaint->ticket_number }} · {{ $assignment->complaint->category?->name }}</span></td>
                            <td class="max-w-56 truncate px-5 py-4 text-slate-600">{{ $assignment->complaint->address }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $assignment->assigned_at?->format('d M Y') }}</td>
                            <td class="px-5 py-4"><x-app.status-badge :status="$assignment->status" /></td>
                            <td class="px-5 py-4 text-right"><a href="{{ route('officer.tasks.show', $assignment) }}" class="font-bold text-secondary hover:underline">Detail →</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-app.data-table>
            <x-app.pagination :paginator="$assignments" />
        @endif
    </div>
@endsection
