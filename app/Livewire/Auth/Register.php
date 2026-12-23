<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Livewire\Component;

class Register extends Component
{
    public string $name = '';

    public string $username = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function register()
    {
        $this->username = strtolower(trim($this->username));
        $this->email = strtolower(trim($this->email));
        $data = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'min:3', 'max:32', 'alpha_dash:ascii', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [], ['name' => 'nama', 'password' => 'kata sandi']);

        if (strlen($this->password) > 72) {
            $this->addError('password', 'Kata sandi terlalu panjang. Gunakan hingga 72 byte.');

            return null;
        }

        $key = 'registration-ip:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', 'Terlalu banyak pendaftaran dari jaringan ini. Coba lagi sebentar.');

            return null;
        }

        RateLimiter::hit($key, 60);
        try {
            $user = User::create($data);
        } catch (UniqueConstraintViolationException) {
            $this->addError('username', 'Username atau email sudah terdaftar.');

            return null;
        }

        Auth::login($user);
        $this->reset('password', 'password_confirmation');

        return redirect()->route('home')->with('notice', 'Akun berhasil dibuat. Selamat datang!');
    }

    public function render(): View
    {
        return view('livewire.auth.register')->layout('layouts.access', ['register' => true]);
    }
}
