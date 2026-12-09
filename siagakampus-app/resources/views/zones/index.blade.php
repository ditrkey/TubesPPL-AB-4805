@extends('layouts.siagakampus')

@section('title', 'Kelola Zona Banjir — SiagaKampus Tel-U')

@section('content')
<div class="space-y-6">
    <!-- Header & Aksi -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-5 border-b border-slate-200">
        <div>
            <div class="text-[11px] font-semibold uppercase tracking-widest text-red-700 mb-1">
                PBI 02 / Manajemen Spasial
            </div>
            <h1 class="text-2xl font-bold text-slate-950 tracking-tight">Manajemen Zona Rawan Banjir</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola area poligon genangan di sekitar Kampus Telkom University secara interaktif.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('map.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-xs sm:text-sm font-semibold text-slate-800 transition-colors">
                Lihat Peta Publik
            </a>
            <a href="{{ route('zones.export.csv') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-emerald-700 hover:bg-emerald-800 text-xs sm:text-sm font-semibold text-white transition-colors">
                Ekspor CSV Zona
            </a>
        </div>
    </div>

    <!-- KPI Ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-slate-900 p-4 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Zona Aktif</div>
                <div class="text-3xl font-bold text-slate-950 mt-1 tabular-nums">{{ $stats['total'] }}</div>
            </div>
            <div class="w-10 h-10 rounded-md bg-slate-100 text-slate-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-red-600 p-4 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-red-700">Risiko Tinggi</div>
                <div class="text-3xl font-bold text-red-700 mt-1 tabular-nums">{{ $stats['tinggi'] }}</div>
            </div>
            <div class="w-10 h-10 rounded-md bg-red-50 text-red-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-amber-500 p-4 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-amber-700">Risiko Sedang</div>
                <div class="text-3xl font-bold text-amber-600 mt-1 tabular-nums">{{ $stats['sedang'] }}</div>
            </div>
            <div class="w-10 h-10 rounded-md bg-amber-50 text-amber-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-emerald-600 p-4 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700">Risiko Rendah</div>
                <div class="text-3xl font-bold text-emerald-700 mt-1 tabular-nums">{{ $stats['rendah'] }}</div>
            </div>
            <div class="w-10 h-10 rounded-md bg-emerald-50 text-emerald-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Form + Peta Gambar Poligon -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <div class="lg:col-span-5 bg-white rounded-lg border border-slate-200 shadow-sm p-6 flex flex-col">
            <div class="flex items-center justify-between mb-5 pb-3 border-b border-slate-100">
                <div>
                    <h2 id="zone-form-title" class="text-base font-bold text-slate-950">Tambah Zona Banjir Baru</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Lengkapi data lalu tandai poligon di peta sebelah kanan.</p>
                </div>
                <button type="button" id="btn-cancel-edit" class="hidden px-2.5 py-1 rounded bg-red-50 border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-100 transition-colors">
                    Batal Edit
                </button>
            </div>

            <form id="zone-form" method="POST" action="{{ route('zones.store') }}" data-store-action="{{ route('zones.store') }}" class="space-y-4 flex-1 flex flex-col">
                @csrf
                <input type="hidden" name="_method" id="zone-form-method" value="POST">
                <input type="hidden" name="coordinates_json" id="coordinates_json" value="{{ old('coordinates_json') }}">

                <div>
                    <label for="zone-name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lokasi / Zona Banjir</label>
                    <input type="text" id="zone-name" name="name" value="{{ old('name') }}" required
                        placeholder="Contoh: Genangan Depan Gedung TULT"
                        class="w-full rounded-md border-slate-300 text-sm px-3.5 py-2.5 focus:ring-slate-900 focus:border-slate-900">
                </div>

                <div>
                    <label for="zone-risk-level" class="block text-xs font-semibold text-slate-700 mb-1.5">Tingkat Risiko</label>
                    <select id="zone-risk-level" name="risk_level" required
                        class="w-full rounded-md border-slate-300 text-sm px-3.5 py-2.5 focus:ring-slate-900 focus:border-slate-900">
                        <option value="tinggi" @selected(old('risk_level') === 'tinggi')>Tinggi — Banjir Dalam / Tutup Akses</option>
                        <option value="sedang" @selected(old('risk_level', 'sedang') === 'sedang')>Sedang — Genangan 15-35 cm / Waspada</option>
                        <option value="rendah" @selected(old('risk_level') === 'rendah')>Rendah — Genangan Ringan / Licin</option>
                    </select>
                </div>

                <div>
                    <label for="zone-description" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Kondisi &amp; Ketinggian Air</label>
                    <textarea id="zone-description" name="description" rows="3" required
                        placeholder="Jelaskan perkiraan ketinggian air, penyebab, dan saran keamanan bagi warga kampus..."
                        class="w-full rounded-md border-slate-300 text-sm px-3.5 py-2.5 focus:ring-slate-900 focus:border-slate-900">{{ old('description') }}</textarea>
                </div>

                <!-- Box Panduan Poligon -->
                <div class="rounded-md bg-slate-50 border border-slate-200 border-l-4 border-l-slate-900 p-3.5 text-xs text-slate-700 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-900">Langkah 2: Tandai Area di Peta</span>
                        <span id="drawn-points-count" class="font-semibold text-[11px] text-slate-700 bg-white px-2 py-0.5 rounded border border-slate-200 tabular-nums">0 titik (min. 3)</span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-relaxed">
                        Klik minimal <b class="text-slate-900">3 titik sudut</b> pada peta di kanan, atau tekan tombol <b class="text-slate-900">Kotak Cepat</b> di bawah untuk membuat area otomatis di tengah peta.
                    </p>
                    <div id="polygon-client-alert" class="hidden rounded bg-red-50 border border-red-200 px-2.5 py-2 text-[11px] font-semibold text-red-800">
                        Belum ada area poligon! Silakan klik minimal 3 titik di peta sebelah kanan atau tekan "Kotak Cepat".
                    </div>
                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                        <button type="button" id="btn-quick-box" class="px-2.5 py-1.5 rounded bg-slate-900 hover:bg-slate-800 text-[11px] font-semibold text-white transition-colors">
                            + Kotak Cepat
                        </button>
                        <button type="button" id="btn-undo-point" class="px-2.5 py-1.5 rounded bg-white border border-slate-300 text-[11px] font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                            Undo Titik
                        </button>
                        <button type="button" id="btn-clear-polygon" class="px-2.5 py-1.5 rounded bg-white border border-red-300 text-[11px] font-semibold text-red-700 hover:bg-red-50 transition-colors">
                            Reset Poligon
                        </button>
                    </div>
                </div>

                <div class="pt-1 mt-auto">
                    <button type="submit" id="zone-submit-btn"
                        class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2.5 px-4 rounded-md transition-colors text-sm">
                        Simpan Zona Banjir
                    </button>
                </div>
            </form>
        </div>

        <!-- Peta Interaktif untuk Menggambar Poligon -->
        <div class="lg:col-span-7 bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="px-4 py-3 bg-slate-950 text-white flex items-center justify-between gap-2">
                <div class="text-xs font-semibold">
                    Peta Picker Poligon Zona Banjir (Klik Peta untuk Menambah Titik)
                </div>
                <span class="text-[11px] text-slate-400">Telkom University</span>
            </div>
            <div id="zone-editor-map" class="w-full flex-1 min-h-[430px] bg-slate-200"></div>
        </div>
    </div>

    <!-- Filter & Tabel Daftar Zona -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-950">Daftar Zona Banjir Terdaftar</h2>
                <p class="text-xs text-slate-500 mt-0.5">Menampilkan {{ $zones->count() }} zona aktif pada peta SiagaKampus.</p>
            </div>
            <form method="GET" action="{{ route('zones.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama/deskripsi zona..."
                    class="rounded-md border-slate-300 text-xs py-2 px-3 focus:ring-slate-900 focus:border-slate-900">
                <select name="risk_level" class="rounded-md border-slate-300 text-xs py-2 px-3 focus:ring-slate-900 focus:border-slate-900">
                    <option value="">Semua Risiko</option>
                    <option value="tinggi" @selected($filters['risk_level'] === 'tinggi')>Tinggi</option>
                    <option value="sedang" @selected($filters['risk_level'] === 'sedang')>Sedang</option>
                    <option value="rendah" @selected($filters['risk_level'] === 'rendah')>Rendah</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors">Filter</button>
                @if ($filters['search'] || $filters['risk_level'])
                    <a href="{{ route('zones.index') }}" class="px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-900">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama Zona</th>
                        <th class="px-4 py-3.5 font-semibold">Risiko</th>
                        <th class="px-4 py-3.5 font-semibold">Deskripsi</th>
                        <th class="px-4 py-3.5 font-semibold">Titik Tengah</th>
                        <th class="px-4 py-3.5 font-semibold">Diperbarui</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($zones as $zone)
                        @php
                            $badgeClass = match($zone['risk_level']) {
                                'tinggi' => 'bg-red-50 text-red-800 border-red-200',
                                'sedang' => 'bg-amber-50 text-amber-800 border-amber-200',
                                default => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $zone['name'] }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex px-2.5 py-0.5 rounded text-[11px] font-semibold uppercase border {{ $badgeClass }}">
                                    {{ $zone['risk_level'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600 max-w-md leading-relaxed">{{ $zone['description'] }}</td>
                            <td class="px-4 py-3.5 text-xs tabular-nums text-slate-500 whitespace-nowrap">{{ implode(', ', $zone['centroid']) }}</td>
                            <td class="px-4 py-3.5 text-xs tabular-nums text-slate-500 whitespace-nowrap">{{ $zone['updated_at'] }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" data-focus-zone='@json($zone['centroid'])'
                                        class="px-2.5 py-1.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-200 text-xs font-semibold transition-colors">
                                        Fokus
                                    </button>
                                    <button type="button" data-edit-zone='@json($zone)'
                                        class="px-2.5 py-1.5 rounded bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-semibold transition-colors">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('zones.destroy', $zone['id']) }}" onsubmit="return confirm('Hapus zona banjir ini dari peta aktif?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-xs font-semibold transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-slate-400">Belum ada data zona banjir yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.__EXISTING_ZONES__ = @json($zones->values());
</script>
@vite(['resources/js/map.js'])
@endpush
