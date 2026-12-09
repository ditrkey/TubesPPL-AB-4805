<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\AuditLog;
use App\Models\Inventory;
use App\Models\ParkingZone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Roles Spatie RBAC
        $roleSuperadmin = Role::firstOrCreate(['name' => 'superadmin']);
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleWarga = Role::firstOrCreate(['name' => 'warga tel-u']);

        // 2. Buat 3 Akun Demo Utama (Password semuanya: password123)
        $superadmin = User::create([
            'name' => 'Hanna Raisa (Superadmin)',
            'email' => 'superadmin@telkomuniversity.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'superadmin',
        ]);
        $superadmin->assignRole($roleSuperadmin);

        $admin = User::create([
            'name' => 'Petugas K3L Tel-U (Admin)',
            'email' => 'admin@telkomuniversity.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
        $admin->assignRole($roleAdmin);

        $warga = User::create([
            'name' => 'Mahasiswa Warga Tel-U',
            'email' => 'warga@student.telkomuniversity.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'warga tel-u',
        ]);
        $warga->assignRole($roleWarga);

        // 3. Seed Zona Rawan Banjir Kampus (Spatial POLYGON)
        DB::statement("
            INSERT INTO zones (name, description, risk_level, boundary, created_at, updated_at) VALUES
            ('Zona A - Gerbang Selatan & GKU', 'Area dataran rendah dekat saluran drainase utama, sering tergenang saat hujan lebat.', 'tinggi', ST_GeomFromText('POLYGON((-6.9752 107.6305, -6.9752 107.6320, -6.9742 107.6320, -6.9742 107.6305, -6.9752 107.6305))', 4326), NOW(), NOW()),
            ('Zona B - Bundaran Telkom & TULT', 'Genangan sedang di jalur pedestrian saat curah hujan tinggi.', 'sedang', ST_GeomFromText('POLYGON((-6.9735 107.6310, -6.9735 107.6325, -6.9725 107.6325, -6.9725 107.6310, -6.9735 107.6310))', 4326), NOW(), NOW()),
            ('Zona C - Gedung Bangkit & Rektorat', 'Area dataran lebih tinggi, titik kumpul evakuasi aman.', 'rendah', ST_GeomFromText('POLYGON((-6.9720 107.6295, -6.9720 107.6310, -6.9710 107.6310, -6.9710 107.6295, -6.9720 107.6295))', 4326), NOW(), NOW())
        ");

        // 4. Seed Zona Parkir Kendaraan Kampus
        ParkingZone::create(['name' => 'Parkiran Motor TULT (Gedung Tinggi)', 'capacity' => 450, 'status_condition' => 'aman']);
        ParkingZone::create(['name' => 'Parkiran Gedung Bangkit', 'capacity' => 300, 'status_condition' => 'aman']);
        ParkingZone::create(['name' => 'Parkiran Gerbang Selatan / GKU', 'capacity' => 250, 'status_condition' => 'tergenang']);

        // 5. Seed Laporan Banjir Awal (Spatial POINT)
        DB::statement("
            INSERT INTO reports (user_id, title, description, photo_path, water_level, location, status, created_at, updated_at) VALUES
            ({$warga->id}, 'Genangan Setinggi Mata Kaki di Depan GKU', 'Air mulai meluap dari selokan depan Gedung Kuliah Umum, kendaraan roda dua harap pelan-pelan.', 'reports/default.jpg', 'med', ST_GeomFromText('POINT(-6.9746 107.6312)', 4326), 'pending', NOW(), NOW()),
            ({$warga->id}, 'Akses Gerbang Selatan Banjir Cukup Tinggi', 'Ketinggian air mencapai 45 cm, akses mobil kecil tidak disarankan melintas.', 'reports/default.jpg', 'high', ST_GeomFromText('POINT(-6.9750 107.6315)', 4326), 'verified', NOW(), NOW())
        ");

        // 6. Seed Inventaris Alat Penanggulangan Bencana
        Inventory::create(['user_id' => $admin->id, 'item_name' => 'Pompa Air Alkon 3 Inch', 'category' => 'Pompa Penyedot', 'quantity' => 4, 'condition_status' => 'baik', 'storage_location' => 'Gudang Utama K3L']);
        Inventory::create(['user_id' => $admin->id, 'item_name' => 'Perahu Karet Evakuasi (Kapasitas 8 Orang)', 'category' => 'Evakuasi Air', 'quantity' => 2, 'condition_status' => 'baik', 'storage_location' => 'Posko SAR Tel-U']);
        Inventory::create(['user_id' => $admin->id, 'item_name' => 'Karung Pasir Penahan Air (Sandbag)', 'category' => 'Tanggul Darurat', 'quantity' => 120, 'condition_status' => 'baik', 'storage_location' => 'Gudang Selatan']);

        // 7. Seed Artikel Edukasi & SOP Krisis
        Article::create([
            'user_id' => $admin->id,
            'title' => 'SOP Evakuasi Kendaraan Saat Hujan Deras di Telkom University',
            'category' => 'SOP krisis',
            'content' => "1. Segera pindahkan kendaraan dari area Parkir Gerbang Selatan menuju Parkiran TULT atau Gedung Bangkit.\n2. Hindari menerobos genangan di atas 30 cm untuk mencegah kerusakan mesin (water hammer).\n3. Ikuti arahan petugas K3L di lapangan.",
        ]);
        Article::create([
            'user_id' => $admin->id,
            'title' => 'Panduan Kesiapsiagaan & Penggunaan Tombol SOS SiagaKampus',
            'category' => 'edukasi',
            'content' => "Gunakan tombol SOS Darurat apabila terjebak banjir, membutuhkan evakuasi medis, atau melihat kondisi membahayakan jiwa di area kampus. Pastikan GPS perangkat aktif agar tim SAR dapat melacak titik koordinat Anda secara akurat.",
        ]);

        // 8. Seed Log Awal Audit Trail
        AuditLog::create([
            'user_id' => $superadmin->id,
            'action' => 'Inisialisasi sistem & konfigurasi awal RBAC SiagaKampus',
            'module' => 'RBAC',
            'ip_address' => '127.0.0.1',
        ]);
    }
}