<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('app:create-admin {username} {email}', function () {
    $password = $this->secret('Kata sandi admin (minimal 12 karakter)');
    $confirmation = $this->secret('Ulangi kata sandi');
    $values = [
        'username' => strtolower(trim($this->argument('username'))),
        'email' => strtolower(trim($this->argument('email'))),
        'password' => $password,
        'password_confirmation' => $confirmation,
    ];

    $validator = Validator::make($values, [
        'username' => ['required', 'min:3', 'max:32', 'alpha_dash:ascii', 'unique:users,username'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:12', 'confirmed'],
    ]);

    if ($validator->fails() || strlen((string) $password) > 72) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }
        if (strlen((string) $password) > 72) {
            $this->error('Kata sandi maksimal 72 byte.');
        }

        return 1;
    }

    $user = new User([
        'name' => 'Admin My Beauty Cycle',
        'username' => $values['username'],
        'email' => $values['email'],
        'password' => $password,
    ]);
    $user->is_admin = true;
    $user->save();
    $this->info('Akun admin berhasil dibuat.');

    return 0;
})->purpose('Membuat akun admin My Beauty Cycle');
