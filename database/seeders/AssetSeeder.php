<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Location;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $categories = AssetCategory::pluck('id', 'name');
        $locations  = Location::pluck('id', 'name');

        $assets = [
            [
                'category' => 'Laptop',
                'location' => 'Ruang GA',
                'code' => 'AST-LAP-001',
                'name' => 'Laptop Dell Latitude 5420',
                'brand' => 'Dell',
                'model' => 'Latitude 5420',
                'serial_number' => 'DL-5420-'.Str::upper(Str::random(6)),
                'purchase_year' => 2023,
                'status' => 'AVAILABLE',
                'notes' => 'Unit siap dipinjam.',
            ],
            [
                'category' => 'Laptop',
                'location' => 'Ruang IT',
                'code' => 'AST-LAP-002',
                'name' => 'Laptop Lenovo ThinkPad T14',
                'brand' => 'Lenovo',
                'model' => 'ThinkPad T14',
                'serial_number' => 'LN-T14-'.Str::upper(Str::random(6)),
                'purchase_year' => 2022,
                'status' => 'AVAILABLE',
                'notes' => null,
            ],
            [
                'category' => 'Kamera',
                'location' => 'Studio',
                'code' => 'AST-CAM-001',
                'name' => 'Kamera Canon EOS M50',
                'brand' => 'Canon',
                'model' => 'EOS M50',
                'serial_number' => 'CN-M50-'.Str::upper(Str::random(6)),
                'purchase_year' => 2021,
                'status' => 'AVAILABLE',
                'notes' => 'Include lensa kit.',
            ],
            [
                'category' => 'Audio',
                'location' => 'Studio',
                'code' => 'AST-AUD-001',
                'name' => 'Mic Wireless Boya BY-WM4',
                'brand' => 'Boya',
                'model' => 'BY-WM4',
                'serial_number' => 'BY-WM4-'.Str::upper(Str::random(6)),
                'purchase_year' => 2022,
                'status' => 'AVAILABLE',
                'notes' => 'Pastikan baterai terisi sebelum dipakai.',
            ],
            [
                'category' => 'Networking',
                'location' => 'Ruang IT',
                'code' => 'AST-NET-001',
                'name' => 'Router MikroTik hAP ac2',
                'brand' => 'MikroTik',
                'model' => 'hAP ac2',
                'serial_number' => 'MT-HAP-'.Str::upper(Str::random(6)),
                'purchase_year' => 2020,
                'status' => 'MAINTENANCE',
                'notes' => 'Sedang pengecekan konfigurasi.',
            ],
            [
                'category' => 'Proyektor',
                'location' => 'Ruang Rapat A',
                'code' => 'AST-PRJ-001',
                'name' => 'Proyektor Epson EB-X05',
                'brand' => 'Epson',
                'model' => 'EB-X05',
                'serial_number' => 'EP-X05-'.Str::upper(Str::random(6)),
                'purchase_year' => 2019,
                'status' => 'AVAILABLE',
                'notes' => 'Termasuk remote.',
            ],
            [
                'category' => 'Aksesoris',
                'location' => 'Gudang Aset',
                'code' => 'AST-ACC-001',
                'name' => 'Tripod Kamera Weifeng',
                'brand' => 'Weifeng',
                'model' => 'WT-3520',
                'serial_number' => 'WF-TRI-'.Str::upper(Str::random(6)),
                'purchase_year' => 2021,
                'status' => 'AVAILABLE',
                'notes' => null,
            ],
        ];

        foreach ($assets as $a) {
            $categoryId = $categories[$a['category']] ?? null;
            $locationId = $locations[$a['location']] ?? null;

            if (!$categoryId) {
                continue;
            }

            Asset::updateOrCreate(
                ['code' => $a['code']],
                [
                    'asset_category_id' => $categoryId,
                    'location_id' => $locationId,
                    'name' => $a['name'],
                    'brand' => $a['brand'],
                    'model' => $a['model'],
                    'serial_number' => $a['serial_number'],
                    'purchase_year' => $a['purchase_year'],
                    'status' => $a['status'],
                    'notes' => $a['notes'],
                ]
            );
        }
    }
}
