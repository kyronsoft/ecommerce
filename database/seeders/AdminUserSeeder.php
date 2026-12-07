<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('ADMIN_DEFAULT_EMAIL', 'admin@example.com');
        $name = (string) env('ADMIN_DEFAULT_NAME', 'Administrador');
        $password = (string) env('ADMIN_DEFAULT_PASSWORD', '');

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->forceFill(['name' => $user->name ?: $name, 'is_admin' => true]);

        if ($password !== '') {
            $user->password = $password;
        } elseif (! $user->exists) {
            // Sin contraseña configurada: se genera una aleatoria solo al crear el usuario.
            $password = Str::password(16, symbols: false);
            $user->password = $password;
            $this->command?->warn('Superadmin '.$email.' creado con contraseña: '.$password);
        }

        $user->save();
    }
}
