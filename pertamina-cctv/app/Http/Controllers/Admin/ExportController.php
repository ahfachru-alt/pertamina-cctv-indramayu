<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cctv;
use App\Models\Room;
use App\Models\Building;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportController extends Controller
{
    public function cctvs()
    {
        $export = new class implements FromCollection, WithHeadings {
            public function headings(): array
            {
                return ['ID', 'Building', 'Room', 'IP Address', 'Status'];
            }
            public function collection()
            {
                return Cctv::query()
                    ->join('rooms', 'rooms.id', '=', 'cctvs.room_id')
                    ->join('buildings', 'buildings.id', '=', 'rooms.building_id')
                    ->select('cctvs.id', 'buildings.name as building', 'rooms.name as room', 'cctvs.ip_address', 'cctvs.status')
                    ->orderBy('buildings.name')
                    ->get();
            }
        };

        return Excel::download($export, 'cctvs.xlsx');
    }
}

