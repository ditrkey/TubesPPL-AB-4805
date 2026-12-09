@extends('layouts.admintemp')

@section('title', 'Editor Zona Rawan')
@section('header', 'Manajemen Zona Rawan Banjir Kampus (PBI-02)')

@section('content')
@php
    $fieldBase = 'block w-full rounded-lg border-0 bg-white py-2.5 text-sm text-gray-900 ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600';

    // Ringkasan jumlah zona per tingkat risiko
    $riskSummary = [
        ['key' => 'tinggi', 'label' => 'Risiko tinggi', 'desc' => 'Perlu pemantauan ketat', 'num' => 'text-rose-600',    'iconBox' => 'bg-rose-50 text-rose-600'],
        ['key' => 'sedang', 'label' => 'Risiko sedang', 'desc' => 'Siaga saat hujan deras', 'num' => 'text-amber-600',   'iconBox' => 'bg-amber-50 text-amber-600'],
        ['key' => 'rendah', 'label' => 'Risiko rendah', 'desc' => 'Relatif aman',           'num' => 'text-emerald-600', 'iconBox' => 'bg-emerald-50 text-emerald-600'],
    ];
@endphp

<div class="space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Zona Rawan Banjir</h1>
                <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                    PBI-02
                </span>
            </div>
            <p class="mt-1.5 text-sm text-gray-500">
                Tambah zona baru dan atur tingkat risikonya untuk seluruh area kampus.
            </p>
        </div>
    </div>

    <!-- FLASH MESSAGE (hapus bagian ini jika layout sudah menampilkannya) -->
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl bg-emerald-50 p-4 ring-1 ring-inset ring-emerald-600/20" role="status">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
        </div>
    @endif

    <!-- RINGKASAN RISIKO -->
    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach($riskSummary as $r)
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-sm font-medium text-gray-500">{{ $r['label'] }}</dt>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $r['iconBox'] }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                    </span>
                </div>
                <dd class="mt-3 text-3xl font-semibold tracking-tight {{ $r['num'] }}">{{ $zones->where('risk_level', $r['key'])->count() }}</dd>
                <p class="mt-1 text-xs text-gray-500">{{ $r['desc'] }}</p>
            </div>
        @endforeach
    </dl>

    <!-- FORM TAMBAH ZONA -->
    <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
        <header class="border-b border-gray-200 px-5 py-4">
            <h2 class="text-base font-semibold text-gray-900">Tambah zona baru</h2>
            <p class="mt-0.5 text-sm text-gray-500">Isi nama, tingkat risiko, dan deskripsi singkat zona.</p>
        </header>

        <form action="{{ route('admin.zones.store') }}" method="POST" class="grid grid-cols-1 gap-x-4 gap-y-5 p-5 md:grid-cols-12">
            @csrf

            <!-- Nama -->
            <div class="md:col-span-8">
                <label for="name" class="block text-sm font-medium text-gray-900">Nama zona</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       placeholder="Contoh: Parkiran Gedung Rektorat"
                       class="{{ $fieldBase }} mt-1.5 px-3.5 @error('name') ring-rose-300 @else ring-gray-300 @enderror">
                @error('name')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Risiko -->
            <div class="md:col-span-4">
                <label for="risk_level" class="block text-sm font-medium text-gray-900">Tingkat risiko</label>
                <select id="risk_level" name="risk_level" required
                        class="{{ $fieldBase }} mt-1.5 pl-3.5 pr-9 @error('risk_level') ring-rose-300 @else ring-gray-300 @enderror">
                    <option value="rendah" {{ old('risk_level') === 'rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="sedang" {{ old('risk_level', 'sedang') === 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="tinggi" {{ old('risk_level') === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                </select>
                @error('risk_level')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-12">
                <label for="description" class="block text-sm font-medium text-gray-900">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                          placeholder="Jelaskan kondisi zona, misalnya titik genangan atau jalur evakuasi terdekat"
                          class="{{ $fieldBase }} mt-1.5 px-3.5 @error('description') ring-rose-300 @else ring-gray-300 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @else
                    <p class="mt-1.5 text-xs text-gray-500">Deskripsi tampil di tabel daftar zona.</p>
                @enderror
            </div>

            <!-- Aksi -->
            <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5 md:col-span-12">
                <button type="reset"
                        class="rounded-lg bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    Kosongkan
                </button>
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Simpan zona
                </button>
            </div>
        </form>
    </section>

    <!-- TABEL ZONA -->
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <header class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Daftar zona</h2>
                <p class="mt-0.5 text-sm text-gray-500">Ubah tingkat risiko atau hapus zona yang tidak dipakai.</p>
            </div>
            <span class="inline-flex shrink-0 items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 ring-1 ring-inset ring-gray-200">
                {{ $zones->count() }} zona
            </span>
        </header>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-600">
                <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold text-gray-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">Nama zona</th>
                        <th scope="col" class="px-5 py-3">Deskripsi</th>
                        <th scope="col" class="px-5 py-3">Tingkat risiko</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($zones as $z)
                        @php
                            $riskBadge = match($z->risk_level) {
                                'tinggi' => ['badge' => 'bg-rose-50 text-rose-700 ring-rose-600/20', 'dot' => 'bg-rose-500', 'icon' => 'bg-rose-50 text-rose-600'],
                                'sedang' => ['badge' => 'bg-amber-50 text-amber-700 ring-amber-600/20', 'dot' => 'bg-amber-500', 'icon' => 'bg-amber-50 text-amber-600'],
                                default  => ['badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20', 'dot' => 'bg-emerald-500', 'icon' => 'bg-emerald-50 text-emerald-600'],
                            };
                        @endphp
                        <tr class="transition hover:bg-gray-50">
                            <!-- Nama -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $riskBadge['icon'] }}">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                    </span>
                                    <span class="font-medium text-gray-900">{{ $z->name }}</span>
                                </div>
                            </td>

                            <!-- Deskripsi -->
                            <td class="min-w-[16rem] max-w-md px-5 py-4 text-sm text-gray-500">
                                {{ $z->description ?: '-' }}
                            </td>

                            <!-- Risiko -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium capitalize ring-1 ring-inset {{ $riskBadge['badge'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $riskBadge['dot'] }}"></span>
                                    {{ $z->risk_level }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('admin.zones.updateRisk', $z) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="risk_level_{{ $z->id }}" class="sr-only">Tingkat risiko {{ $z->name }}</label>
                                        <select id="risk_level_{{ $z->id }}" name="risk_level"
                                                class="block rounded-lg border-0 bg-white py-2 pl-3.5 pr-9 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600">
                                            <option value="rendah" {{ $z->risk_level === 'rendah' ? 'selected' : '' }}>Rendah</option>
                                            <option value="sedang" {{ $z->risk_level === 'sedang' ? 'selected' : '' }}>Sedang</option>
                                            <option value="tinggi" {{ $z->risk_level === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                                        </select>
                                        <button type="submit"
                                                class="rounded-lg bg-white px-3.5 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                            Update
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.zones.destroy', $z) }}" method="POST"
                                          onsubmit="return confirm('Hapus zona {{ e($z->name) }}? Zona ini akan hilang dan tidak bisa dikembalikan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus zona" aria-label="Hapus zona {{ $z->name }}"
                                                class="rounded-lg p-2 text-gray-400 transition hover:bg-rose-50 hover:text-rose-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-rose-600">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-14">
                                <div class="mx-auto max-w-sm text-center">
                                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                                        </svg>
                                    </span>
                                    <p class="mt-4 text-sm font-semibold text-gray-900">Belum ada zona terdaftar</p>
                                    <p class="mt-1 text-sm text-gray-500">Gunakan form di atas untuk menambahkan zona pertama.</p>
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