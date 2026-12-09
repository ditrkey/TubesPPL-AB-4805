@extends('layouts.siagakampus')

@section('title', 'Verifikasi Laporan Banjir — SiagaKampus')
@section('header', 'Verifikasi & Manajemen Laporan Banjir (PBI-05)')

@section('content')
    <!-- CREATE: Input Laporan Manual Posko -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 mb-6">
        <h3 class="font-bold text-sm text-slate-800 mb-3">+ Input Laporan Lapangan Posko K3L</h3>
        <form action="{{ route('admin.reports.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            @csrf
            <input type="text" name="title" required placeholder="Judul / Lokasi Genangan" class="text-xs rounded-xl border-slate-300">
            <select name="water_level" class="text-xs rounded-xl border-slate-300">
                <option value="low">Rendah (&lt; 20 cm)</option>
                <option value="med" selected>Sedang (20 - 40 cm)</option>
                <option value="high">Tinggi (&gt; 40 cm)</option>
            </select>
            <input type="text" name="description" required placeholder="Keterangan situasi di lapangan..." class="text-xs rounded-xl border-slate-300">
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold py-2 px-4 rounded-xl">
                Tambah Laporan
            </button>
        </form>
    </div>

    <!-- READ, UPDATE, DELETE: Daftar Laporan -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="p-4">Laporan & Pelapor</th>
                    <th class="p-4">Tinggi Air</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Verifikasi / Update</th>
                    <th class="p-4 text-right">Hapus</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($reports as $r)
                    <tr>
                        <td class="p-4">
                            <p class="font-bold text-slate-900">{{ $r->title }}</p>
                            <p class="text-xs text-slate-500">{{ $r->description }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">Oleh: {{ $r->user->name ?? 'Warga' }} • {{ $r->created_at->diffForHumans() }}</p>
                        </td>
                        <td class="p-4 uppercase text-xs font-bold">{{ $r->water_level }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-amber-100 text-amber-800">{{ $r->status }}</span>
                        </td>
                        <td class="p-4">
                            <form action="{{ route('admin.reports.updateStatus', $r) }}" method="POST" class="flex flex-wrap gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="text-xs rounded-lg border-slate-300">
                                    <option value="pending" {{ $r->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="verified" {{ $r->status === 'verified' ? 'selected' : '' }}>Verified</option>
                                    <option value="handling" {{ $r->status === 'handling' ? 'selected' : '' }}>Handling</option>
                                    <option value="resolved" {{ $r->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="rejected" {{ $r->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                <input type="text" name="rejection_reason" value="{{ $r->rejection_reason }}" placeholder="Alasan jika ditolak" class="text-xs rounded-lg border-slate-300 w-36">
                                <button type="submit" class="bg-slate-800 text-white text-xs px-3 py-1.5 rounded-lg font-semibold">Update</button>
                            </form>
                        </td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.reports.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-xs px-3 py-1.5 rounded-lg font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection