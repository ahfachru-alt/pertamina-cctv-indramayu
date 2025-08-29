<?php

namespace Database\Seeders;

use App\Models\Cctv;
use App\Models\Room;
use Illuminate\Database\Seeder;

class CctvSeeder extends Seeder
{
    public function run(): void
    {
        // Generate 700 CCTV entries with RTSP IPs from 001..700
        $rooms = Room::all();
        $roomCount = $rooms->count();
        for ($i = 1; $i <= 700; $i++) {
            $ipNum = str_pad((string)$i, 3, '0', STR_PAD_LEFT);
            $rtsp = "rtsp://admin:password.123@10.56.236.$ipNum/streaming/channels/";
            $room = $rooms[($i - 1) % $roomCount];

            Cctv::updateOrCreate(
                ['ip_address' => $rtsp],
                [
                    'room_id' => $room->id,
                    'status' => ['online','offline','maintenance'][($i % 3)],
                    'stream_url' => null,
                ]
            );
        }
    }
}

