@extends('layouts.admin')

@section('title', 'Pengaturan Desa')

@section('content')
    <div class="mx-auto max-w-3xl"><div><p class="text-sm font-medium text-slate-500">Informasi resmi yang digunakan pada layanan.</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">Pengaturan Desa</h1></div>
        @if (! $settings)<div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">Belum ada pengaturan desa di database. Data akan dibuat ketika formulir disimpan.</div>@endif
        <form class="panel mt-6 space-y-5 p-5 sm:p-8" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <x-app.form-input name="village_name" label="Nama Desa" :value="$settings?->village_name" maxlength="150" required />
            <div class="grid gap-5 sm:grid-cols-2"><x-app.form-input name="village_code" label="Kode Desa" :value="$settings?->village_code" maxlength="50" /><x-app.form-input name="district" label="Kecamatan" :value="$settings?->district" maxlength="150" /><x-app.form-input name="regency" label="Kabupaten" :value="$settings?->regency" maxlength="150" /><x-app.form-input name="province" label="Provinsi" :value="$settings?->province" maxlength="150" /></div>
            <x-app.form-input name="office_address" label="Alamat Kantor Desa" type="textarea" :value="$settings?->office_address" maxlength="2000" />
            <div class="grid gap-5 sm:grid-cols-2"><x-app.form-input name="phone" label="Nomor Telepon" type="tel" :value="$settings?->phone" maxlength="20" /><x-app.form-input name="email" label="Email Desa" type="email" :value="$settings?->email" maxlength="150" /></div>
            <div class="space-y-2"><label for="logo" class="block text-sm font-semibold text-slate-700">Logo Desa</label><input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" class="field file:mr-3 file:rounded-lg file:border-0 file:bg-green-50 file:px-3 file:py-2 file:font-semibold file:text-primary">@error('logo')<p class="text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div class="flex justify-end border-t border-slate-100 pt-5"><button class="btn-primary">Simpan Pengaturan</button></div>
        </form>
    </div>
@endsection
