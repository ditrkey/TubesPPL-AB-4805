<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        $zones = Zone::all();
        if (view()->exists('admin.zones')) {
            return view('admin.zones', compact('zones'));
        }

        return view('admin.dashboard', ['stats' => [], 'reports' => collect(), 'sosAlerts' => collect(), 'zones' => $zones, 'parkingZones' => collect(), 'weather' => []]);
    }

    public function updateRisk(Request $request, Zone $zone)
    {
        $request->validate([
            'risk_level' => 'required|in:rendah,sedang,tinggi',
        ]);

        $zone->update(['risk_level' => $request->risk_level]);

        AuditLog::record("Mengubah tingkat risiko {$zone->name} menjadi {$request->risk_level}");

        return back()->with('success', 'Tingkat risiko zona berhasil diperbarui.');
    }
}
