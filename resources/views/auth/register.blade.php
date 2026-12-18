@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <div class="text-center">
        <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-green-100 text-2xl text-primary">⌁</span>
        <h1 class="mt-5 text-2xl font-extrabold text-slate-900">Buat Akun Baru</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Daftar sebagai masyarakat untuk mulai melapor.</p>
    </div>
    <div class="mt-6"><x-app.notification /></div>
    <form class="mt-5 space-y-4" method="POST" action="{{ route('register.store') }}">
        @csrf
        <x-app.form-input name="name" label="Nama Lengkap" placeholder="Masukkan nama lengkap" :value="old('name')" required autocomplete="name" />
        <x-app.form-input name="phone" label="Nomor HP" type="tel" placeholder="08xxxxxxxxxx" :value="old('phone')" required autocomplete="tel" />
        <x-app.form-input name="email" label="Email (Opsional)" type="email" placeholder="contoh@email.com" :value="old('email')" autocomplete="email" />
        <x-app.form-input name="password" label="Kata Sandi" type="password" placeholder="Minimal 8 karakter" required autocomplete="new-password" />
        <x-app.form-input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" placeholder="Ulangi kata sandi" required autocomplete="new-password" />
        <button class="btn-primary w-full">Daftar</button>
    </form>
    <p class="mt-5 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-secondary hover:underline">Masuk</a></p>
@endsection
