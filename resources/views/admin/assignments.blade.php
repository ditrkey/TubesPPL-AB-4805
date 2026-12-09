@extends('layouts.siagakampus')
@section('title', 'Penugasan Tim Lapangan')
@section('header', 'Alokasi & Penugasan Tim Lapangan (PBI-07)')
@section('content')
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <h3 class="font-bold text-base mb-3">+ Tugaskan Petugas Lapangan</h3>
        <form action="{{ route('admin.assignments.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            @csrf
            <select name="user_id" required class="text-xs rounded-xl border-slate-300">
                <option value="">-- Pilih Petugas --</option>
                @foreach($officers as $off)
                    <option value="{{ $off->id }}">{{ $off->name }}</option>
                @endforeach
            </select>
            <select name="report_id" class="text-xs rounded-xl border-slate-300">
                <option value="">-- Laporan Terkait (Opsional) --</option>
                @foreach($reports as $r)
                    <option value="{{ $r->id }}">LP-{{ $r->id }}: {{ $r->title }}</option>
                @endforeach
            </select>
            <select name="inventory_id" class="text-xs rounded-xl border-slate-300">
                <option value="">-- Alat Logistik (Opsional) --</option>
                @foreach($inventories as $inv)
                    <option value="{{ $inv->id }}">{{ $inv->item_name }} (Stok: {{ $inv->quantity }})</option>
                @endforeach
            </select>
            <button type="submit" class="bg-sky-600 text-white font-bold rounded-xl text-xs py-2">Kirim Penugasan</button>
            <input type="text" name="instruction" required placeholder="Instruksi penanganan lapangan..." class="md:col-span-4 text-xs rounded-xl border-slate-300">
        </form>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <h3 class="font-bold text-base mb-3">Daftar Penugasan Aktif</h3>
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 uppercase border-b">
                <tr>
                    <th class="py-2 px-3">Petugas</th>
                    <th class="py-2 px-3">Instruksi</th>
                    <th class="py-2 px-3">Logistik</th>
                    <th class="py-2 px-3">Status</th>
                    <th class="py-2 px-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($assignments as $as)
                    <tr>
                        <td class="py-3 px-3 font-bold">{{ $as->petugas->name }}</td>
                        <td class="py-3 px-3">{{ $as->instruction }}</td>
                        <td class="py-3 px-3">{{ $as->inventory->item_name ?? '-' }}</td>
                        <td class="py-3 px-3 uppercase font-bold">{{ $as->status }}</td>
                        <td class="py-3 px-3">
                            @if($as->status !== 'completed')
                                <form action="{{ route('admin.assignments.complete', $as) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="bg-emerald-600 text-white px-3 py-1 rounded-lg font-bold">Selesaikan</button>
                                </form>
                            @else
                                <span class="text-emerald-600 font-bold">Selesai ✓</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection