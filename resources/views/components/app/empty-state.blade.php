@props(['title', 'description', 'actionUrl' => null, 'actionLabel' => null, 'icon' => '▤'])

<div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
    <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-green-50 text-2xl text-secondary" aria-hidden="true">{{ $icon }}</span>
    <h3 class="mt-4 font-bold text-slate-900">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">{{ $description }}</p>
    @if ($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="btn-primary mt-5">{{ $actionLabel }}</a>
    @endif
</div>
