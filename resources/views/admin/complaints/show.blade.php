@extends('layouts.admin')

@section('title', 'Detail & Verifikasi')

@section('content')
    <div class="mx-auto max-w-6xl">
        <a href="{{ route('admin.complaints.index') }}" class="text-sm font-semibold text-secondary hover:underline">← Manajemen Pengaduan</a>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
            <div><p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $complaint->ticket_number }}</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">{{ $complaint->title }}</h1><p class="mt-2 text-sm text-slate-500">{{ $complaint->created_at?->format('d M Y, H:i') }} · {{ $complaint->category?->name }}</p></div>
            <x-app.status-badge :status="$complaint->status" />
        </div>
        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_360px]">
            <div class="space-y-5">
                <section class="panel p-5 sm:p-6">
                    <div class="flex flex-wrap justify-between gap-3"><h2 class="font-extrabold text-slate-900">Informasi Laporan</h2><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold capitalize text-amber-700">Prioritas {{ $complaint->priority }}</span></div>
                    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div><dt class="text-xs font-semibold uppercase text-slate-400">Pelapor</dt><dd class="mt-1 font-semibold text-slate-800">{{ $complaint->is_anonymous ? 'Anonim' : $complaint->user?->name }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase text-slate-400">Kategori</dt><dd class="mt-1 font-semibold text-slate-800">{{ $complaint->category?->name }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase text-slate-400">Deskripsi</dt><dd class="mt-1 whitespace-pre-line leading-7 text-slate-700">{{ $complaint->description }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase text-slate-400">Alamat</dt><dd class="mt-1 text-slate-700">{{ $complaint->address }}</dd>
                            @if ($complaint->latitude && $complaint->longitude)<a class="mt-1 inline-block text-sm font-semibold text-secondary hover:underline" target="_blank" rel="noreferrer" href="https://www.openstreetmap.org/?mlat={{ $complaint->latitude }}&mlon={{ $complaint->longitude }}#map=17/{{ $complaint->latitude }}/{{ $complaint->longitude }}">Buka peta ↗</a>@endif
                        </div>
                    </dl>
                    @if ($complaint->images->isNotEmpty())
                        <div class="mt-5 flex flex-wrap gap-3">@foreach ($complaint->images as $image)<a href="{{ route('media.complaint-image', $image) }}" target="_blank" rel="noreferrer"><img class="size-24 rounded-xl object-cover" src="{{ route('media.complaint-image', $image) }}" alt="Bukti pengaduan"></a>@endforeach</div>
                    @endif
                    @if ($complaint->rejection_reason)<div class="mt-5 rounded-xl bg-red-50 p-4 text-sm text-red-700"><strong>Alasan penolakan:</strong> {{ $complaint->rejection_reason }}</div>@endif
                </section>
                <section class="panel p-5 sm:p-6">
                    <h2 class="font-extrabold text-slate-900">Riwayat Status</h2>
                    <ol class="mt-4 space-y-4">
                        @foreach ($complaint->statusHistories as $history)
                            <li class="flex gap-3"><span class="grid size-7 shrink-0 place-items-center rounded-full bg-green-100 text-xs font-bold text-secondary">✓</span><div><p class="font-semibold text-slate-800">{{ str($history->new_status)->replace('_', ' ')->title() }}</p><p class="mt-1 text-xs text-slate-500">{{ $history->created_at?->format('d M Y, H:i') }} · {{ $history->user?->name ?? 'Sistem' }}</p>@if($history->note)<p class="mt-1 text-sm text-slate-600">{{ $history->note }}</p>@endif</div></li>
                        @endforeach
                    </ol>
                </section>
                <section class="panel p-5 sm:p-6">
                    <h2 class="font-extrabold text-slate-900">Penugasan Petugas</h2>
                    <div class="mt-4 space-y-3">
                        @forelse ($complaint->assignments as $assignment)
                            <div class="rounded-xl bg-slate-50 p-4"><div class="flex flex-wrap justify-between gap-2"><strong class="text-sm text-slate-800">{{ $assignment->officer?->name }}</strong><x-app.status-badge :status="$assignment->status" /></div><p class="mt-2 text-sm text-slate-600">{{ $assignment->instruction ?: 'Tidak ada catatan instruksi.' }}</p><p class="mt-1 text-xs text-slate-500">Tenggat: {{ $assignment->due_date?->format('d M Y') ?? '—' }}</p>
                                @if ($assignment->documents->isNotEmpty())<div class="mt-3 flex flex-wrap gap-2">@foreach ($assignment->documents as $document)<a href="{{ route('media.work-document', $document) }}" target="_blank" rel="noreferrer"><img class="size-16 rounded-lg object-cover" src="{{ route('media.work-document', $document) }}" alt="{{ $document->description ?: $document->document_type }}"></a>@endforeach</div>@endif
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada petugas yang ditugaskan.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <aside class="space-y-5">
                <section class="panel p-5">
                    <h2 class="font-extrabold text-slate-900">Tindakan Admin</h2>
                    @if ($complaint->status === 'menunggu_verifikasi')
                        <form class="mt-4" method="POST" action="{{ route('admin.complaints.verify', $complaint) }}">@csrf @method('PATCH')<button class="btn-primary w-full">✓ Verifikasi Pengaduan</button></form>
                    @endif
                    @if (in_array($complaint->status, ['menunggu_verifikasi', 'diverifikasi'], true))
                        <form class="mt-4 space-y-3 border-t border-slate-100 pt-4" method="POST" action="{{ route('admin.complaints.reject', $complaint) }}">
                            @csrf @method('PATCH')
                            <x-app.form-input name="rejection_reason" label="Alasan Penolakan" type="textarea" placeholder="Jelaskan alasan penolakan..." required maxlength="2000" />
                            <button class="btn-secondary w-full border-red-200 text-red-700 hover:bg-red-50">Tolak Pengaduan</button>
                        </form>
                    @endif
                    <form class="mt-4 space-y-3 border-t border-slate-100 pt-4" method="POST" action="{{ route('admin.complaints.priority', $complaint) }}">
                        @csrf @method('PATCH')
                        <x-app.dropdown name="priority" label="Atur Prioritas" :options="['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'darurat' => 'Darurat']" :value="$complaint->priority" required />
                        <button class="btn-secondary w-full">Simpan Prioritas</button>
                    </form>
                </section>
                @if (in_array($complaint->status, ['diverifikasi', 'ditugaskan'], true))
                    <section class="panel p-5">
                        <h2 class="font-extrabold text-slate-900">Tugaskan Petugas</h2>
                        @if ($officers->isEmpty())
                            <p class="mt-3 text-sm text-slate-500">Belum ada petugas aktif. Tambahkan petugas terlebih dahulu.</p>
                        @else
                            <form class="mt-4 space-y-4" method="POST" action="{{ route('admin.complaints.assign', $complaint) }}">
                                @csrf
                                <x-app.dropdown name="officer_id" label="Petugas" :options="$officers->pluck('name', 'id')->all()" required />
                                <x-app.form-input name="instruction" label="Instruksi Pekerjaan" type="textarea" maxlength="2000" />
                                <x-app.form-input name="due_date" label="Batas Waktu" type="date" />
                                <button class="btn-primary w-full">Tugaskan</button>
                            </form>
                        @endif
                    </section>
                @endif
                @if ($complaint->status === 'menunggu_validasi')
                    <section class="panel p-5">
                        <h2 class="font-extrabold text-slate-900">Validasi Hasil</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Pastikan dokumentasi dan hasil pekerjaan sesuai sebelum menutup laporan.</p>
                        <form class="mt-4" method="POST" action="{{ route('admin.complaints.validate-completion', $complaint) }}" onsubmit="return confirm('Validasi penyelesaian pengaduan ini?')">@csrf @method('PATCH')<button class="btn-primary w-full">✓ Validasi Selesai</button></form>
                    </section>
                @endif
                @if ($complaint->rating)
                    <section class="panel p-5"><h2 class="font-extrabold text-slate-900">Penilaian Warga</h2><p class="mt-3 text-amber-500">{{ str_repeat('★', $complaint->rating->rating) }}<span class="text-slate-300">{{ str_repeat('★', 5 - $complaint->rating->rating) }}</span></p><p class="mt-2 text-sm text-slate-600">{{ $complaint->rating->review ?: 'Tidak ada ulasan.' }}</p></section>
                @endif
            </aside>
        </div>
    </div>
@endsection
