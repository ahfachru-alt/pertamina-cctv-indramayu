<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Cctv;
use Illuminate\Http\JsonResponse;

class MapDataController extends Controller
{
    public function buildings(): JsonResponse
    {
        $data = Building::select('id', 'name', 'latitude', 'longitude')->orderBy('name')->get()
            ->map(fn ($b) => [
                'id' => $b->id,
                'name' => $b->name,
                'lat' => (float) $b->latitude,
                'lng' => (float) $b->longitude,
            ]);

        return response()->json($data);
    }

    public function buildingCctvs(Building $building): JsonResponse
    {
        $cctvs = Cctv::query()
            ->whereHas('room', function ($q) use ($building) {
                $q->where('building_id', $building->id);
            })
            ->select('id', 'name', 'latitude', 'longitude', 'status')
            ->get()
            ->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'lat' => (float) $c->latitude,
                'lng' => (float) $c->longitude,
                'status' => $c->status,
            ]);

        return response()->json($cctvs);
    }
}

