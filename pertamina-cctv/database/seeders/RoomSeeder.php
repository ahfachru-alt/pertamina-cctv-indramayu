<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = collect(range(1, 12))->map(fn ($n) => 'Room '.$n);
        foreach (Building::all() as $building) {
            foreach ($rooms as $name) {
                Room::firstOrCreate([
                    'building_id' => $building->id,
                    'name' => $name,
                ]);
            }
        }
    }
}

