<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        // Seed a simple login notification for user id 1 if exists
        DB::table('notifications')->insertOrIgnore([
            [
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'user_id' => 1,
                'title' => 'Welcome',
                'body' => 'Selamat datang di sistem Monitoring CCTV.',
                'is_read' => false,
                'type' => 'login',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

