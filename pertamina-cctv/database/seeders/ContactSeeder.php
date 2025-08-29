<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('contacts')->insertOrIgnore([
            [
                'name' => 'Kilang Pertamina Internasional RU VI Balongan',
                'email' => 'info@pertamina.com',
                'phone' => '+62-21-000000',
                'whatsapp' => '+62-811-000-000',
                'address' => 'Balongan, Indramayu, Jawa Barat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

