<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $districts = [
            ['code' => '340301', 'name' => 'Wonosari'],
            ['code' => '340302', 'name' => 'Nglipar'],
            ['code' => '340303', 'name' => 'Playen'],
            ['code' => '340304', 'name' => 'Patuk'],
            ['code' => '340305', 'name' => 'Paliyan'],
            ['code' => '340306', 'name' => 'Panggang'],
            ['code' => '340307', 'name' => 'Tepus'],
            ['code' => '340308', 'name' => 'Semanu'],
            ['code' => '340309', 'name' => 'Karangmojo'],
            ['code' => '340310', 'name' => 'Ponjong'],
            ['code' => '340311', 'name' => 'Rongkop'],
            ['code' => '340312', 'name' => 'Semin'],
            ['code' => '340313', 'name' => 'Ngawen'],
            ['code' => '340314', 'name' => 'Gedangsari'],
            ['code' => '340315', 'name' => 'Saptosari'],
            ['code' => '340316', 'name' => 'Girisubo'],
            ['code' => '340317', 'name' => 'Tanjungsari'],
            ['code' => '340318', 'name' => 'Purwosari'],
        ];

        DB::table('districts')->upsert(
            array_map(fn (array $district): array => [...$district, 'created_at' => $now, 'updated_at' => $now], $districts),
            ['code'],
            ['name', 'updated_at'],
        );

        $criteria = [
            ['code' => 'C1', 'name' => 'Harga', 'type' => 'cost', 'unit' => 'Rupiah', 'description' => 'Harga positif terendah dari menu kopi reguler yang telah diperiksa.'],
            ['code' => 'C2', 'name' => 'Fasilitas', 'type' => 'benefit', 'unit' => 'Skala 1–5', 'description' => 'Skor tujuh indikator fasilitas yang telah diperiksa.'],
            ['code' => 'C3', 'name' => 'Suasana', 'type' => 'benefit', 'unit' => 'Skala 1–5', 'description' => 'Skor kenyamanan, tata ruang, pemandangan dan ketenangan.'],
            ['code' => 'C4', 'name' => 'Aksesibilitas', 'type' => 'benefit', 'unit' => 'Skala 1–5', 'description' => 'Skor indikator akses dan jarak ke titik acuan.'],
            ['code' => 'C5', 'name' => 'Rating publik', 'type' => 'benefit', 'unit' => 'Skala 1–5', 'description' => 'Rating publik aktual dari sumber yang konsisten.'],
        ];

        DB::table('criteria')->upsert(
            array_map(fn (array $criterion): array => [...$criterion, 'created_at' => $now, 'updated_at' => $now], $criteria),
            ['code'],
            ['name', 'type', 'unit', 'description', 'updated_at'],
        );

        $facilities = [
            ['code' => 'parking', 'name' => 'Area parkir'],
            ['code' => 'toilet', 'name' => 'Toilet'],
            ['code' => 'prayer_room', 'name' => 'Tempat ibadah'],
            ['code' => 'wifi', 'name' => 'Wi-Fi'],
            ['code' => 'power_outlet', 'name' => 'Stopkontak'],
            ['code' => 'indoor', 'name' => 'Area indoor'],
            ['code' => 'outdoor', 'name' => 'Area outdoor'],
        ];

        DB::table('facilities')->upsert(
            array_map(fn (array $facility): array => [...$facility, 'created_at' => $now, 'updated_at' => $now], $facilities),
            ['code'],
            ['name', 'updated_at'],
        );

        DB::table('reference_points')->insertOrIgnore([
            [
                'code' => 'alun-alun-wonosari-demo',
                'name' => 'Alun-Alun Wonosari',
                'latitude' => -7.9666800,
                'longitude' => 110.6025610,
                'purpose' => 'c4_demo_pending_verification',
                'is_current' => false,
                'verification_status' => 'pending',
                'source_reference' => 'tools/sample-data/SUMBER-DATA-AWAL.md; koordinat demo, perlu verifikasi sebelum survei.',
                'created_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
