<?php

namespace App\Http\Controllers;

use App\Models\FieldAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FieldAssignmentController extends Controller
{
    /**
     * Tampilkan halaman Penugasan & Tracking Tim Lapangan (Fitur 3).
     */
    public function index(Request $request): View
    {
        $useLocationsTable = Schema::hasTable('inventory_locations');

        $query = DB::table('field_assignments as fa')
            ->leftJoin('users as u', 'u.id', '=', 'fa.user_id')
            ->leftJoin('reports as r', 'r.id', '=', 'fa.report_id')
            ->leftJoin('sos_alerts as s', 's.id', '=', 'fa.sos_alert_id');

        if ($useLocationsTable) {
            $query->leftJoin('inventory_locations as inv', 'inv.id', '=', 'fa.inventory_id')
                ->select([
                    'fa.*',
                    'u.name as officer_name',
                    'u.phone as officer_phone',
                    'u.role as officer_role',
                    'inv.lokasi as inventory_name',
                    'inv.location_type as inventory_category',
                    'r.title as report_title',
                    's.status as sos_status',
                ]);
        } else {
            $query->leftJoin('inventories as inv', 'inv.id', '=', 'fa.inventory_id')
                ->select([
                    'fa.*',
                    'u.name as officer_name',
                    'u.phone as officer_phone',
                    'u.role as officer_role',
                    'inv.item_name as inventory_name',
                    'inv.category as inventory_category',
                    'r.title as report_title',
                    's.status as sos_status',
                ]);
        }

        $query->orderByRaw("FIELD(fa.status, 'pending', 'in progress', 'in_progress', 'completed')")
            ->orderByDesc('fa.updated_at');

        if ($request->filled('status') && in_array($request->string('status')->toString(), FieldAssignment::STATUSES, true)) {
            $statusFilter = $request->string('status')->toString();
            if ($statusFilter === 'in progress') {
                $query->whereIn('fa.status', ['in progress', 'in_progress']);
            } else {
                $query->where('fa.status', $statusFilter);
            }
        }

        if ($request->filled('search')) {
            $keyword = $request->string('search')->toString();
            $invCol = $useLocationsTable ? 'inv.lokasi' : 'inv.item_name';
            $query->where(function ($q) use ($keyword, $invCol) {
                $q->where('fa.instruction', 'like', "%{$keyword}%")
                    ->orWhere('u.name', 'like', "%{$keyword}%")
                    ->orWhere($invCol, 'like', "%{$keyword}%");
            });
        }

        $assignments = $query->get();

        $allCounts = DB::table('field_assignments')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $officers = DB::table('users')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get(['id', 'name', 'role', 'phone']);

        if ($useLocationsTable) {
            $inventories = DB::table('inventory_locations as il')
                ->leftJoin('inventory_items as ii', 'ii.inventory_id', '=', 'il.id')
                ->whereNull('il.deleted_at')
                ->groupBy('il.id', 'il.lokasi', 'il.location_type')
                ->orderBy('il.lokasi')
                ->get([
                    'il.id',
                    'il.lokasi as item_name',
                    'il.location_type as category',
                    DB::raw('COALESCE(SUM(ii.jumlah), 0) as quantity'),
                    DB::raw("'siaga' as condition_status"),
                ]);
        } else {
            $inventories = DB::table('inventories')
                ->orderBy('item_name')
                ->get(['id', 'item_name', 'category', 'quantity', 'condition_status']);
        }

        $reports = DB::table('reports')
            ->whereNull('deleted_at')
            ->orderByDesc('id')
            ->get(['id', 'title', 'status']);

        $sosAlerts = DB::table('sos_alerts')
            ->orderByDesc('id')
            ->get(['id', 'status', 'created_at']);

        return view('field-assignments.index', [
            'assignments' => $assignments,
            'stats' => [
                'total' => $allCounts->sum(),
                'pending' => (int) ($allCounts['pending'] ?? 0),
                'in_progress' => (int) ($allCounts['in progress'] ?? 0),
                'completed' => (int) ($allCounts['completed'] ?? 0),
            ],
            'officers' => $officers,
            'inventories' => $inventories,
            'reports' => $reports,
            'sosAlerts' => $sosAlerts,
            'filters' => [
                'status' => $request->input('status', ''),
                'search' => $request->input('search', ''),
            ],
        ]);
    }

    /**
     * Buat penugasan tim lapangan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $invTable = Schema::hasTable('inventory_locations') ? 'inventory_locations' : 'inventories';

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'inventory_id' => ['required', 'integer', "exists:{$invTable},id"],
            'report_id' => ['nullable', 'integer', 'exists:reports,id'],
            'sos_alert_id' => ['nullable', 'integer', 'exists:sos_alerts,id'],
            'instruction' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:pending,in progress,completed'],
        ]);

        FieldAssignment::create($validated);

        return redirect()
            ->route('field-assignments.index')
            ->with('success', 'Penugasan tim lapangan berhasil dibuat.');
    }

    /**
     * Perbarui detail penugasan tim lapangan.
     */
    public function update(Request $request, FieldAssignment $fieldAssignment): RedirectResponse
    {
        $invTable = Schema::hasTable('inventory_locations') ? 'inventory_locations' : 'inventories';

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'inventory_id' => ['required', 'integer', "exists:{$invTable},id"],
            'report_id' => ['nullable', 'integer', 'exists:reports,id'],
            'sos_alert_id' => ['nullable', 'integer', 'exists:sos_alerts,id'],
            'instruction' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:pending,in progress,completed'],
        ]);

        $fieldAssignment->update($validated);

        return redirect()
            ->route('field-assignments.index')
            ->with('success', 'Penugasan #' . $fieldAssignment->id . ' berhasil diperbarui.');
    }

    /**
     * Ubah status penugasan dengan cepat (pending -> in progress -> completed).
     */
    public function updateStatus(Request $request, FieldAssignment $fieldAssignment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,in progress,completed'],
        ]);

        $fieldAssignment->update(['status' => $validated['status']]);

        return redirect()
            ->route('field-assignments.index')
            ->with('success', 'Status penugasan #' . $fieldAssignment->id . ' diubah menjadi "' . strtoupper($validated['status']) . '".');
    }

    /**
     * Hapus penugasan tim lapangan.
     */
    public function destroy(FieldAssignment $fieldAssignment): RedirectResponse
    {
        $id = $fieldAssignment->id;
        $fieldAssignment->delete();

        return redirect()
            ->route('field-assignments.index')
            ->with('success', 'Penugasan #' . $id . ' berhasil dihapus.');
    }

    /**
     * Ekspor daftar Penugasan Tim Lapangan ke CSV (Fitur 6).
     */
    public function exportCsv(): StreamedResponse
    {
        $useLocationsTable = Schema::hasTable('inventory_locations');

        $rowsQuery = DB::table('field_assignments as fa')
            ->leftJoin('users as u', 'u.id', '=', 'fa.user_id')
            ->leftJoin('reports as r', 'r.id', '=', 'fa.report_id');

        if ($useLocationsTable) {
            $rowsQuery->leftJoin('inventory_locations as inv', 'inv.id', '=', 'fa.inventory_id')
                ->select([
                    'fa.id',
                    'u.name as officer_name',
                    'u.phone as officer_phone',
                    'inv.lokasi as inventory_name',
                    'r.title as report_title',
                    'fa.sos_alert_id',
                    'fa.instruction',
                    'fa.status',
                    'fa.created_at',
                    'fa.updated_at',
                ]);
        } else {
            $rowsQuery->leftJoin('inventories as inv', 'inv.id', '=', 'fa.inventory_id')
                ->select([
                    'fa.id',
                    'u.name as officer_name',
                    'u.phone as officer_phone',
                    'inv.item_name as inventory_name',
                    'r.title as report_title',
                    'fa.sos_alert_id',
                    'fa.instruction',
                    'fa.status',
                    'fa.created_at',
                    'fa.updated_at',
                ]);
        }

        $rows = $rowsQuery->orderByDesc('fa.updated_at')->get();

        $filename = 'rekap-tim-lapangan-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['ID Tugas', 'Petugas Lapangan', 'No. Telepon', 'Peralatan / Inventaris', 'Ref Laporan', 'Ref SOS', 'Instruksi', 'Status', 'Dibuat', 'Diperbarui']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->id,
                    $row->officer_name ?? '-',
                    $row->officer_phone ?? '-',
                    $row->inventory_name ?? '-',
                    $row->report_title ?? '-',
                    $row->sos_alert_id ? 'SOS #' . $row->sos_alert_id : '-',
                    $row->instruction,
                    strtoupper($row->status),
                    $row->created_at,
                    $row->updated_at,
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
