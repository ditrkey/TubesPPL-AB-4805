<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // PBI-05: Read Daftar Laporan Admin
    public function index()
    {
        $reports = Report::with('user')->orderByDesc('created_at')->get();
        return view('admin.reports', compact('reports'));
    }

    // PBI-04: Create Laporan oleh Warga Tel-U
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'water_level' => 'required|in:low,med,high',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('reports', 'public')
            : 'reports/default.jpg';

        $lat = (float) $request->latitude;
        $lng = (float) $request->longitude;

        DB::statement("
            INSERT INTO reports (user_id, title, description, photo_path, water_level, location, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ST_GeomFromText('POINT({$lat} {$lng})', 4326), 'pending', NOW(), NOW())
        ", [Auth::id(), $request->title, $request->description, $photoPath, $request->water_level]);

        return back()->with('success', 'Laporan banjir berhasil dikirim dan menunggu verifikasi petugas.');
    }

    // PBI-05: Create Laporan Manual oleh Admin Posko
    public function adminStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'water_level' => 'required|in:low,med,high',
        ]);

        DB::statement("
            INSERT INTO reports (user_id, title, description, photo_path, water_level, location, status, created_at, updated_at)
            VALUES (?, ?, ?, 'reports/posko-admin.jpg', ?, ST_GeomFromText('POINT(-6.9733 107.6312)', 4326), 'verified', NOW(), NOW())
        ", [Auth::id(), $request->title, $request->description, $request->water_level]);

        AuditLog::recordLog("Menginput laporan lapangan posko: {$request->title}", 'Verifikasi Laporan');

        return back()->with('success', 'Laporan lapangan posko berhasil ditambahkan.');
    }

    // PBI-05: Update Status Verifikasi Laporan
    public function updateStatus(Request $request, Report $report)
    {
        $request->validate([
            'status' => 'required|in:pending,verified,handling,resolved,rejected',
            'rejection_reason' => 'nullable|string|max:255',
        ]);

        $report->update([
            'status' => $request->status,
            'rejection_reason' => $request->status === 'rejected' ? $request->rejection_reason : null,
        ]);

        AuditLog::recordLog("Mengubah status laporan #{$report->id} ({$report->title}) menjadi {$request->status}", 'Verifikasi Laporan');

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    // PBI-05: Delete Laporan (Soft Delete)
    public function destroy(Report $report)
    {
        $title = $report->title;
        $report->delete();

        AuditLog::recordLog("Menghapus laporan banjir: {$title}", 'Verifikasi Laporan');

        return back()->with('success', 'Laporan banjir berhasil dihapus.');
    }
}