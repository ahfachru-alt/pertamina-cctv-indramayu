<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPassword extends Component
{
    public string $email = '';

    public function sendOtp(): void
    {
        $validated = $this->validate([
            'email' => ['required', 'email'],
        ]);

        $otp = (string) random_int(100000, 999999);
        Cache::put('otp:'.Str::lower($validated['email']), $otp, now()->addMinutes(10));

        // Send OTP via mail
        Mail::raw("Kode OTP reset password Anda: {$otp}", function ($message) use ($validated) {
            $message->to($validated['email'])
                ->subject('OTP Reset Password - Kilang Pertamina');
        });

        session()->flash('status', 'OTP telah dikirim ke email Anda. Cek inbox/spam.');
    }
    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
