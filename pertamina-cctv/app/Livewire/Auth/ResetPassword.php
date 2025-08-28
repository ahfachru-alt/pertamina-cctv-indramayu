<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResetPassword extends Component
{
    public string $email = '';
    public string $otp = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function resetPassword(): void
    {
        $validated = $this->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $cacheKey = 'otp:'.Str::lower($validated['email']);
        $cachedOtp = Cache::get($cacheKey);
        if (! $cachedOtp || $cachedOtp !== $validated['otp']) {
            throw ValidationException::withMessages(['otp' => 'OTP tidak valid atau kadaluarsa.']);
        }

        $user = User::where('email', $validated['email'])->first();
        if (! $user) {
            throw ValidationException::withMessages(['email' => 'Email tidak ditemukan.']);
        }

        $user->forceFill(['password' => Hash::make($validated['password'])])->save();
        Cache::forget($cacheKey);

        session()->flash('status', 'Password berhasil direset, silakan login.');
    }
    public function render()
    {
        return view('livewire.auth.reset-password');
    }
}
