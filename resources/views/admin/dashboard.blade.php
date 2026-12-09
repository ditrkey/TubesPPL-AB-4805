@extends('layouts.siagakampus')

@section('title', 'Operational Analytics — SiagaKampus')
@section('header', 'Operational Analytics & Pusat Kendali Bencana')

@section('content')
    <!-- 4 Kartu Statistik Utama (PBI-14) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs text-slate-500 font-semibold">Active Reports</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['active_reports'] }}</p>
            <p class="text-xs text-amber-600 mt-1">{{ $stats['pending_reports'] }} menunggu verifikasi</p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs text-slate-500 font-semibold">Open SOS Alerts</p>
            <p class="text-3xl font-extrabold text-rose-600 mt-1">{{ $stats['open_sos'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Prioritas evakuasi darurat</p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs text-slate-500 font-semibold">Equipment Stock (Baik)</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['equipment_stock'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Unit alat siap digunakan</p>
        </div>
        <div class="bg-slate-800 text-white p-5 rounded-2xl shadow-sm">
            <p class="text-xs text-slate-400">Cuaca Kampus (Open-Meteo)</p>
            <p class="text-3xl font-extrabold mt-1">{{ round($weather['temperature_2m'] ?? 26) }}°C</p>
            <p class="text-xs text-emerald-400 mt-1">Kelembapan {{ $weather['relative_humidity_2m'] ?? 85 }}%</p>
        </div>
    </div>

    <!-- Monitoring SOS Masuk & Broadcast Early Warning (PBI-06 & PBI-11) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-base text-rose-600 mb-3">🚨 Monitoring Sinyal SOS Darurat</h3>
            <div class="space-y-3">
                @if($sosAlerts->count() > 0)
                    @foreach($sosAlerts as $sos)
                        <div class="p-3.5 rounded-xl border {{ $sos->status === 'active' ? 'bg-rose-50 border-rose-200' : 'bg-slate-50 border-slate-200' }} flex justify-between items-center">
                            <div>
                                <p class="font-bold text-sm text-slate-900">SOS-0{{ $sos->id }} • {{ $sos->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $sos->created_at->diffForHumans() }} • Status: <b class="uppercase">{{ $sos->status }}</b></p>
                            </div>
                            <form action="{{ route('admin.sos.updateStatus', $sos) }}" method="POST" class="flex gap-1.5">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="text-xs rounded-lg border-slate-300">
                                    <option value="active" {{ $sos->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="dispatched" {{ $sos->status === 'dispatched' ? 'selected' : '' }}>Dispatched</option>
                                    <option value="handled" {{ $sos->status === 'handled' ? 'selected' : '' }}>Handled</option>
                                </select>
                                <button type="submit" class="bg-slate-800 text-white text-xs px-3 py-1.5 rounded-lg font-semibold">Update</button>
                            </form>
                        </div>
                    @endforeach
                @else
                    <p class="text-xs text-slate-500">Tidak ada sinyal SOS aktif saat ini.</p>
                @endif
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-base text-slate-800 mb-3">📢 Broadcast Peringatan Dini (Early Warning)</h3>
            <form action="{{ route('admin.broadcast.send') }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-3 gap-2">
                    <select name="urgency" class="text-xs rounded-xl border-slate-300">
                        <option value="darurat">Darurat</option>
                        <option value="waspada" selected>Waspada</option>
                        <option value="informasi">Informasi</option>
                    </select>
                    <input type="text" name="title" required placeholder="Judul Peringatan (cth: Waspada Banjir Zona A)" class="col-span-2 text-xs rounded-xl border-slate-300">
                </div>
                <textarea name="message" rows="2" required placeholder="Instruksi evakuasi singkat untuk seluruh Warga Tel-U..." class="w-full text-xs rounded-xl border-slate-300"></textarea>
                <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-bold py-2 rounded-xl text-xs">
                    Kirim Broadcast ke Semua Pengguna
                </button>
            </form>
        </div>
    </div>

    <!-- Peta Situasi Kampus & Kontrol Zona Parkir (PBI-09 & PBI-15) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-base mb-3">Peta Situasi Banjir Kampus</h3>
            <div id="adminMap" class="h-72 rounded-xl border border-slate-200 z-10"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-base mb-3">Kontrol Status Zona Parkir</h3>
            <div class="space-y-3">
                @foreach($parkingZones as $park)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-bold text-xs">{{ $park->name }}</span>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-slate-200">{{ $park->status_condition }}</span>
                        </div>
                        <form action="{{ route('admin.parking.updateStatus', $park) }}" method="POST" class="flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status_condition" class="flex-1 text-xs rounded-lg border-slate-300">
                                <option value="aman" {{ $park->status_condition === 'aman' ? 'selected' : '' }}>Aman</option>
                                <option value="siaga" {{ $park->status_condition === 'siaga' ? 'selected' : '' }}>Siaga</option>
                                <option value="tergenang" {{ $park->status_condition === 'tergenang' ? 'selected' : '' }}>Tergenang (Tutup)</option>
                            </select>
                            <button type="submit" class="bg-sky-600 text-white text-xs px-3 py-1.5 rounded-lg font-semibold">Simpan</button>
                        </form>
                    </div>
                @endforeach
            </div>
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