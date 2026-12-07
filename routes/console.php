<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('demo:reset', function () {
    $this->call('migrate:fresh', ['--seed' => true]);
    $this->info('Datos demo regenerados.');
});

Artisan::command('admin:ensure-default', function () {
    $this->call('db:seed', ['--class' => \Database\Seeders\AdminUserSeeder::class, '--force' => true]);
    $this->info('Administrador listo: '.env('ADMIN_DEFAULT_EMAIL', 'admin@example.com'));
});

Artisan::command('backoffice:enlace-acceso {email}', function (string $email) {
    $user = User::query()->where('email', $email)->where('is_admin', true)->first();

    if (! $user) {
        $this->error('No existe un usuario de backoffice con el correo '.$email.'.');

        return 1;
    }

    $this->info('Enlace para definir la contraseña de '.$user->email.' (vence en '.\App\Support\PasswordSetupLink::EXPIRATION_HOURS.' horas):');
    $this->line(\App\Support\PasswordSetupLink::for($user));

    return 0;
})->purpose('Genera un enlace nuevo para que un usuario del backoffice defina su contraseña');
