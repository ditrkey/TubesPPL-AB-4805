<?php

namespace App\Http\Controllers;

use App\Models\FieldAssignment;
use App\Models\Zone;
use App\Services\FloodRoutingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MapController extends Controller
{
    public function __construct(
        private readonly FloodRoutingService $routingService
    ) {}

    /**
     * 1. Menampilkan Halaman Peta Interaktif SiagaKampus (Fitur 1, 2, 4, 5)
     */
    public function index(): View
    {
        $zones = Zone::withBoundaryText()
            ->orderByRaw("FIELD(risk_level, 'tinggi', 'sedang', 'rendah')")
            ->get()
            ->map(fn (Zone $z) => $z->toSpatialArray())
            ->values()
            ->all();

        $nodes = array_values($this->routingService->getNodes());
        $assemblyPoints = $this->routingService->getAssemblyPoints($zones);
        $roads = $this->routingService->evaluateRoads($zones);

        return view('map', [
            'nodes' => $nodes,
            'assemblyPoints' => $assemblyPoints,
            'roads' => $roads,
            'zonesCount' => count($zones),
        ]);
    }

    /**
     * 2. Endpoint JSON layer spasial OpenLayers (Zona Banjir, Status Jalan, Titik Kumpul)
     */
    public function data(Request $request): JsonResponse
    {
        $query = Zone::withBoundaryText()
            ->orderByRaw("FIELD(risk_level, 'tinggi', 'sedang', 'rendah')")
            ->orderByDesc('updated_at');

        if ($request->filled('risk_level') && in_array($request->string('risk_level')->toString(), ['rendah', 'sedang', 'tinggi'], true)) {
            $query->where('risk_level', $request->string('risk_level')->toString());
        }

        if ($request->filled('search')) {
            $keyword = $request->string('search')->toString();
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        $filteredZones = $query->get()->map(fn (Zone $z) => $z->toSpatialArray())->values()->all();

        // Status jalan & titik kumpul selalu dihitung dari seluruh zona aktif agar akurat
        $allZones = Zone::withBoundaryText()->get()->map(fn (Zone $z) => $z->toSpatialArray())->values()->all();
        $roads = $this->routingService->evaluateRoads($allZones);
        $assemblyPoints = $this->routingService->getAssemblyPoints($allZones, $request->input('origin'));

        return response()->json([
            'zones' => $filteredZones,
            'roads' => $roads,
            'assembly_points' => $assemblyPoints,
            'nodes' => array_values($this->routingService->getNodes()),
            'summary' => [
                'total_zones' => count($allZones),
                'tinggi' => count(array_filter($allZones, fn ($z) => $z['risk_level'] === 'tinggi')),
                'sedang' => count(array_filter($allZones, fn ($z) => $z['risk_level'] === 'sedang')),
                'rendah' => count(array_filter($allZones, fn ($z) => $z['risk_level'] === 'rendah')),
                'roads_closed' => count(array_filter($roads, fn ($r) => $r['status'] === 'ditutup')),
                'roads_caution' => count(array_filter($roads, fn ($r) => in_array($r['status'], ['hati-hati', 'waspada'], true))),
                'roads_safe' => count(array_filter($roads, fn ($r) => $r['status'] === 'aman')),
                'active_assignments' => FieldAssignment::whereIn('status', ['pending', 'in progress', 'in_progress'])->count(),
            ],
        ]);
    }

    /**
     * 3. Endpoint Kalkulasi Rute Aman / Evakuasi Banjir (Fitur 2)
     */
    public function route(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'from' => ['required', 'string'],
            'to' => ['required', 'string'],
        ]);

        $allZones = Zone::withBoundaryText()->get()->map(fn (Zone $z) => $z->toSpatialArray())->values()->all();
        $result = $this->routingService->findSafeRoute($validated['from'], $validated['to'], $allZones);

        if (empty($result['success'])) {
            return response()->json($result, 422);
        }

        return response()->json($result);
    }
}
