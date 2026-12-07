<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\URL;

/**
 * Enlace firmado y temporal para que un usuario del backoffice defina su contraseña.
 * Incluye una huella de la contraseña actual: en cuanto se define una nueva, el enlace deja de servir.
 */
class PasswordSetupLink
{
    public const EXPIRATION_HOURS = 72;

    public static function for(User $user): string
    {
        return URL::temporarySignedRoute(
            'admin.password.setup',
            now()->addHours(self::EXPIRATION_HOURS),
            ['user' => $user->id, 'h' => self::fingerprint($user)],
        );
    }

    public static function matches(User $user, ?string $fingerprint): bool
    {
        return is_string($fingerprint) && hash_equals(self::fingerprint($user), $fingerprint);
    }

    private static function fingerprint(User $user): string
    {
        return substr(hash_hmac('sha256', (string) $user->password, (string) config('app.key')), 0, 24);
    }
}
