@extends('layouts.admintemp')

@section('title', 'Broadcast Peringatan Dini')

@section('content')
@php
    $fieldBase = 'block w-full rounded-lg border-0 bg-white py-2.5 text-sm text-gray-800 ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-300';

    // Role penerima. Idealnya dikirim dari controller sebagai $roleOptions; ini nilai bawaan.
    $roleOptions = $roleOptions ?? [
        'warga'      => ['label' => 'Warga kampus',  'desc' => 'Mahasiswa, dosen, dan staf kampus'],
        'admin'      => ['label' => 'Admin',         'desc' => 'Pengelola dan petugas lapangan'],
        'superadmin' => ['label' => 'Superadmin',    'desc' => 'Administrator utama sistem'],
    ];
    $roleKeys = array_keys($roleOptions);

    // Class ditulis lengkap agar terbaca Tailwind JIT
    $urgencies = [
        ['value' => 'darurat',   'label' => 'Darurat',   'desc' => 'Evakuasi segera',     'dot' => 'bg-rose-400',
         'on' => 'peer-checked:bg-rose-50/70 peer-checked:ring-2 peer-checked:ring-rose-300'],
        ['value' => 'waspada',   'label' => 'Waspada',   'desc' => 'Perlu siaga',          'dot' => 'bg-amber-400',
         'on' => 'peer-checked:bg-amber-50/70 peer-checked:ring-2 peer-checked:ring-amber-300'],
        ['value' => 'informasi', 'label' => 'Informasi', 'desc' => 'Kabar dan pembaruan',  'dot' => 'bg-sky-400',
         'on' => 'peer-checked:bg-sky-50/70 peer-checked:ring-2 peer-checked:ring-sky-300'],
    ];

    $urgencyBadge = [
        'darurat'   => ['badge' => 'bg-rose-50 text-rose-600 ring-rose-500/10',   'dot' => 'bg-rose-400'],
        'waspada'   => ['badge' => 'bg-amber-50 text-amber-600 ring-amber-500/10', 'dot' => 'bg-amber-400'],
        'informasi' => ['badge' => 'bg-sky-50 text-sky-600 ring-sky-500/10',       'dot' => 'bg-sky-400'],
    ];
@endphp

<div class="space-y-6">

    <!-- PAGE HEADER -->
    <div>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-semibold tracking-tight text-gray-800">Broadcast Peringatan Dini</h1>
            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-600 ring-1 ring-inset ring-indigo-500/10">
            </span>
        </div>
        <p class="mt-1.5 text-sm text-gray-500">
            Kirim peringatan dan instruksi evakuasi ke pengguna sesuai peran yang dipilih.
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

    <!-- FORM BROADCAST -->
    <section class="rounded-xl border border-gray-200/70 bg-white shadow-sm">
        <header class="border-b border-gray-200/70 px-5 py-4">
            <h2 class="text-base font-semibold text-gray-800">Buat broadcast baru</h2>
            <p class="mt-0.5 text-sm text-gray-500">Pilih tingkat urgensi, isi pesan, lalu tentukan siapa yang menerima.</p>
        </header>

        <form action="{{ route('admin.broadcast.send') }}" method="POST"
              x-data="{ roles: @js(old('roles', ['warga'])), all: @js($roleKeys) }"
              class="space-y-6 p-5">
            @csrf

            <!-- Urgensi -->
            <fieldset>
                <legend class="text-sm font-medium text-gray-800">Tingkat urgensi</legend>
                <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    @foreach($urgencies as $u)
                        <label class="cursor-pointer">
                            <input type="radio" name="urgency" value="{{ $u['value'] }}" class="peer sr-only"
                                   {{ old('urgency', 'waspada') === $u['value'] ? 'checked' : '' }}>
                            <span class="flex items-start gap-3 rounded-lg bg-white p-3.5 ring-1 ring-inset ring-gray-200 transition hover:bg-gray-50 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300 {{ $u['on'] }}">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $u['dot'] }}"></span>
                                <span>
                                    <span class="block text-sm font-medium text-gray-800">{{ $u['label'] }}</span>
                                    <span class="mt-0.5 block text-xs text-gray-500">{{ $u['desc'] }}</span>
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('urgency')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </fieldset>

            <!-- Judul -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-800">Judul peringatan</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required maxlength="150"
                       placeholder="Contoh: Waspada Banjir Zona A"
                       class="{{ $fieldBase }} mt-1.5 px-3.5 @error('title') ring-rose-200 @else ring-gray-200 @enderror">
                @error('title')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Pesan -->
            <div>
                <label for="message" class="block text-sm font-medium text-gray-800">Pesan</label>
                <textarea id="message" name="message" rows="3" required
                          placeholder="Instruksi evakuasi singkat untuk penerima..."
                          class="{{ $fieldBase }} mt-1.5 px-3.5 @error('message') ring-rose-200 @else ring-gray-200 @enderror">{{ old('message') }}</textarea>
                @error('message')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @else
                    <p class="mt-1.5 text-xs text-gray-500">Tulis singkat dan jelas: apa yang terjadi dan apa yang harus dilakukan.</p>
                @enderror
            </div>

            <!-- Penerima per role -->
            <fieldset>
                <div class="flex items-center justify-between gap-3">
                    <legend class="text-sm font-medium text-gray-800">Penerima</legend>
                    <button type="button"
                            @click="roles = roles.length === all.length ? [] : [...all]"
                            class="text-xs font-semibold text-indigo-500 hover:text-indigo-600"
                            x-text="roles.length === all.length ? 'Kosongkan semua' : 'Pilih semua'">
                        Pilih semua
                    </button>
                </div>

                <div class="mt-2 grid grid-cols-1 gap-3 md:grid-cols-3">
                    @foreach($roleOptions as $key => $role)
                        <label class="flex cursor-pointer items-center justify-between gap-4 rounded-lg bg-white p-3.5 ring-1 ring-inset ring-gray-200 transition hover:bg-gray-50">
                            <span class="min-w-0">
                                <span class="block text-sm font-medium text-gray-800">{{ $role['label'] }}</span>
                                <span class="mt-0.5 block text-xs text-gray-500">{{ $role['desc'] }}</span>
                            </span>

                            <input type="checkbox" name="roles[]" value="{{ $key }}" x-model="roles" class="peer sr-only">
                            <!-- Toggle -->
                            <span aria-hidden="true"
                                  class="relative h-6 w-11 shrink-0 rounded-full bg-gray-200 transition-colors peer-checked:bg-indigo-300 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300 peer-focus-visible:ring-offset-2 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:after:translate-x-5"></span>
                        </label>
                    @endforeach
                </div>

                @error('roles')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
                <p x-show="roles.length === 0" x-cloak class="mt-1.5 text-sm text-amber-600">Pilih minimal satu peran penerima.</p>
            </fieldset>

            <!-- Aksi -->
            <div class="flex items-center justify-between gap-3 border-t border-gray-100 pt-5">
                <p class="text-sm text-gray-500">
                    Akan dikirim ke <span class="font-medium text-gray-800" x-text="roles.length"></span> peran.
                </p>
                <div class="flex items-center gap-3">
                    <button type="reset" @click="$nextTick(() => roles = @js(['warga']))"
                            class="rounded-lg bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-600 ring-1 ring-inset ring-gray-200 hover:bg-gray-50">
                        Kosongkan
                    </button>
                    <button type="submit" :disabled="roles.length === 0"
                            class="inline-flex items-center gap-2 rounded-lg bg-rose-100 px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-200/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-300 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-rose-100">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                        </svg>
                        Kirim broadcast
                    </button>
                </div>
            </div>
        </form>
    </section>

    <!-- RIWAYAT BROADCAST -->
    <section class="overflow-hidden rounded-xl border border-gray-200/70 bg-white shadow-sm">
        <header class="flex items-center justify-between gap-3 border-b border-gray-200/70 px-5 py-4">
            <div>
                <h2 class="text-base font-semibold text-gray-800">Riwayat broadcast</h2>
                <p class="mt-0.5 text-sm text-gray-500">Peringatan yang sudah dikirim, terbaru di atas.</p>
            </div>
            <span class="inline-flex shrink-0 items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 ring-1 ring-inset ring-gray-200">
                {{ method_exists($broadcasts, 'total') ? $broadcasts->total() : $broadcasts->count() }} broadcast
            </span>
        </header>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-600">
                <thead class="border-b border-gray-200/70 bg-gray-50/70 text-xs font-semibold text-gray-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">Waktu</th>
                        <th scope="col" class="px-5 py-3">Peringatan</th>
                        <th scope="col" class="px-5 py-3">Urgensi</th>
                        <th scope="col" class="px-5 py-3">Penerima</th>
                        <th scope="col" class="px-5 py-3">Pengirim</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($broadcasts as $b)
                        @php
                            $ub = $urgencyBadge[$b->urgency] ?? $urgencyBadge['informasi'];
                            $targets = collect($b->target_roles ?? []);
                        @endphp
                        <tr class="transition hover:bg-gray-50">
                            <!-- Waktu -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="text-sm font-medium text-gray-800">{{ $b->created_at->translatedFormat('d M Y') }}</div>
                                <div class="mt-0.5 text-xs text-gray-500">{{ $b->created_at->format('H:i') }} WIB</div>
                            </td>

                            <!-- Peringatan -->
                            <td class="min-w-[18rem] max-w-md px-5 py-4">
                                <div class="font-medium text-gray-800">{{ $b->title }}</div>
                                <p class="mt-0.5 line-clamp-2 text-sm text-gray-500">{{ $b->message }}</p>
                            </td>

                            <!-- Urgensi -->
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium capitalize ring-1 ring-inset {{ $ub['badge'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $ub['dot'] }}"></span>
                                    {{ $b->urgency }}
                                </span>
                            </td>

                            <!-- Penerima -->
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($targets as $t)
                                        <span class="inline-flex items-center rounded-md bg-indigo-50/80 px-2 py-0.5 text-xs font-medium text-indigo-600 ring-1 ring-inset ring-indigo-500/10">
                                            {{ $roleOptions[$t]['label'] ?? ucfirst($t) }}
                                        </span>
                                    @empty
                                        <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">Semua pengguna</span>
                                    @endforelse
                                </div>
                            </td>

                            <!-- Pengirim -->
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                {{ $b->sender->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-14">
                                <div class="mx-auto max-w-sm text-center">
                                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                                        </svg>
                                    </span>
                                    <p class="mt-4 text-sm font-semibold text-gray-800">Belum ada broadcast</p>
                                    <p class="mt-1 text-sm text-gray-500">Peringatan yang kamu kirim akan tercatat di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if(method_exists($broadcasts, 'hasPages') && $broadcasts->hasPages())
            <div class="border-t border-gray-200/70 bg-white px-5 py-3">
                {{ $broadcasts->links('vendor.pagination.oxbow') }}
            </div>
        @endif
    </section>

</div>
@endsection