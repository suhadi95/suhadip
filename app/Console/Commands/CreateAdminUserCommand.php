<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdminUserCommand extends Command
{
    protected $signature = 'app:create-admin
        {--name= : Nama administrator}
        {--email= : Alamat email administrator}
        {--password= : Kata sandi administrator (minimal 8 karakter)}';

    protected $description = 'Buat akun administrator untuk panel /admin';

    public function handle(): int
    {
        $name = $this->option('name') ?: text('Nama administrator', required: true);
        $email = $this->option('email') ?: text('Email administrator', required: true);
        $rawPassword = $this->option('password') ?: password('Kata sandi (minimal 8 karakter)', required: true);

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $rawPassword,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => $rawPassword,
        ]);
        $user->is_admin = true;
        $user->email_verified_at = now();
        $user->save();

        $this->info("Akun administrator [{$user->email}] berhasil dibuat.");

        return self::SUCCESS;
    }
}
