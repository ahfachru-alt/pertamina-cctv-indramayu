<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Auth\Events\Verified;

class VerifyEmail extends Component
{
    public function resend(): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        if ($user->hasVerifiedEmail()) {
            return;
        }

        $user->sendEmailVerificationNotification();
        session()->flash('status', 'Email verifikasi telah dikirim ulang.');
    }
    public function render()
    {
        return view('livewire.auth.verify-email');
    }
}
