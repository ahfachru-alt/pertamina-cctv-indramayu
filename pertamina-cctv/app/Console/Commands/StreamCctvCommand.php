<?php

namespace App\Console\Commands;

use App\Models\Cctv;
use Illuminate\Console\Command;

class StreamCctvCommand extends Command
{
    protected $signature = 'cctv:stream';
    protected $description = 'Start FFmpeg processes to convert RTSP IP cameras to HLS (.m3u8) in public/live';

    public function handle(): int
    {
        $this->info('Starting CCTV streams...');

        if (! is_dir(public_path('live'))) {
            mkdir(public_path('live'), 0755, true);
        }

        foreach (Cctv::all() as $cctv) {
            $ip = $cctv->ip_address;
            $host = parse_url($ip, PHP_URL_HOST) ?: preg_replace('/[^A-Za-z0-9_\-]/', '_', $ip);
            $filename = str_replace(['.', ':', '@'], '_', $host) . '.m3u8';
            $output = public_path('live/' . $filename);

            $cmd = "ffmpeg -rtsp_transport tcp -i \"{$ip}\" -c:v libx264 -preset ultrafast -tune zerolatency -f hls -hls_time 1 -hls_list_size 3 -hls_flags delete_segments \"{$output}\" > /dev/null 2>&1 &";
            exec($cmd);
        }

        $this->info('FFmpeg processes started.');
        return self::SUCCESS;
    }
}

