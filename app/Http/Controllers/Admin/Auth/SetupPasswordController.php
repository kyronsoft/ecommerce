<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PasswordSetupLink;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Permite a un usuario del backoffice definir su contraseña con el enlace firmado que recibe por correo.
 * La firma y la expiración las valida el middleware "signed"; la huella evita reutilizar el enlace.
 */
class SetupPasswordController extends Controller
{
    public function create(Request $request, User $user): View
    {
        return view('admin.auth.setup-password', [
            'user' => $user,
            'linkValid' => $this->linkIsUsable($request, $user),
            'action' => $request->fullUrl(),
        ]);
    }

    public function store(Request $request, User $user): RedirectResponse|View
    {
        if (! $this->linkIsUsable($request, $user)) {
            return $this->create($request, $user);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        $user->forceFill(['password' => $validated['password']])->save();

        // Si en este navegador había otra sesión del backoffice abierta, la cerramos para que el
        // dueño del enlace ingrese con su propia cuenta en vez de caer en el panel de otro usuario.
        $request->session()->forget(['admin_user_id', 'admin_user_name', 'admin_user_email']);
        $request->session()->migrate(true);

        return redirect()
            ->route('admin.login')
            ->with('status', 'Tu contraseña quedó guardada. Ya puedes ingresar al backoffice.');
    }

    private function linkIsUsable(Request $request, User $user): bool
    {
        return $user->is_admin && PasswordSetupLink::matches($user, $request->query('h'));
    }
}
