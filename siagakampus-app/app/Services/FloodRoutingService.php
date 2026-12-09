<?php

namespace App\Services;

class FloodRoutingService
{
    /**
     * Node jaringan jalan & landmark utama Kampus Telkom University.
     * Format koordinat: [longitude, latitude] (EPSG:4326)
     */
    public function getNodes(): array
    {
        return [
            'gerbang_utama' => [
                'id' => 'gerbang_utama',
                'name' => 'Gerbang Utama Tel-U (Jl. Telekomunikasi)',
                'coords' => [107.6303, -6.9731],
                'is_assembly' => false,
            ],
            'rektorat' => [
                'id' => 'rektorat',
                'name' => 'Gedung Bangkit (Rektorat)',
                'coords' => [107.6306, -6.9740],
                'is_assembly' => true,
                'assembly_info' => [
                    'elevation' => 'Tinggi (+3m dari jalan utama)',
                    'capacity' => '450 orang',
                    'facilities' => 'Posko Utama, Listrik Cadangan, Akses Ambulans',
                ],
            ],
            'gku' => [
                'id' => 'gku',
                'name' => 'Gedung Kuliah Umum (GKU / Cacuk)',
                'coords' => [107.6317, -6.9729],
                'is_assembly' => false,
            ],
            'open_library' => [
                'id' => 'open_library',
                'name' => 'Open Library / Gedung Manterawu',
                'coords' => [107.6313, -6.9718],
                'is_assembly' => true,
                'assembly_info' => [
                    'elevation' => 'Tinggi (Lantai 2-5 aman)',
                    'capacity' => '500 orang',
                    'facilities' => 'Ruang Tertutup, Wi-Fi Darurat, Toilet & Air Bersih',
                ],
            ],
            'tuch' => [
                'id' => 'tuch',
                'name' => 'Telkom University Convention Hall (TUCH)',
                'coords' => [107.6296, -6.9717],
                'is_assembly' => true,
                'assembly_info' => [
                    'elevation' => 'Tinggi & Lapang',
                    'capacity' => '800 orang',
                    'facilities' => 'Posko P3K, Area Parkir Tinggi, Logistik',
                ],
            ],
            'tult' => [
                'id' => 'tult',
                'name' => 'Telkom University Landmark Tower (TULT)',
                'coords' => [107.6283, -6.9693],
                'is_assembly' => true,
                'assembly_info' => [
                    'elevation' => 'Sangat Tinggi (Gedung Bertingkat)',
                    'capacity' => '1.000 orang',
                    'facilities' => 'Ruang Evakuasi Luas, Genset, Helipad/Akses Utara',
                ],
            ],
            'fik' => [
                'id' => 'fik',
                'name' => 'Gedung Fakultas Industri Kreatif (FIK)',
                'coords' => [107.6289, -6.9725],
                'is_assembly' => false,
            ],
            'jl_telekom_barat' => [
                'id' => 'jl_telekom_barat',
                'name' => 'Simpang Jl. Telekomunikasi Barat',
                'coords' => [107.6274, -6.9737],
                'is_assembly' => false,
            ],
            'parkir_feb' => [
                'id' => 'parkir_feb',
                'name' => 'Area Fakultas Ekonomi & Bisnis (FEB)',
                'coords' => [107.6283, -6.9750],
                'is_assembly' => false,
            ],
            'situ_techno' => [
                'id' => 'situ_techno',
                'name' => 'Koridor Situ Techno (Danau Galau)',
                'coords' => [107.6297, -6.9758],
                'is_assembly' => false,
            ],
            'msu' => [
                'id' => 'msu',
                'name' => 'Masjid Syamsul Ulum (MSU)',
                'coords' => [107.6326, -6.9756],
                'is_assembly' => true,
                'assembly_info' => [
                    'elevation' => 'Tinggi (Lantai 1 & 2 Luas)',
                    'capacity' => '650 orang',
                    'facilities' => 'Tempat Ibadah, Dapur Umum, Air Bersih, P3K',
                ],
            ],
            'simpang_timur' => [
                'id' => 'simpang_timur',
                'name' => 'Simpang Lingkar Timur (Dekat GKU - MSU)',
                'coords' => [107.6327, -6.9741],
                'is_assembly' => false,
            ],
            'asrama_putra' => [
                'id' => 'asrama_putra',
                'name' => 'Kawasan Asrama Putra & Akses Sukabirus',
                'coords' => [107.6335, -6.9774],
                'is_assembly' => false,
            ],
            'gerbang_sukapura' => [
                'id' => 'gerbang_sukapura',
                'name' => 'Gerbang Belakang Sukapura',
                'coords' => [107.6324, -6.9702],
                'is_assembly' => false,
            ],
        ];
    }

    /**
     * Segmen jalan penghubung antar-node di Kampus Telkom University.
     */
    public function getEdges(): array
    {
        return [
            ['id' => 'r1', 'name' => 'Jl. Telekomunikasi (Gerbang Utama - Rektorat)', 'from' => 'gerbang_utama', 'to' => 'rektorat'],
            ['id' => 'r2', 'name' => 'Jl. Lingkar Tengah (Gerbang Utama - GKU)', 'from' => 'gerbang_utama', 'to' => 'gku'],
            ['id' => 'r3', 'name' => 'Jl. Boulevard Utara (Gerbang Utama - TUCH)', 'from' => 'gerbang_utama', 'to' => 'tuch'],
            ['id' => 'r4', 'name' => 'Jl. Barat FIK (Gerbang Utama - FIK)', 'from' => 'gerbang_utama', 'to' => 'fik'],
            ['id' => 'r5', 'name' => 'Koridor Manterawu (GKU - Open Library)', 'from' => 'gku', 'to' => 'open_library'],
            ['id' => 'r6', 'name' => 'Jl. Lingkar Timur (GKU - Simpang Timur)', 'from' => 'gku', 'to' => 'simpang_timur'],
            ['id' => 'r7', 'name' => 'Jl. Penghubung Rektorat - Simpang Timur', 'from' => 'rektorat', 'to' => 'simpang_timur'],
            ['id' => 'r8', 'name' => 'Akses MSU Utara (Simpang Timur - MSU)', 'from' => 'simpang_timur', 'to' => 'msu'],
            ['id' => 'r9', 'name' => 'Jl. Asrama Putra (MSU - Asrama Putra)', 'from' => 'msu', 'to' => 'asrama_putra'],
            ['id' => 'r10', 'name' => 'Jl. Selatan Situ Techno (Situ Techno - MSU)', 'from' => 'situ_techno', 'to' => 'msu'],
            ['id' => 'r11', 'name' => 'Jl. Sisi Danau (Rektorat - Situ Techno)', 'from' => 'rektorat', 'to' => 'situ_techno'],
            ['id' => 'r12', 'name' => 'Jl. FEB - Situ Techno', 'from' => 'parkir_feb', 'to' => 'situ_techno'],
            ['id' => 'r13', 'name' => 'Jl. FEB - Rektorat', 'from' => 'parkir_feb', 'to' => 'rektorat'],
            ['id' => 'r14', 'name' => 'Jl. Telekomunikasi Sisi Barat (Simpang Barat - FEB)', 'from' => 'jl_telekom_barat', 'to' => 'parkir_feb'],
            ['id' => 'r15', 'name' => 'Jl. FIK - Simpang Barat', 'from' => 'fik', 'to' => 'jl_telekom_barat'],
            ['id' => 'r16', 'name' => 'Jl. FIK - TUCH', 'from' => 'fik', 'to' => 'tuch'],
            ['id' => 'r17', 'name' => 'Jl. Perpustakaan (TUCH - Open Library)', 'from' => 'tuch', 'to' => 'open_library'],
            ['id' => 'r18', 'name' => 'Jl. Akses TULT Barat (TUCH - TULT)', 'from' => 'tuch', 'to' => 'tult'],
            ['id' => 'r19', 'name' => 'Jl. Akses TULT Utara (Open Library - TULT)', 'from' => 'open_library', 'to' => 'tult'],
            ['id' => 'r20', 'name' => 'Jl. Sukapura Selatan (Open Library - Gerbang Sukapura)', 'from' => 'open_library', 'to' => 'gerbang_sukapura'],
            ['id' => 'r21', 'name' => 'Jl. Sukapura Utara (TULT - Gerbang Sukapura)', 'from' => 'tult', 'to' => 'gerbang_sukapura'],
            ['id' => 'r22', 'name' => 'Jl. Lingkar Sukapura - GKU', 'from' => 'gerbang_sukapura', 'to' => 'gku'],
            ['id' => 'r23', 'name' => 'Jl. Alternatif Sukabirus Barat (Situ Techno - Asrama Putra)', 'from' => 'situ_techno', 'to' => 'asrama_putra'],
        ];
    }

    /**
     * Evaluasi status akses seluruh jalan kampus berdasarkan zona banjir aktif di database.
     */
    public function evaluateRoads(array $zones): array
    {
        $nodes = $this->getNodes();
        $roads = [];

        foreach ($this->getEdges() as $edge) {
            $p1 = $nodes[$edge['from']]['coords'];
            $p2 = $nodes[$edge['to']]['coords'];
            $distanceMeters = $this->haversineMeters($p1, $p2);

            $highestRisk = 'aman';
            $affectedZones = [];

            foreach ($zones as $zone) {
                $polygon = $zone['coordinates'] ?? [];
                if (count($polygon) < 3) {
                    continue;
                }

                if ($this->segmentIntersectsPolygon($p1, $p2, $polygon)) {
                    $affectedZones[] = [
                        'id' => $zone['id'],
                        'name' => $zone['name'],
                        'risk_level' => $zone['risk_level'],
                    ];
                    $highestRisk = $this->maxRisk($highestRisk, $zone['risk_level']);
                }
            }

            $status = match ($highestRisk) {
                'tinggi' => 'ditutup',
                'sedang' => 'hati-hati',
                'rendah' => 'waspada',
                default => 'aman',
            };

            $statusLabel = match ($status) {
                'ditutup' => 'Ditutup Banjir',
                'hati-hati' => 'Hati-hati (Genangan Sedang)',
                'waspada' => 'Waspada (Genangan Dangkal)',
                default => 'Aman Dilalui',
            };

            $roads[] = [
                'id' => $edge['id'],
                'name' => $edge['name'],
                'from' => $edge['from'],
                'to' => $edge['to'],
                'coordinates' => [$p1, $p2],
                'distance_m' => round($distanceMeters),
                'risk_level' => $highestRisk,
                'status' => $status,
                'status_label' => $statusLabel,
                'affected_zones' => $affectedZones,
            ];
        }

        return $roads;
    }

    /**
     * Hitung rute aman menghindari zona banjir menggunakan algoritma Dijkstra.
     * Jika $toId === 'nearest_safe', otomatis memilih titik kumpul aman terbaik.
     */
    public function findSafeRoute(string $fromId, string $toId, array $zones): array
    {
        $nodes = $this->getNodes();
        if (!isset($nodes[$fromId])) {
            return ['success' => false, 'message' => 'Titik asal tidak ditemukan.'];
        }

        $roads = $this->evaluateRoads($zones);

        // Bangun adjacency list dengan bobot penalti berdasarkan tingkat risiko banjir
        $adj = [];
        foreach ($nodes as $id => $_) {
            $adj[$id] = [];
        }

        foreach ($roads as $road) {
            $penalty = match ($road['risk_level']) {
                'tinggi' => 50.0,  // Hindari sekuat mungkin; hanya dipakai jika benar-benar terisolasi
                'sedang' => 6.0,   // Alihkan ke rute kering jika tersedia
                'rendah' => 1.6,   // Sedikit dihindari
                default => 1.0,
            };

            $weight = $road['distance_m'] * $penalty;
            $adj[$road['from']][] = ['to' => $road['to'], 'weight' => $weight, 'road' => $road];
            $adj[$road['to']][] = ['to' => $road['from'], 'weight' => $weight, 'road' => $road];
        }

        // Jalankan Dijkstra dari $fromId
        $dist = [];
        $prevNode = [];
        $prevRoad = [];
        $visited = [];

        foreach ($nodes as $id => $_) {
            $dist[$id] = INF;
            $prevNode[$id] = null;
            $prevRoad[$id] = null;
        }
        $dist[$fromId] = 0.0;

        while (count($visited) < count($nodes)) {
            $current = null;
            $minDist = INF;
            foreach ($dist as $nodeId => $d) {
                if (!isset($visited[$nodeId]) && $d < $minDist) {
                    $minDist = $d;
                    $current = $nodeId;
                }
            }

            if ($current === null) {
                break;
            }
            $visited[$current] = true;

            foreach ($adj[$current] as $edge) {
                $neighbor = $edge['to'];
                if (isset($visited[$neighbor])) {
                    continue;
                }
                $alt = $dist[$current] + $edge['weight'];
                if ($alt < $dist[$neighbor]) {
                    $dist[$neighbor] = $alt;
                    $prevNode[$neighbor] = $current;
                    $prevRoad[$neighbor] = $edge['road'];
                }
            }
        }

        // Tentukan target node
        $targetId = $toId;
        if ($toId === 'nearest_safe') {
            $bestSafe = null;
            $bestScore = INF;
            foreach ($nodes as $id => $node) {
                if (!empty($node['is_assembly']) && $id !== $fromId && $dist[$id] < $bestScore) {
                    $bestScore = $dist[$id];
                    $bestSafe = $id;
                }
            }
            $targetId = $bestSafe ?? 'rektorat';
        }

        if (!isset($nodes[$targetId])) {
            return ['success' => false, 'message' => 'Titik tujuan tidak ditemukan.'];
        }

        if ($fromId === $targetId) {
            return [
                'success' => true,
                'from' => $nodes[$fromId],
                'to' => $nodes[$targetId],
                'coordinates' => [$nodes[$fromId]['coords']],
                'distance_m' => 0,
                'walking_minutes' => 0,
                'vehicle_minutes' => 0,
                'safety_status' => 'aman',
                'safety_label' => 'Anda sudah berada di lokasi tujuan',
                'warnings' => [],
                'steps' => [
                    [
                        'road_name' => 'Lokasi Anda saat ini',
                        'from_name' => $nodes[$fromId]['name'],
                        'to_name' => $nodes[$targetId]['name'],
                        'distance_m' => 0,
                        'status' => 'aman',
                        'status_label' => 'Aman',
                    ],
                ],
            ];
        }

        // Rekonstruksi jalur
        $pathNodes = [];
        $pathRoads = [];
        $curr = $targetId;
        while ($curr !== null) {
            array_unshift($pathNodes, $curr);
            if ($prevRoad[$curr] !== null) {
                array_unshift($pathRoads, $prevRoad[$curr]);
            }
            $curr = $prevNode[$curr];
        }

        $coordinates = [];
        foreach ($pathNodes as $nodeId) {
            $coordinates[] = $nodes[$nodeId]['coords'];
        }

        $totalDistance = 0;
        $routeMaxRisk = 'aman';
        $warnings = [];
        $steps = [];

        foreach ($pathRoads as $idx => $road) {
            $totalDistance += $road['distance_m'];
            $routeMaxRisk = $this->maxRisk($routeMaxRisk, $road['risk_level']);

            $stepFrom = $nodes[$pathNodes[$idx]]['name'];
            $stepTo = $nodes[$pathNodes[$idx + 1]]['name'];

            $steps[] = [
                'road_name' => $road['name'],
                'from_name' => $stepFrom,
                'to_name' => $stepTo,
                'distance_m' => $road['distance_m'],
                'status' => $road['status'],
                'status_label' => $road['status_label'],
            ];

            if ($road['risk_level'] !== 'aman') {
                foreach ($road['affected_zones'] as $az) {
                    $warnings[] = "Segmen {$road['name']} bersinggungan dengan {$az['name']} (risiko {$az['risk_level']}).";
                }
            }
        }

        $safetyLabel = match ($routeMaxRisk) {
            'tinggi' => 'Darurat: Sebagian akses asal/tujuan tergenang tinggi, gunakan evakuasi tim lapangan',
            'sedang' => 'Rute Alternatif Waspada (hindari kendaraan pendek)',
            'rendah' => 'Rute Relatif Aman (ada genangan ringan)',
            default => 'Rute Aman 100% Bebas Zona Banjir Aktif',
        };

        return [
            'success' => true,
            'from' => $nodes[$fromId],
            'to' => $nodes[$targetId],
            'coordinates' => $coordinates,
            'distance_m' => round($totalDistance),
            'walking_minutes' => max(1, (int) ceil($totalDistance / 75)),
            'vehicle_minutes' => max(1, (int) ceil($totalDistance / 300)),
            'safety_status' => $routeMaxRisk === 'aman' ? 'aman' : ($routeMaxRisk === 'tinggi' ? 'darurat' : 'waspada'),
            'safety_label' => $safetyLabel,
            'warnings' => array_values(array_unique($warnings)),
            'steps' => $steps,
        ];
    }

    /**
     * Daftar titik kumpul evakuasi aman beserta status keamanannya terhadap zona banjir aktif.
     */
    public function getAssemblyPoints(array $zones, ?string $fromId = null): array
    {
        $nodes = $this->getNodes();
        $points = [];

        foreach ($nodes as $id => $node) {
            if (empty($node['is_assembly'])) {
                continue;
            }

            $pointRisk = 'aman';
            foreach ($zones as $zone) {
                $polygon = $zone['coordinates'] ?? [];
                if (count($polygon) >= 3 && $this->pointInPolygon($node['coords'], $polygon)) {
                    $pointRisk = $this->maxRisk($pointRisk, $zone['risk_level']);
                }
            }

            $distanceFromOrigin = null;
            if ($fromId && isset($nodes[$fromId])) {
                $distanceFromOrigin = round($this->haversineMeters($nodes[$fromId]['coords'], $node['coords']));
            }

            $points[] = [
                'id' => $node['id'],
                'name' => $node['name'],
                'coords' => $node['coords'],
                'elevation' => $node['assembly_info']['elevation'] ?? 'Tinggi',
                'capacity' => $node['assembly_info']['capacity'] ?? '-',
                'facilities' => $node['assembly_info']['facilities'] ?? '-',
                'status' => $pointRisk === 'aman' ? 'aman' : 'waspada',
                'status_label' => $pointRisk === 'aman' ? 'Siaga & Aman' : 'Terdampak Genangan',
                'distance_m' => $distanceFromOrigin,
            ];
        }

        if ($fromId) {
            usort($points, fn ($a, $b) => ($a['distance_m'] ?? 999999) <=> ($b['distance_m'] ?? 999999));
        }

        return $points;
    }

    /**
     * Hitung jarak meter antara dua titik [lon, lat] menggunakan rumus Haversine.
     */
    private function haversineMeters(array $p1, array $p2): float
    {
        $earthRadius = 6371000.0;
        $lat1 = deg2rad($p1[1]);
        $lat2 = deg2rad($p2[1]);
        $dLat = deg2rad($p2[1] - $p1[1]);
        $dLon = deg2rad($p2[0] - $p1[0]);

        $a = sin($dLat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dLon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Cek apakah segmen garis p1-p2 bersinggungan atau berada di dalam poligon.
     */
    private function segmentIntersectsPolygon(array $p1, array $p2, array $polygon): bool
    {
        // 1. Cek beberapa titik sampel sepanjang segmen (termasuk ujung dan titik tengah)
        $samples = 8;
        for ($i = 0; $i <= $samples; $i++) {
            $t = $i / $samples;
            $pt = [
                $p1[0] + ($p2[0] - $p1[0]) * $t,
                $p1[1] + ($p2[1] - $p1[1]) * $t,
            ];
            if ($this->pointInPolygon($pt, $polygon)) {
                return true;
            }
        }

        // 2. Cek perpotongan segmen dengan setiap sisi poligon
        $n = count($polygon);
        for ($i = 0; $i < $n - 1; $i++) {
            if ($this->segmentsIntersect($p1, $p2, $polygon[$i], $polygon[$i + 1])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Algoritma Ray-Casting untuk cek titik di dalam poligon.
     */
    private function pointInPolygon(array $point, array $polygon): bool
    {
        $x = $point[0];
        $y = $point[1];
        $inside = false;
        $n = count($polygon);

        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $xi = $polygon[$i][0];
            $yi = $polygon[$i][1];
            $xj = $polygon[$j][0];
            $yj = $polygon[$j][1];

            $intersect = (($yi > $y) !== ($yj > $y))
                && ($x < ($xj - $xi) * ($y - $yi) / (($yj - $yi) ?: 1e-12) + $xi);
            if ($intersect) {
                $inside = !$inside;
            }
        }

        return $inside;
    }

    private function segmentsIntersect(array $a, array $b, array $c, array $d): bool
    {
        $o1 = $this->orientation($a, $b, $c);
        $o2 = $this->orientation($a, $b, $d);
        $o3 = $this->orientation($c, $d, $a);
        $o4 = $this->orientation($c, $d, $b);

        return ($o1 !== $o2) && ($o3 !== $o4);
    }

    private function orientation(array $p, array $q, array $r): int
    {
        $val = ($q[1] - $p[1]) * ($r[0] - $q[0]) - ($q[0] - $p[0]) * ($r[1] - $q[1]);
        if (abs($val) < 1e-12) {
            return 0;
        }

        return $val > 0 ? 1 : 2;
    }

    private function maxRisk(string $a, string $b): string
    {
        $rank = ['aman' => 0, 'rendah' => 1, 'sedang' => 2, 'tinggi' => 3];

        return ($rank[$b] ?? 0) > ($rank[$a] ?? 0) ? $b : $a;
    }
}
