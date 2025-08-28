<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cctv extends Model
{
    use HasFactory;

    public const STATUS_ONLINE = 'online';
    public const STATUS_OFFLINE = 'offline';
    public const STATUS_MAINTENANCE = 'maintenance';

    protected $fillable = [
        'room_id', 'name', 'ip_rtsp', 'status', 'hls_path', 'latitude', 'longitude',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
