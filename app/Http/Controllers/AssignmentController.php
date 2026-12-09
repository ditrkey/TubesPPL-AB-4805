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
        $assignments = FieldAssignment::with(['petugas', 'report', 'inventory'])->latest()->get();
        $officers = User::whereIn('role', ['admin', 'superadmin'])->get();
        $reports = Report::whereIn('status', ['pending', 'verified', 'handling'])->get();
        $inventories = Inventory::where('condition_status', 'baik')->where('quantity', '>', 0)->get();

        return view('admin.assignments', compact('assignments', 'officers', 'reports', 'inventories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'report_id' => 'nullable|exists:reports,id',
            'inventory_id' => 'nullable|exists:inventories,id',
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
            Report::where('id', $request->report_id)->update(['status' => 'handling']);
        }

        AuditLog::recordLog("Menugaskan petugas lapangan (ID Penugasan: #{$assignment->id})", 'Penugasan Lapangan');

        return back()->with('success', 'Penugasan tim lapangan berhasil dikirim.');
    }

    public function complete(FieldAssignment $assignment)
    {
        $assignment->update(['status' => 'completed']);

        if ($assignment->report_id) {
            Report::where('id', $assignment->report_id)->update(['status' => 'resolved']);
        }

        AuditLog::recordLog("Menyelesaikan penugasan lapangan #{$assignment->id}", 'Penugasan Lapangan');

        return back()->with('success', 'Penugasan lapangan ditandai selesai.');
    }
}