@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : (auth()->user()->role === 'petugas' ? 'layouts.officer' : 'layouts.resident'))

@section('title', 'Notifikasi')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-medium text-slate-500">Pembaruan dan kabar terkait aktivitas Anda.</p><h1 class="mt-1 text-2xl font-extrabold text-slate-900">Notifikasi</h1></div><form method="POST" action="{{ route('notifications.read-all') }}">@csrf @method('PATCH')<button class="btn-secondary">Tandai Semua Dibaca</button></form></div>
    <div class="panel mt-6 divide-y divide-slate-100">
        @forelse ($notifications as $notification)
            <div class="flex items-start gap-4 p-5 {{ $notification->is_read ? '' : 'bg-green-50/50' }}">
                <span class="grid size-10 shrink-0 place-items-center rounded-xl {{ $notification->is_read ? 'bg-slate-100 text-slate-500' : 'bg-green-100 text-secondary' }}">♧</span>
                <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center justify-between gap-2"><h2 class="font-bold text-slate-900">{{ $notification->title }}</h2><time class="text-xs text-slate-400">{{ $notification->created_at?->format('d M Y, H:i') }}</time></div><p class="mt-1 text-sm leading-6 text-slate-600">{{ $notification->message }}</p>
                    @if ($notification->related_complaint_id)
                        @if (auth()->user()->role === 'petugas')
                            <a class="mt-2 inline-block text-sm font-semibold text-secondary hover:underline" href="{{ route('officer.tasks.index') }}">Lihat tugas →</a>
                        @else
                            @php($detailRoute = auth()->user()->role === 'admin' ? 'admin.complaints.show' : 'resident.complaints.show')
                            <a class="mt-2 inline-block text-sm font-semibold text-secondary hover:underline" href="{{ route($detailRoute, ['complaint' => $notification->related_complaint_id]) }}">Lihat detail →</a>
                        @endif
                    @endif
                </div>
                @if (! $notification->is_read)
                    <form method="POST" action="{{ route('notifications.read', $notification) }}">@csrf @method('PATCH')<button class="text-xs font-semibold text-secondary hover:underline">Tandai dibaca</button></form>
                @endif
            </div>
        @empty
            <div class="p-5"><x-app.empty-state title="Belum ada notifikasi" description="Pembaruan pengaduan dan tugas akan muncul di sini." icon="♧" /></div>
        @endforelse
    </div>
    <x-app.pagination :paginator="$notifications" />
@endsection
