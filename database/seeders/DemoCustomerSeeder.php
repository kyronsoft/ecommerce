<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Cuenta de cliente para la demo (compra con sesión iniciada y "Mis pedidos").
 * Si DEMO_CUSTOMER_PASSWORD está vacío se genera una contraseña y se muestra en la consola.
 */
class DemoCustomerSeeder extends Seeder
{
    public const EMAIL = 'cliente.demo@example.com';

    public function run(): void
    {
        $password = (string) env('DEMO_CUSTOMER_PASSWORD', '');
        $user = User::query()->firstOrNew(['email' => self::EMAIL]);

        $user->forceFill([
            'name' => 'Cliente Demo',
            'first_name' => 'Cliente',
            'last_name' => 'Demo',
            'phone' => '3000000000',
            'department' => 'Bogotá, D.C.',
            'city' => 'Bogotá, D.C.',
            'is_admin' => false,
        ]);

        if ($password !== '') {
            $user->password = $password;
        } elseif (! $user->exists) {
            $password = Str::password(12, symbols: false);
            $user->password = $password;
            $this->command?->warn('Cliente demo '.self::EMAIL.' creado con contraseña: '.$password);
        }

        $user->save();

        // El pedido histórico del seeder aparece en "Mis pedidos" del cliente demo.
        Order::query()
            ->whereNull('user_id')
            ->whereHas('customer', fn ($query) => $query->where('email', self::EMAIL))
            ->update(['user_id' => $user->id]);
    }
}
