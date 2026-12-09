@extends('layouts.admintemp')

@section('title', 'Verifikasi Laporan Masuk (PBI-05)')
@section('page_category', 'Verifikasi & Laporan')
@section('page_title', 'Daftar Laporan Banjir')

@section('content')
@php
    // Konfigurasi status: dipakai untuk kartu statistik dan pill filter agar selalu sinkron.
    // Class ditulis lengkap (bukan dirangkai) supaya terbaca oleh Tailwind JIT.
    $statuses = [
        ['key' => 'Pending',  'stat' => 'pending',  'label' => 'Pending',  'desc' => 'Menunggu verifikasi',
         'icon' => 'fa-clock-rotate-left', 'num' => 'text-amber-600',   'iconBox' => 'bg-amber-50 text-amber-600',
         'ring' => 'ring-2 ring-amber-500',   'pillOn' => 'bg-amber-600 text-white',   'pillOff' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20 hover:bg-amber-100'],
        ['key' => 'Verified', 'stat' => 'verified', 'label' => 'Verified', 'desc' => 'Valid & siap diproses',
         'icon' => 'fa-circle-check',      'num' => 'text-sky-600',     'iconBox' => 'bg-sky-50 text-sky-600',
         'ring' => 'ring-2 ring-sky-500',     'pillOn' => 'bg-sky-600 text-white',     'pillOff' => 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-600/20 hover:bg-sky-100'],
        ['key' => 'Handling', 'stat' => 'handling', 'label' => 'Handling', 'desc' => 'Sedang ditangani',
         'icon' => 'fa-person-running',    'num' => 'text-indigo-600',  'iconBox' => 'bg-indigo-50 text-indigo-600',
         'ring' => 'ring-2 ring-indigo-500',  'pillOn' => 'bg-indigo-600 text-white',  'pillOff' => 'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-600/20 hover:bg-indigo-100'],
        ['key' => 'Resolved', 'stat' => 'resolved', 'label' => 'Resolved', 'desc' => 'Penanganan selesai',
         'icon' => 'fa-check-double',      'num' => 'text-emerald-600', 'iconBox' => 'bg-emerald-50 text-emerald-600',
         'ring' => 'ring-2 ring-emerald-500', 'pillOn' => 'bg-emerald-600 text-white', 'pillOff' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20 hover:bg-emerald-100'],
        ['key' => 'Rejected', 'stat' => 'rejected', 'label' => 'Rejected', 'desc' => 'Ditolak / tidak valid',
         'icon' => 'fa-ban',               'num' => 'text-rose-600',    'iconBox' => 'bg-rose-50 text-rose-600',
         'ring' => 'ring-2 ring-rose-500',    'pillOn' => 'bg-rose-600 text-white',    'pillOff' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20 hover:bg-rose-100'],
    ];
    $fieldBase = 'block w-full rounded-lg border-0 bg-white py-2.5 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600';
@endphp

<div class="space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Verifikasi Laporan Masuk</h1>
            </div>
            <p class="mt-1.5 text-sm text-gray-500">
                Validasi dan alokasikan tindak lanjut laporan genangan air dari sivitas akademika secara real-time.
            </p>
        </div>

        <a href="{{ route('admin.reports.create') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Input laporan manual</span>
        </a>
    </div>

    <!-- STATISTIK RINGKASAN -->
    <dl class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
        <!-- Total -->
        <a href="{{ route('admin.reports.index') }}"
           class="group rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition hover:border-gray-300 {{ !request('status') || request('status') === 'all' ? 'ring-2 ring-gray-900' : '' }}">
            <div class="flex items-center justify-between gap-2">
                <dt class="text-sm font-medium text-gray-500">Total</dt>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-600">
                    <i class="fa-solid fa-list-check"></i>
                </span>
            </div>
            <dd class="mt-3 text-2xl font-semibold tracking-tight text-gray-900">{{ $stats['total'] }}</dd>
            <p class="mt-1 text-xs text-gray-500">Semua laporan tercatat</p>
        </a>

        @foreach($statuses as $s)
            <a href="{{ route('admin.reports.index', ['status' => $s['key']]) }}"
               class="group rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition hover:border-gray-300 {{ request('status') === $s['key'] ? $s['ring'] : '' }}">
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-sm font-medium text-gray-500">{{ $s['label'] }}</dt>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs {{ $s['iconBox'] }}">
                        <i class="fa-solid {{ $s['icon'] }}"></i>
                    </span>
                </div>
                <dd class="mt-3 text-2xl font-semibold tracking-tight {{ $s['num'] }}">{{ $stats[$s['stat']] }}</dd>
                <p class="mt-1 text-xs text-gray-500">{{ $s['desc'] }}</p>
            </a>
        @endforeach
    </dl>

    <!-- FILTER & SEARCH BAR -->
    <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
        <!-- Status pills -->
        <div class="flex items-center gap-2 overflow-x-auto border-b border-gray-200 px-5 py-4 text-xs">
            <span class="shrink-0 pr-2 text-sm font-medium text-gray-500">Filter status</span>

            <a href="{{ route('admin.reports.index', array_merge(request()->except(['status', 'page']), ['status' => 'all'])) }}"
               class="shrink-0 rounded-full px-3 py-1.5 font-medium transition {{ !request('status') || request('status') === 'all' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 ring-1 ring-inset ring-gray-200 hover:bg-gray-200' }}">
                Semua ({{ $stats['total'] }})
            </a>

            @foreach($statuses as $s)
                <a href="{{ route('admin.reports.index', array_merge(request()->except(['status', 'page']), ['status' => $s['key']])) }}"
                   class="shrink-0 rounded-full px-3 py-1.5 font-medium transition {{ request('status') === $s['key'] ? $s['pillOn'] : $s['pillOff'] }}">
                    {{ $s['label'] }} ({{ $stats[$s['stat']] }})
                </a>
            @endforeach
        </div>

        <!-- Form pencarian & parameter filter -->
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 gap-3 p-5 md:grid-cols-12">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <!-- Keyword -->
            <div class="relative md:col-span-5">
                <label for="q" class="sr-only">Cari laporan</label>
                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                <input type="text" id="q" name="q" value="{{ request('q') }}"
                       placeholder="Cari ID (LP-XXXX), pelapor, lokasi, atau deskripsi"
                       class="{{ $fieldBase }} pl-10 pr-3.5">
            </div>

            <!-- Kategori -->
            <div class="md:col-span-3">
                <label for="category" class="sr-only">Kategori</label>
                <select id="category" name="category" class="{{ $fieldBase }} pl-3.5 pr-9">
                    <option value="all">Semua kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tanggal -->
            <div class="md:col-span-2">
                <label for="date" class="sr-only">Tanggal kejadian</label>
                <input type="date" id="date" name="date" value="{{ request('date') }}" class="{{ $fieldBase }} px-3.5">
            </div>

            <!-- Aksi -->
            <div class="flex items-center gap-2 md:col-span-2">
                <button type="submit" title="Terapkan filter"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    <i class="fa-solid fa-filter text-xs"></i>
                    <span>Filter</span>
                </button>
                @if(request()->hasAny(['q', 'category', 'date', 'status']))
                    <a href="{{ route('admin.reports.index') }}" title="Reset filter"
                       class="inline-flex items-center justify-center rounded-lg bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- TABEL DAFTAR LAPORAN -->
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-600">
                <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold text-gray-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">ID laporan</th>
                        <th scope="col" class="px-5 py-3">Pelapor</th>
                        <th scope="col" class="px-5 py-3">Titik &amp; zona lokasi</th>
                        <th scope="col" class="px-5 py-3 text-center">Bukti foto</th>
                        <th scope="col" class="px-5 py-3">Kategori &amp; air</th>
                        <th scope="col" class="px-5 py-3">Waktu kirim</th>
                        <th scope="col" class="px-5 py-3 text-center">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($reports as $report)
                        <tr class="transition hover:bg-gray-50">
                            <!-- ID -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 font-mono text-xs font-semibold text-gray-700 ring-1 ring-inset ring-gray-200">
                                    {{ $report->code }}
                                </span>
                            </td>

                            <!-- Pelapor -->
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-900">{{ $report->user->name ?? 'Anonim' }}</div>
                                <div class="mt-1 flex items-center gap-2 text-xs text-gray-500">
                                    <span class="inline-flex items-center rounded-md bg-gray-100 px-1.5 py-0.5 font-medium text-gray-600">
                                        {{ $report->user->role ?? 'Warga Tel-U' }}
                                    </span>
                                    <span>{{ $report->user->phone ?? '-' }}</span>
                                </div>
                            </td>

                            <!-- Lokasi -->
                            <td class="max-w-xs px-5 py-4">
                                <div class="truncate font-medium text-gray-900" title="{{ $report->title }}">{{ $report->title }}</div>
                                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-gray-500">
                                    @if($report->zone)
                                        <span class="inline-flex items-center gap-1 rounded-md bg-rose-50 px-1.5 py-0.5 font-medium text-rose-700 ring-1 ring-inset ring-rose-600/20">
                                            <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                                            {{ $report->zone->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">Luar zona terpetakan</span>
                                    @endif

                                    @if($report->latitude && $report->longitude)
                                        <span class="font-mono text-gray-400" title="Koordinat GPS">
                                            {{ number_format($report->latitude, 4) }}, {{ number_format($report->longitude, 4) }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Foto -->
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <img src="{{ $report->photo_url }}" alt="Foto {{ $report->code }}"
                                     class="mx-auto h-12 w-12 cursor-pointer rounded-lg object-cover ring-1 ring-inset ring-gray-200 transition hover:scale-105">
                            </td>

                            <!-- Kategori & air -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700">
                                    {{ $report->category }}
                                </span>
                                <div class="mt-1.5">
                                    @php $water = $report->water_level_info; @endphp
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-xs font-medium {{ $water['badge_class'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $water['dot_class'] }}"></span>
                                        {{ $water['short'] }}
                                    </span>
                                </div>
                            </td>

                            <!-- Waktu -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $report->created_at->translatedFormat('d M Y') }}</div>
                                <div class="mt-0.5 text-xs text-gray-500">{{ $report->created_at->format('H:i') }} WIB</div>
                            </td>

                            <!-- Status -->
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                @php $badge = $report->status_badge; @endphp
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $badge['badge_class'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $badge['dot_class'] }}"></span>
                                    {{ $badge['pill'] }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.reports.show', $report) }}" title="Tinjau detail laporan"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                        <span>Tinjau</span>
                                    </a>

                                    <a href="{{ route('admin.reports.edit', $report) }}" title="Koreksi data laporan"
                                       class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>

                                    <form action="{{ route('admin.reports.destroy', $report) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan {{ $report->code }}? Aksi ini akan dicatat ke audit log.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus laporan"
                                                class="rounded-lg p-2 text-gray-400 transition hover:bg-rose-50 hover:text-rose-600">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-14">
                                <div class="mx-auto max-w-sm text-center">
                                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-xl text-gray-400">
                                        <i class="fa-solid fa-inbox"></i>
                                    </span>
                                    <p class="mt-4 text-sm font-semibold text-gray-900">Tidak ada laporan yang sesuai</p>
                                    <p class="mt-1 text-sm text-gray-500">Ubah kata kunci pencarian atau filter status di atas.</p>
                                    <a href="{{ route('admin.reports.index') }}"
                                       class="mt-4 inline-flex items-center rounded-lg bg-white px-3 py-1.5 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                        Reset semua filter
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($reports->hasPages())
            <div class="border-t border-gray-200 bg-white px-5 py-3">
                {{ $reports->links() }}
            </div>
        @endif
    </section>

</div>
@endsection