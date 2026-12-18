@extends('layouts.resident')

@section('title', 'Detail Pengaduan')

@section('content')
    <div class="mx-auto max-w-6xl">
        <a href="{{ route('resident.complaints.index') }}" class="text-sm font-semibold text-secondary hover:underline">← Riwayat Pengaduan</a>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
            <div><p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $complaint->ticket_number }}</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">{{ $complaint->title }}</h1><p class="mt-2 text-sm text-slate-500">{{ $complaint->created_at?->format('d M Y, H:i') }} · {{ $complaint->category?->name }}</p></div>
            <x-app.status-badge :status="$complaint->status" class="text-sm" />
        </div>
        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_320px]">
            <div class="space-y-6">
                <section class="panel p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div><h2 class="font-extrabold text-slate-900">Deskripsi</h2><p class="mt-3 whitespace-pre-line leading-7 text-slate-600">{{ $complaint->description }}</p></div>
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold capitalize text-amber-700">Prioritas {{ $complaint->priority }}</span>
                    </div>
                    <div class="mt-5 rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Lokasi kejadian</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $complaint->address }}</p>
                        @if ($complaint->latitude && $complaint->longitude)
                            <a class="mt-2 inline-flex text-xs font-semibold text-secondary hover:underline" href="https://www.openstreetmap.org/?mlat={{ $complaint->latitude }}&mlon={{ $complaint->longitude }}#map=17/{{ $complaint->latitude }}/{{ $complaint->longitude }}" target="_blank" rel="noreferrer">Lihat di peta ↗</a>
                        @endif
                    </div>
                    @if ($complaint->images->isNotEmpty())
                        <div class="mt-5 flex flex-wrap gap-3">
                            @foreach ($complaint->images as $image)
                                <a href="{{ route('media.complaint-image', $image) }}" target="_blank" rel="noreferrer"><img class="size-24 rounded-xl object-cover" src="{{ route('media.complaint-image', $image) }}" alt="Bukti pengaduan"></a>
                            @endforeach
                        </div>
                    @endif
                    @if ($complaint->assignments->flatMap->documents->isNotEmpty())
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <h3 class="text-sm font-bold text-slate-800">Dokumentasi Penanganan</h3>
                            <div class="mt-3 flex flex-wrap gap-3">
                                @foreach ($complaint->assignments->flatMap->documents as $document)
                                    <a href="{{ route('media.work-document', $document) }}" target="_blank" rel="noreferrer" class="overflow-hidden rounded-xl border border-slate-100">
                                        <img class="size-24 object-cover" src="{{ route('media.work-document', $document) }}" alt="{{ $document->description ?: $document->document_type }}">
                                        <span class="block px-2 py-1 text-xs font-semibold capitalize text-slate-600">{{ $document->document_type }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if ($complaint->rejection_reason)
                        <div class="mt-5 rounded-xl border border-red-100 bg-red-50 p-4"><p class="text-sm font-bold text-red-800">Alasan penolakan</p><p class="mt-1 text-sm text-red-700">{{ $complaint->rejection_reason }}</p></div>
                    @endif
                    @if ($complaint->status === 'menunggu_verifikasi')
                        <form class="mt-5 border-t border-slate-100 pt-4" method="POST" action="{{ route('resident.complaints.cancel', $complaint) }}" onsubmit="return confirm('Batalkan pengaduan ini?')">
                            @csrf @method('PATCH')
                            <button class="text-sm font-semibold text-red-600 hover:underline">Batalkan Pengaduan</button>
                        </form>
                    @endif
                </section>

                <section class="panel p-5 sm:p-6">
                    <h2 class="font-extrabold text-slate-900">Komentar</h2>
                    <div class="mt-4 space-y-4">
                        @forelse ($complaint->comments as $comment)
                            <div class="flex gap-3">
                                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-green-100 text-sm font-bold text-primary">{{ str($comment->user?->name ?? 'W')->substr(0, 1)->upper() }}</span>
                                <div class="min-w-0 flex-1 rounded-xl bg-slate-50 p-3"><div class="flex flex-wrap justify-between gap-2"><strong class="text-sm text-slate-800">{{ $comment->user?->name ?? 'Pengguna' }}</strong><time class="text-xs text-slate-400">{{ $comment->created_at?->format('d M Y, H:i') }}</time></div><p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $comment->comment }}</p></div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada komentar pada pengaduan ini.</p>
                        @endforelse
                    </div>
                    <form class="mt-5 flex gap-2" method="POST" action="{{ route('resident.complaints.comment', $complaint) }}">
                        @csrf
                        <input class="field" name="comment" placeholder="Tulis komentar..." maxlength="2000" required>
                        <button class="btn-primary shrink-0 px-4" aria-label="Kirim komentar">→</button>
                    </form>
                    @error('comment')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </section>
            </div>

            <aside class="space-y-6">
                <section class="panel p-5">
                    <h2 class="font-extrabold text-slate-900">Riwayat Status</h2>
                    <ol class="mt-5 space-y-0">
                        @foreach ($complaint->statusHistories as $history)
                            <li class="relative flex gap-3 pb-5 last:pb-0">
                                @if (! $loop->last)<span class="absolute left-[9px] top-5 h-full w-px bg-green-200"></span>@endif
                                <span class="relative mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-green-100 text-[10px] font-bold text-secondary">✓</span>
                                <span class="min-w-0"><strong class="block text-sm text-slate-800">{{ str($history->new_status)->replace('_', ' ')->title() }}</strong><time class="mt-1 block text-xs text-slate-500">{{ $history->created_at?->format('d M Y, H:i') }}</time>@if($history->note)<span class="mt-1 block text-xs leading-5 text-slate-500">{{ $history->note }}</span>@endif</span>
                            </li>
                        @endforeach
                    </ol>
                </section>
                @if ($complaint->status === 'selesai')
                    <section class="panel p-5">
                        <h2 class="font-extrabold text-slate-900">Penilaian Anda</h2>
                        @if ($complaint->rating)
                            <p class="mt-3 text-amber-500">{{ str_repeat('★', $complaint->rating->rating) }}<span class="text-slate-300">{{ str_repeat('★', 5 - $complaint->rating->rating) }}</span></p>
                            <p class="mt-2 text-sm text-slate-600">{{ $complaint->rating->review ?: 'Terima kasih atas penilaian Anda.' }}</p>
                        @else
                            <form class="mt-4 space-y-4" method="POST" action="{{ route('resident.complaints.rate', $complaint) }}">
                                @csrf @method('PUT')
                                <x-app.dropdown name="rating" label="Beri nilai" :options="[5 => '5 — Sangat baik', 4 => '4 — Baik', 3 => '3 — Cukup', 2 => '2 — Kurang', 1 => '1 — Buruk']" required />
                                <x-app.form-input name="review" label="Ulasan (Opsional)" type="textarea" maxlength="2000" />
                                <button class="btn-primary w-full">Kirim Penilaian</button>
                            </form>
                        @endif
                    </section>
                @endif
            </aside>
        </div>
    </div>
@endsection
