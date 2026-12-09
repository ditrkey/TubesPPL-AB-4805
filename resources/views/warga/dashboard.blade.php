@extends('layouts.siagakampus')

@section('title', 'Dashboard Warga Tel-U — SiagaKampus')
@section('header', 'Pusat Informasi & Pelaporan Banjir Kampus')

@section('content')
    <!-- Banner Early Warning & Cuaca -->
    @php $warning = cache('active_early_warning'); @endphp
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 {{ $warning ? 'bg-rose-900' : 'bg-amber-900' }} text-white p-5 rounded-2xl shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase px-2.5 py-0.5 rounded bg-white/20">
                    {{ $warning ? '⚠️ ' . strtoupper($warning['urgency']) . ' • ' . $warning['sent_at'] : 'ℹ️ Status Siaga Kampus' }}
                </span>
                <h2 class="text-lg font-bold mt-2">{{ $warning['title'] ?? 'Waspada Genangan Area Gerbang Selatan & GKU' }}</h2>
                <p class="text-sm text-white/85 mt-1">{{ $warning['message'] ?? 'Pantau peta interaktif sebelum memarkirkan kendaraan. Gunakan jalur evakuasi utara jika curah hujan meningkat.' }}</p>
            </div>
            <div class="flex gap-3 mt-4">
                <button onclick="openModal('modalLapor')" class="bg-sky-500 hover:bg-sky-600 text-white font-bold px-4 py-2 rounded-xl text-xs shadow">
                    + Buat Laporan Banjir
                </button>
                <form action="{{ route('sos.trigger') }}" method="POST" onsubmit="return confirm('Kirim Sinyal Darurat SOS sekarang ke Tim K3L Kampus?')">
                    @csrf
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow border border-rose-400">
                        🚨 Kirim Sinyal SOS Darurat
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-slate-800 text-white p-5 rounded-2xl shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-xs text-slate-400">Cuaca Real-Time (Open-Meteo API)</p>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="text-4xl font-extrabold">{{ round($weather['temperature_2m'] ?? 26) }}°C</span>
                    <span class="text-xs text-emerald-400">Kelembapan {{ $weather['relative_humidity_2m'] ?? 85 }}%</span>
                </div>
            </div>
            <p class="text-xs text-slate-300 mt-4">Kecepatan Angin: {{ $weather['wind_speed_10m'] ?? 10 }} km/jam • Telkom University</p>
        </div>
    </div>

    <!-- Peta Interaktif + Status Parkir -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex justify-between items-center mb-3">
                <h3 class="font-bold text-base">Peta Spasial Zona Rawan & Titik Genangan</h3>
                <div class="flex gap-3 text-xs text-slate-600">
                    <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Tinggi</span>
                    <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Sedang</span>
                    <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Aman</span>
                </div>
            </div>
            <div id="map" class="h-80 rounded-xl border border-slate-200 z-10"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-base mb-3">Status Zona Parkir Aman</h3>
            <div class="space-y-3">
                @foreach($parkingZones as $park)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex justify-between items-center">
                        <div>
                            <p class="font-bold text-sm">{{ $park->name }}</p>
                            <p class="text-xs text-slate-500">Kapasitas: {{ $park->capacity }} slot</p>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full uppercase
                            {{ $park->status_condition === 'aman' ? 'bg-emerald-100 text-emerald-700' : ($park->status_condition === 'siaga' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                            {{ $park->status_condition }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Tabel Laporan Masuk Terkini -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <h3 class="font-bold text-base mb-3">Laporan Banjir & Genangan Terbaru</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b">
                    <tr>
                        <th class="py-2.5 px-3">Judul Kejadian</th>
                        <th class="py-2.5 px-3">Pelapor</th>
                        <th class="py-2.5 px-3">Tinggi Air</th>
                        <th class="py-2.5 px-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($reports as $rep)
                        <tr>
                            <td class="py-3 px-3">
                                <p class="font-bold text-slate-800">{{ $rep->title }}</p>
                                <p class="text-xs text-slate-500">{{ $rep->description }}</p>
                            </td>
                            <td class="py-3 px-3 text-xs">{{ $rep->reporter_name }}</td>
                            <td class="py-3 px-3 text-xs font-bold uppercase">{{ $rep->water_level }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-sky-100 text-sky-700">
                                    {{ $rep->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Lapor Banjir -->
    <div id="modalLapor" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg">Buat Laporan Banjir / Genangan</h3>
                <button onclick="closeModal('modalLapor')" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>
            <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold mb-1">Judul Kejadian</label>
                    <input type="text" name="title" required placeholder="Contoh: Genangan di Depan Gedung GKU" class="w-full text-sm rounded-xl border-slate-300">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Tinggi Air</label>
                        <select name="water_level" class="w-full text-sm rounded-xl border-slate-300">
                            <option value="low">Low (< 15 cm)</option>
                            <option value="med" selected>Med (15-40 cm)</option>
                            <option value="high">High (> 40 cm)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Latitude</label>
                        <input type="text" id="latInput" name="latitude" value="-6.9748" required class="w-full text-sm rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Longitude</label>
                        <input type="text" id="lngInput" name="longitude" value="107.6321" required class="w-full text-sm rounded-xl border-slate-300">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Bukti Foto</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Deskripsi Detail</label>
                    <textarea name="description" rows="3" required class="w-full text-sm rounded-xl border-slate-300"></textarea>
                </div>
                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-2.5 rounded-xl text-sm">
                    Kirim Laporan
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const map = L.map('map').setView([-6.9733, 107.6312], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    @json($zones).forEach(z => {
        if (z.geojson) {
            const coords = JSON.parse(z.geojson).coordinates[0].map(c => [c[0], c[1]]);
            const color = z.risk_level === 'tinggi' ? '#e11d48' : (z.risk_level === 'sedang' ? '#f59e0b' : '#10b981');
            L.polygon(coords, { color: color, fillOpacity: 0.35 }).addTo(map).bindPopup(`<b>${z.name}</b><br>Risiko: ${z.risk_level.toUpperCase()}`);
        }
    });

    @json($reports).forEach(r => {
        if (r.geojson) {
            const c = JSON.parse(r.geojson).coordinates;
            L.marker([c[0], c[1]]).addTo(map).bindPopup(`<b>${r.title}</b><br>Status: ${r.status.toUpperCase()}`);
        }
    });

    function openModal(id) { document.getElementById(id).classList.replace('hidden', 'flex'); }
    function closeModal(id) { document.getElementById(id).classList.replace('flex', 'hidden'); }
</script>
@endpush