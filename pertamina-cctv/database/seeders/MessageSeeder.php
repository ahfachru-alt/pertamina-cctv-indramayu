<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('messages')->insertOrIgnore([
            [
                'from_id' => 1,
                'to_id' => 1,
                'message' => 'Halo, ini pesan contoh antara admin dan user.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

