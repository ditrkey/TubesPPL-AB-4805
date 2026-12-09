<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\SosAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SosController extends Controller
{
    public function trigger(Request $request)
    {
        $lat = (float) ($request->latitude ?? -6.9732);
        $lng = (float) ($request->longitude ?? 107.6314);

        DB::statement("
            INSERT INTO sos_alerts (user_id, location, status, created_at, updated_at)
            VALUES (?, ST_GeomFromText('POINT({$lat} {$lng})', 4326), 'active', NOW(), NOW())
        ", [Auth::id()]);

        AuditLog::recordLog('Memicu Sinyal Darurat SOS!', 'SOS Darurat');

        return back()->with('sos_sent', 'SINYAL SOS TERKIRIM! Tim K3L & SAR Kampus sedang menuju koordinat GPS Anda.');
    }

    public function updateStatus(Request $request, SosAlert $sos)
    {
        $request->validate(['status' => 'required|in:active,dispatched,handled']);
        $sos->update(['status' => $request->status]);

        AuditLog::recordLog("Memperbarui status SOS-{$sos->id} menjadi [{$request->status}]", 'SOS & Dispatch');

        return back()->with('success', "Status SOS-{$sos->id} diperbarui menjadi " . strtoupper($request->status));
    }
}