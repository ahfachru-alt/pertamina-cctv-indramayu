<?php

namespace App\Exports;

use App\Models\Cctv;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CctvsExport implements FromQuery, WithHeadings, ShouldAutoSize
{
    public function query()
    {
        return Cctv::query()->select('id', 'room_id', 'name', 'ip_rtsp', 'status', 'hls_path', 'latitude', 'longitude', 'created_at');
    }

    public function headings(): array
    {
        return ['ID', 'Room ID', 'Name', 'RTSP', 'Status', 'HLS Path', 'Latitude', 'Longitude', 'Created At'];
    }
}

