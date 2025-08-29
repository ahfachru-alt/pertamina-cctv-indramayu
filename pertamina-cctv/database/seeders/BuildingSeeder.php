<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'CDU I', 'CDU II', 'VGO', 'HCU', 'RFCC', 'Platformer', 'NHT', 'ISOMERIZATION', 'DHT', 'SRU', 'AROMATIC', 'LAB', 'UTILITY', 'TANK FARM', 'LOADING', 'FIRE STATION', 'LABORATORIUM', 'ADMINISTRATION'
        ];

        $baseLat = -6.3280000;
        $baseLng = 108.3250000;
        foreach ($names as $i => $name) {
            Building::updateOrCreate(
                ['name' => $name],
                [
                    'lat' => $baseLat + ($i * 0.001),
                    'lng' => $baseLng + ($i * 0.001),
                ]
            );
        }
    }
}

