@props(['label', 'value', 'icon', 'tone' => 'green', 'href' => null])

@php
    $tones = [
        'green' => 'bg-green-50 text-green-700 ring-green-100',
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-100',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-100',
        'red' => 'bg-red-50 text-red-700 ring-red-100',
    ];
@endphp

<div class="panel flex items-center justify-between gap-4 p-5">
    <div>
        <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
        <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $value }}</p>
        @if ($href)
            <a href="{{ $href }}" class="mt-2 inline-flex text-xs font-semibold text-secondary hover:underline">Lihat detail →</a>
        @endif
    </div>
    <span @class(['grid size-12 shrink-0 place-items-center rounded-2xl text-xl ring-1', $tones[$tone] ?? $tones['green']]) aria-hidden="true">{{ $icon }}</span>
</div>
