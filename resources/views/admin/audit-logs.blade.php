@extends('layouts.siagakampus')

@section('title', 'System Audit Trail — SiagaKampus')
@section('header', 'System Audit Trail & Log Aktivitas (PBI-10)')

@section('content')
    <!-- CREATE: Catat Log Manual / Catatan Shift -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 mb-6">
        <h3 class="font-bold text-sm text-slate-800 mb-3">+ Catat Log Aktivitas / Berita Acara Shift</h3>
        <form action="{{ route('admin.audit-logs.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            @csrf
            <input type="text" name="module" required placeholder="Modul (cth: Kesiapsiagaan)" class="text-xs rounded-xl border-slate-300">
            <input type="text" name="action" required placeholder="Deskripsi aktivitas / catatan..." class="md:col-span-2 text-xs rounded-xl border-slate-300">
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold py-2 px-4 rounded-xl">
                Simpan Log
            </button>
        </form>
    </div>

    <!-- READ, FILTER, UPDATE, DELETE: Tabel Audit Log -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <!-- Baris Filter Modul & Tanggal -->
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                🛡️ Audit Trail Aktif (CRUD)
            </span>

            <form action="{{ route('admin.audit-logs.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <select name="module" class="text-xs rounded-xl border-slate-300">
                    <option value="all">Semua Modul</option>
                    @foreach(['Verifikasi Laporan', 'RBAC', 'SOS & Dispatch', 'Penugasan Lapangan', 'Zona Rawan', 'Parkir', 'Early Warning', 'Inventaris', 'Edukasi'] as $mod)
                        <option value="{{ $mod }}" {{ ($module ?? '') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
                <input type="date" name="date" value="{{ $date ?? '' }}" class="text-xs rounded-xl border-slate-300">
                <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded-xl text-xs font-bold">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="py-3 px-4">Waktu (WIB)</th>
                        <th class="py-3 px-4">Aktor / Pengguna</th>
                        <th class="py-3 px-4">Modul</th>
                        <th class="py-3 px-4">Aktivitas / Tindakan (Update)</th>
                        <th class="py-3 px-4">IP</th>
                        <th class="py-3 px-4 text-right">Hapus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($logs as $log)
                        <tr>
                            <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="py-3 px-4 font-bold text-slate-800">{{ $log->user->name ?? 'System' }}</td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded bg-slate-100 font-bold">{{ $log->module }}</span></td>
                            <td class="py-3 px-4">
                                <form action="{{ route('admin.audit-logs.update', $log) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="action" value="{{ $log->action }}" class="flex-1 min-w-[200px] text-xs rounded-lg border-slate-300">
                                    <button type="submit" class="bg-slate-800 text-white px-2.5 py-1 rounded-lg font-semibold">Edit</button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-slate-400">{{ $log->ip_address }}</td>
                            <td class="py-3 px-4 text-right">
                                <form action="{{ route('admin.audit-logs.destroy', $log) }}" method="POST" onsubmit="return confirm('Hapus entri log ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-2.5 py-1 rounded-lg font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
@endsection