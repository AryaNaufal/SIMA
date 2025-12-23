<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Ruang GA', 'building' => 'Kantor Pusat', 'floor' => '1'],
            ['name' => 'Gudang Aset', 'building' => 'Kantor Pusat', 'floor' => '1'],
            ['name' => 'Ruang IT', 'building' => 'Kantor Pusat', 'floor' => '2'],
            ['name' => 'Studio', 'building' => 'Kantor Pusat', 'floor' => '3'],
            ['name' => 'Ruang Rapat A', 'building' => 'Kantor Pusat', 'floor' => '2'],
            ['name' => 'Ruang Rapat B', 'building' => 'Kantor Pusat', 'floor' => '2'],
        ];

        foreach ($data as $row) {
            Location::updateOrCreate(
                ['name' => $row['name']],
                ['building' => $row['building'], 'floor' => $row['floor']]
            );
        }
    }
}
