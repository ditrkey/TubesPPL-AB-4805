@extends('layouts.admintemp')

@section('title', 'Operational Analytics — SiagaKampus')
@section('header', 'Operational Analytics & Pusat Kendali Bencana')

@section('content')
<div class="space-y-6">
    <!-- 4 Kartu Statistik Utama (PBI-14) -->
    <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Active Reports -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <dt class="text-sm font-medium text-gray-500">Active Reports</dt>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </span>
            </div>
            <dd class="mt-3 text-3xl font-semibold tracking-tight text-gray-900">{{ $stats['active_reports'] }}</dd>
            <p class="mt-2">
                <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                    {{ $stats['pending_reports'] }} menunggu verifikasi
                </span>
            </p>
        </div>

        <!-- Open SOS Alerts -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <dt class="text-sm font-medium text-gray-500">Open SOS Alerts</dt>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </span>
            </div>
            <dd class="mt-3 text-3xl font-semibold tracking-tight text-rose-600">{{ $stats['open_sos'] }}</dd>
            <p class="mt-2 text-xs text-gray-500">Prioritas evakuasi darurat</p>
        </div>

        <!-- Equipment Stock -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <dt class="text-sm font-medium text-gray-500">Equipment Stock (Baik)</dt>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                </span>
            </div>
            <dd class="mt-3 text-3xl font-semibold tracking-tight text-emerald-600">{{ $stats['equipment_stock'] }}</dd>
            <p class="mt-2 text-xs text-gray-500">Unit alat siap digunakan</p>
        </div>

        <!-- Cuaca -->
        <div class="rounded-xl bg-gray-900 p-5 text-white shadow-sm">
            <div class="flex items-center justify-between">
                <dt class="text-sm font-medium text-gray-400">Cuaca Kampus (Open-Meteo)</dt>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-sky-300">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 0 0 4.5 4.5H18a3.75 3.75 0 0 0 1.332-7.257 3 3 0 0 0-3.758-3.848 5.25 5.25 0 0 0-10.233 2.33A4.502 4.502 0 0 0 2.25 15Z" />
                    </svg>
                </span>
            </div>
            <dd class="mt-3 text-3xl font-semibold tracking-tight">{{ round($weather['temperature_2m'] ?? 26) }}°C</dd>
            <p class="mt-2">
                <span class="inline-flex items-center rounded-full bg-emerald-400/10 px-2 py-0.5 text-xs font-medium text-emerald-300 ring-1 ring-inset ring-emerald-400/20">
                    Kelembapan {{ $weather['relative_humidity_2m'] ?? 85 }}%
                </span>
            </p>
        </div>
    </dl>

    <!-- Monitoring SOS Masuk & Broadcast Early Warning (PBI-06 & PBI-11) -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Monitoring SOS -->
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <header class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Monitoring Sinyal SOS Darurat</h3>
                    <p class="mt-0.5 text-sm text-gray-500">Perbarui status penanganan tiap sinyal.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700 ring-1 ring-inset ring-rose-600/20">
                    <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                    Live
                </span>
            </header>

            @if($sosAlerts->count() > 0)
                <ul role="list" class="divide-y divide-gray-100">
                    @foreach($sosAlerts as $sos)
                        <li class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between {{ $sos->status === 'active' ? 'bg-rose-50/50' : '' }}">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-gray-900">SOS-0{{ $sos->id }} • {{ $sos->user->name }}</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <span class="text-xs text-gray-500">{{ $sos->created_at->diffForHumans() }}</span>
                                    @php
                                        $sosBadge = match($sos->status) {
                                            'active' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
                                            'dispatched' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                            default => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium capitalize ring-1 ring-inset {{ $sosBadge }}">{{ $sos->status }}</span>
                                </div>
                            </div>
                            <form action="{{ route('admin.sos.updateStatus', $sos) }}" method="POST" class="flex shrink-0 items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="block rounded-lg border-0 py-2 pl-3.5 pr-9 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600">
                                    <option value="active" {{ $sos->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="dispatched" {{ $sos->status === 'dispatched' ? 'selected' : '' }}>Dispatched</option>
                                    <option value="handled" {{ $sos->status === 'handled' ? 'selected' : '' }}>Handled</option>
                                </select>
                                <button type="submit" class="rounded-lg bg-gray-900 px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-900">
                                    Update
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="px-5 py-12 text-center">
                    <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <p class="mt-3 text-sm font-medium text-gray-900">Tidak ada sinyal SOS aktif</p>
                    <p class="mt-1 text-sm text-gray-500">Sinyal baru dari pengguna akan muncul di sini.</p>
                </div>
            @endif
        </section>

        <!-- Broadcast -->
        <section id="broadcast" class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <header class="border-b border-gray-200 px-5 py-4">
                <h3 class="text-base font-semibold text-gray-900">Broadcast Peringatan Dini</h3>
                <p class="mt-0.5 text-sm text-gray-500">Kirim peringatan ke seluruh warga Tel-U.</p>
            </header>

            <form action="{{ route('admin.broadcast.send') }}" method="POST" class="space-y-4 p-5">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label for="urgency" class="block text-sm font-medium text-gray-900">Tingkat urgensi</label>
                        <select id="urgency" name="urgency" class="mt-1.5 block w-full rounded-lg border-0 py-2.5 pl-3.5 pr-9 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600">
                            <option value="darurat">Darurat</option>
                            <option value="waspada" selected>Waspada</option>
                            <option value="informasi">Informasi</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="title" class="block text-sm font-medium text-gray-900">Judul</label>
                        <input type="text" id="title" name="title" required placeholder="Contoh: Waspada Banjir Zona A" class="mt-1.5 block w-full rounded-lg border-0 px-3.5 py-2.5 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600">
                    </div>
                </div>
                <div>
                    <label for="message" class="block text-sm font-medium text-gray-900">Pesan</label>
                    <textarea id="message" name="message" rows="3" required placeholder="Instruksi evakuasi singkat untuk seluruh warga Tel-U..." class="mt-1.5 block w-full rounded-lg border-0 px-3.5 py-2.5 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600"></textarea>
                </div>
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-rose-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                    </svg>
                    Kirim broadcast ke semua pengguna
                </button>
            </form>
        </section>
    </div>

    <!-- Peta Situasi Kampus & Kontrol Zona Parkir (PBI-09 & PBI-15) -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm lg:col-span-2">
            <header class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-5 py-4">
                <h3 class="text-base font-semibold text-gray-900">Peta Situasi Banjir Kampus</h3>
                <div class="flex items-center gap-3 text-xs text-gray-500">
                    <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-rose-500"></span>Tinggi</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-amber-500"></span>Sedang</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Rendah</span>
                </div>
            </header>
            <div class="p-3">
                <div id="adminMap" class="z-10 h-80 rounded-lg ring-1 ring-inset ring-gray-200"></div>
            </div>
        </section>

        <section id="parking-zones" class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <header class="border-b border-gray-200 px-5 py-4">
                <h3 class="text-base font-semibold text-gray-900">Kontrol Status Zona Parkir</h3>
                <p class="mt-0.5 text-sm text-gray-500">Zona tergenang otomatis ditutup.</p>
            </header>

            <ul role="list" class="divide-y divide-gray-100">
                @foreach($parkingZones as $park)
                    @php
                        $parkBadge = match($park->status_condition) {
                            'aman' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                            'siaga' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                            default => 'bg-rose-50 text-rose-700 ring-rose-600/20',
                        };
                    @endphp
                    <li class="space-y-3 px-5 py-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="truncate text-sm font-semibold text-gray-900">{{ $park->name }}</span>
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium capitalize ring-1 ring-inset {{ $parkBadge }}">{{ $park->status_condition }}</span>
                        </div>
                        <form action="{{ route('admin.parking.updateStatus', $park) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status_condition" class="block flex-1 rounded-lg border-0 py-2 pl-3.5 pr-9 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600">
                                <option value="aman" {{ $park->status_condition === 'aman' ? 'selected' : '' }}>Aman</option>
                                <option value="siaga" {{ $park->status_condition === 'siaga' ? 'selected' : '' }}>Siaga</option>
                                <option value="tergenang" {{ $park->status_condition === 'tergenang' ? 'selected' : '' }}>Tergenang (Tutup)</option>
                            </select>
                            <button type="submit" class="rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                Simpan
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const map = L.map('adminMap').setView([-6.9733, 107.6312], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    const zonesData = @json($zones);
    zonesData.forEach(z => {
        if (z.geojson) {
            const coords = JSON.parse(z.geojson).coordinates[0].map(c => [c[0], c[1]]);
            const color = z.risk_level === 'tinggi' ? '#e11d48' : (z.risk_level === 'sedang' ? '#f59e0b' : '#10b981');
            L.polygon(coords, { color: color, fillOpacity: 0.35 }).addTo(map).bindPopup(`<b>${z.name}</b>`);
        }
    });
</script>
@endpush