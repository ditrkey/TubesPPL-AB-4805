<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use App\Services\FloodRoutingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FloodDashboardController extends Controller
{
    public function __construct(
        private readonly FloodRoutingService $routingService
    ) {}

    /**
     * Halaman Dashboard Monitoring & Rekap Zona Banjir + Rute + Tim Lapangan (Fitur 6).
     */
    public function index(): View
    {
        $zones = Zone::withBoundaryText()
            ->orderByRaw("FIELD(risk_level, 'tinggi', 'sedang', 'rendah')")
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn (Zone $z) => $z->toSpatialArray())
            ->values()
            ->all();

        $roads = $this->routingService->evaluateRoads($zones);
        $assemblyPoints = $this->routingService->getAssemblyPoints($zones);

        $useLocationsTable = Schema::hasTable('inventory_locations');

        $assignmentsQuery = DB::table('field_assignments as fa')
            ->leftJoin('users as u', 'u.id', '=', 'fa.user_id');

        if ($useLocationsTable) {
            $assignmentsQuery->leftJoin('inventory_locations as inv', 'inv.id', '=', 'fa.inventory_id')
                ->select([
                    'fa.*',
                    'u.name as officer_name',
                    'u.phone as officer_phone',
                    'inv.lokasi as inventory_name',
                ]);
        } else {
            $assignmentsQuery->leftJoin('inventories as inv', 'inv.id', '=', 'fa.inventory_id')
                ->select([
                    'fa.*',
                    'u.name as officer_name',
                    'u.phone as officer_phone',
                    'inv.item_name as inventory_name',
                ]);
        }

        $assignments = $assignmentsQuery->orderByDesc('fa.updated_at')->get();

        $officerWorkload = DB::table('field_assignments as fa')
            ->join('users as u', 'u.id', '=', 'fa.user_id')
            ->select([
                'u.name',
                'u.phone',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN fa.status = 'pending' THEN 1 ELSE 0 END) as pending_count"),
                DB::raw("SUM(CASE WHEN fa.status = 'in progress' THEN 1 ELSE 0 END) as progress_count"),
                DB::raw("SUM(CASE WHEN fa.status = 'completed' THEN 1 ELSE 0 END) as completed_count"),
            ])
            ->groupBy('u.id', 'u.name', 'u.phone')
            ->orderByDesc('total')
            ->get();

        $zoneStats = [
            'total' => count($zones),
            'tinggi' => count(array_filter($zones, fn ($z) => $z['risk_level'] === 'tinggi')),
            'sedang' => count(array_filter($zones, fn ($z) => $z['risk_level'] === 'sedang')),
            'rendah' => count(array_filter($zones, fn ($z) => $z['risk_level'] === 'rendah')),
        ];

        $roadStats = [
            'total' => count($roads),
            'ditutup' => count(array_filter($roads, fn ($r) => $r['status'] === 'ditutup')),
            'hati_hati' => count(array_filter($roads, fn ($r) => in_array($r['status'], ['hati-hati', 'waspada'], true))),
            'aman' => count(array_filter($roads, fn ($r) => $r['status'] === 'aman')),
        ];

        $teamStats = [
            'total' => $assignments->count(),
            'pending' => $assignments->where('status', 'pending')->count(),
            'in_progress' => $assignments->where('status', 'in progress')->count(),
            'completed' => $assignments->where('status', 'completed')->count(),
        ];

        return view('dashboard.flood-monitoring', [
            'zones' => $zones,
            'roads' => $roads,
            'assemblyPoints' => $assemblyPoints,
            'assignments' => $assignments,
            'officerWorkload' => $officerWorkload,
            'zoneStats' => $zoneStats,
            'roadStats' => $roadStats,
            'teamStats' => $teamStats,
        ]);
    }

    /**
     * Ekspor Rekap Gabungan (Zona Banjir + Status Akses Jalan + Tim Lapangan) ke CSV.
     */
    public function exportSummaryCsv(): StreamedResponse
    {
        $zones = Zone::withBoundaryText()->get()->map(fn (Zone $z) => $z->toSpatialArray())->values()->all();
        $roads = $this->routingService->evaluateRoads($zones);
        $useLocationsTable = Schema::hasTable('inventory_locations');
        $assignmentsQuery = DB::table('field_assignments as fa')
            ->leftJoin('users as u', 'u.id', '=', 'fa.user_id');

        if ($useLocationsTable) {
            $assignmentsQuery->leftJoin('inventory_locations as inv', 'inv.id', '=', 'fa.inventory_id')
                ->select(['fa.id', 'u.name as officer_name', 'inv.lokasi as item_name', 'fa.instruction', 'fa.status', 'fa.updated_at']);
        } else {
            $assignmentsQuery->leftJoin('inventories as inv', 'inv.id', '=', 'fa.inventory_id')
                ->select(['fa.id', 'u.name as officer_name', 'inv.item_name', 'fa.instruction', 'fa.status', 'fa.updated_at']);
        }

        $assignments = $assignmentsQuery->orderByDesc('fa.updated_at')->get();

        $filename = 'laporan-siagakampus-zona-rute-tim-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($zones, $roads, $assignments) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['=== LAPORAN MONITORING ZONA BANJIR, RUTE AKSES & TIM LAPANGAN ===']);
            fputcsv($handle, ['Waktu Cetak', now()->format('d M Y H:i:s')]);
            fputcsv($handle, []);

            fputcsv($handle, ['--- BAGIAN 1: ZONA BANJIR AKTIF ---']);
            fputcsv($handle, ['ID', 'Nama Zona', 'Risiko', 'Deskripsi', 'Terakhir Diperbarui']);
            foreach ($zones as $z) {
                fputcsv($handle, [$z['id'], $z['name'], strtoupper($z['risk_level']), $z['description'], $z['updated_at']]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['--- BAGIAN 2: STATUS AKSES JALAN KAMPUS ---']);
            fputcsv($handle, ['Segmen Jalan', 'Jarak (m)', 'Status Akses', 'Zona Terkait']);
            foreach ($roads as $r) {
                $zoneNames = implode('; ', array_column($r['affected_zones'], 'name')) ?: 'Tidak ada';
                fputcsv($handle, [$r['name'], $r['distance_m'], $r['status_label'], $zoneNames]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['--- BAGIAN 3: PENUGASAN TIM LAPANGAN ---']);
            fputcsv($handle, ['ID', 'Petugas', 'Peralatan', 'Instruksi', 'Status', 'Diperbarui']);
            foreach ($assignments as $a) {
                fputcsv($handle, [$a->id, $a->officer_name ?? '-', $a->item_name ?? '-', $a->instruction, strtoupper($a->status), $a->updated_at]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
