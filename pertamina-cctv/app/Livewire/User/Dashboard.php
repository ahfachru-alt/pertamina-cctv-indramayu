<?php

namespace App\Livewire\User;

use App\Models\Building;
use App\Models\Cctv;
use App\Models\Room;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.User.Dashboard', [
            'buildings' => Building::count(),
            'rooms' => Room::count(),
            'cctvs' => Cctv::count(),
        ]);
    }
}

