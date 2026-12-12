<?php

namespace Tests\Feature;

use App\Models\DigitalMenu;
use App\Models\User;
use App\Services\PublicOrders\OrderingSettings;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_directory_only_lists_available_customer_links(): void
    {
        $url = route('public-links.index');
        $this->get($url)->assertRedirect();
        $this->seed(RoleSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('admin'));
        config(['tenant.customer_languages' => 'it,en']);
        $menu = DigitalMenu::create([
            'slug' => 'mare', 'name' => ['it' => 'Mare'], 'enabled_languages' => ['it', 'fr'],
            'theme' => [], 'is_published' => true, 'is_visible' => true,
        ]);
        $this->mock(OrderingSettings::class)->shouldReceive('get')->andReturn(['enabled' => false]);
        $this->get($url)->assertOk()->assertSeeInOrder([route('notifications.index'), $url])
            ->assertSee('/menu/it/mare')->assertDontSee('/menu/fr/mare')->assertDontSee('/menu/en/mare')
            ->assertDontSee('/order/it/mare')->assertSee('/giftcard/en');

        $this->mock(OrderingSettings::class)->shouldReceive('get')->andReturn(['enabled' => true]);
        $this->get($url)->assertOk()->assertSee('/order/it/mare');
        $menu->update(['is_visible' => false]);
        $this->get($url)->assertOk()->assertDontSee('/menu/it/mare')->assertDontSee('/order/it/mare');
    }
}
