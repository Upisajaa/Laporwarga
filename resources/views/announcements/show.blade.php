@extends('layouts.landing')

@section('title', $announcement->title)

@section('content')
    <article class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-secondary hover:underline">← Semua pengumuman</a>
        <p class="mt-6 text-sm font-semibold text-secondary">{{ $announcement->published_at?->format('d F Y') }}</p>
        <h1 class="mt-2 text-3xl font-extrabold leading-tight text-slate-900 sm:text-4xl">{{ $announcement->title }}</h1>
        @if ($announcement->image)
            <img class="mt-7 max-h-[28rem] w-full rounded-2xl object-cover" src="{{ route('media.announcement-image', $announcement) }}" alt="">
        @endif
        <div class="mt-7 whitespace-pre-line text-base leading-8 text-slate-700">{{ $announcement->content }}</div>
    </article>
@endsection
