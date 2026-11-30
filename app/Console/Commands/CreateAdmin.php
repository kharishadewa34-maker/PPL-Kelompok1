<?php

namespace App\Console\Commands;

use App\Models\User;
use Closure;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Membuat akun admin melalui terminal';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Perintah ini harus dijalankan secara interaktif.');

            return self::FAILURE;
        }

        $name = $this->ask('Nama');
        $email = $this->ask('Email');
        $password = $this->secret('Kata sandi (minimal 8 karakter)');
        $confirmation = $this->secret('Ulangi kata sandi');

        $validator = Validator::make([
            'name' => is_string($name) ? trim($name) : $name,
            'email' => is_string($email) ? Str::lower(trim($email)) : $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required', 'string', 'confirmed', Password::min(8),
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('Kata sandi tidak boleh lebih dari 72 byte.');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $user = new User;
        $user->fill($validator->safe()->only(['name', 'email', 'password']));
        $user->role = 'admin';
        $user->save();

        $this->info('Akun admin berhasil dibuat.');

        return self::SUCCESS;
    }
}
