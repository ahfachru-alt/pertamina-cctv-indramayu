<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class UsersExport implements FromQuery, WithHeadings, ShouldAutoSize
{
    public function query()
    {
        return User::query()->select('id', 'name', 'email', 'email_verified_at', 'last_seen_at', 'created_at');
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Email', 'Email Verified At', 'Last Seen At', 'Created At'];
    }
}

