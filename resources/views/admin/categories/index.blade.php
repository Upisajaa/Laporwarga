@extends('layouts.admin')

@section('title', 'Kategori Pengaduan')

@section('content')
    <div><p class="text-sm font-medium text-slate-500">Atur jenis pengaduan yang dapat dipilih masyarakat.</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">Manajemen Kategori</h1></div>
    <div class="mt-6 grid gap-6 xl:grid-cols-[340px_1fr]">
        <section class="panel h-fit p-5">
            <h2 class="font-extrabold text-slate-900">Tambah Kategori</h2>
            <form class="mt-4 space-y-4" method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <x-app.form-input name="name" label="Nama Kategori" maxlength="100" required />
                <x-app.form-input name="description" label="Deskripsi" type="textarea" maxlength="2000" />
                <x-app.form-input name="icon" label="Ikon (opsional)" placeholder="Contoh: road, lightbulb" maxlength="100" />
                <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-secondary"> Aktif</label>
                <button class="btn-primary w-full">Simpan Kategori</button>
            </form>
        </section>
        <section>
            @if ($categories->isEmpty())
                <x-app.empty-state title="Belum ada kategori" description="Tambahkan kategori agar warga dapat mengelompokkan pengaduan." />
            @else
                <x-app.data-table>
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Deskripsi</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Laporan</th><th class="px-5 py-4"></th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($categories as $category)
                            <tr>
                                <td class="px-5 py-4 font-bold text-slate-800">{{ $category->name }}</td>
                                <td class="max-w-48 truncate px-5 py-4 text-slate-600">{{ $category->description ?: '—' }}</td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $category->is_active ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-500' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="px-5 py-4 text-slate-600">{{ $category->complaints_count }}</td>
                                <td class="px-5 py-4 text-right">
                                    <x-app.modal title="Ubah {{ $category->name }}">
                                        <x-slot:trigger><button type="button" class="font-semibold text-secondary hover:underline">Ubah</button></x-slot:trigger>
                                        <form class="space-y-4" method="POST" action="{{ route('admin.categories.update', $category) }}">
                                            @csrf @method('PUT')
                                            <x-app.form-input name="name" label="Nama Kategori" :value="$category->name" maxlength="100" required />
                                            <x-app.form-input name="description" label="Deskripsi" type="textarea" :value="$category->description" maxlength="2000" />
                                            <x-app.form-input name="icon" label="Ikon" :value="$category->icon" maxlength="100" />
                                            <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="is_active" value="1" @checked($category->is_active) class="rounded border-slate-300 text-secondary"> Aktif</label>
                                            <button class="btn-primary w-full">Simpan Perubahan</button>
                                        </form>
                                    </x-app.modal>
                                    <form class="ml-3 inline" method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600 hover:underline">Hapus</button></form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-app.data-table>
                <x-app.pagination :paginator="$categories" />
            @endif
        </section>
    </div>
@endsection
