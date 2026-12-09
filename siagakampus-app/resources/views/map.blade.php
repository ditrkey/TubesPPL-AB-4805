@extends('layouts.siagakampus')

@section('title', 'Peta Zona & Rute Banjir — SiagaKampus Tel-U')
@section('main_class', 'w-full flex-1 flex flex-col')

@push('head')
<style>
    #map .ol-layer {
        filter: saturate(88%) brightness(102%) contrast(98%);
    }
    .map-shell {
        height: calc(100vh - 4.25rem);
    }
    @media (max-width: 1023px) {
        .map-shell {
            height: auto;
            min-height: calc(100vh - 4.25rem);
        }
    }
</style>
@endpush

@section('content')
<div class="map-shell flex flex-col lg:flex-row w-full overflow-hidden">
    <!-- Sidebar Interaktif -->
    <aside class="w-full lg:w-[410px] xl:w-[440px] bg-white border-r border-slate-200 flex flex-col shrink-0 z-20 overflow-hidden">
        <!-- Ringkasan Status Cepat -->
        <div class="p-4 bg-slate-950 text-white border-b border-slate-800">
            <div class="flex items-center justify-between gap-2 mb-3.5">
                <div>
                    <h1 class="text-sm font-semibold tracking-tight text-white">Peta Spasial Siaga Banjir</h1>
                    <p class="text-[11px] text-slate-400">Kampus Telkom University | OpenLayers GIS</p>
                </div>
                <a href="{{ route('zones.index') }}"
                   class="inline-flex items-center gap-1 text-xs bg-red-700 hover:bg-red-600 text-white px-3 py-1.5 rounded font-semibold transition-colors">
                    <span>+ Zona</span>
                </a>
            </div>
            <div class="grid grid-cols-4 gap-2 text-center">
                <div class="bg-slate-900 border border-slate-800 rounded-md p-2">
                    <div id="stat-tinggi" class="text-lg font-bold text-red-400 leading-tight tabular-nums">0</div>
                    <div class="text-[10px] text-slate-400 mt-0.5 font-medium">Tinggi</div>
                </div>
                <div class="bg-slate-900 border border-slate-800 rounded-md p-2">
                    <div id="stat-sedang" class="text-lg font-bold text-amber-300 leading-tight tabular-nums">0</div>
                    <div class="text-[10px] text-slate-400 mt-0.5 font-medium">Sedang</div>
                </div>
                <div class="bg-slate-900 border border-slate-800 rounded-md p-2">
                    <div id="stat-roads-closed" class="text-lg font-bold text-orange-300 leading-tight tabular-nums">0</div>
                    <div class="text-[10px] text-slate-400 mt-0.5 font-medium">Jalan Tutup</div>
                </div>
                <div class="bg-slate-900 border border-slate-800 rounded-md p-2">
                    <div id="stat-assignments" class="text-lg font-bold text-emerald-300 leading-tight tabular-nums">0</div>
                    <div class="text-[10px] text-slate-400 mt-0.5 font-medium">Tim Aktif</div>
                </div>
            </div>
        </div>

        <!-- Tab Navigasi Sidebar -->
        <div class="grid grid-cols-3 border-b border-slate-200 bg-slate-50 text-xs font-semibold">
            <button type="button" data-tab-btn="zones"
                class="tab-btn py-3 px-2 border-b-2 border-red-700 text-slate-950 bg-white transition-colors">
                Zona &amp; Filter
            </button>
            <button type="button" data-tab-btn="route"
                class="tab-btn py-3 px-2 border-b-2 border-transparent text-slate-500 hover:text-slate-900 transition-colors">
                Rute Aman
            </button>
            <button type="button" data-tab-btn="evacuation"
                class="tab-btn py-3 px-2 border-b-2 border-transparent text-slate-500 hover:text-slate-900 transition-colors">
                Evakuasi &amp; Jalan
            </button>
        </div>

        <!-- Konten Sidebar (Scrollable) -->
        <div class="flex-1 overflow-y-auto p-4 space-y-4">
            <!-- TAB 1: ZONA BANJIR, FILTER & PENCARIAN -->
            <section data-tab-panel="zones" class="space-y-4">
                <!-- Kotak Pencarian Lokasi -->
                <div>
                    <label for="zone-search" class="block text-xs font-semibold text-slate-700 mb-1.5">Cari Lokasi / Zona Banjir</label>
                    <div class="relative">
                        <input id="zone-search" type="text" placeholder="Ketik nama area, misal: Asrama, Sukapura..."
                            class="w-full rounded-md border-slate-300 text-xs sm:text-sm pl-9 pr-3 py-2 focus:ring-slate-900 focus:border-slate-900 bg-white transition">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Filter Tingkat Risiko -->
                <div>
                    <div class="text-xs font-semibold text-slate-700 mb-1.5">Filter Tingkat Risiko</div>
                    <div class="flex flex-wrap gap-1.5" id="risk-filter-group">
                        <button type="button" data-risk="" class="risk-chip px-3 py-1.5 rounded text-xs font-semibold bg-slate-900 text-white border border-slate-900 transition-colors">Semua</button>
                        <button type="button" data-risk="tinggi" class="risk-chip px-3 py-1.5 rounded text-xs font-semibold bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 transition-colors">Tinggi</button>
                        <button type="button" data-risk="sedang" class="risk-chip px-3 py-1.5 rounded text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition-colors">Sedang</button>
                        <button type="button" data-risk="rendah" class="risk-chip px-3 py-1.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-colors">Rendah</button>
                    </div>
                </div>

                <!-- Toggle Layer Peta -->
                <div class="bg-slate-50 border border-slate-200 rounded-md p-3">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-2">Kontrol Layer Peta</div>
                    <div class="grid grid-cols-2 gap-2 text-xs text-slate-700">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="toggle-zones" checked class="rounded text-red-700 focus:ring-red-700">
                            <span>Zona Banjir</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="toggle-roads" checked class="rounded text-red-700 focus:ring-red-700">
                            <span>Akses Jalan</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="toggle-assembly" checked class="rounded text-red-700 focus:ring-red-700">
                            <span>Titik Kumpul</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="toggle-route" checked class="rounded text-red-700 focus:ring-red-700">
                            <span>Rute Evakuasi</span>
                        </label>
                    </div>
                </div>

                <!-- Daftar Zona Banjir -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Daftar Zona Terdeteksi</span>
                        <span id="zone-list-count" class="text-[11px] font-semibold text-slate-600 bg-slate-100 border border-slate-200 px-2 py-0.5 rounded">Memuat...</span>
                    </div>
                    <div id="zone-list" class="space-y-2.5">
                        <div class="text-xs text-slate-400 text-center py-6">Memuat data zona banjir...</div>
                    </div>
                </div>
            </section>

            <!-- TAB 2: KALKULATOR RUTE AMAN / EVAKUASI BANJIR -->
            <section data-tab-panel="route" class="hidden space-y-4">
                <div class="bg-slate-50 border border-slate-200 border-l-4 border-l-sky-700 rounded-md p-3.5 text-xs text-slate-700">
                    <div class="font-semibold text-slate-900 mb-0.5">Navigasi Anti-Banjir (Algoritma Dijkstra)</div>
                    Pilih titik asal dan tujuan. Sistem otomatis menghindari ruas jalan yang memotong zona banjir aktif di database.
                </div>

                <form id="route-form" class="space-y-3">
                    <div>
                        <label for="route-from" class="block text-xs font-semibold text-slate-700 mb-1">Titik Asal Anda</label>
                        <select id="route-from" class="w-full rounded-md border-slate-300 text-sm py-2.5 px-3 focus:ring-slate-900 focus:border-slate-900">
                            @foreach ($nodes as $node)
                                <option value="{{ $node['id'] }}" @selected($node['id'] === 'asrama_putra')>{{ $node['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="route-to" class="block text-xs font-semibold text-slate-700 mb-1">Titik Tujuan / Evakuasi</label>
                        <select id="route-to" class="w-full rounded-md border-slate-300 text-sm py-2.5 px-3 focus:ring-slate-900 focus:border-slate-900">
                            <option value="nearest_safe" selected>Titik Kumpul Aman Terdekat (Otomatis)</option>
                            @foreach ($nodes as $node)
                                <option value="{{ $node['id'] }}">
                                    {{ $node['name'] }}{{ !empty($node['is_assembly']) ? ' [Titik Kumpul Aman]' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2 pt-1">
                        <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold py-2.5 px-4 rounded-md transition-colors">
                            Cari Rute Aman
                        </button>
                        <button type="button" id="btn-clear-route" class="px-3.5 py-2.5 rounded-md border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 text-sm font-medium transition-colors">
                            Reset
                        </button>
                    </div>
                </form>

                <!-- Hasil Kalkulasi Rute -->
                <div id="route-result" class="hidden space-y-3"></div>
            </section>

            <!-- TAB 3: TITIK KUMPUL EVAKUASI & STATUS AKSES JALAN -->
            <section data-tab-panel="evacuation" class="hidden space-y-5">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-[11px] font-semibold uppercase tracking-wider text-emerald-800">Rekomendasi Titik Kumpul Aman</h2>
                        <span class="text-[11px] font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded">5 Posko</span>
                    </div>
                    <div id="assembly-list" class="space-y-2.5">
                        <div class="text-xs text-slate-400">Memuat titik kumpul...</div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-[11px] font-semibold uppercase tracking-wider text-slate-600">Status Akses Jalan Kampus</h2>
                        <span id="road-summary-badge" class="text-[11px] font-medium text-slate-500">Memuat...</span>
                    </div>
                    <div id="road-status-list" class="space-y-2">
                        <div class="text-xs text-slate-400">Mengevaluasi status jalan...</div>
                    </div>
                </div>
            </section>
        </div>
    </aside>

    <!-- Area Peta OpenLayers -->
    <div class="relative flex-1 min-h-[540px] lg:min-h-0 bg-slate-200">
        <div id="map" class="w-full h-full"></div>

        <!-- Popup Spasial -->
        <div id="popup" class="hidden bg-white rounded-lg shadow-xl border border-slate-200 w-72 text-xs z-30 overflow-hidden">
            <div class="flex items-center justify-between px-3.5 py-2.5 bg-slate-950 text-white">
                <span id="popup-title" class="font-semibold truncate pr-2">Informasi Lokasi</span>
                <button type="button" id="popup-closer" class="text-slate-300 hover:text-white text-base leading-none px-1">&times;</button>
            </div>
            <div id="popup-content" class="p-3.5 space-y-2"></div>
        </div>

        <!-- Toolbar Mengambang Kanan Atas -->
        <div class="absolute top-4 right-4 flex items-center gap-2 z-20">
            <button type="button" id="btn-quick-evacuate"
                class="bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-3.5 py-2 rounded-md shadow-sm transition-colors flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span>Rute Evakuasi Cepat</span>
            </button>
            <button type="button" id="btn-reset-view"
                class="bg-white hover:bg-slate-50 text-slate-800 text-xs font-semibold px-3.5 py-2 rounded-md shadow-sm border border-slate-300 transition-colors">
                Pusatkan Tel-U
            </button>
        </div>

        <!-- Legenda Peta Mengambang -->
        <div class="absolute bottom-4 right-4 bg-white/95 backdrop-blur rounded-lg shadow-md border border-slate-200 p-3.5 text-[11px] z-20 max-w-[240px]">
            <div class="font-semibold text-slate-900 mb-2 pb-1.5 border-b border-slate-100">
                Legenda Peta
            </div>
            <div class="space-y-1.5 text-slate-700">
                <div class="flex items-center gap-2"><span class="w-3.5 h-3.5 rounded-sm bg-red-500/35 border-2 border-red-600 inline-block shrink-0"></span><span>Zona Risiko Tinggi</span></div>
                <div class="flex items-center gap-2"><span class="w-3.5 h-3.5 rounded-sm bg-amber-400/35 border-2 border-amber-500 inline-block shrink-0"></span><span>Zona Risiko Sedang</span></div>
                <div class="flex items-center gap-2"><span class="w-3.5 h-3.5 rounded-sm bg-emerald-400/30 border-2 border-emerald-600 inline-block shrink-0"></span><span>Zona Risiko Rendah</span></div>
                <div class="flex items-center gap-2"><span class="w-3.5 h-3.5 rounded-sm bg-emerald-700 border border-emerald-900 inline-block shrink-0"></span><span>Titik Kumpul Aman</span></div>
                <div class="flex items-center gap-2"><span class="w-4 h-1 bg-sky-700 inline-block rounded-sm shrink-0"></span><span>Rute Evakuasi Aman</span></div>
                <div class="flex items-center gap-2"><span class="w-4 h-0.5 border-b-2 border-dashed border-red-600 inline-block shrink-0"></span><span>Jalan Ditutup Banjir</span></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/map.js'])
@endpush
