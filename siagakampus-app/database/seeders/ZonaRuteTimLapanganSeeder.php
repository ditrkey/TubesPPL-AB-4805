<?php

namespace Database\Seeders;

use App\Models\FieldAssignment;
use App\Models\Zone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ZonaRuteTimLapanganSeeder extends Seeder
{
    /**
     * Seed data sampel khusus modul Nizam_PBI_02_07_08 (Zona Banjir & Tim Lapangan).
     * Aman dijalankan berulang (idempotent) dan tidak mengganggu data lain.
     */
    public function run(): void
    {
        $now = now();

        // 1. Pastikan ada beberapa akun petugas/warga untuk referensi FK field_assignments
        $sampleUsers = [
            [
                'name' => 'Nizam Abiyyu (Koordinator Lapangan)',
                'email' => 'nizam.timlapangan@telkomuniversity.ac.id',
                'password' => Hash::make('password123'),
                'phone' => '081234567801',
                'role' => 'admin',
            ],
            [
                'name' => 'Budi Santoso (Tim Evakuasi A)',
                'email' => 'budi.evakuasi@telkomuniversity.ac.id',
                'password' => Hash::make('password123'),
                'phone' => '081234567802',
                'role' => 'admin',
            ],
            [
                'name' => 'Rina Kartika (Tim Logistik & Pompa)',
                'email' => 'rina.lapangan@telkomuniversity.ac.id',
                'password' => Hash::make('password123'),
                'phone' => '081234567803',
                'role' => 'admin',
            ],
            [
                'name' => 'Dika Pratama (Warga Tel-U)',
                'email' => 'dika.warga@student.telkomuniversity.ac.id',
                'password' => Hash::make('password123'),
                'phone' => '081234567804',
                'role' => 'warga',
            ],
        ];

        $userIds = [];
        foreach ($sampleUsers as $u) {
            $existing = DB::table('users')->where('email', $u['email'])->first();
            if ($existing) {
                $userIds[$u['email']] = $existing->id;
            } else {
                $userIds[$u['email']] = DB::table('users')->insertGetId(array_merge($u, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }

        $koordinatorId = $userIds['nizam.timlapangan@telkomuniversity.ac.id'];
        $timAId = $userIds['budi.evakuasi@telkomuniversity.ac.id'];
        $timBId = $userIds['rina.lapangan@telkomuniversity.ac.id'];
        $wargaId = $userIds['dika.warga@student.telkomuniversity.ac.id'];

        // 2. Pastikan ada data inventaris peralatan lapangan (diperlukan FK inventory_id)
        $inventoryIds = [];
        if (Schema::hasTable('inventory_locations')) {
            $sampleLocations = [
                ['lokasi' => 'Posko Evakuasi Gedung Bangkit (Perahu Karet & APD)', 'location_type' => 'gedung', 'latitude' => -6.9740, 'longitude' => 107.6306, 'items' => [['atribut' => 'Perahu Karet', 'jumlah' => 3], ['atribut' => 'Pelampung/Life Jacket', 'jumlah' => 20]]],
                ['lokasi' => 'Gudang K3L Masjid Syamsul Ulum (Pompa & P3K)', 'location_type' => 'gedung', 'latitude' => -6.9733, 'longitude' => 107.6326, 'items' => [['atribut' => 'Kotak P3K', 'jumlah' => 8], ['atribut' => 'Obat-obatan', 'jumlah' => 15]]],
                ['lokasi' => 'Posko Lapangan TULT (Barikade & Dayung)', 'location_type' => 'gedung', 'latitude' => -6.9693, 'longitude' => 107.6282, 'items' => [['atribut' => 'Dayung', 'jumlah' => 6], ['atribut' => 'Masker', 'jumlah' => 50]]],
                ['lokasi' => 'Posko TUCH (Logistik & Air Mineral)', 'location_type' => 'gedung', 'latitude' => -6.9756, 'longitude' => 107.6311, 'items' => [['atribut' => 'Air Mineral', 'jumlah' => 40], ['atribut' => 'Selimut', 'jumlah' => 25]]],
                ['lokasi' => 'Posko Asrama Putra (Tim Tanggap Cepat)', 'location_type' => 'lapangan', 'latitude' => -6.9772, 'longitude' => 107.6334, 'items' => [['atribut' => 'Kotak P3K', 'jumlah' => 5], ['atribut' => 'Perban', 'jumlah' => 20]]],
            ];

            foreach ($sampleLocations as $loc) {
                $existing = DB::table('inventory_locations')->where('lokasi', $loc['lokasi'])->first();
                if ($existing) {
                    $locId = $existing->id;
                } else {
                    $locId = DB::table('inventory_locations')->insertGetId([
                        'user_id' => $koordinatorId,
                        'lokasi' => $loc['lokasi'],
                        'location_type' => $loc['location_type'],
                        'latitude' => $loc['latitude'],
                        'longitude' => $loc['longitude'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                foreach ($loc['items'] as $item) {
                    DB::table('inventory_items')->updateOrInsert(
                        ['inventory_id' => $locId, 'atribut' => $item['atribut']],
                        ['jumlah' => $item['jumlah'], 'updated_by' => $koordinatorId, 'created_at' => $now, 'updated_at' => $now]
                    );
                }

                $inventoryIds[] = $locId;
            }
        } elseif (Schema::hasTable('inventories')) {
            $sampleInventories = [
                ['item_name' => 'Perahu Karet Evakuasi (Kapasitas 6 Orang)', 'category' => 'Evakuasi Air', 'quantity' => 3, 'condition_status' => 'baik'],
                ['item_name' => 'Pompa Penyedot Air Portabel 5HP', 'category' => 'Drainase', 'quantity' => 5, 'condition_status' => 'baik'],
                ['item_name' => 'Paket Jas Hujan, Boots & Pelampung', 'category' => 'APD Lapangan', 'quantity' => 20, 'condition_status' => 'baik'],
                ['item_name' => 'Barikade & Rambu Pengalihan Jalan Banjir', 'category' => 'Pengamanan Rute', 'quantity' => 12, 'condition_status' => 'baik'],
                ['item_name' => 'Kotak P3K & Senter Darurat Anti-Air', 'category' => 'Medis Darurat', 'quantity' => 8, 'condition_status' => 'baik'],
            ];

            foreach ($sampleInventories as $inv) {
                $existing = DB::table('inventories')->where('item_name', $inv['item_name'])->first();
                if ($existing) {
                    $inventoryIds[] = $existing->id;
                } else {
                    $inventoryIds[] = DB::table('inventories')->insertGetId(array_merge($inv, [
                        'user_id' => $koordinatorId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }
        }

        // 3. Tambahkan contoh report & sos_alert jika tabel masih kosong (untuk referensi opsional)
        $reportId = DB::table('reports')->value('id');
        if (!$reportId) {
            $reportId = DB::table('reports')->insertGetId([
                'user_id' => $wargaId,
                'title' => 'Genangan tinggi di depan Gerbang Asrama Putra',
                'description' => 'Air mencapai setinggi lutut orang dewasa setelah hujan deras 1 jam.',
                'photo_path' => 'reports/sample-banjir-asrama.jpg',
                'location' => DB::raw("ST_GeomFromText('POINT(107.6334 -6.9772)')"),
                'status' => 'verified',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $sosId = DB::table('sos_alerts')->value('id');
        if (!$sosId) {
            $sosPayload = [
                'user_id' => $wargaId,
                'location' => DB::raw("ST_GeomFromText('POINT(107.6323 -6.9702)')"),
                'status' => 'dispatched',
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if (Schema::hasColumn('sos_alerts', 'latitude')) {
                $sosPayload['latitude'] = -6.9702;
                $sosPayload['longitude'] = 107.6323;
            }
            $sosId = DB::table('sos_alerts')->insertGetId($sosPayload);
        }

        // 4. Seed 5 Zona Banjir realistis di area Kampus Telkom University
        $sampleZones = [
            [
                'name' => 'Zona Banjir Akses Asrama Putra & Sukabirus',
                'description' => 'Genangan air setinggi 45-65 cm akibat luapan saluran drainase sisi selatan. Tidak disarankan dilalui sepeda motor.',
                'risk_level' => 'tinggi',
                'coords' => [
                    [107.6325, -6.9766],
                    [107.6344, -6.9766],
                    [107.6344, -6.9781],
                    [107.6325, -6.9781],
                    [107.6325, -6.9766],
                ],
            ],
            [
                'name' => 'Zona Banjir Gerbang Belakang Sukapura',
                'description' => 'Banjir kiriman dari arah Bojongsoang dengan ketinggian 40-55 cm. Akses kendaraan roda dua ditutup sementara.',
                'risk_level' => 'tinggi',
                'coords' => [
                    [107.6315, -6.9695],
                    [107.6333, -6.9695],
                    [107.6333, -6.9709],
                    [107.6315, -6.9709],
                    [107.6315, -6.9695],
                ],
            ],
            [
                'name' => 'Zona Genangan Situ Techno (Danau Galau)',
                'description' => 'Air meluap ke sebagian jalan setapak sisi timur danau (20-35 cm). Pejalan kaki harap memilih jalur sisi Gedung Bangkit.',
                'risk_level' => 'sedang',
                'coords' => [
                    [107.6288, -6.9751],
                    [107.6305, -6.9751],
                    [107.6305, -6.9765],
                    [107.6288, -6.9765],
                    [107.6288, -6.9751],
                ],
            ],
            [
                'name' => 'Zona Genangan Jl. Telekomunikasi Sisi Barat',
                'description' => 'Genangan sedang 15-25 cm di bahu jalan depan area parkir barat. Kendaraan masih dapat melintas perlahan.',
                'risk_level' => 'sedang',
                'coords' => [
                    [107.6266, -6.9730],
                    [107.6282, -6.9730],
                    [107.6282, -6.9744],
                    [107.6266, -6.9744],
                    [107.6266, -6.9730],
                ],
            ],
            [
                'name' => 'Zona Waspada Selasar Parkir FEB',
                'description' => 'Genangan dangkal 5-15 cm saat hujan lebat. Drainase masih berfungsi namun permukaan licin.',
                'risk_level' => 'rendah',
                'coords' => [
                    [107.6276, -6.9746],
                    [107.6289, -6.9746],
                    [107.6289, -6.9756],
                    [107.6276, -6.9756],
                    [107.6276, -6.9746],
                ],
            ],
        ];

        foreach ($sampleZones as $z) {
            $exists = DB::table('zones')->where('name', $z['name'])->whereNull('deleted_at')->exists();
            if (!$exists) {
                $wkt = Zone::coordinatesToWkt($z['coords']);
                DB::table('zones')->insert([
                    'name' => $z['name'],
                    'description' => $z['description'],
                    'risk_level' => $z['risk_level'],
                    'boundary' => DB::raw("ST_GeomFromText('" . $wkt . "')"),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 5. Seed Penugasan Tim Lapangan realistis jika tabel masih kosong
        if (FieldAssignment::count() === 0) {
            $assignments = [
                [
                    'user_id' => $timAId,
                    'report_id' => $reportId,
                    'sos_alert_id' => null,
                    'inventory_id' => $inventoryIds[0],
                    'instruction' => 'Evakuasi mahasiswa yang terjebak di lantai 1 Asrama Putra menggunakan perahu karet menuju Titik Kumpul Masjid Syamsul Ulum (MSU).',
                    'status' => 'in progress',
                ],
                [
                    'user_id' => $timBId,
                    'report_id' => null,
                    'sos_alert_id' => $sosId,
                    'inventory_id' => $inventoryIds[1],
                    'instruction' => 'Aktifkan 2 unit pompa penyedot air portabel di saluran utama Gerbang Belakang Sukapura dan pantau debit setiap 30 menit.',
                    'status' => 'pending',
                ],
                [
                    'user_id' => $koordinatorId,
                    'report_id' => $reportId,
                    'sos_alert_id' => null,
                    'inventory_id' => $inventoryIds[3],
                    'instruction' => 'Pasang barikade pengalihan jalan di persimpangan Jl. Telekomunikasi arah Sukabirus dan arahkan warga melalui rute aman Gedung Bangkit.',
                    'status' => 'completed',
                ],
                [
                    'user_id' => $timAId,
                    'report_id' => null,
                    'sos_alert_id' => null,
                    'inventory_id' => $inventoryIds[4],
                    'instruction' => 'Siagakan posko P3K dan senter darurat di Titik Kumpul Telkom University Convention Hall (TUCH) untuk menerima warga terdampak.',
                    'status' => 'in progress',
                ],
            ];

            foreach ($assignments as $a) {
                FieldAssignment::create($a);
            }
        }
    }
}
