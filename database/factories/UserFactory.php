<?php

namespace Database\Factories;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'password-de-prueba',
            'is_admin' => false,
        ];
    }

    /** Superadministrador (su correo es el configurado en marketplace.admin_email). */
    public function superAdmin(): static
    {
        return $this->state(['email' => config('marketplace.admin_email'), 'is_admin' => true]);
    }

    /** Usuario de backoffice dueño de la tienda indicada (se vincula por correo). */
    public function ownerOf(Store $store): static
    {
        return $this->state(['email' => $store->email, 'is_admin' => true]);
    }
}
