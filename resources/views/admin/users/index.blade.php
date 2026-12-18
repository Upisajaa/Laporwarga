@extends('layouts.admin')

@section('title', 'Masyarakat & Petugas')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-medium text-slate-500">Kelola akun masyarakat dan petugas.</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">Manajemen Pengguna</h1></div><a class="btn-primary" href="{{ route('admin.users.create') }}">＋ Tambah Akun</a></div>
    <form class="panel mt-6 grid gap-3 p-4 sm:grid-cols-[1fr_200px_auto]" method="GET"><input class="field" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau nomor HP"><select class="field" name="role"><option value="">Semua peran</option><option value="masyarakat" @selected(request('role') === 'masyarakat')>Masyarakat</option><option value="petugas" @selected(request('role') === 'petugas')>Petugas</option></select><button class="btn-primary">Filter</button></form>
    <div class="mt-5">
        @if ($users->isEmpty())
            <x-app.empty-state title="Belum ada akun masyarakat atau petugas" description="Buat akun petugas atau tunggu warga mendaftar." action-url="{{ route('admin.users.create') }}" action-label="Tambah Akun" />
        @else
            <x-app.data-table>
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Kontak</th><th class="px-5 py-4">Peran</th><th class="px-5 py-4">Status</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">@foreach ($users as $user)
                    <tr><td class="px-5 py-4 font-bold text-slate-800">{{ $user->name }}</td><td class="px-5 py-4 text-slate-600">{{ $user->email ?: $user->phone }}<span class="mt-1 block text-xs text-slate-400">{{ $user->email && $user->phone ? $user->phone : '' }}</span></td><td class="px-5 py-4"><span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold capitalize text-green-700">{{ $user->role }}</span></td><td class="px-5 py-4"><span class="text-xs font-semibold {{ $user->is_active ? 'text-green-700' : 'text-red-600' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="px-5 py-4 text-right"><a class="font-semibold text-secondary hover:underline" href="{{ route('admin.users.edit', $user) }}">Ubah</a>@if($user->is_active)<form class="ml-3 inline" method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Nonaktifkan akun ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600 hover:underline">Nonaktifkan</button></form>@endif</td></tr>
                @endforeach</tbody>
            </x-app.data-table>
            <x-app.pagination :paginator="$users" />
        @endif
    </div>
@endsection
