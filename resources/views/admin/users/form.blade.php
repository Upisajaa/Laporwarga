@extends('layouts.admin')

@section('title', $managedUser->exists ? 'Ubah Akun' : 'Tambah Akun')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-secondary hover:underline">← Manajemen Pengguna</a>
        <h1 class="mt-4 text-2xl font-extrabold text-slate-900">{{ $managedUser->exists ? 'Ubah Akun' : 'Tambah Akun' }}</h1>
        <form class="panel mt-6 space-y-5 p-5 sm:p-8" method="POST" action="{{ $managedUser->exists ? route('admin.users.update', $managedUser) : route('admin.users.store') }}">
            @csrf
            @if ($managedUser->exists) @method('PUT') @endif
            <div class="grid gap-5 md:grid-cols-2"><x-app.form-input name="name" label="Nama Lengkap" :value="$managedUser->name" maxlength="150" required /><x-app.form-input name="phone" label="Nomor HP" type="tel" :value="$managedUser->phone" maxlength="20" /></div>
            <x-app.form-input name="email" label="Email (Opsional)" type="email" :value="$managedUser->email" maxlength="150" />
            <x-app.dropdown name="role" label="Peran" :options="['masyarakat' => 'Masyarakat', 'petugas' => 'Petugas']" :value="$managedUser->role ?: 'masyarakat'" required />
            <x-app.form-input name="address" label="Alamat" type="textarea" :value="$managedUser->address" maxlength="2000" />
            <x-app.form-input name="password" label="{{ $managedUser->exists ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi' }}" type="password" :required="! $managedUser->exists" autocomplete="new-password" />
            <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $managedUser->exists ? $managedUser->is_active : true)) class="rounded border-slate-300 text-secondary"> Akun aktif</label>
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5"><a class="btn-secondary" href="{{ route('admin.users.index') }}">Batal</a><button class="btn-primary">Simpan Akun</button></div>
        </form>
    </div>
@endsection
