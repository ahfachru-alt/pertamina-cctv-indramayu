<?php

namespace App\Exports;

use App\Models\Room;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RoomsExport implements FromQuery, WithHeadings, ShouldAutoSize
{
    public function query()
    {
        return Room::query()->select('id', 'building_id', 'name', 'floor', 'created_at');
    }

    public function headings(): array
    {
        return ['ID', 'Building ID', 'Name', 'Floor', 'Created At'];
    }
}

