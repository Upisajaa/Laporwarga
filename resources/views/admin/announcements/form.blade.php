@extends('layouts.admin')

@section('title', $announcement->exists ? 'Ubah Pengumuman' : 'Buat Pengumuman')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.announcements.index') }}" class="text-sm font-semibold text-secondary hover:underline">← Pengumuman</a>
        <h1 class="mt-4 text-2xl font-extrabold text-slate-900">{{ $announcement->exists ? 'Ubah Pengumuman' : 'Buat Pengumuman' }}</h1>
        <form class="panel mt-6 space-y-5 p-5 sm:p-8" method="POST" action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($announcement->exists) @method('PUT') @endif
            <x-app.form-input name="title" label="Judul" :value="$announcement->title" maxlength="200" required />
            <x-app.form-input name="content" label="Isi Pengumuman" type="textarea" :value="$announcement->content" maxlength="20000" required />
            <x-app.dropdown name="status" label="Status" :options="['draft' => 'Draf', 'published' => 'Terbitkan', 'archived' => 'Arsipkan']" :value="old('status', $announcement->status ?: 'draft')" required />
            <div class="space-y-2"><label for="image" class="block text-sm font-semibold text-slate-700">Gambar (opsional)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="field file:mr-3 file:rounded-lg file:border-0 file:bg-green-50 file:px-3 file:py-2 file:font-semibold file:text-primary">@error('image')<p class="text-sm text-red-600">{{ $message }}</p>@enderror</div>
            @if ($announcement->image)<p class="text-sm text-slate-500">Gambar saat ini tersimpan. Unggah file baru jika ingin menggantinya.</p>@endif
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5"><a class="btn-secondary" href="{{ route('admin.announcements.index') }}">Batal</a><button class="btn-primary">Simpan Pengumuman</button></div>
        </form>
    </div>
@endsection
