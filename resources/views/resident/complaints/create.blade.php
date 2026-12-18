@extends('layouts.resident')

@section('title', 'Buat Pengaduan')

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('resident.complaints.index') }}" class="text-sm font-semibold text-secondary hover:underline">← Kembali ke daftar</a>
        <div class="mt-4"><h1 class="text-2xl font-extrabold text-slate-900">Buat Pengaduan</h1><p class="mt-1 text-sm text-slate-500">Jelaskan masalah dengan jelas agar dapat ditindaklanjuti.</p></div>
        <form class="panel mt-6 space-y-6 p-5 sm:p-8" method="POST" action="{{ route('resident.complaints.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid gap-5 md:grid-cols-2">
                <x-app.dropdown name="category_id" label="Kategori Pengaduan" :options="$categories->pluck('name', 'id')->all()" :value="old('category_id')" required />
                <x-app.form-input name="title" label="Judul Pengaduan" placeholder="Contoh: Jalan desa rusak" :value="old('title')" required maxlength="200" />
            </div>
            <x-app.form-input name="description" label="Deskripsi" type="textarea" placeholder="Jelaskan secara detail permasalahan yang terjadi..." required maxlength="10000" />
            <div>
                <div class="mb-2 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-800">Lokasi Kejadian</h2>
                        <p class="mt-1 text-xs text-slate-500">Klik peta atau geser penanda untuk memilih titik koordinat.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <button id="locate-me" type="button" class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-secondary disabled:cursor-not-allowed disabled:opacity-70" aria-describedby="location-status">
                            <svg id="gps-icon" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M12 2v3m0 14v3M2 12h3m14 0h3"></path>
                                <circle cx="12" cy="12" r="8"></circle>
                            </svg>
                            <svg id="gps-loading-icon" class="hidden size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                            </svg>
                            <span id="gps-button-text">Sesuaikan dengan Lokasi Saya</span>
                        </button>
                        <a id="open-map" class="text-xs font-semibold text-secondary hover:underline" href="https://www.openstreetmap.org/" target="_blank" rel="noreferrer">Buka peta penuh ↗</a>
                    </div>
                </div>
                <p class="mb-3 text-xs text-slate-500">Alamat otomatis dicari melalui OpenStreetMap. Anda tetap dapat mengubah alamat secara manual.</p>
                <p id="location-status" class="mb-3 min-h-5 text-sm" role="status" aria-live="polite"></p>
                <div id="complaint-map" class="h-64 overflow-hidden rounded-xl border border-slate-200 bg-green-50"></div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <x-app.form-input name="address" label="Alamat Lokasi" placeholder="Contoh: Jl. Mawar RT 02 RW 03" :value="old('address')" required />
                    <div class="grid grid-cols-2 gap-3">
                        <x-app.form-input name="latitude" label="Latitude" type="number" step="any" :value="old('latitude')" />
                        <x-app.form-input name="longitude" label="Longitude" type="number" step="any" :value="old('longitude')" />
                    </div>
                </div>
            </div>
            <div class="grid gap-5 md:grid-cols-2">
                <x-app.dropdown name="priority" label="Prioritas" :options="['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'darurat' => 'Darurat']" :value="old('priority', 'sedang')" required />
                <div class="space-y-2">
                    <label for="images" class="block text-sm font-semibold text-slate-700">Foto Bukti <span class="font-normal text-slate-400">(maks. 3 foto, 5 MB per foto)</span></label>
                    <input id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple data-image-preview="#image-preview" class="field file:mr-3 file:rounded-lg file:border-0 file:bg-green-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-primary">
                    @error('images')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    @error('images.*')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    <div id="image-preview" class="flex flex-wrap gap-2"></div>
                </div>
            </div>
            <label class="flex items-start gap-3 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous')) class="mt-0.5 rounded border-slate-300 text-secondary">
                <span><strong class="block text-slate-800">Kirim sebagai anonim</strong>Nama Anda tidak akan ditampilkan kepada publik.</span>
            </label>
            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                <a class="btn-secondary" href="{{ route('resident.complaints.index') }}">Batal</a>
                <button class="btn-primary">Kirim Pengaduan <span aria-hidden="true">→</span></button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const map = L.map('complaint-map').setView([-6.2, 106.8], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap',
            }).addTo(map);
            const latitude = document.getElementById('latitude');
            const longitude = document.getElementById('longitude');
            const address = document.getElementById('address');
            const locateButton = document.getElementById('locate-me');
            const locateButtonText = document.getElementById('gps-button-text');
            const gpsIcon = document.getElementById('gps-icon');
            const loadingIcon = document.getElementById('gps-loading-icon');
            const locationStatus = document.getElementById('location-status');
            const openMap = document.getElementById('open-map');
            let marker = null;
            let lastGeocodeRequestAt = 0;
            const setLocationStatus = (message, type = 'info') => {
                const classes = {
                    info: 'text-slate-600',
                    success: 'font-medium text-green-700',
                    error: 'font-medium text-red-600',
                };
                locationStatus.textContent = message;
                locationStatus.className = `mb-3 min-h-5 text-sm ${classes[type]}`;
            };
            const syncCoordinateInputs = (lat, lng) => {
                latitude.value = lat.toFixed(7);
                longitude.value = lng.toFixed(7);
                openMap.href = `https://www.openstreetmap.org/?mlat=${lat}&mlon=${lng}#map=16/${lat}/${lng}`;
            };
            const placeMarker = (lat, lng) => {
                syncCoordinateInputs(lat, lng);
                if (marker) marker.setLatLng([lat, lng]);
                else {
                    marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                    marker.on('dragend', (event) => {
                        const point = event.target.getLatLng();
                        syncCoordinateInputs(point.lat, point.lng);
                    });
                }
            };
            if (latitude.value && longitude.value) {
                const point = [Number(latitude.value), Number(longitude.value)];
                if (Number.isFinite(point[0]) && Number.isFinite(point[1])) {
                    map.setView(point, 16);
                    placeMarker(...point);
                }
            }
            map.on('click', (event) => placeMarker(event.latlng.lat, event.latlng.lng));

            const reverseGeocode = async (lat, lng) => {
                const waitMilliseconds = Math.max(0, 1000 - (Date.now() - lastGeocodeRequestAt));
                if (waitMilliseconds > 0) {
                    await new Promise((resolve) => window.setTimeout(resolve, waitMilliseconds));
                }
                lastGeocodeRequestAt = Date.now();

                const controller = new AbortController();
                const timeoutId = window.setTimeout(() => controller.abort(), 8000);
                try {
                    const url = new URL('https://nominatim.openstreetmap.org/reverse');
                    url.searchParams.set('format', 'jsonv2');
                    url.searchParams.set('lat', String(lat));
                    url.searchParams.set('lon', String(lng));
                    const response = await fetch(url, {
                        headers: { 'Accept-Language': 'id' },
                        signal: controller.signal,
                    });
                    if (!response.ok) return null;

                    const result = await response.json();
                    return typeof result.display_name === 'string' ? result.display_name : null;
                } finally {
                    window.clearTimeout(timeoutId);
                }
            };

            locateButton.addEventListener('click', async () => {
                if (!navigator.geolocation) {
                    setLocationStatus('Perangkat atau peramban ini tidak menyediakan GPS. Silakan pilih titik di peta dan isi alamat secara manual.', 'error');
                    return;
                }

                locateButton.disabled = true;
                gpsIcon.classList.add('hidden');
                loadingIcon.classList.remove('hidden');
                locateButtonText.textContent = 'Mencari lokasi...';
                setLocationStatus('Meminta lokasi perangkat Anda...', 'info');

                try {
                    const position = await new Promise((resolve, reject) => {
                        navigator.geolocation.getCurrentPosition(resolve, reject, {
                            enableHighAccuracy: true,
                            timeout: 15000,
                            maximumAge: 0,
                        });
                    });
                    const point = [position.coords.latitude, position.coords.longitude];
                    if (
                        !Number.isFinite(point[0])
                        || !Number.isFinite(point[1])
                        || point[0] < -90
                        || point[0] > 90
                        || point[1] < -180
                        || point[1] > 180
                    ) {
                        setLocationStatus('Koordinat GPS tidak valid. Pilih lokasi secara manual di peta.', 'error');
                        return;
                    }

                    placeMarker(...point);
                    map.setView(point, 16);
                    setLocationStatus('Lokasi ditemukan. Sedang mencari alamat...', 'success');

                    try {
                        const resolvedAddress = await reverseGeocode(...point);
                        if (resolvedAddress) {
                            address.value = resolvedAddress;
                            setLocationStatus('Lokasi ditemukan dan alamat berhasil diisi. Anda masih dapat mengubahnya.', 'success');
                        } else {
                            setLocationStatus('Lokasi ditemukan, tetapi alamat otomatis tidak tersedia. Silakan isi alamat secara manual.', 'success');
                        }
                    } catch {
                        setLocationStatus('Lokasi ditemukan, tetapi pencarian alamat gagal. Silakan isi alamat secara manual.', 'success');
                    }
                } catch (error) {
                    const messages = {
                        1: 'Izin lokasi ditolak. Izinkan akses lokasi di pengaturan peramban, atau pilih titik di peta.',
                        2: 'Lokasi perangkat tidak tersedia. Periksa GPS atau jaringan, lalu coba lagi.',
                        3: 'Pencarian lokasi melewati batas waktu. Coba lagi atau pilih titik di peta.',
                    };
                    setLocationStatus(messages[error.code] ?? 'Lokasi tidak dapat diambil. Silakan pilih titik di peta dan isi alamat secara manual.', 'error');
                } finally {
                    locateButton.disabled = false;
                    gpsIcon.classList.remove('hidden');
                    loadingIcon.classList.add('hidden');
                    locateButtonText.textContent = 'Sesuaikan dengan Lokasi Saya';
                }
            });
        });
    </script>
@endpush
