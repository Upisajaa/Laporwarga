@extends('layouts.landing')

@section('title', 'Satu Laporan, Perubahan Nyata')

@section('content')
    <section class="relative isolate overflow-hidden bg-gradient-to-br from-green-50 via-white to-emerald-100">
        <div class="absolute -right-20 top-0 -z-10 size-96 rounded-full bg-green-200/50 blur-3xl"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-[1fr_1.05fr] lg:px-8 lg:py-24">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-green-200 bg-white/80 px-4 py-2 text-sm font-semibold text-primary">
                    <span class="size-2 rounded-full bg-secondary"></span> Layanan aspirasi masyarakat desa
                </span>
                <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight text-primary sm:text-5xl lg:text-6xl">
                    Satu Laporan,<br><span class="text-secondary">Perubahan Nyata.</span>
                </h1>
                <p class="mt-5 max-w-xl text-base leading-7 text-slate-600 sm:text-lg">
                    Sampaikan permasalahan lingkungan di sekitar Anda. Pantau setiap prosesnya dengan mudah, transparan, dan bersama-sama.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        @if (auth()->user()->role === 'masyarakat')
                            <a class="btn-primary" href="{{ route('resident.complaints.create') }}">＋ Buat Pengaduan</a>
                        @else
                            <a class="btn-primary" href="{{ route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'officer.dashboard') }}">Buka Beranda</a>
                        @endif
                    @else
                        <a class="btn-primary" href="{{ route('register') }}">＋ Buat Pengaduan</a>
                    @endauth
                    <a class="btn-secondary" href="#cara-kerja">Pelajari Lebih Lanjut <span aria-hidden="true">→</span></a>
                </div>
                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-slate-500">
                    <span class="inline-flex items-center gap-2"><span class="text-secondary">✓</span> Mudah digunakan</span>
                    <span class="inline-flex items-center gap-2"><span class="text-secondary">✓</span> Status transparan</span>
                    <span class="inline-flex items-center gap-2"><span class="text-secondary">✓</span> Ditangani petugas</span>
                </div>
            </div>
            <div class="relative mx-auto w-full max-w-xl">
                <div class="absolute -inset-4 rounded-[2rem] bg-green-200/40 blur-xl"></div>
                <div class="relative overflow-hidden rounded-[2rem] border border-green-100 bg-white p-3 shadow-2xl shadow-green-900/10">
                    <svg viewBox="0 0 760 490" class="h-auto w-full rounded-[1.4rem]" role="img" aria-label="Ilustrasi lingkungan desa hijau">
                        <defs>
                            <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#DDF8F1"/><stop offset="1" stop-color="#F0FDF4"/></linearGradient>
                            <linearGradient id="hill" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#86D995"/><stop offset="1" stop-color="#35A853"/></linearGradient>
                        </defs>
                        <rect width="760" height="490" fill="url(#sky)"/>
                        <circle cx="640" cy="90" r="44" fill="#FFF2B3"/>
                        <path d="M0 278C132 224 220 290 333 268C457 243 567 186 760 246V490H0Z" fill="#BCECC5"/>
                        <path d="M0 338C132 280 248 334 360 311C497 283 617 246 760 292V490H0Z" fill="url(#hill)"/>
                        <path d="M0 419C192 351 278 389 432 350C565 316 676 336 760 365V490H0Z" fill="#239447"/>
                        <path d="M294 490C356 425 407 379 453 340C492 305 539 280 582 263" fill="none" stroke="#E7D7AE" stroke-width="46"/>
                        <path d="M294 490C356 425 407 379 453 340C492 305 539 280 582 263" fill="none" stroke="#FFF8E7" stroke-width="3" stroke-dasharray="14 15"/>
                        <g transform="translate(437 179)">
                            <rect x="0" y="77" width="184" height="117" rx="6" fill="#FFFDF3"/>
                            <path d="M-15 80L92 8L199 80Z" fill="#B85535"/>
                            <rect x="69" y="124" width="44" height="70" rx="3" fill="#9A603F"/>
                            <rect x="22" y="102" width="31" height="31" rx="3" fill="#BDE9E9"/>
                            <rect x="131" y="102" width="31" height="31" rx="3" fill="#BDE9E9"/>
                            <rect x="33" y="48" width="119" height="22" rx="4" fill="#14532D"/>
                            <text x="92" y="63" text-anchor="middle" fill="white" font-size="12" font-family="Inter, sans-serif" font-weight="700">KANTOR DESA</text>
                        </g>
                        <g fill="#16803D">
                            <circle cx="120" cy="270" r="48"/><circle cx="74" cy="301" r="32"/><circle cx="163" cy="306" r="38"/>
                            <circle cx="680" cy="262" r="54"/><circle cx="633" cy="300" r="38"/><circle cx="725" cy="309" r="44"/>
                            <circle cx="330" cy="285" r="31"/><circle cx="293" cy="311" r="23"/><circle cx="363" cy="313" r="25"/>
                        </g>
                        <g fill="#50B86A">
                            <circle cx="105" cy="247" r="27"/><circle cx="145" cy="277" r="24"/><circle cx="653" cy="235" r="29"/><circle cx="704" cy="267" r="28"/>
                        </g>
                        <g fill="#815B3C"><rect x="113" y="306" width="15" height="88" rx="5"/><rect x="672" y="309" width="17" height="90" rx="5"/><rect x="325" y="311" width="12" height="65" rx="4"/></g>
                        <g fill="#F8D874"><circle cx="223" cy="392" r="5"/><circle cx="245" cy="410" r="4"/><circle cx="586" cy="380" r="5"/><circle cx="604" cy="396" r="4"/></g>
                        <g transform="translate(245 214)">
                            <path d="M32 0C14 0 0 14 0 32c0 25 32 64 32 64s32-39 32-64C64 14 50 0 32 0Z" fill="#EF5350"/>
                            <circle cx="32" cy="32" r="12" fill="white"/>
                        </g>
                    </svg>
                    <div class="absolute bottom-7 left-7 flex items-center gap-3 rounded-2xl border border-white/70 bg-white/90 p-3 shadow-lg backdrop-blur">
                        <span class="grid size-10 place-items-center rounded-xl bg-green-100 text-xl text-primary">✓</span>
                        <span><span class="block text-xs text-slate-500">Proses laporan</span><strong class="text-sm text-slate-800">Transparan & terpantau</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-secondary">Layanan untuk semua</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Lapor lebih mudah, desa lebih baik</h2>
            <p class="mt-4 leading-7 text-slate-600">Saluran yang dekat dengan warga, dengan tindak lanjut yang jelas dari pemerintah desa.</p>
        </div>
        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @foreach ([
                ['icon' => '✎', 'title' => 'Lapor Mudah', 'copy' => 'Sampaikan masalah di lingkungan kapan saja, lengkap dengan lokasi dan foto bukti.'],
                ['icon' => '◷', 'title' => 'Proses Cepat', 'copy' => 'Admin memverifikasi dan menugaskan petugas yang sesuai untuk menindaklanjuti laporan.'],
                ['icon' => '↗', 'title' => 'Pantau Progres', 'copy' => 'Lihat riwayat status, catatan petugas, dan dokumentasi pekerjaan secara transparan.'],
            ] as $feature)
                <article class="panel p-6 transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="grid size-12 place-items-center rounded-2xl bg-green-50 text-2xl text-secondary">{{ $feature['icon'] }}</span>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">{{ $feature['title'] }}</h3>
                    <p class="mt-2 leading-6 text-slate-600">{{ $feature['copy'] }}</p>
                </article>
            @endforeach
        </div>
        <div class="mt-8 rounded-2xl border border-green-100 bg-green-50/70 p-5 sm:p-6">
            <h3 class="font-bold text-primary">Kategori pengaduan yang tersedia</h3>
            <div class="mt-4 flex flex-wrap gap-2">
                @forelse ($categories as $category)
                    <span class="rounded-full border border-green-100 bg-white px-4 py-2 text-sm font-medium text-slate-700">{{ $category->name }}</span>
                @empty
                    <p class="text-sm text-slate-500">Kategori belum tersedia. Silakan hubungi admin desa.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="bg-white py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-[0.8fr_1fr]">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-secondary">Cara kerja</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">Dari laporan menjadi aksi</h2>
                    <p class="mt-4 leading-7 text-slate-600">Setiap laporan memiliki jejak penanganan yang bisa dipantau sampai selesai.</p>
                    @auth
                        @if (auth()->user()->role === 'masyarakat')
                            <a class="btn-primary mt-7" href="{{ route('resident.complaints.create') }}">Mulai Buat Pengaduan <span>→</span></a>
                        @else
                            <a class="btn-primary mt-7" href="{{ route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'officer.dashboard') }}">Buka Beranda <span>→</span></a>
                        @endif
                    @else
                        <a class="btn-primary mt-7" href="{{ route('register') }}">Mulai Buat Pengaduan <span>→</span></a>
                    @endauth
                </div>
                <ol class="space-y-4">
                    @foreach ([
                        ['n' => '01', 'title' => 'Kirim laporan', 'copy' => 'Isi detail masalah, tentukan kategori, dan tunjukkan lokasi.'],
                        ['n' => '02', 'title' => 'Verifikasi admin', 'copy' => 'Admin desa meninjau kelengkapan dan menentukan prioritas.'],
                        ['n' => '03', 'title' => 'Petugas menangani', 'copy' => 'Petugas memperbarui progres beserta dokumentasi pekerjaan.'],
                        ['n' => '04', 'title' => 'Selesai & dinilai', 'copy' => 'Warga menerima hasil dan dapat memberikan penilaian.'],
                    ] as $step)
                        <li class="flex gap-4 rounded-2xl border border-slate-100 bg-background/70 p-5">
                            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-primary text-sm font-extrabold text-white">{{ $step['n'] }}</span>
                            <span><strong class="text-slate-900">{{ $step['title'] }}</strong><span class="mt-1 block text-sm leading-6 text-slate-600">{{ $step['copy'] }}</span></span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <section id="statistik" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="rounded-[2rem] bg-primary px-6 py-10 text-white sm:px-10 lg:px-14">
            <div class="grid gap-8 md:grid-cols-[1fr_2fr] md:items-center">
                <div>
                    <p class="text-sm font-semibold text-green-200">Transparansi layanan</p>
                    <h2 class="mt-2 text-3xl font-extrabold">Perubahan dimulai dari kepedulian.</h2>
                    <p class="mt-3 text-sm leading-6 text-green-100">Angka diperbarui berdasarkan pengaduan yang tersimpan di sistem.</p>
                </div>
                <div class="grid grid-cols-3 gap-3 sm:gap-5">
                    <div class="rounded-2xl bg-white/10 p-4 text-center sm:p-6"><p class="text-3xl font-extrabold">{{ number_format($stats['total']) }}</p><p class="mt-2 text-xs text-green-100 sm:text-sm">Total Pengaduan</p></div>
                    <div class="rounded-2xl bg-white/10 p-4 text-center sm:p-6"><p class="text-3xl font-extrabold">{{ number_format($stats['inProgress']) }}</p><p class="mt-2 text-xs text-green-100 sm:text-sm">Sedang Diproses</p></div>
                    <div class="rounded-2xl bg-white/10 p-4 text-center sm:p-6"><p class="text-3xl font-extrabold">{{ number_format($stats['resolved']) }}</p><p class="mt-2 text-xs text-green-100 sm:text-sm">Terselesaikan</p></div>
                </div>
            </div>
        </div>
    </section>

    <section id="pengumuman" class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-secondary">Informasi desa</p>
                    <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Pengumuman terbaru</h2>
                </div>
                <a href="{{ route('announcements.index') }}" class="text-sm font-bold text-secondary hover:underline">Lihat semua →</a>
            </div>
            <div class="mt-7 grid gap-5 md:grid-cols-3">
                @forelse ($announcements as $announcement)
                    <a href="{{ route('announcements.show', $announcement) }}" class="panel overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">
                        @if ($announcement->image)
                            <img class="h-40 w-full object-cover" src="{{ route('media.announcement-image', $announcement) }}" alt="">
                        @else
                            <div class="grid h-40 place-items-center bg-gradient-to-br from-green-50 to-emerald-100 text-4xl text-secondary" aria-hidden="true">▣</div>
                        @endif
                        <div class="p-5">
                            <p class="text-xs font-semibold text-secondary">{{ $announcement->published_at?->format('d M Y') }}</p>
                            <h3 class="mt-2 font-bold text-slate-900">{{ $announcement->title }}</h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">{{ $announcement->content }}</p>
                        </div>
                    </a>
                @empty
                    <div class="md:col-span-3"><x-app.empty-state title="Belum ada pengumuman" description="Pengumuman resmi desa akan tampil di sini setelah diterbitkan." icon="▣" /></div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
