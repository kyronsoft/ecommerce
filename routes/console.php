<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('demo:reset {--force : No pedir confirmación}', function () {
    if (app()->isProduction()) {
        $this->error('demo:reset borra toda la base de datos y no se puede usar en producción.');

        return 1;
    }

    if (! $this->option('force') && ! $this->confirm('Se borrará toda la base de datos "'.config('database.connections.'.config('database.default').'.database').'". ¿Continuar?')) {
        return 1;
    }

    $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);

    $this->newLine();
    $this->info('Datos demo listos.');
    $this->table(['Rol', 'Acceso'], [
        ['Superadmin', config('marketplace.admin_email').' en '.url('/admin/login')],
        ['Cliente', \Database\Seeders\DemoCustomerSeeder::EMAIL.' en '.url('/ingresar')],
    ]);
    $this->line('Las contraseñas son las de ADMIN_DEFAULT_PASSWORD / DEMO_CUSTOMER_PASSWORD o las generadas arriba.');
    $this->line('Pagos: '.(config('epayco.demo_mode') ? 'emulador activo.' : 'ePayco real (EPAYCO_DEMO_MODE=false).'));
    $this->line('Correos: '.config('mail.default').' / cola: '.config('queue.default').(config('queue.default') === 'database' ? ' (ejecuta php artisan queue:work)' : ''));
    $this->line('Guion paso a paso: docs/GUION_DEMO.md');

    return 0;
})->purpose('Borra la base y la vuelve a sembrar con los datos de la demo');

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
