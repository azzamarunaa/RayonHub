<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class BuatAdmin extends Command
{
    protected $signature = 'rayonhub:admin {email : Email login admin} {--nama=Admin : Nama tampilan}';

    protected $description = 'Buat atau perbarui akun Admin/Developer RayonHub';

    public function handle(): int
    {
        $email = trim((string) $this->argument('email'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password (minimal 8 karakter)');
        if (strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');

            return self::FAILURE;
        }

        $konfirmasiPassword = (string) $this->secret('Ulangi password');
        if ($password !== $konfirmasiPassword) {
            $this->error('Konfirmasi password tidak sama.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $this->option('nama'),
                'password' => $password,
                'role' => 'admin',
                'must_change_password' => false,
            ]
        );

        $this->info('Akun admin siap: '.$user->email.'. Silakan login di /login.');

        return self::SUCCESS;
    }
}
