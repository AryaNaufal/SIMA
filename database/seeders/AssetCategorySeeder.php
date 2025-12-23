<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AssetCategory;

class AssetCategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Laptop', 'description' => 'Laptop kerja liputan/operasional'],
            ['name' => 'Kamera', 'description' => 'Kamera foto/video'],
            ['name' => 'Audio', 'description' => 'Mic, recorder, headset'],
            ['name' => 'Networking', 'description' => 'Router, modem, access point'],
            ['name' => 'Proyektor', 'description' => 'Proyektor & perangkat presentasi'],
            ['name' => 'Aksesoris', 'description' => 'Mouse, adaptor, kabel, tripod, dll'],
        ];

        foreach ($data as $row) {
            AssetCategory::updateOrCreate(
                ['name' => $row['name']],
                ['description' => $row['description']]
            );
        }
    }
}
