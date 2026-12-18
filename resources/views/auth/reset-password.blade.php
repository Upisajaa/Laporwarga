@extends('layouts.auth')

@section('title', 'Atur Ulang Kata Sandi')

@section('content')
    <h1 class="text-2xl font-extrabold text-slate-900">Atur ulang kata sandi</h1>
    <p class="mt-2 text-sm leading-6 text-slate-500">Buat kata sandi baru untuk akun Anda.</p>
    <div class="mt-5"><x-app.notification /></div>
    <form class="mt-5 space-y-5" method="POST" action="{{ route('password.update', ['user' => $user->id, 'token' => $token] + $signedQuery) }}">
        @csrf
        <x-app.form-input name="password" label="Kata Sandi Baru" type="password" placeholder="Minimal 8 karakter" required autocomplete="new-password" />
        <x-app.form-input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" placeholder="Ulangi kata sandi baru" required autocomplete="new-password" />
        <button class="btn-primary w-full">Simpan Kata Sandi</button>
    </form>
@endsection
