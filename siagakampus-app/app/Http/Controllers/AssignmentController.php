<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\FieldAssignment;
use App\Models\Inventory;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index()
    {
        // inventory.items dimuat sekalian: tabel menampilkan total stok per lokasi (cegah N+1)
        $assignments = FieldAssignment::with(['petugas', 'report', 'inventory.items'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik untuk kartu ringkasan: dihitung dari seluruh data, bukan hanya halaman aktif
        $stats = [
            'total'     => FieldAssignment::count(),
            'completed' => FieldAssignment::where('status', 'completed')->count(),
        ];

        $officers = User::whereIn('role', ['admin', 'superadmin'])->get();
        $reports = Report::whereIn('status', ['Pending', 'Verified', 'Handling'])->get();
        $inventories = Inventory::with('items')
            ->whereHas('items', fn ($query) => $query->where('jumlah', '>', 0))
            ->get();

        return view('admin.assignments', compact('assignments', 'stats', 'officers', 'reports', 'inventories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'report_id' => 'nullable|exists:reports,id',
            'inventory_id' => 'nullable|exists:inventory_locations,id',
            'instruction' => 'required|string',
        ]);

        $assignment = FieldAssignment::create([
            'user_id' => $request->user_id,
            'report_id' => $request->report_id,
            'inventory_id' => $request->inventory_id,
            'instruction' => $request->instruction,
            'status' => 'pending',
        ]);

        if ($request->report_id) {
            Report::where('id', $request->report_id)->update(['status' => 'Handling']);
        }

        AuditLog::record("Menugaskan petugas lapangan (ID Penugasan: #{$assignment->id})");

        return back()->with('success', 'Penugasan tim lapangan berhasil dikirim.');
    }

    public function complete(FieldAssignment $assignment)
    {
        $assignment->update(['status' => 'completed']);

        if ($assignment->report_id) {
            Report::where('id', $assignment->report_id)->update(['status' => 'Resolved']);
        }

        AuditLog::record("Menyelesaikan penugasan lapangan #{$assignment->id}");

        return back()->with('success', 'Penugasan lapangan ditandai selesai.');
    }

    public function destroy(FieldAssignment $assignment)
    {
        $id = $assignment->id;

        $assignment->delete();

        AuditLog::record("Menghapus riwayat penugasan lapangan #{$id}");

        // Redirect ke index (bukan back()) agar tidak mendarat di halaman kosong
        // saat yang dihapus adalah baris terakhir di halaman terakhir.
        return redirect()
            ->route('admin.assignments.index')
            ->with('success', 'Riwayat penugasan berhasil dihapus.');
    }
}