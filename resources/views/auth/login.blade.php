@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="text-center">
        <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-green-100 text-2xl text-primary">⌁</span>
        <h1 class="mt-5 text-2xl font-extrabold text-slate-900">Masuk ke Akun Anda</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Silakan masuk untuk mengakses layanan LaporWarga.</p>
    </div>
    <div class="mt-6"><x-app.notification /></div>
    <form class="mt-6 space-y-5" method="POST" action="{{ route('login.store') }}">
        @csrf
        <x-app.form-input name="identity" label="Email atau Nomor HP" placeholder="Masukkan email atau nomor HP" :value="old('identity')" required autocomplete="username" />
        <div x-data="{ visible: false }" class="space-y-1.5">
            <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi <span class="text-red-600">*</span></label>
            <div class="relative">
                <input id="password" name="password" :type="visible ? 'text' : 'password'" class="field pr-16" placeholder="Masukkan kata sandi" required autocomplete="current-password">
                <button type="button" class="absolute inset-y-0 right-3 text-xs font-semibold text-slate-500" @click="visible = !visible" x-text="visible ? 'Sembunyikan' : 'Lihat'"></button>
            </div>
            @error('password')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center justify-between gap-3 text-sm">
            <label class="inline-flex items-center gap-2 text-slate-600"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-secondary"> Ingat saya</label>
            <a href="{{ route('password.request') }}" class="font-semibold text-secondary hover:underline">Lupa kata sandi?</a>
        </div>
        <button class="btn-primary w-full">Masuk <span aria-hidden="true">→</span></button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-secondary hover:underline">Daftar sekarang</a></p>
    <a class="mt-5 block text-center text-sm font-semibold text-slate-500 hover:text-primary" href="{{ route('home') }}">← Kembali ke beranda</a>
@endsection
