<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Halaman daftar sudah dihapus, jadi akun admin dibuat lewat terminal
Artisan::command('admin:create {email}', function (string $email) {
    $email = Str::lower($email);

    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Format email tidak valid.');

        return 1;
    }

    $name = User::where('email', $email)->value('name') ?? $this->ask('Nama admin');
    $password = (string) $this->secret('Password (minimal 8 karakter)');

    if (! $name || strlen($password) < 8) {
        $this->error('Nama wajib diisi dan password minimal 8 karakter.');

        return 1;
    }

    User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $password, 'role' => 'admin']);

    $this->info("Admin {$email} siap dipakai.");

    return 0;
})->purpose('Buat akun admin, atau jadikan akun yang ada sebagai admin dengan password baru');
