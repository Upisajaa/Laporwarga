@props(['status'])

@php
    $labels = [
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'bg-amber-50 text-amber-700 ring-amber-200'],
        'diverifikasi' => ['Terverifikasi', 'bg-blue-50 text-blue-700 ring-blue-200'],
        'ditugaskan' => ['Ditugaskan', 'bg-indigo-50 text-indigo-700 ring-indigo-200'],
        'sedang_diproses' => ['Sedang Diproses', 'bg-blue-50 text-blue-700 ring-blue-200'],
        'menunggu_validasi' => ['Menunggu Validasi', 'bg-orange-50 text-orange-700 ring-orange-200'],
        'perlu_revisi' => ['Perlu Revisi', 'bg-rose-50 text-rose-700 ring-rose-200'],
        'selesai' => ['Selesai', 'bg-green-50 text-green-700 ring-green-200'],
        'ditolak' => ['Ditolak', 'bg-red-50 text-red-700 ring-red-200'],
        'dibatalkan' => ['Dibatalkan', 'bg-slate-100 text-slate-600 ring-slate-200'],
        'draft' => ['Draf', 'bg-slate-100 text-slate-600 ring-slate-200'],
        'published' => ['Terbit', 'bg-green-50 text-green-700 ring-green-200'],
        'archived' => ['Arsip', 'bg-slate-100 text-slate-600 ring-slate-200'],
        'diterima' => ['Diterima', 'bg-blue-50 text-blue-700 ring-blue-200'],
        'sedang_dikerjakan' => ['Dikerjakan', 'bg-blue-50 text-blue-700 ring-blue-200'],
        'dikembalikan' => ['Dikembalikan', 'bg-rose-50 text-rose-700 ring-rose-200'],
    ];
    [$label, $classes] = $labels[$status] ?? [str($status)->replace('_', ' ')->title(), 'bg-slate-100 text-slate-600 ring-slate-200'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset '.$classes]) }}>
    {{ $label }}
</span>
