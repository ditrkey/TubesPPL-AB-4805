@extends('layouts.siagakampus')
@section('title', 'Inventaris Alat Bencana')
@section('header', 'Manajemen Inventaris Alat Penanggulangan Banjir (PBI-12)')
@section('content')
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <h3 class="font-bold text-base mb-3">+ Tambah Peralatan Baru</h3>
        <form action="{{ route('admin.inventories.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-2">
            @csrf
            <input type="text" name="item_name" required placeholder="Nama Alat" class="text-xs rounded-xl border-slate-300">
            <input type="text" name="category" required placeholder="Kategori" class="text-xs rounded-xl border-slate-300">
            <input type="number" name="quantity" required placeholder="Jumlah" class="text-xs rounded-xl border-slate-300">
            <select name="condition_status" class="text-xs rounded-xl border-slate-300">
                <option value="baik">Baik</option>
                <option value="perbaikan">Perbaikan</option>
                <option value="rusak">Rusak</option>
            </select>
            <input type="hidden" name="storage_location" value="Gudang Utama K3L">
            <button type="submit" class="bg-sky-600 text-white font-bold rounded-xl text-xs py-2">Simpan Alat</button>
        </form>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase border-b">
                <tr>
                    <th class="py-3 px-4">Nama Peralatan</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Stok</th>
                    <th class="py-3 px-4">Kondisi</th>
                    <th class="py-3 px-4">Lokasi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($inventories as $inv)
                    <tr>
                        <td class="py-3 px-4 font-bold">{{ $inv->item_name }}</td>
                        <td class="py-3 px-4 text-xs">{{ $inv->category }}</td>
                        <td class="py-3 px-4 font-bold">{{ $inv->quantity }} unit</td>
                        <td class="py-3 px-4 uppercase text-xs font-bold">{{ $inv->condition_status }}</td>
                        <td class="py-3 px-4 text-xs text-slate-500">{{ $inv->storage_location }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection