<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\SOSAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SOSController extends Controller
{
    public function trigger(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $latitude = (float) ($validated['latitude'] ?? -6.9733);
        $longitude = (float) ($validated['longitude'] ?? 107.6312);

        $sosData = [
            'user_id' => auth()->id(),
            'latitude' => $latitude,
            'longitude' => $longitude,
            'status' => 'active',
        ];

        $driver = DB::connection()->getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $sosData['location'] = DB::raw("ST_SRID(Point({$longitude}, {$latitude}), 4326)");
        }

        $sos = SOSAlert::create($sosData);

        AuditLog::record("Pengguna memicu SOS #{$sos->id}");

        return back()->with('success', 'Sinyal SOS berhasil dikirim.');
    }

    public function updateStatus(Request $request, SOSAlert $sos): RedirectResponse
    {
        $validated = $request->validate(['status' => 'required|in:active,dispatched,handled,pending']);
        $sos->update($validated);
        AuditLog::record("Admin memperbarui status SOS #{$sos->id} menjadi {$sos->status}");

        return back()->with('success', 'Status SOS diperbarui.');
    }
}
