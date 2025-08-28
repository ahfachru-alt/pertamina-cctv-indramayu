<?php

namespace App\Exports;

use App\Models\Building;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BuildingsExport implements FromQuery, WithHeadings, ShouldAutoSize
{
    public function query()
    {
        return Building::query()->select('id', 'name', 'latitude', 'longitude', 'address', 'created_at');
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Latitude', 'Longitude', 'Address', 'Created At'];
    }
}

