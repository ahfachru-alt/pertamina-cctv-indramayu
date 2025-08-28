<?php

namespace App\Livewire\Admin;

use App\Models\Building;
use App\Models\Cctv;
use App\Models\Room;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $now = now();
        $activeUsers = User::where('last_seen_at', '>=', $now->copy()->subMinutes(5))->count();
        $offlineUsers = max(User::count() - $activeUsers, 0);

        return view('livewire.Admin.Dashboard', [
            'activeUsers' => $activeUsers,
            'offlineUsers' => $offlineUsers,
            'buildings' => Building::count(),
            'rooms' => Room::count(),
            'cctvs' => Cctv::count(),
            'cctvOnline' => Cctv::where('status', Cctv::STATUS_ONLINE)->count(),
            'cctvOffline' => Cctv::where('status', Cctv::STATUS_OFFLINE)->count(),
            'cctvMaintenance' => Cctv::where('status', Cctv::STATUS_MAINTENANCE)->count(),
        ]);
    }
}

