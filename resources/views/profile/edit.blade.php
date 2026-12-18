@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : (auth()->user()->role === 'petugas' ? 'layouts.officer' : 'layouts.resident'))

@section('title', 'Profil Saya')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div><p class="text-sm font-medium text-slate-500">Kelola informasi akun Anda.</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">Profil Saya</h1></div>
        <form class="panel mt-6 space-y-5 p-5 sm:p-8" method="POST" action="{{ route('profile.update') }}">
            @csrf @method('PUT')
            <div class="flex items-center gap-4 rounded-xl bg-green-50 p-4"><span class="grid size-14 place-items-center rounded-full bg-green-200 text-xl font-extrabold text-primary">{{ str($user->name)->substr(0, 1)->upper() }}</span><span><strong class="block text-slate-900">{{ $user->name }}</strong><span class="mt-1 block text-sm capitalize text-slate-600">{{ $user->role === 'admin' ? 'Admin Desa' : $user->role }}</span></span></div>
            <x-app.form-input name="name" label="Nama Lengkap" :value="$user->name" maxlength="150" required />
            <div class="grid gap-5 sm:grid-cols-2"><x-app.form-input name="email" label="Email" type="email" :value="$user->email" maxlength="150" /><x-app.form-input name="phone" label="Nomor HP" type="tel" :value="$user->phone" maxlength="20" /></div>
            <x-app.form-input name="address" label="Alamat" type="textarea" :value="$user->address" maxlength="2000" />
            <div class="flex justify-end border-t border-slate-100 pt-5"><button class="btn-primary">Simpan Perubahan</button></div>
        </form>
    </div>
@endsection
