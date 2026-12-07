<?php

namespace App\Services;

use App\Models\PaymentTransaction;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Crea la tienda y el usuario de backoffice de un emprendedor cuando se aprueba el pago de su plan.
 * Es idempotente: si la tienda o el usuario ya existen no se sobrescriben ni se cambia la contraseña.
 */
class EntrepreneurProvisioningService
{
    public function isEntrepreneurPlan(PaymentTransaction $transaction): bool
    {
        return ($transaction->request_payload['flow'] ?? null) === 'entrepreneur_plan';
    }

    /**
     * @return array{0: User, 1: Store}
     */
    public function provision(PaymentTransaction $transaction): array
    {
        return DB::transaction(function () use ($transaction): array {
            $payload = $transaction->request_payload ?? [];
            $entrepreneur = $payload['entrepreneur'] ?? [];
            $customer = $transaction->order?->customer;

            $firstName = (string) ($entrepreneur['first_name'] ?? $customer?->first_name ?? 'Emprendedor');
            $lastName = (string) ($entrepreneur['last_name'] ?? $customer?->last_name ?? '');
            $email = (string) ($entrepreneur['email'] ?? $customer?->email ?? '');
            $storeName = (string) ($entrepreneur['store_name'] ?? 'Mi tienda');
            $fullName = trim($firstName.' '.$lastName) ?: $storeName;
            $phone = $entrepreneur['phone'] ?? $customer?->phone;

            $user = User::query()->where('email', $email)->lockForUpdate()->first();

            if (! $user) {
                $user = User::query()->create([
                    'name' => $fullName,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'phone' => $phone,
                    'department' => $entrepreneur['department'] ?? $customer?->department,
                    'city' => $entrepreneur['city'] ?? $customer?->city,
                    // Contraseña aleatoria que nadie conoce: el emprendedor define la suya con el enlace del correo.
                    'password' => Str::random(64),
                    'is_admin' => true,
                ]);
            }

            $store = Store::query()->where('email', $email)->first();

            if (! $store) {
                $store = Store::query()->create([
                    'name' => $storeName,
                    'slug' => $this->uniqueSlug($storeName),
                    'owner_name' => $fullName,
                    'email' => $email,
                    'phone' => $phone,
                    'location' => trim((string) (($entrepreneur['city'] ?? '').', '.($entrepreneur['department'] ?? '')), ', '),
                    'short_description' => Str::limit((string) ($entrepreneur['description'] ?? ''), 160, ''),
                    'description' => $entrepreneur['description'] ?? null,
                    'website' => $entrepreneur['website'] ?? null,
                    'instagram_url' => $this->normalizeInstagramUrl($entrepreneur['instagram'] ?? null),
                    'whatsapp' => $phone,
                    'is_active' => true,
                ]);
            }

            return [$user, $store];
        });
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'tienda-emprendedora';
        $candidate = $base;
        $counter = 2;

        while (Store::query()->where('slug', $candidate)->exists()) {
            $candidate = $base.'-'.$counter++;
        }

        return $candidate;
    }

    private function normalizeInstagramUrl(?string $value): ?string
    {
        $trimmed = trim((string) $value);

        if ($trimmed === '') {
            return null;
        }

        if (Str::startsWith($trimmed, ['http://', 'https://'])) {
            return $trimmed;
        }

        return 'https://instagram.com/'.ltrim($trimmed, '@');
    }
}
