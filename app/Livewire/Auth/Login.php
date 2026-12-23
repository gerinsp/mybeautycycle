<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Livewire\Component;

class Login extends Component
{
    public string $username = '';

    public string $password = '';

    public function authenticate()
    {
        $this->username = strtolower(trim($this->username));
        $this->validate([
            'username' => ['required', 'string', 'max:32'],
            'password' => ['required', 'string', 'max:72'],
        ], [], ['username' => 'username', 'password' => 'kata sandi']);

        $key = 'login-ip:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 8)) {
            $seconds = RateLimiter::availableIn($key);
            $this->addError('username', "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.");

            return null;
        }

        RateLimiter::hit($key, 60);
        if (strlen($this->password) > 72 || ! Auth::attempt([
            'username' => $this->username,
            'password' => $this->password,
        ])) {
            $this->reset('password');
            $this->addError('username', 'Username atau kata sandi salah.');

            return null;
        }

        RateLimiter::clear($key);
        $this->reset('password');

        return Auth::user()->is_admin
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->route('home');
    }

    public function render(): View
    {
        return view('livewire.auth.login')->layout('layouts.access', ['register' => false]);
    }
}
