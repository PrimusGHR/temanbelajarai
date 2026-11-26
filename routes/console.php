<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

/*
 * Buat akun admin:  php artisan admin:buat email@contoh.com "Nama"
 * Kata sandi ditanyakan secara tersembunyi (tidak tersimpan di riwayat terminal).
 */
Artisan::command('admin:buat {email} {name=Admin}', function (string $email, string $name) {
    $password = $this->secret('Kata sandi admin (min. 10 karakter)');
    if (strlen((string) $password) < 10) {
        $this->error('Kata sandi terlalu pendek.');

        return 1;
    }

    User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $password]);
    $this->info("Admin {$email} siap. Masuk di /admin/masuk");

    return 0;
})->purpose('Buat atau perbarui akun admin');
