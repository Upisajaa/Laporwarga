@extends('layouts.officer')

@section('title', 'Detail Tugas')

@section('content')
    @php($complaint = $assignment->complaint)
    <div class="mx-auto max-w-6xl">
        <a href="{{ route('officer.tasks.index') }}" class="text-sm font-semibold text-secondary hover:underline">← Tugas Saya</a>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
            <div><p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $complaint->ticket_number }}</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">{{ $complaint->title }}</h1><p class="mt-2 text-sm text-slate-500">{{ $complaint->category?->name }} · {{ $complaint->created_at?->format('d M Y') }}</p></div>
            <x-app.status-badge :status="$assignment->status" />
        </div>
        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_340px]">
            <div class="space-y-5">
                <section class="panel p-5 sm:p-6">
                    <h2 class="font-extrabold text-slate-900">Informasi Lapangan</h2>
                    <p class="mt-3 whitespace-pre-line leading-7 text-slate-600">{{ $complaint->description }}</p>
                    <div class="mt-4 rounded-xl bg-slate-50 p-4"><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Lokasi</p><p class="mt-1 text-sm font-semibold text-slate-800">{{ $complaint->address }}</p>
                        @if ($complaint->latitude && $complaint->longitude)<a class="mt-2 inline-block text-sm font-semibold text-secondary hover:underline" target="_blank" rel="noreferrer" href="https://www.openstreetmap.org/?mlat={{ $complaint->latitude }}&mlon={{ $complaint->longitude }}#map=17/{{ $complaint->latitude }}/{{ $complaint->longitude }}">Buka navigasi peta ↗</a>@endif
                    </div>
                    @if ($assignment->instruction)<div class="mt-4 rounded-xl border border-blue-100 bg-blue-50 p-4"><p class="text-xs font-bold uppercase tracking-wide text-blue-700">Instruksi Admin</p><p class="mt-1 text-sm leading-6 text-blue-800">{{ $assignment->instruction }}</p></div>@endif
                </section>
                <section class="panel p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-3"><h2 class="font-extrabold text-slate-900">Dokumentasi Pekerjaan</h2><span class="text-xs text-slate-500">{{ $assignment->documents->count() }} foto</span></div>
                    @if ($assignment->documents->isEmpty())
                        <p class="mt-3 text-sm text-slate-500">Belum ada dokumentasi sebelum, selama, atau sesudah pekerjaan.</p>
                    @else
                        <div class="mt-4 grid gap-3 sm:grid-cols-3">
                            @foreach ($assignment->documents as $document)
                                <a href="{{ route('media.work-document', $document) }}" target="_blank" rel="noreferrer" class="overflow-hidden rounded-xl border border-slate-100">
                                    <img class="h-36 w-full object-cover" src="{{ route('media.work-document', $document) }}" alt="{{ $document->description ?: $document->document_type }}">
                                    <span class="block p-3"><strong class="block text-sm capitalize text-slate-800">{{ $document->document_type }}</strong><small class="mt-1 block text-slate-500">{{ $document->description }}</small></span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                    <form class="mt-5 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2" method="POST" action="{{ route('officer.tasks.documents.store', $assignment) }}" enctype="multipart/form-data">
                        @csrf
                        <x-app.dropdown name="document_type" label="Tahap Dokumentasi" :options="['sebelum' => 'Sebelum', 'proses' => 'Proses', 'sesudah' => 'Sesudah']" required />
                        <x-app.form-input name="file" label="Foto Pekerjaan" type="file" accept="image/jpeg,image/png,image/webp" required />
                        <div class="sm:col-span-2"><x-app.form-input name="description" label="Catatan Pekerjaan" placeholder="Catatan singkat tentang foto..." maxlength="1000" /></div>
                        <div class="sm:col-span-2"><button class="btn-secondary">Unggah Dokumentasi</button></div>
                    </form>
                </section>
                <section class="panel p-5 sm:p-6">
                    <h2 class="font-extrabold text-slate-900">Riwayat Pengaduan</h2>
                    <ol class="mt-4 space-y-4">@foreach ($complaint->statusHistories as $history)<li class="flex gap-3"><span class="grid size-7 shrink-0 place-items-center rounded-full bg-green-100 text-xs font-bold text-secondary">✓</span><div><p class="font-semibold text-slate-800">{{ str($history->new_status)->replace('_', ' ')->title() }}</p><p class="mt-1 text-xs text-slate-500">{{ $history->created_at?->format('d M Y, H:i') }}</p>@if($history->note)<p class="mt-1 text-sm text-slate-600">{{ $history->note }}</p>@endif</div></li>@endforeach</ol>
                </section>
            </div>
            <aside class="space-y-5">
                <section class="panel p-5">
                    <h2 class="font-extrabold text-slate-900">Perbarui Progres</h2>
                    <form class="mt-4 space-y-4" method="POST" action="{{ route('officer.tasks.progress', $assignment) }}">
                        @csrf @method('PATCH')
                        <x-app.dropdown name="status" label="Status Tugas" :options="['diterima' => 'Diterima', 'sedang_dikerjakan' => 'Sedang Dikerjakan', 'menunggu_validasi' => 'Kirim untuk Validasi', 'dikembalikan' => 'Kembalikan ke Admin']" :value="$assignment->status" required />
                        <x-app.form-input name="note" label="Catatan" type="textarea" placeholder="Jelaskan progres atau kendala pekerjaan..." maxlength="2000" />
                        <button class="btn-primary w-full">Simpan Progres</button>
                    </form>
                    <p class="mt-3 text-xs leading-5 text-slate-500">Setelah pekerjaan selesai, kirim untuk validasi admin desa.</p>
                </section>
                <section class="panel p-5">
                    <h2 class="font-extrabold text-slate-900">Detail Penugasan</h2>
                    <dl class="mt-4 space-y-3 text-sm"><div><dt class="text-xs text-slate-500">Tenggat waktu</dt><dd class="mt-1 font-semibold text-slate-800">{{ $assignment->due_date?->format('d M Y') ?? 'Belum ditentukan' }}</dd></div><div><dt class="text-xs text-slate-500">Diberikan</dt><dd class="mt-1 font-semibold text-slate-800">{{ $assignment->assigned_at?->format('d M Y, H:i') }}</dd></div></dl>
                </section>
            </aside>
        </div>
    </div>
@endsection
