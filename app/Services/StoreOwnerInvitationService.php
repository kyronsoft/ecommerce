<?php

namespace App\Services;

use App\Mail\StoreOwnerInvitationMail;
use App\Models\Store;
use App\Models\User;
use App\Support\AdminPanelScope;
use App\Support\PasswordSetupLink;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Da acceso al backoffice al dueño de una tienda creada desde el admin: crea su usuario (si no existe)
 * y le envía el enlace para definir su contraseña. Si ya tiene usuario, reenvía un enlace nuevo.
 */
class StoreOwnerInvitationService
{
    /**
     * @return array{0: User, 1: bool} usuario y si se creó en esta invitación
     */
    public function invite(Store $store): array
    {
        $email = (string) $store->email;

        if ($email === '') {
            throw ValidationException::withMessages([
                'email' => 'La tienda necesita un correo de contacto para invitar a su dueño.',
            ]);
        }

        $user = User::query()->where('email', $email)->first();

        if ($user && (! $user->is_admin || AdminPanelScope::isSuperAdmin($user))) {
            throw ValidationException::withMessages([
                'email' => 'El correo '.$email.' ya pertenece a una cuenta de cliente o al administrador. Cambia el correo de la tienda para invitar a su dueño.',
            ]);
        }

        $created = false;

        if (! $user) {
            $user = User::query()->create([
                'name' => $store->owner_name ?: $store->name,
                'email' => $email,
                'phone' => $store->phone,
                'password' => Str::random(64),
                'is_admin' => true,
            ]);
            $created = true;
        }

        Mail::to($email)->send(new StoreOwnerInvitationMail($store, $user, PasswordSetupLink::for($user)));

        return [$user, $created];
    }

    public function ownerHasAccess(Store $store): bool
    {
        return filled($store->email)
            && User::query()->where('email', $store->email)->where('is_admin', true)->exists();
    }
}
