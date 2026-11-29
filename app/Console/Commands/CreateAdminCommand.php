<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create {--name= : Nama admin} {--email= : Email admin} {--password= : Password (kosongkan agar diminta secara tersembunyi)}';

    protected $description = 'Buat atau perbarui user admin untuk panel Filament';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama', 'Admin');
        $email = $this->option('email') ?: $this->ask('Email');
        $password = $this->option('password') ?: $this->secret('Password');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email tidak valid.');
            return self::FAILURE;
        }

        if (strlen((string) $password) < 8) {
            $this->error('Password minimal 8 karakter.');
            return self::FAILURE;
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make($password)]
        );

        $this->info("Admin {$email} berhasil disimpan.");

        return self::SUCCESS;
    }
}
