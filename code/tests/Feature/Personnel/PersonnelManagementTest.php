<?php

namespace Tests\Feature\Personnel;

use App\Livewire\Personnel\PersonnelCreate;
use App\Livewire\Personnel\PersonnelEdit;
use App\Models\User;
use App\Notifications\Mail\User\EmployeeInvitation;
use App\Services\Personnel\PersonnelService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PersonnelManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('operator', 'web');
        Role::findOrCreate('manager', 'web');
        Role::findOrCreate('admin', 'web');
    }

    public function test_admin_can_create_an_employee_and_send_the_activation_invitation(): void
    {
        Notification::fake();

        Livewire::test(PersonnelCreate::class)
            ->set('name', 'Mario Rossi')
            ->set('email', 'MARIO@EXAMPLE.TEST')
            ->set('phone', '+39 340 123 4567')
            ->set('role', 'operator')
            ->set('lang', 'it')
            ->set('receive_whatsapp_notifications', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect(route('personnel.index'));

        $employee = User::query()->where('email', 'mario@example.test')->firstOrFail();

        $this->assertFalse($employee->enabled);
        $this->assertNull($employee->activated_at);
        $this->assertSame('+393401234567', $employee->phone);
        $this->assertTrue($employee->receive_whatsapp_notifications);
        $this->assertTrue($employee->hasRole('operator'));
        Notification::assertSentTo($employee, EmployeeInvitation::class);
    }

    public function test_activation_link_works_in_an_authenticated_browser_with_turnstile(): void
    {
        config([
            'services.turnstile.enabled' => true,
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret',
            'services.turnstile.hostnames' => ['localhost'],
        ]);
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => true,
                'action' => 'password_reset',
                'hostname' => 'localhost',
            ]),
        ]);

        $signedInUser = User::factory()->create();
        $employee = User::factory()->create([
            'enabled' => false,
            'invited_at' => now(),
            'activated_at' => null,
        ]);
        $token = Password::broker()->createToken($employee);
        $url = (new EmployeeInvitation($token))->toMail($employee)->actionUrl;

        $this->actingAs($signedInUser)->get($url)
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('data-action="password_reset"', false);

        $payload = [
            'token' => $token,
            'email' => $employee->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ];

        $this->from($url)->post(route('password.update'), $payload)
            ->assertRedirect($url)
            ->assertSessionHasErrors('turnstile');
        $this->assertFalse($employee->fresh()->enabled);

        $this->post(route('password.update'), $payload + ['cf-turnstile-response' => 'valid-token'])
            ->assertRedirect(route('login'))
            ->assertSessionHasNoErrors();
        $this->assertTrue($employee->fresh()->enabled);
        $this->assertAuthenticatedAs($signedInUser);
    }

    public function test_setting_the_password_activates_an_invited_employee(): void
    {
        config(['services.turnstile.enabled' => false]);

        $employee = User::factory()->create([
            'enabled' => false,
            'email_verified_at' => null,
            'invited_at' => now(),
            'activated_at' => null,
        ]);

        $token = Password::broker()->createToken($employee);
        $invitation = new EmployeeInvitation($token);
        $url = $invitation->toMail($employee)->actionUrl;
        $this->get($url)
            ->assertOk()
            ->assertSee('name="token" value="' . $token . '"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('value="' . $employee->email . '"', false)
            ->assertSee('Usa almeno 8 caratteri.');

        $this->from($url)->post(route('password.update'), [
            'token' => $token,
            'email' => $employee->email,
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertRedirect($url)->assertSessionHasErrors('password');
        $this->get($url)->assertOk()->assertSee(__('validation.min.string', [
            'attribute' => 'password',
            'min' => 8,
        ]));

        $this->from($url)->post(route('password.update'), [
            'token' => $token,
            'email' => $employee->email,
            'password' => 'password',
            'password_confirmation' => 'different-password',
        ])->assertRedirect($url)->assertSessionHasErrors('password');
        $this->assertFalse($employee->fresh()->enabled);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $employee->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('login'))->assertSessionHasNoErrors();
        $this->assertGuest();

        $employee->refresh();

        $this->assertTrue($employee->enabled);
        $this->assertNotNull($employee->activated_at);
        $this->assertNotNull($employee->email_verified_at);
        $this->assertTrue(Hash::check('password', $employee->password));

        $this->post(route('login'), [
            'email' => $employee->email,
            'password' => 'password',
        ])->assertRedirect(config('fortify.home'));
        $this->assertAuthenticatedAs($employee);
        $this->from($url)->post(route('password.update'), [
            'token' => $token,
            'email' => $employee->email,
            'password' => 'another-password',
            'password_confirmation' => 'another-password',
        ])->assertRedirect($url)->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('password', $employee->fresh()->password));
    }

    public function test_admin_can_edit_personnel_data_role_and_notification_preferences(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $this->actingAs($admin);

        $employee = User::factory()->create([
            'name' => 'Mario Rossi',
            'email' => 'mario@example.test',
            'phone' => '+393401111111',
            'lang' => 'it',
            'receive_whatsapp_notifications' => false,
            'receive_telegram_notifications' => false,
        ]);
        $employee->assignRole('operator');

        Livewire::test(PersonnelEdit::class, ['user' => $employee])
            ->assertSet('name', 'Mario Rossi')
            ->assertSet('role', 'operator')
            ->set('name', 'Mario Bianchi')
            ->set('email', 'MARIO.BIANCHI@EXAMPLE.TEST')
            ->set('phone', '+39 340 222 3333')
            ->set('role', 'manager')
            ->set('lang', 'en')
            ->set('receive_whatsapp_notifications', true)
            ->set('receive_telegram_notifications', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect(route('personnel.index'));

        $employee->refresh();

        $this->assertSame('Mario Bianchi', $employee->name);
        $this->assertSame('mario.bianchi@example.test', $employee->email);
        $this->assertSame('+393402223333', $employee->phone);
        $this->assertSame('en', $employee->lang);
        $this->assertTrue($employee->receive_whatsapp_notifications);
        $this->assertTrue($employee->receive_telegram_notifications);
        $this->assertTrue($employee->hasRole('manager'));
        $this->assertFalse($employee->hasRole('operator'));
    }

    public function test_personnel_roles_include_admin_and_supported_backend_languages(): void
    {
        config(['tenant.backend_languages' => 'it,en,de,gr']);
        $service = app(PersonnelService::class);

        $this->assertContains('admin', $service->roles());
        $this->assertSame([
            'it' => '🇮🇹 Italiano',
            'en' => '🇬🇧 English',
            'de' => '🇩🇪 Deutsch',
            'gr' => '🇬🇷 Ελληνικά',
        ], $service->languages());
    }

    #[DataProvider('translatedPersonnelViewsProvider')]
    public function test_personnel_views_use_the_authenticated_admin_language_files(
        string $locale,
        array $expectedIndexTexts,
        array $expectedPermissionTexts,
    ): void {
        $admin = User::factory()->create([
            'name' => 'Test Administrator',
            'lang' => $locale,
            'enabled' => true,
            'activated_at' => now(),
        ]);
        $admin->assignRole('admin');

        $employee = User::factory()->create([
            'name' => 'Test Employee',
            'lang' => 'it',
            'enabled' => true,
            'activated_at' => now(),
        ]);
        $employee->assignRole('operator');

        $indexResponse = $this->actingAs($admin)->get(route('personnel.index'));

        $indexResponse->assertOk();
        $this->assertSame($locale, app()->getLocale());

        foreach ($expectedIndexTexts as $text) {
            // Search labels are rendered inside input attributes (placeholder/aria-label),
            // so assert against the complete rendered HTML rather than stripped text only.
            $indexResponse->assertSee($text);
        }

        $permissionsResponse = $this->get(route('personnel.permissions'));

        $permissionsResponse->assertOk();
        $this->assertSame($locale, app()->getLocale());

        foreach ($expectedPermissionTexts as $text) {
            $permissionsResponse->assertSee($text);
        }
    }

    public static function translatedPersonnelViewsProvider(): array
    {
        return [
            'Italian language file' => [
                'it',
                ['Personale', 'Cerca utente', 'Azioni', 'Notifiche WhatsApp', 'Attivo', 'Amministratore'],
                ['Permessi personale', 'Cerca dipendente', 'Dipendente', 'Gestione Prenotazioni', 'Gestione Sale/Tavoli'],
            ],
            'English language file' => [
                'en',
                ['Personnel', 'Search users', 'Actions', 'WhatsApp notifications', 'Active', 'Administrator'],
                ['Personnel permissions', 'Search employees', 'Employee', 'Booking management', 'Room/Table management'],
            ],
            'German language file' => [
                'de',
                ['Personal', 'Benutzer suchen', 'Aktionen', 'WhatsApp-Benachrichtigungen', 'Aktiv', 'Administrator'],
                ['Personalberechtigungen', 'Mitarbeiter suchen', 'Mitarbeiter', 'Reservierungsverwaltung', 'Raum-/Tischverwaltung'],
            ],
        ];
    }

    public function test_personnel_routes_are_separate_from_legacy_user_routes(): void
    {
        $this->assertSame('/manage/personnel', route('personnel.index', absolute: false));
        $this->assertSame('/manage/personnel/create', route('personnel.create', absolute: false));
        $this->assertSame('/manage/personnel/123/edit', route('personnel.edit', 123, absolute: false));
        $this->assertSame('/manage/users', route('users.index', absolute: false));
        $this->assertSame('/manage/users/create', route('users.create', absolute: false));
    }
}
