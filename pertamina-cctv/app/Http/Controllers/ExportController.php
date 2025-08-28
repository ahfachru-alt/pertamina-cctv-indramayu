<?php

namespace App\Http\Controllers;

use App\Exports\BuildingsExport;
use App\Exports\CctvsExport;
use App\Exports\RoomsExport;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function users()
    {
        return Excel::download(new UsersExport(), 'users.xlsx');
    }

    public function buildings()
    {
        return Excel::download(new BuildingsExport(), 'buildings.xlsx');
    }

    public function rooms()
    {
        return Excel::download(new RoomsExport(), 'rooms.xlsx');
    }

    public function cctvs()
    {
        return Excel::download(new CctvsExport(), 'cctvs.xlsx');
    }
}

