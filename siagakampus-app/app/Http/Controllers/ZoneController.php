<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ZoneController extends Controller
{
    /**
     * Tampilkan halaman Manajemen Zona Banjir (Fitur 1 & 4).
     */
    public function index(Request $request): View
    {
        if ($request->routeIs('admin.zones.*')) {
            $zones = Zone::query()
                ->orderByRaw("FIELD(risk_level, 'tinggi', 'sedang', 'rendah')")
                ->latest()
                ->get();

            return view('admin.zones', compact('zones'));
        }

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

        $zones = $query->get()->map(fn (Zone $z) => $z->toSpatialArray());
        $allZones = Zone::select('risk_level')->get();

        return view('zones.index', [
            'zones' => $zones,
            'stats' => [
                'total' => $allZones->count(),
                'tinggi' => $allZones->where('risk_level', 'tinggi')->count(),
                'sedang' => $allZones->where('risk_level', 'sedang')->count(),
                'rendah' => $allZones->where('risk_level', 'rendah')->count(),
            ],
            'filters' => [
                'risk_level' => $request->input('risk_level', ''),
                'search' => $request->input('search', ''),
            ],
        ]);
    }

    /**
     * Simpan zona banjir baru beserta koordinat poligon spasialnya.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->routeIs('admin.zones.*')) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string', 'max:2000'],
                'risk_level' => ['required', 'in:rendah,sedang,tinggi'],
            ]);

            Zone::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? '',
                'risk_level' => $validated['risk_level'],
            ]);

            return redirect()
                ->route('admin.zones.index')
                ->with('success', 'Zona banjir "' . $validated['name'] . '" berhasil ditambahkan.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'risk_level' => ['required', 'in:rendah,sedang,tinggi'],
            'coordinates_json' => ['required', 'string'],
        ], [
            'name.required' => 'Nama lokasi / zona banjir wajib diisi.',
            'description.required' => 'Deskripsi kondisi banjir wajib diisi.',
            'coordinates_json.required' => 'Area poligon belum digambar di peta! Silakan klik minimal 3 titik sudut pada peta di sebelah kanan terlebih dahulu sebelum klik Simpan.',
        ]);

        $coords = json_decode($validated['coordinates_json'], true);
        if (!is_array($coords) || count($coords) < 3) {
            return back()
                ->withInput()
                ->withErrors(['coordinates_json' => 'Silakan klik minimal 3 titik di peta untuk membentuk poligon zona banjir.']);
        }

        $wkt = Zone::coordinatesToWkt($coords);

        DB::table('zones')->insert([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'risk_level' => $validated['risk_level'],
            'boundary' => DB::raw("ST_GeomFromText('" . $wkt . "')"),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('zones.index')
            ->with('success', 'Zona banjir "' . $validated['name'] . '" berhasil ditambahkan ke peta.');
    }

    /**
     * Perbarui data & batas poligon zona banjir.
     */
    public function update(Request $request, Zone $zone): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'risk_level' => ['required', 'in:rendah,sedang,tinggi'],
            'coordinates_json' => ['nullable', 'string'],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'description' => $validated['description'],
            'risk_level' => $validated['risk_level'],
            'updated_at' => now(),
        ];

        if (!empty($validated['coordinates_json'])) {
            $coords = json_decode($validated['coordinates_json'], true);
            if (!is_array($coords) || count($coords) < 3) {
                return back()
                    ->withInput()
                    ->withErrors(['coordinates_json' => 'Koordinat poligon zona harus memiliki minimal 3 titik.']);
            }
            $wkt = Zone::coordinatesToWkt($coords);
            $updateData['boundary'] = DB::raw("ST_GeomFromText('" . $wkt . "')");
        }

        DB::table('zones')->where('id', $zone->id)->update($updateData);

        return redirect()
            ->route('zones.index')
            ->with('success', 'Zona banjir "' . $validated['name'] . '" berhasil diperbarui.');
    }

    /**
     * Perbarui tingkat risiko zona banjir (Admin PBI-02).
     */
    public function updateRisk(Request $request, Zone $zone): RedirectResponse
    {
        $validated = $request->validate([
            'risk_level' => ['required', 'in:rendah,sedang,tinggi'],
        ]);

        $zone->update(['risk_level' => $validated['risk_level']]);

        return back()->with('success', 'Tingkat risiko zona "' . $zone->name . '" berhasil diperbarui.');
    }

    /**
     * Hapus (soft-delete) zona banjir.
     */
    public function destroy(Request $request, Zone $zone): RedirectResponse
    {
        $name = $zone->name;
        $zone->delete();

        $redirectRoute = $request->routeIs('admin.zones.*') ? 'admin.zones.index' : 'zones.index';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Zona banjir "' . $name . '" berhasil dihapus dari peta aktif.');
    }

    /**
     * Ekspor daftar Zona Banjir ke file CSV (Fitur 6).
     */
    public function exportCsv(): StreamedResponse
    {
        $zones = Zone::withBoundaryText()
            ->orderByRaw("FIELD(risk_level, 'tinggi', 'sedang', 'rendah')")
            ->get();

        $filename = 'rekap-zona-banjir-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($zones) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter dengan rapi
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['ID', 'Nama Zona', 'Tingkat Risiko', 'Deskripsi', 'Titik Tengah (Lon, Lat)', 'WKT Poligon', 'Terakhir Diperbarui']);

            foreach ($zones as $z) {
                $spatial = $z->toSpatialArray();
                fputcsv($handle, [
                    $z->id,
                    $z->name,
                    strtoupper($z->risk_level),
                    $z->description,
                    implode(', ', $spatial['centroid']),
                    $z->boundary_wkt,
                    optional($z->updated_at)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
