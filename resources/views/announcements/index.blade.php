@extends('layouts.landing')

@section('title', 'Pengumuman Desa')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-secondary hover:underline">← Beranda</a>
        <h1 class="mt-4 text-3xl font-extrabold text-slate-900">Pengumuman Desa</h1>
        <p class="mt-2 text-slate-600">Informasi terbaru yang diterbitkan oleh pemerintah desa.</p>
        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($announcements as $announcement)
                <a href="{{ route('announcements.show', $announcement) }}" class="panel overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">
                    @if ($announcement->image)
                        <img class="h-44 w-full object-cover" src="{{ route('media.announcement-image', $announcement) }}" alt="">
                    @else
                        <div class="grid h-44 place-items-center bg-green-50 text-4xl text-secondary" aria-hidden="true">▣</div>
                    @endif
                    <div class="p-5">
                        <p class="text-xs font-semibold text-secondary">{{ $announcement->published_at?->format('d M Y') }}</p>
                        <h2 class="mt-2 font-bold text-slate-900">{{ $announcement->title }}</h2>
                        <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $announcement->content }}</p>
                    </div>
                </a>
            @empty
                <div class="md:col-span-2 lg:col-span-3"><x-app.empty-state title="Belum ada pengumuman" description="Pengumuman yang diterbitkan akan tampil di halaman ini." icon="▣" /></div>
            @endforelse
        </div>
        <x-app.pagination :paginator="$announcements" />
    </section>
@endsection
