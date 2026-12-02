<?php

namespace Tests\Feature\Layout;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class HeaderPwaInstallTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_header_contains_the_pwa_install_control_and_instructions(): void
    {
        Role::findOrCreate('admin', 'web');
        $user = User::factory()->create(['lang' => 'it']);
        $user->assignRole('admin');

        $html = (string) $this->actingAs($user)->view('layouts.header.base');

        $this->assertStringContainsString('data-pwa-install', $html);
        $this->assertStringContainsString('data-pwa-install-dialog', $html);
        $this->assertStringContainsString('Installa app', $html);
        $this->assertStringContainsString('Aggiungi alla schermata Home', $html);
        $this->assertStringNotContainsString('serviceWorker', $html);
    }

    public function test_guest_header_does_not_contain_the_pwa_install_control(): void
    {
        $html = (string) $this->view('layouts.header.base');

        $this->assertStringNotContainsString('data-pwa-install', $html);
        $this->assertStringNotContainsString('data-pwa-install-dialog', $html);
    }
}
