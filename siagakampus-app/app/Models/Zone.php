<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Zone extends Model
{
    use SoftDeletes;

    protected $table = 'zones';

    protected $fillable = [
        'name',
        'description',
        'risk_level',
        'boundary',
    ];

    public function setRiskLevelAttribute(string $value): void
    {
        $normalized = strtolower(trim($value));
        $this->attributes['risk_level'] = in_array($normalized, ['rendah', 'sedang', 'tinggi'], true)
            ? $normalized
            : 'rendah';
    }

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Ambil semua zona aktif beserta WKT boundary-nya secara aman di MariaDB/MySQL.
     */
    public static function withBoundaryText()
    {
        return static::query()->select([
            'id',
            'name',
            'description',
            'risk_level',
            'created_at',
            'updated_at',
            DB::raw('ST_AsText(boundary) as boundary_wkt'),
        ]);
    }

    public function parkingZones(): HasMany
    {
        return $this->hasMany(ParkingZone::class, 'zone_id');
    }

    /**
     * Konversi array koordinat [[lon, lat], ...] menjadi string WKT POLYGON yang tertutup.
     */
    public static function coordinatesToWkt(array $ring): string
    {
        $points = [];
        foreach ($ring as $coord) {
            if (!is_array($coord) || count($coord) < 2) {
                continue;
            }
            $lon = (float) $coord[0];
            $lat = (float) $coord[1];
            $points[] = [$lon, $lat];
        }

        if (count($points) < 3) {
            throw new \InvalidArgumentException('Poligon zona harus memiliki minimal 3 titik koordinat.');
        }

        // Pastikan poligon tertutup (titik akhir = titik awal)
        $first = $points[0];
        $last = $points[count($points) - 1];
        if (abs($first[0] - $last[0]) > 1e-9 || abs($first[1] - $last[1]) > 1e-9) {
            $points[] = $first;
        }

        $pairs = array_map(fn ($p) => sprintf('%.6F %.6F', $p[0], $p[1]), $points);

        return 'POLYGON((' . implode(', ', $pairs) . '))';
    }

    /**
     * Parsing WKT POLYGON((lon lat, ...)) menjadi array koordinat [[lon, lat], ...].
     */
    public static function wktToCoordinates(?string $wkt): array
    {
        if (!$wkt) {
            return [];
        }

        if (!preg_match('/POLYGON\s*\(\(\s*(.+?)\s*\)\)/i', $wkt, $matches)) {
            return [];
        }

        $coords = [];
        $pairs = explode(',', $matches[1]);
        foreach ($pairs as $pair) {
            $parts = preg_split('/\s+/', trim($pair));
            if (count($parts) >= 2) {
                $coords[] = [(float) $parts[0], (float) $parts[1]];
            }
        }

        return $coords;
    }

    /**
     * Hitung titik tengah (centroid sederhana) dari array koordinat poligon.
     */
    public static function computeCentroid(array $coords): array
    {
        if (empty($coords)) {
            return [107.6306, -6.9740];
        }

        $count = count($coords);
        // Jangan hitung ulang titik penutup jika sama dengan titik awal
        if ($count > 1) {
            $first = $coords[0];
            $last = $coords[$count - 1];
            if (abs($first[0] - $last[0]) < 1e-9 && abs($first[1] - $last[1]) < 1e-9) {
                $count--;
            }
        }

        $sumLon = 0.0;
        $sumLat = 0.0;
        for ($i = 0; $i < $count; $i++) {
            $sumLon += $coords[$i][0];
            $sumLat += $coords[$i][1];
        }

        return [round($sumLon / max(1, $count), 6), round($sumLat / max(1, $count), 6)];
    }

    /**
     * Format objek zona ke bentuk array siap GeoJSON/API.
     */
    public function toSpatialArray(): array
    {
        $coords = self::wktToCoordinates($this->boundary_wkt ?? null);
        $centroid = self::computeCentroid($coords);

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'risk_level' => $this->risk_level,
            'coordinates' => $coords,
            'centroid' => $centroid,
            'created_at' => optional($this->created_at)->format('d M Y H:i'),
            'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
        ];
    }
}
