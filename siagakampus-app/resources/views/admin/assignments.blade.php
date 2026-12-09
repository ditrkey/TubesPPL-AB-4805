@extends('layouts.admintemp')

@section('title', 'Penugasan Tim Lapangan')
@section('header', 'Alokasi & Penugasan Tim Lapangan (PBI-07)')

@section('content')
@php
    $fieldBase = 'block w-full rounded-lg border-0 bg-white py-2.5 text-sm text-gray-800 ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-300';

    // Idealnya controller mengirim $stats = ['total' => ..., 'completed' => ...] agar angka mencakup semua halaman.
    // Tanpa $stats, angka dihitung dari data yang tampil di halaman ini saja.
    $totalTugas   = $stats['total'] ?? (method_exists($assignments, 'total') ? $assignments->total() : $assignments->count());
    $tugasSelesai = $stats['completed'] ?? $assignments->where('status', 'completed')->count();
    $tugasAktif   = max($totalTugas - $tugasSelesai, 0);

    $summary = [
        ['label' => 'Total penugasan', 'value' => $totalTugas,   'desc' => 'Semua penugasan tercatat', 'iconBox' => 'bg-indigo-100/70 text-indigo-500',
         'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />'],
        ['label' => 'Sedang berjalan', 'value' => $tugasAktif,   'desc' => 'Belum diselesaikan',        'iconBox' => 'bg-amber-100/70 text-amber-500',
         'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />'],
        ['label' => 'Selesai',         'value' => $tugasSelesai, 'desc' => 'Penanganan tuntas',         'iconBox' => 'bg-emerald-100/70 text-emerald-500',
         'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />'],
    ];
@endphp

<div class="space-y-6">

    <!-- PAGE HEADER -->
    <div>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Penugasan Tim Lapangan</h1>
            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-600 ring-1 ring-inset ring-indigo-500/10">
                PBI-07
            </span>
        </div>
        <p class="mt-1.5 text-sm text-gray-500">
            Alokasikan petugas, laporan terkait, dan alat logistik untuk penanganan di lapangan.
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

    <!-- FORM TUGASKAN PETUGAS -->
    <section class="rounded-xl border border-gray-200/70 bg-white shadow-sm">
        <header class="border-b border-gray-200/70 px-5 py-4">
            <h2 class="text-base font-semibold text-gray-800">Tugaskan petugas lapangan</h2>
            <p class="mt-0.5 text-sm text-gray-500">Laporan dan alat logistik bersifat opsional.</p>
        </header>

        <form action="{{ route('admin.assignments.store') }}" method="POST" class="grid grid-cols-1 gap-x-4 gap-y-5 p-5 md:grid-cols-12">
            @csrf

            <!-- Petugas -->
            <div class="md:col-span-4">
                <label for="user_id" class="block text-sm font-medium text-gray-800">Petugas</label>
                <select id="user_id" name="user_id" required
                        class="{{ $fieldBase }} mt-1.5 pl-3.5 pr-9 @error('user_id') ring-rose-200 @else ring-gray-200 @enderror">
                    <option value="">Pilih petugas</option>
                    @foreach($officers as $off)
                        <option value="{{ $off->id }}" {{ (string) old('user_id') === (string) $off->id ? 'selected' : '' }}>{{ $off->name }}</option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Laporan -->
            <div class="md:col-span-4">
                <label for="report_id" class="block text-sm font-medium text-gray-800">
                    Laporan terkait <span class="font-normal text-gray-400">(opsional)</span>
                </label>
                <select id="report_id" name="report_id"
                        class="{{ $fieldBase }} mt-1.5 pl-3.5 pr-9 @error('report_id') ring-rose-200 @else ring-gray-200 @enderror">
                    <option value="">Tanpa laporan</option>
                    @foreach($reports as $r)
                        <option value="{{ $r->id }}" {{ (string) old('report_id') === (string) $r->id ? 'selected' : '' }}>LP-{{ $r->id }}: {{ $r->title }}</option>
                    @endforeach
                </select>
                @error('report_id')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Logistik -->
            <div class="md:col-span-4">
                <label for="inventory_id" class="block text-sm font-medium text-gray-800">
                    Alat logistik <span class="font-normal text-gray-400">(opsional)</span>
                </label>
                <select id="inventory_id" name="inventory_id"
                        class="{{ $fieldBase }} mt-1.5 pl-3.5 pr-9 @error('inventory_id') ring-rose-200 @else ring-gray-200 @enderror">
                    <option value="">Tanpa alat</option>
                    @foreach($inventories as $inv)
                        <option value="{{ $inv->id }}" {{ (string) old('inventory_id') === (string) $inv->id ? 'selected' : '' }}>{{ $inv->lokasi }} (Stok: {{ $inv->items->sum('jumlah') }})</option>
                    @endforeach
                </select>
                @error('inventory_id')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Instruksi -->
            <div class="md:col-span-12">
                <label for="instruction" class="block text-sm font-medium text-gray-800">Instruksi penanganan</label>
                <input type="text" id="instruction" name="instruction" value="{{ old('instruction') }}" required
                       placeholder="Contoh: Pasang pompa air di basement dan cek jalur evakuasi"
                       class="{{ $fieldBase }} mt-1.5 px-3.5 @error('instruction') ring-rose-200 @else ring-gray-200 @enderror">
                @error('instruction')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @else
                    <p class="mt-1.5 text-xs text-gray-500">Tulis langkah singkat yang jelas untuk petugas di lapangan.</p>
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
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                    Kirim penugasan
                </button>
            </div>
        </form>
    </section>

    <!-- TABEL PENUGASAN -->
    <section class="overflow-hidden rounded-xl border border-gray-200/70 bg-white shadow-sm">
        <header class="flex items-center justify-between gap-3 border-b border-gray-200/70 px-5 py-4">
            <div>
                <h2 class="text-base font-semibold text-gray-800">Riwayat penugasan</h2>
                <p class="mt-0.5 text-sm text-gray-500">Pantau status, selesaikan, atau hapus riwayat penugasan.</p>
            </div>
            <span class="inline-flex shrink-0 items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 ring-1 ring-inset ring-gray-200">
                {{ $totalTugas }} penugasan
            </span>
        </header>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-600">
                <thead class="border-b border-gray-200/70 bg-gray-50/70 text-xs font-semibold text-gray-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">Petugas</th>
                        <th scope="col" class="px-5 py-3">Instruksi</th>
                        <th scope="col" class="px-5 py-3">Logistik</th>
                        <th scope="col" class="px-5 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($assignments as $as)
                        @php
                            $done = $as->status === 'completed';
                            $statusBadge = $done
                                ? ['badge' => 'bg-emerald-50 text-emerald-600 ring-emerald-500/10', 'dot' => 'bg-emerald-400']
                                : ['badge' => 'bg-amber-50 text-amber-600 ring-amber-500/10',     'dot' => 'bg-amber-400'];
                        @endphp
                        <tr class="transition hover:bg-gray-50">
                            <!-- Petugas -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-100/70 text-sm font-semibold text-indigo-500">
                                        {{ strtoupper(mb_substr($as->petugas->name, 0, 1)) }}
                                    </span>
                                    <span class="font-medium text-gray-800">{{ $as->petugas->name }}</span>
                                </div>
                            </td>

                            <!-- Instruksi -->
                            <td class="min-w-[16rem] max-w-md px-5 py-4 text-sm text-gray-600">{{ $as->instruction }}</td>

                            <!-- Logistik -->
                            <td class="whitespace-nowrap px-5 py-4">
                                @if($as->inventory)
                                    <div class="text-sm font-medium text-gray-800">{{ $as->inventory->lokasi }}</div>
                                    <div class="mt-0.5 text-xs text-gray-500">{{ $as->inventory->items->sum('jumlah') }} stok</div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium capitalize ring-1 ring-inset {{ $statusBadge['badge'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $statusBadge['dot'] }}"></span>
                                    {{ $as->status }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if(! $done)
                                        <form action="{{ route('admin.assignments.complete', $as) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-500/20 hover:bg-emerald-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-300">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                </svg>
                                                Selesaikan
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                            Selesai
                                        </span>
                                    @endif

                                    <form action="{{ route('admin.assignments.destroy', $as) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus riwayat penugasan {{ e($as->petugas->name ?? 'ini') }}? Data tidak bisa dikembalikan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus riwayat" aria-label="Hapus riwayat penugasan {{ $as->petugas->name ?? '' }}"
                                                class="rounded-lg p-2 text-gray-400 transition hover:bg-rose-50 hover:text-rose-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-rose-300">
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
                            <td colspan="5" class="px-5 py-14">
                                <div class="mx-auto max-w-sm text-center">
                                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                        </svg>
                                    </span>
                                    <p class="mt-4 text-sm font-semibold text-gray-800">Belum ada penugasan</p>
                                    <p class="mt-1 text-sm text-gray-500">Gunakan form di atas untuk menugaskan petugas pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if(method_exists($assignments, 'hasPages') && $assignments->hasPages())
            <div class="border-t border-gray-200/70 bg-white px-5 py-3">
                {{ $assignments->links('vendor.pagination.oxbow') }}
            </div>
        @endif
    </section>

</div>
@endsection