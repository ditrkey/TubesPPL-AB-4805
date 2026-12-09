@extends('layouts.siagakampus')

@section('title', 'Dashboard Monitoring & Rekap Banjir — SiagaKampus Tel-U')

@section('content')
@php
    $alertLevel = $zoneStats['tinggi'] > 0
        ? ['label' => 'SIAGA TINGGI', 'desc' => 'Terdapat ' . $zoneStats['tinggi'] . ' zona banjir risiko tinggi dan ' . $roadStats['ditutup'] . ' ruas jalan kampus ditutup sementara.', 'accent' => 'border-l-red-600 bg-slate-950 text-white', 'badge' => 'bg-red-700 text-white']
        : ($zoneStats['sedang'] > 0
            ? ['label' => 'WASPADA GENANGAN', 'desc' => 'Terdapat ' . $zoneStats['sedang'] . ' zona genangan sedang. Harap perhatikan rute alternatif kampus.', 'accent' => 'border-l-amber-500 bg-slate-950 text-white', 'badge' => 'bg-amber-600 text-white']
            : ['label' => 'KAMPUS AMAN', 'desc' => 'Tidak ada zona banjir risiko tinggi maupun sedang saat ini.', 'accent' => 'border-l-emerald-600 bg-slate-950 text-white', 'badge' => 'bg-emerald-700 text-white']);
    $completionRate = $teamStats['total'] > 0 ? round(($teamStats['completed'] / $teamStats['total']) * 100) : 0;
@endphp

<div class="space-y-6">
    <!-- Header Cetak Khusus Print -->
    <div class="hidden print:block border-b-2 border-slate-900 pb-3 mb-4">
        <div class="text-xl font-bold">LAPORAN MONITORING ZONA BANJIR, RUTE AKSES &amp; TIM LAPANGAN</div>
        <div class="text-xs text-slate-600">SiagaKampus Telkom University | Dicetak pada {{ now()->format('d M Y, H:i') }} WIB</div>
    </div>

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-5 border-b border-slate-200 print:hidden">
        <div>
            <div class="text-[11px] font-semibold uppercase tracking-widest text-red-700 mb-1">
                PBI 02, 07, 08 / Rekap &amp; Pelaporan
            </div>
            <h1 class="text-2xl font-bold text-slate-950 tracking-tight">Dashboard Monitoring &amp; Rekap Banjir</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ringkasan kondisi zona banjir, status akses jalan kampus, titik kumpul evakuasi, dan kinerja tim lapangan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="window.print()" class="px-4 py-2 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-xs sm:text-sm font-semibold text-slate-800 transition-colors">
                Cetak / Simpan PDF
            </button>
            <a href="{{ route('flood-dashboard.export.csv') }}" class="px-4 py-2 rounded-md bg-emerald-700 hover:bg-emerald-800 text-xs sm:text-sm font-semibold text-white transition-colors">
                Ekspor Laporan (CSV)
            </a>
        </div>
    </div>

    <!-- Banner Status Kesiapsiagaan Kampus -->
    <div class="rounded-lg border border-slate-800 border-l-4 {{ $alertLevel['accent'] }} p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold tracking-wider uppercase {{ $alertLevel['badge'] }}">
                    STATUS: {{ $alertLevel['label'] }}
                </span>
                <span class="text-xs text-slate-400 tabular-nums">Diperbarui {{ now()->format('d M Y, H:i') }} WIB</span>
            </div>
            <p class="text-sm sm:text-[15px] font-medium text-slate-100">{{ $alertLevel['desc'] }}</p>
        </div>
        <div class="flex items-center gap-2 shrink-0 print:hidden">
            <a href="{{ route('map.index') }}" class="px-4 py-2 rounded-md bg-white text-slate-950 hover:bg-slate-100 text-xs font-semibold transition-colors">
                Buka Peta Rute Aman
            </a>
            <a href="{{ route('field-assignments.index') }}" class="px-4 py-2 rounded-md bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold border border-slate-700 transition-colors">
                Kelola Tim Lapangan
            </a>
        </div>
    </div>

    <!-- 4 Kartu Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-slate-900 p-5 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Zona Banjir Aktif</div>
            <div class="text-3xl font-bold text-slate-950 mt-1 tabular-nums">{{ $zoneStats['total'] }}</div>
            <div class="mt-2.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-slate-500">
                <span class="text-red-700 font-semibold">{{ $zoneStats['tinggi'] }} Tinggi</span>
                <span class="text-slate-300">|</span>
                <span class="text-amber-700 font-semibold">{{ $zoneStats['sedang'] }} Sedang</span>
                <span class="text-slate-300">|</span>
                <span class="text-emerald-700 font-semibold">{{ $zoneStats['rendah'] }} Rendah</span>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-red-600 p-5 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Akses Jalan Kampus</div>
            <div class="text-3xl font-bold text-red-700 mt-1 tabular-nums">{{ $roadStats['ditutup'] }} <span class="text-sm font-medium text-slate-500">ditutup</span></div>
            <div class="mt-2.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-slate-500">
                <span class="text-amber-700 font-semibold">{{ $roadStats['hati_hati'] }} Waspada</span>
                <span class="text-slate-300">|</span>
                <span class="text-emerald-700 font-semibold">{{ $roadStats['aman'] }} Aman</span>
                <span>({{ $roadStats['total'] }} ruas)</span>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-sky-700 p-5 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Penugasan Tim Lapangan</div>
            <div class="text-3xl font-bold text-sky-700 mt-1 tabular-nums">{{ $teamStats['total'] }}</div>
            <div class="mt-2.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-slate-500">
                <span class="text-amber-700 font-semibold">{{ $teamStats['pending'] }} Pending</span>
                <span class="text-slate-300">|</span>
                <span class="text-sky-700 font-semibold">{{ $teamStats['in_progress'] }} Aktif</span>
                <span class="text-slate-300">|</span>
                <span class="text-emerald-700 font-semibold">{{ $teamStats['completed'] }} Selesai</span>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 border-t-2 border-t-emerald-600 p-5 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Penyelesaian Tugas Tim</div>
            <div class="text-3xl font-bold text-emerald-700 mt-1 tabular-nums">{{ $completionRate }}%</div>
            <div class="w-full h-1.5 bg-slate-100 rounded-sm overflow-hidden mt-3">
                <div class="h-full bg-emerald-600 rounded-sm transition-all" style="width: {{ $completionRate }}%"></div>
            </div>
        </div>
    </div>

    <!-- Distribusi Risiko & Beban Kerja Tim -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Proporsi Risiko Zona Banjir -->
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-950">Sebaran Risiko Zona Banjir</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Distribusi tingkat bahaya genangan aktif di area kampus.</p>
                </div>
                <a href="{{ route('zones.export.csv') }}" class="text-xs text-red-700 hover:underline font-semibold print:hidden">Unduh CSV</a>
            </div>
            @php
                $totalZ = max(1, $zoneStats['total']);
                $pctTinggi = round(($zoneStats['tinggi'] / $totalZ) * 100);
                $pctSedang = round(($zoneStats['sedang'] / $totalZ) * 100);
                $pctRendah = round(($zoneStats['rendah'] / $totalZ) * 100);
            @endphp
            <div class="space-y-3.5">
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-red-700">Risiko Tinggi (Akses Ditutup)</span>
                        <span class="tabular-nums text-slate-700">{{ $zoneStats['tinggi'] }} zona ({{ $pctTinggi }}%)</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-sm overflow-hidden">
                        <div class="h-full bg-red-600 rounded-sm" style="width: {{ $pctTinggi }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-amber-700">Risiko Sedang (Waspada Genangan)</span>
                        <span class="tabular-nums text-slate-700">{{ $zoneStats['sedang'] }} zona ({{ $pctSedang }}%)</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-sm overflow-hidden">
                        <div class="h-full bg-amber-500 rounded-sm" style="width: {{ $pctSedang }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-emerald-700">Risiko Rendah (Genangan Ringan)</span>
                        <span class="tabular-nums text-slate-700">{{ $zoneStats['rendah'] }} zona ({{ $pctRendah }}%)</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-sm overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-sm" style="width: {{ $pctRendah }}%"></div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-2.5">Titik Kumpul Evakuasi Siaga</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach ($assemblyPoints as $pt)
                        <div class="p-3 rounded-md border border-slate-200 border-l-4 border-l-emerald-600 bg-slate-50/70 text-xs">
                            <div class="font-semibold text-slate-900">{{ $pt['name'] }}</div>
                            <div class="text-[11px] text-emerald-800 mt-0.5">{{ $pt['status_label'] }} | Kap. {{ $pt['capacity'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Beban Kerja Petugas Lapangan -->
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-950">Rekap Kinerja Petugas Tim Lapangan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Distribusi tugas per petugas berdasarkan status progres.</p>
                </div>
                <a href="{{ route('field-assignments.export.csv') }}" class="text-xs text-red-700 hover:underline font-semibold print:hidden">Unduh CSV</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-3 py-3 font-semibold">Petugas</th>
                            <th class="px-3 py-3 text-center font-semibold">Pending</th>
                            <th class="px-3 py-3 text-center font-semibold">Aktif</th>
                            <th class="px-3 py-3 text-center font-semibold">Selesai</th>
                            <th class="px-3 py-3 text-center font-semibold">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($officerWorkload as $w)
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-3">
                                    <div class="font-semibold text-slate-900">{{ $w->name }}</div>
                                    <div class="text-[11px] text-slate-400 tabular-nums">{{ $w->phone }}</div>
                                </td>
                                <td class="px-3 py-3 text-center font-semibold text-amber-700 tabular-nums">{{ $w->pending_count }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-sky-700 tabular-nums">{{ $w->progress_count }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-emerald-700 tabular-nums">{{ $w->completed_count }}</td>
                                <td class="px-3 py-3 text-center font-bold text-slate-950 tabular-nums">{{ $w->total }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-8 text-center text-slate-400">Belum ada penugasan tim lapangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Ruas Jalan Terdampak Banjir -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-950">Ruas Jalan Terdampak &amp; Pengalihan Rute</h2>
                <p class="text-xs text-slate-500 mt-0.5">Dievaluasi otomatis dari perpotongan poligon zona banjir aktif terhadap jaringan jalan kampus.</p>
            </div>
            <a href="{{ route('map.index') }}" class="text-xs font-semibold text-red-700 hover:underline print:hidden">Buka Peta Rute Aman &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama Ruas Jalan</th>
                        <th class="px-4 py-3.5 font-semibold">Panjang</th>
                        <th class="px-4 py-3.5 font-semibold">Status Akses</th>
                        <th class="px-5 py-3.5 font-semibold">Zona Banjir Penyebab</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                        $impactedRoads = array_filter($roads, fn($r) => $r['status'] !== 'aman');
                    @endphp
                    @forelse ($impactedRoads as $road)
                        @php
                            $rClass = $road['status'] === 'ditutup'
                                ? 'bg-red-50 text-red-800 border border-red-200'
                                : 'bg-amber-50 text-amber-800 border border-amber-200';
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $road['name'] }}</td>
                            <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap tabular-nums">{{ $road['distance_m'] }} m</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded font-semibold {{ $rClass }}">{{ $road['status_label'] }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">
                                {{ implode(', ', array_column($road['affected_zones'], 'name')) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-emerald-700 font-semibold">Seluruh ruas jalan kampus saat ini aman dilalui!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
