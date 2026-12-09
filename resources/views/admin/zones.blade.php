@extends('layouts.siagakampus')
@section('title', 'Editor Zona Rawan')
@section('header', 'Manajemen Zona Rawan Banjir Kampus (PBI-02)')
@section('content')
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase border-b">
                <tr>
                    <th class="py-3 px-4">Nama Zona</th>
                    <th class="py-3 px-4">Deskripsi</th>
                    <th class="py-3 px-4">Tingkat Risiko</th>
                    <th class="py-3 px-4">Ubah Risiko</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($zones as $z)
                    <tr>
                        <td class="py-3 px-4 font-bold">{{ $z->name }}</td>
                        <td class="py-3 px-4 text-xs text-slate-600">{{ $z->description }}</td>
                        <td class="py-3 px-4 uppercase font-bold text-xs">{{ $z->risk_level }}</td>
                        <td class="py-3 px-4">
                            <form action="{{ route('admin.zones.updateRisk', $z) }}" method="POST" class="flex gap-2">
                                @csrf @method('PATCH')
                                <select name="risk_level" class="text-xs rounded-lg border-slate-300">
                                    <option value="rendah" {{ $z->risk_level === 'rendah' ? 'selected' : '' }}>Rendah</option>
                                    <option value="sedang" {{ $z->risk_level === 'sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="tinggi" {{ $z->risk_level === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                                </select>
                                <button class="bg-slate-800 text-white text-xs px-3 py-1 rounded-lg">Update</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection