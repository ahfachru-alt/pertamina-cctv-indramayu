<?php

namespace App\Livewire\User;

use App\Models\Building;
use Livewire\Attributes\On;
use Livewire\Component;

class Maps extends Component
{
    public array $buildings = [];

    public function mount(): void
    {
        $this->buildings = Building::select('id', 'name', 'latitude', 'longitude')->get()->toArray();
    }

    public function render()
    {
        return view('livewire.User.Maps.index');
    }
}

