@extends('layouts.siagakampus')

@section('title', 'SiagaKampus Tel-U — Sistem Informasi Mitigasi Banjir Kampus')

@section('content')
<div class="space-y-10">
    <!-- Hero Section -->
    <section class="bg-white border border-slate-200 rounded-lg overflow-hidden shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-7 p-7 sm:p-10 lg:p-12 flex flex-col justify-center">
                <div class="text-xs font-semibold uppercase tracking-widest text-red-700 mb-3">
                    Telkom University / Sistem Mitigasi Bencana
                </div>
                <h1 class="text-3xl sm:text-4xl font-bold text-slate-950 tracking-tight leading-tight">
                    Pemetaan Zona Banjir, Rute Evakuasi Aman &amp; Koordinasi Tim Lapangan.
                </h1>
                <p class="mt-4 text-sm sm:text-[15px] text-slate-600 leading-relaxed max-w-xl">
                    Platform terpadu untuk memantau titik genangan di sekitar Kampus Telkom University, menghitung rute alternatif bebas banjir secara otomatis, dan menugaskan petugas lapangan secara terukur.
                </p>
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('map.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-colors">
                        <span>Buka Peta &amp; Rute Aman</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                    <a href="{{ route('flood-dashboard.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-sm font-semibold transition-colors">
                        <span>Dashboard Monitoring</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 bg-slate-950 text-white p-7 sm:p-10 flex flex-col justify-between border-t lg:border-t-0 lg:border-l border-slate-800">
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-widest text-slate-400">
                        Cakupan Operasional
                    </div>
                    <h2 class="mt-2 text-lg font-semibold text-white">
                        Bandung Technoplex &amp; Sekitarnya
                    </h2>
                    <p class="mt-2 text-xs text-slate-400 leading-relaxed">
                        Integrasi data spasial poligon genangan dengan jaringan ruas jalan kampus untuk mendukung keputusan evakuasi cepat.
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-3">
                    <div class="border border-slate-800 bg-slate-900/80 rounded-md p-4">
                        <div class="text-xs text-slate-400 font-medium">Algoritma Rute</div>
                        <div class="mt-1 text-base font-bold text-white">Dijkstra GIS</div>
                    </div>
                    <div class="border border-slate-800 bg-slate-900/80 rounded-md p-4">
                        <div class="text-xs text-slate-400 font-medium">Titik Kumpul</div>
                        <div class="mt-1 text-base font-bold text-white">5 Posko Aman</div>
                    </div>
                    <div class="border border-slate-800 bg-slate-900/80 rounded-md p-4">
                        <div class="text-xs text-slate-400 font-medium">Pemetaan Area</div>
                        <div class="mt-1 text-base font-bold text-white">OpenLayers</div>
                    </div>
                    <div class="border border-slate-800 bg-slate-900/80 rounded-md p-4">
                        <div class="text-xs text-slate-400 font-medium">Pelaporan</div>
                        <div class="mt-1 text-base font-bold text-white">CSV &amp; Cetak PDF</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Modules Grid -->
    <section class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-widest text-slate-500">Modul Sistem</div>
                <h2 class="text-xl font-bold text-slate-950 tracking-tight mt-0.5">Akses Cepat Layanan SiagaKampus</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <a href="{{ route('map.index') }}" class="group bg-white border border-slate-200 hover:border-slate-400 rounded-lg p-6 flex flex-col justify-between transition-colors shadow-sm">
                <div>
                    <div class="w-10 h-10 rounded-md bg-slate-100 group-hover:bg-red-700 text-slate-800 group-hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-slate-950">Peta &amp; Rute Aman</h3>
                    <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                        Lihat zona genangan, status ruas jalan kampus, posko evakuasi, dan kalkulasi rute bebas banjir.
                    </p>
                </div>
                <div class="mt-5 text-xs font-semibold text-red-700 group-hover:translate-x-0.5 transition-transform">
                    Buka Peta &rarr;
                </div>
            </a>

            <a href="{{ route('zones.index') }}" class="group bg-white border border-slate-200 hover:border-slate-400 rounded-lg p-6 flex flex-col justify-between transition-colors shadow-sm">
                <div>
                    <div class="w-10 h-10 rounded-md bg-slate-100 group-hover:bg-red-700 text-slate-800 group-hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-slate-950">Manajemen Zona Banjir</h3>
                    <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                        Gambar dan perbarui poligon area banjir dengan klasifikasi risiko tinggi, sedang, dan rendah.
                    </p>
                </div>
                <div class="mt-5 text-xs font-semibold text-red-700 group-hover:translate-x-0.5 transition-transform">
                    Kelola Zona &rarr;
                </div>
            </a>

            <a href="{{ route('field-assignments.index') }}" class="group bg-white border border-slate-200 hover:border-slate-400 rounded-lg p-6 flex flex-col justify-between transition-colors shadow-sm">
                <div>
                    <div class="w-10 h-10 rounded-md bg-slate-100 group-hover:bg-red-700 text-slate-800 group-hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-slate-950">Tim Lapangan</h3>
                    <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                        Distribusikan instruksi evakuasi, alokasi peralatan inventaris, dan pantau progres petugas.
                    </p>
                </div>
                <div class="mt-5 text-xs font-semibold text-red-700 group-hover:translate-x-0.5 transition-transform">
                    Kelola Tim &rarr;
                </div>
            </a>

            <a href="{{ route('flood-dashboard.index') }}" class="group bg-white border border-slate-200 hover:border-slate-400 rounded-lg p-6 flex flex-col justify-between transition-colors shadow-sm">
                <div>
                    <div class="w-10 h-10 rounded-md bg-slate-100 group-hover:bg-red-700 text-slate-800 group-hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-slate-950">Monitoring &amp; Rekap</h3>
                    <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                        Ringkasan tingkat siaga kampus, beban kerja petugas, ruas terdampak, serta ekspor laporan.
                    </p>
                </div>
                <div class="mt-5 text-xs font-semibold text-red-700 group-hover:translate-x-0.5 transition-transform">
                    Lihat Rekap &rarr;
                </div>
            </a>
        </div>
    </section>
</div>
@endsection
