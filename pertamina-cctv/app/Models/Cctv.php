<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cctv extends Model
{
    use HasFactory;

    protected $fillable = ['room_id', 'ip_address', 'status', 'stream_url'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}

