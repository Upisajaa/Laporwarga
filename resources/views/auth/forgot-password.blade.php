@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')

@section('content')
    <a href="{{ route('login') }}" class="text-sm font-semibold text-secondary hover:underline">← Kembali ke masuk</a>
    <h1 class="mt-5 text-2xl font-extrabold text-slate-900">Lupa kata sandi?</h1>
    <p class="mt-2 text-sm leading-6 text-slate-500">Masukkan email akun Anda. Jika terdaftar, kami akan mengirim tautan untuk mengatur ulang kata sandi.</p>
    <div class="mt-5"><x-app.notification /></div>
    <form class="mt-5 space-y-5" method="POST" action="{{ route('password.email') }}">
        @csrf
        <x-app.form-input name="email" label="Email" type="email" placeholder="nama@email.com" :value="old('email')" required autocomplete="email" />
        <button class="btn-primary w-full">Kirim Tautan Reset</button>
    </form>
@endsection
