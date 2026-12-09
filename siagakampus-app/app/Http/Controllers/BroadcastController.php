<?php

namespace App\Http\Controllers;

use App\Models\Broadcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BroadcastController extends Controller
{
    public function index()
    {
        $roleOptions = [
            'warga'      => ['label' => 'Warga kampus',  'desc' => 'Mahasiswa, dosen, dan staf kampus'],
            'admin'      => ['label' => 'Admin',         'desc' => 'Pengelola dan petugas lapangan'],
            'superadmin' => ['label' => 'Superadmin',    'desc' => 'Administrator utama sistem'],
        ];

        $broadcasts = Broadcast::with('sender')
            ->latest()
            ->paginate(10);

        return view('broadcast', compact('broadcasts', 'roleOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'urgency' => ['required', 'in:darurat,waspada,informasi'],
            'title'   => ['required', 'string', 'max:150'],
            'message' => ['required', 'string'],
            'roles'   => ['required', 'array', 'min:1'],
            'roles.*' => ['in:warga,admin,superadmin'],
        ]);

        Broadcast::create([
            'sender_id'    => Auth::id(),
            'urgency'      => $validated['urgency'],
            'title'        => $validated['title'],
            'message'      => $validated['message'],
            'target_roles' => array_values($validated['roles']),
        ]);

        return redirect()
            ->route('admin.broadcast.index')
            ->with('success', 'Broadcast peringatan dini berhasil dikirim.');
    }
}