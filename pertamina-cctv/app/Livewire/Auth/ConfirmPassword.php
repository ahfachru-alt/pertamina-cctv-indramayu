<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ConfirmPassword extends Component
{
    public string $password = '';

    public function confirm(): void
    {
        $this->validate(['password' => ['required', 'string']]);
        $user = Auth::user();
        if (! $user || ! Hash::check($this->password, $user->password)) {
            throw ValidationException::withMessages(['password' => 'Password salah.']);
        }
        session()->put('auth.password_confirmed_at', time());
        $this->redirectIntended(route('dashboard'), navigate: true);
    }
    public function render()
    {
        return view('livewire.auth.confirm-password');
    }
}
