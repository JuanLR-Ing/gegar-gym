<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->warn('Seeder exclusivo del entorno local.');
            return;
        }

        $password = $this->command?->secret(
            'Ingrese la contraseña de Camila'
        );

        if (! is_string($password) || $password === '') {
            throw new \RuntimeException('La contraseña es obligatoria.');
        }

        $user = User::firstOrNew([
            'username' => 'Camila',
        ]);

        $user->fill([
            'name' => 'Camila',
            'email' => 'camila@example.com',
            'password' => $password,
        ]);

        $user->email_verified_at = now();
        $user->save();
    }
}
