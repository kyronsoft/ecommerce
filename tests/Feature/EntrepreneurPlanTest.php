<?php

namespace Tests\Feature;

use App\Mail\EntrepreneurWelcomeMail;
use App\Models\Category;
use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\InteractsWithMarketplace;
use Tests\TestCase;

class EntrepreneurPlanTest extends TestCase
{
    use InteractsWithMarketplace;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Category::factory()->create(['name' => 'Moda']);
    }

    private function applicationData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Ana',
            'last_name' => 'Emprende',
            'email' => 'ana@example.com',
            'phone' => '3001112233',
            'store_name' => 'Dulces de Ana',
            'business_category' => 'Moda',
            'department' => '11',
            'city' => '11001',
            'address' => 'Cra 7 # 10-20',
            'description' => 'Postres artesanales.',
            'accept_terms' => '1',
        ], $overrides);
    }

    public function test_approved_plan_creates_store_and_backoffice_user_with_a_one_time_password_link(): void
    {
        $this->post(route('store.entrepreneur.apply.store', 'inicia'), $this->applicationData())
            ->assertRedirectContains('/payments/epayco/checkout');

        $this->payWithEmulator(Order::query()->latest('id')->firstOrFail());

        $store = Store::query()->where('email', 'ana@example.com')->firstOrFail();
        $user = User::query()->where('email', 'ana@example.com')->firstOrFail();
        $this->assertSame('Dulces de Ana', $store->name);
        $this->assertTrue($user->is_admin);

        $setupUrl = null;
        Mail::assertQueued(EntrepreneurWelcomeMail::class, function (EntrepreneurWelcomeMail $mail) use (&$setupUrl) {
            $setupUrl = $mail->setupPasswordUrl;

            return true;
        });

        $this->get($setupUrl)->assertOk()->assertSee('Guardar contraseña');
        $this->post($setupUrl, ['password' => 'Clave-Nueva-1', 'password_confirmation' => 'Clave-Nueva-1'])
            ->assertRedirect(route('admin.login'));

        // El enlace ya no sirve una vez usado.
        $this->get($setupUrl)->assertOk()->assertSee('ya fue usado o expiró');

        $this->post(route('admin.login.store'), ['email' => 'ana@example.com', 'password' => 'Clave-Nueva-1'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_setting_the_password_closes_another_backoffice_session_open_in_the_same_browser(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $owner = User::factory()->create(['is_admin' => true]);
        $url = \App\Support\PasswordSetupLink::for($owner);

        $this->actingAsBackoffice($superAdmin)
            ->post($url, ['password' => 'Clave-Nueva-1', 'password_confirmation' => 'Clave-Nueva-1'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionMissing('admin_user_id');

        // El dueño del enlace ve el formulario de ingreso, no el panel del superadmin.
        $this->get(route('admin.login'))->assertOk()->assertSee('Tu contraseña quedó guardada');
    }

    public function test_new_entrepreneur_without_products_can_pick_any_category_when_creating_a_product(): void
    {
        Category::factory()->create(['name' => 'Repostería artesanal']);
        $store = Store::factory()->create();
        $owner = User::factory()->ownerOf($store)->create();

        $this->actingAsBackoffice($owner)
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Repostería artesanal')
            ->assertDontSee('Crear pedido');
    }

    public function test_a_tampered_setup_link_is_rejected(): void
    {
        $user = User::factory()->create(['is_admin' => true]);
        $url = \App\Support\PasswordSetupLink::for($user);

        $this->get(str_replace('h=', 'h=x', $url))->assertForbidden();
    }

    public function test_plan_cannot_be_requested_with_the_email_of_an_existing_customer_or_the_superadmin(): void
    {
        User::factory()->superAdmin()->create();
        User::factory()->create(['email' => 'cliente@example.com']);

        foreach ([config('marketplace.admin_email'), 'cliente@example.com'] as $email) {
            $this->post(route('store.entrepreneur.apply.store', 'inicia'), $this->applicationData(['email' => $email]))
                ->assertSessionHasErrors('email');
        }

        $this->assertDatabaseCount('orders', 0);
    }
}
