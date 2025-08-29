<?php

namespace App\Http\Controllers\User;

use App\Events\NewMessage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index()
    {
        return view('livewire.User.message');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'to_id' => ['required','integer'],
            'message' => ['required','string'],
        ]);

        $fromId = (int) auth()->id();
        DB::table('messages')->insert([
            'from_id' => $fromId,
            'to_id' => $data['to_id'],
            'message' => $data['message'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        event(new NewMessage($fromId, (int) $data['to_id'], $data['message']));

        return back();
    }
}

