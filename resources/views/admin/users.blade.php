@extends('layouts.siagakampus')

@section('title', 'Manajemen Role RBAC — SiagaKampus')
@section('header', 'Manajemen Pengguna & Hak Akses RBAC (PBI-03)')

@section('content')
    <!-- CREATE: Form Tambah Pengguna Baru -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 mb-6">
        <h3 class="font-bold text-sm text-slate-800 mb-3">+ Tambah Akun Pengguna Baru</h3>
        <form action="{{ route('superadmin.users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3">
            @csrf
            <input type="text" name="name" required placeholder="Nama Lengkap" class="text-xs rounded-xl border-slate-300">
            <input type="email" name="email" required placeholder="Email Tel-U" class="text-xs rounded-xl border-slate-300">
            <input type="password" name="password" required placeholder="Password (min. 6)" class="text-xs rounded-xl border-slate-300">
            <select name="role" class="text-xs rounded-xl border-slate-300">
                <option value="warga tel-u">Warga Tel-U</option>
                <option value="admin">Admin K3L</option>
                <option value="superadmin">Superadmin</option>
            </select>
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold py-2 px-4 rounded-xl">
                Tambah Akun
            </button>
        </form>
    </div>

    <!-- READ, UPDATE, DELETE: Tabel Pengguna -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="p-4">Nama Pengguna</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Role Saat Ini</th>
                    <th class="p-4">Ubah Hak Akses (Update)</th>
                    <th class="p-4 text-right">Hapus</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($users as $u)
                    <tr>
                        <td class="p-4 font-semibold">{{ $u->name }}</td>
                        <td class="p-4 text-slate-500">{{ $u->email }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-sky-100 text-sky-700">{{ $u->role }}</span>
                        </td>
                        <td class="p-4">
                            <form action="{{ route('superadmin.users.updateRole', $u) }}" method="POST" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role" class="text-xs rounded-lg border-slate-300">
                                    <option value="warga tel-u" {{ $u->role === 'warga tel-u' ? 'selected' : '' }}>Warga Tel-U</option>
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin K3L</option>
                                    <option value="superadmin" {{ $u->role === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                                </select>
                                <button type="submit" class="bg-slate-800 text-white text-xs px-3 py-1.5 rounded-lg font-semibold">Simpan</button>
                            </form>
                        </td>
                        <td class="p-4 text-right">
                            @if($u->id !== auth()->id())
                                <form action="{{ route('superadmin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-xs px-3 py-1.5 rounded-lg font-semibold">Hapus</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400 italic">Aktif</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection