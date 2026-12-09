<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Report;
use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $stats = [
            'total' => Report::count(),
            'pending' => Report::where('status', 'Pending')->count(),
            'verified' => Report::where('status', 'Verified')->count(),
            'handling' => Report::where('status', 'Handling')->count(),
            'resolved' => Report::where('status', 'Resolved')->count(),
            'rejected' => Report::where('status', 'Rejected')->count(),
        ];

        $reports = Report::with(['user', 'zone'])
            ->filter($request->only(['q', 'status', 'category', 'date']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports.index', [
            'reports' => $reports,
            'stats' => $stats,
            'categories' => ['Banjir', 'Drainase', 'Akses Tertutup', 'Lainnya'],
        ]);
    }

    public function create(): View
    {
        return view('admin.reports.create', [
            'zones' => Zone::orderBy('name')->get(),
            'categories' => ['Banjir', 'Drainase', 'Akses Tertutup', 'Lainnya'],
            'waterLevels' => ['Low' => 'Rendah', 'Med' => 'Sedang', 'High' => 'Tinggi'],
            'defaultLat' => -6.9732,
            'defaultLng' => 107.6314,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'category' => 'nullable|string',
            'water_level' => 'required|in:Low,Med,High,low,med,high',
            'zone_id' => 'nullable|exists:zones,id',
            'description' => 'required|string|min:10',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'photo' => 'required|image|max:5120',
        ]);

        $waterLevel = match (strtolower($validated['water_level'])) {
            'high' => 'High',
            'med' => 'Med',
            default => 'Low',
        };

        $latitude = (float) $validated['latitude'];
        $longitude = (float) $validated['longitude'];

        $reportData = [
            'user_id' => auth()->id(),
            'zone_id' => $validated['zone_id'] ?? null,
            'title' => $validated['title'] ?? 'Laporan Banjir / Genangan',
            'category' => $validated['category'] ?? 'Banjir',
            'water_level' => $waterLevel,
            'description' => $validated['description'],
            'photo_path' => $request->file('photo')->store('reports', 'public'),
            'latitude' => $latitude,
            'longitude' => $longitude,
            'status' => 'Pending',
        ];

        $driver = DB::connection()->getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $reportData['location'] = DB::raw("ST_SRID(Point({$longitude}, {$latitude}), 4326)");
        }

        $report = Report::create($reportData);

        AuditLog::record("Pengguna membuat laporan insiden banjir (#{$report->code} - {$report->title})");

        if ($request->routeIs('admin.reports.store')) {
            return redirect()->route('admin.reports.show', $report)->with('success', 'Laporan berhasil dibuat.');
        }

        return back()->with('success', 'Laporan berhasil dikirim dan menunggu verifikasi.');
    }

    public function show(Report $report): View
    {
        $report->load(['user', 'zone', 'fieldAssignment.user']);

        return view('admin.reports.show', [
            'report' => $report,
            'auditLogs' => AuditLog::with('user')->latest()->take(10)->get(),
        ]);
    }

    public function edit(Report $report): View
    {
        return view('admin.reports.edit', [
            'report' => $report,
            'zones' => Zone::orderBy('name')->get(),
            'categories' => ['Banjir', 'Drainase', 'Akses Tertutup', 'Lainnya'],
            'waterLevels' => ['Low' => 'Rendah', 'Med' => 'Sedang', 'High' => 'Tinggi'],
        ]);
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'water_level' => 'required|in:Low,Med,High',
            'zone_id' => 'nullable|exists:zones,id',
            'description' => 'required|string|min:10',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'photo' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $report->photo_path = $request->file('photo')->store('reports', 'public');
        }

        $report->fill($validated);
        $driver = DB::connection()->getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $report->location = DB::raw('ST_SRID(Point('.(float) $validated['longitude'].', '.(float) $validated['latitude'].'), 4326)');
        }
        $report->save();

        AuditLog::record("Admin memperbarui rincian laporan (#{$report->code} - {$report->title})");

        return redirect()->route('admin.reports.show', $report)->with('success', 'Laporan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Verified,Handling,Resolved,Rejected',
            'rejection_reason' => 'required_if:status,Rejected|nullable|string|min:5',
        ]);

        $previous = $report->status;
        $report->status = $validated['status'];
        if ($report->status === 'Rejected') {
            $report->rejection_reason = $validated['rejection_reason'];
        }
        $report->save();

        AuditLog::record("Admin mengubah status laporan #{$report->code} dari [{$previous}] menjadi [{$report->status}]");

        return redirect()->route('admin.reports.show', $report)->with('success', 'Status laporan diperbarui.');
    }

    public function destroy(Report $report): RedirectResponse
    {
        $code = $report->code;
        $report->delete();
        AuditLog::record("Admin menghapus laporan #{$code}");

        return redirect()->route('admin.reports.index')->with('success', 'Laporan berhasil dihapus.');
    }
}
