@extends('layouts.admintemp')

@section('title', 'Inventaris Alat Bencana')
@section('header', 'Manajemen Inventaris Alat Penanggulangan Banjir (PBI-12)')

@section('content')
@php
    $fieldBase = 'block w-full rounded-lg border-0 bg-white py-2.5 text-sm text-gray-800 ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-300';

    $totalLokasi = $inventories->count();
    $totalUnit   = $inventories->sum(fn ($inv) => $inv->items->sum('jumlah'));
    $totalJenis  = $inventories->flatMap(fn ($inv) => $inv->items->pluck('atribut'))->unique()->count();

    $summary = [
        ['label' => 'Lokasi tercatat',  'value' => $totalLokasi, 'desc' => 'Titik penyimpanan alat',     'iconBox' => 'bg-indigo-100/70 text-indigo-500',
         'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />'],
        ['label' => 'Total unit alat',  'value' => $totalUnit,   'desc' => 'Jumlah seluruh stok',        'iconBox' => 'bg-emerald-100/70 text-emerald-500',
         'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />'],
        ['label' => 'Jenis atribut',    'value' => $totalJenis,  'desc' => 'Ragam alat yang tersedia',   'iconBox' => 'bg-amber-100/70 text-amber-500',
         'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />'],
    ];
@endphp

<div class="space-y-6">

    <!-- PAGE HEADER -->
    <div>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Inventaris Alat Bencana</h1>
            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-600 ring-1 ring-inset ring-indigo-500/10">
                PBI-12
            </span>
        </div>
        <p class="mt-1.5 text-sm text-gray-500">
            Catat lokasi penyimpanan dan stok alat penanggulangan banjir di seluruh kampus.
        </p>
    </div>

    <!-- FLASH MESSAGE (hapus bagian ini jika layout sudah menampilkannya) -->
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl bg-emerald-50/70 p-4 ring-1 ring-inset ring-emerald-500/10" role="status">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <p class="text-sm font-medium text-emerald-700">{{ session('success') }}</p>
        </div>
    @endif

    <!-- RINGKASAN -->
    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach($summary as $s)
            <div class="rounded-xl border border-gray-200/70 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-sm font-medium text-gray-500">{{ $s['label'] }}</dt>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $s['iconBox'] }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">{!! $s['icon'] !!}</svg>
                    </span>
                </div>
                <dd class="mt-3 text-3xl font-semibold tracking-tight text-gray-800">{{ $s['value'] }}</dd>
                <p class="mt-1 text-xs text-gray-500">{{ $s['desc'] }}</p>
            </div>
        @endforeach
    </dl>

    <!-- FORM TAMBAH PERALATAN -->
    <section class="rounded-xl border border-gray-200/70 bg-white shadow-sm">
        <header class="border-b border-gray-200/70 px-5 py-4">
            <h2 class="text-base font-semibold text-gray-800">Tambah peralatan baru</h2>
            <p class="mt-0.5 text-sm text-gray-500">Isi lokasi, koordinat, serta jenis dan jumlah alat.</p>
        </header>

        <form action="{{ route('admin.inventories.store') }}" method="POST" class="grid grid-cols-1 gap-x-4 gap-y-5 p-5 md:grid-cols-12">
            @csrf

            <!-- Lokasi -->
            <div class="md:col-span-6">
                <label for="lokasi" class="block text-sm font-medium text-gray-800">Nama lokasi</label>
                <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" required maxlength="150"
                       placeholder="Contoh: Gedung Rektorat Lantai 1"
                       class="{{ $fieldBase }} mt-1.5 px-3.5 @error('lokasi') ring-rose-200 @else ring-gray-200 @enderror">
                @error('lokasi')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jenis lokasi -->
            <div class="md:col-span-3">
                <label for="location_type" class="block text-sm font-medium text-gray-800">Jenis lokasi</label>
                <select id="location_type" name="location_type" required
                        class="{{ $fieldBase }} mt-1.5 pl-3.5 pr-9 @error('location_type') ring-rose-200 @else ring-gray-200 @enderror">
                    <option value="gedung" {{ old('location_type') === 'gedung' ? 'selected' : '' }}>Gedung</option>
                    <option value="taman" {{ old('location_type') === 'taman' ? 'selected' : '' }}>Taman</option>
                    <option value="lapangan" {{ old('location_type') === 'lapangan' ? 'selected' : '' }}>Lapangan</option>
                </select>
                @error('location_type')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Atribut -->
            <div class="md:col-span-3">
                <label for="atribut" class="block text-sm font-medium text-gray-800">Atribut alat</label>
                <select id="atribut" name="atribut" required
                        class="{{ $fieldBase }} mt-1.5 pl-3.5 pr-9 @error('atribut') ring-rose-200 @else ring-gray-200 @enderror">
                    @foreach($atributList ?? \App\Models\Inventory::ATRIBUT_LIST as $atribut)
                        <option value="{{ $atribut }}" {{ old('atribut') === $atribut ? 'selected' : '' }}>{{ $atribut }}</option>
                    @endforeach
                </select>
                @error('atribut')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Latitude -->
            <div class="md:col-span-4">
                <label for="latitude" class="block text-sm font-medium text-gray-800">Latitude</label>
                <input type="number" id="latitude" name="latitude" value="{{ old('latitude') }}" required step="any"
                       placeholder="-6.9733"
                       class="{{ $fieldBase }} mt-1.5 px-3.5 font-mono @error('latitude') ring-rose-200 @else ring-gray-200 @enderror">
                @error('latitude')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Longitude -->
            <div class="md:col-span-4">
                <label for="longitude" class="block text-sm font-medium text-gray-800">Longitude</label>
                <input type="number" id="longitude" name="longitude" value="{{ old('longitude') }}" required step="any"
                       placeholder="107.6312"
                       class="{{ $fieldBase }} mt-1.5 px-3.5 font-mono @error('longitude') ring-rose-200 @else ring-gray-200 @enderror">
                @error('longitude')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jumlah -->
            <div class="md:col-span-4">
                <label for="jumlah" class="block text-sm font-medium text-gray-800">Jumlah</label>
                <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" required min="1"
                       placeholder="Contoh: 10"
                       class="{{ $fieldBase }} mt-1.5 px-3.5 @error('jumlah') ring-rose-200 @else ring-gray-200 @enderror">
                @error('jumlah')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @else
                    <p class="mt-1.5 text-xs text-gray-500">Minimal 1 unit.</p>
                @enderror
            </div>

            <!-- Aksi -->
            <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5 md:col-span-12">
                <button type="reset"
                        class="rounded-lg bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-600 ring-1 ring-inset ring-gray-200 hover:bg-gray-50">
                    Kosongkan
                </button>
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-indigo-100 px-4 py-2.5 text-sm font-semibold text-indigo-700 hover:bg-indigo-200/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-300">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Simpan atribut
                </button>
            </div>
        </form>
    </section>

    <!-- TABEL INVENTARIS -->
    <section class="overflow-hidden rounded-xl border border-gray-200/70 bg-white shadow-sm">
        <header class="flex items-center justify-between gap-3 border-b border-gray-200/70 px-5 py-4">
            <div>
                <h2 class="text-base font-semibold text-gray-800">Daftar inventaris</h2>
                <p class="mt-0.5 text-sm text-gray-500">Lokasi penyimpanan beserta atribut dan stok alatnya.</p>
            </div>
            <span class="inline-flex shrink-0 items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 ring-1 ring-inset ring-gray-200">
                {{ $totalLokasi }} lokasi
            </span>
        </header>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-600">
                <thead class="border-b border-gray-200/70 bg-gray-50/70 text-xs font-semibold text-gray-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">Lokasi</th>
                        <th scope="col" class="px-5 py-3">Jenis</th>
                        <th scope="col" class="px-5 py-3">Koordinat</th>
                        <th scope="col" class="px-5 py-3">Atribut &amp; stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($inventories as $inventory)
                        <tr class="transition hover:bg-gray-50">
                            <!-- Lokasi -->
                            <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-800">{{ $inventory->lokasi }}</td>

                            <!-- Jenis -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium capitalize text-gray-700">
                                    {{ $inventory->location_type }}
                                </span>
                            </td>

                            <!-- Koordinat -->
                            <td class="whitespace-nowrap px-5 py-4 font-mono text-xs text-gray-500">
                                {{ number_format((float) $inventory->latitude, 7) }}, {{ number_format((float) $inventory->longitude, 7) }}
                            </td>

                            <!-- Atribut & stok -->
                            <td class="min-w-[16rem] px-5 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($inventory->items as $item)
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-indigo-50/80 px-2 py-1 text-xs font-medium text-indigo-600 ring-1 ring-inset ring-indigo-500/10">
                                            {{ $item->atribut }}
                                            <span class="rounded bg-white px-1.5 py-px font-semibold text-indigo-600 ring-1 ring-inset ring-indigo-500/10">{{ $item->jumlah }}</span>
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400">Belum ada atribut</span>
                                    @endforelse
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-14">
                                <div class="mx-auto max-w-sm text-center">
                                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                        </svg>
                                    </span>
                                    <p class="mt-4 text-sm font-semibold text-gray-800">Belum ada inventaris</p>
                                    <p class="mt-1 text-sm text-gray-500">Gunakan form di atas untuk mencatat peralatan pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection