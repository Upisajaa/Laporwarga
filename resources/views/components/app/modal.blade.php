@props(['title'])

<div x-data="{ open: false }" @keydown.escape.window="open = false">
    <span @click="open = true">{{ $trigger }}</span>
    <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-slate-950/50 p-4" @click.self="open = false">
        <section class="panel w-full max-w-xl p-6" role="dialog" aria-modal="true" aria-label="{{ $title }}">
            <div class="mb-5 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-slate-900">{{ $title }}</h2>
                <button type="button" class="rounded-lg px-3 py-1 text-slate-500 hover:bg-slate-100" @click="open = false" aria-label="Tutup">×</button>
            </div>
            {{ $slot }}
        </section>
    </div>
</div>
