<?php

namespace Tests\Feature\Seeders;

use App\Models\FiscalCashier;
use App\Models\FiscalProfile;
use App\Models\FiscalStore;
use App\Models\User;
use Database\Seeders\OpenapiFiscalSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpenapiFiscalSettingsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_seeds_the_local_fiscal_settings_without_usage_history(): void
    {
        $simone = User::factory()->create(['name' => 'Simone', 'email' => 'apolideroma@gmail.com']);
        User::factory()->create(['name' => 'Antonio', 'email' => 'iula.anto@gmail.com']);
        User::factory()->create(['name' => 'Giulia Romano', 'email' => 'manager@ristopilot.test']);

        $this->seed(OpenapiFiscalSettingsSeeder::class);
        $this->seed(OpenapiFiscalSettingsSeeder::class);

        $profile = FiscalProfile::query()->sole();
        $store = FiscalStore::query()->sole();

        $this->assertSame('02594650477', $profile->fiscal_id);
        $this->assertSame('EVOLVEA SRL', $profile->name);
        $this->assertTrue($profile->enabled);
        $this->assertFalse($profile->invoice_enabled);
        $this->assertSame('SEDE PRINCIPALE', $store->label);
        $this->assertSame('6afb5d3c077d8b14f0007517', $store->registers[0]['cr_id']);
        $this->assertCount(3, FiscalCashier::all());

        $simoneCashier = FiscalCashier::query()->where('user_id', $simone->id)->sole();
        $this->assertSame($store->id, $simoneCashier->default_store_id);
        $this->assertSame('6afb5d3c077d8b14f0007517', $simoneCashier->default_register_id);
        $this->assertSame('iulanto@gmail.com', $simoneCashier->email);

        $this->assertDatabaseCount('fiscal_profiles', 1);
        $this->assertDatabaseCount('fiscal_stores', 1);
        $this->assertDatabaseCount('fiscal_cashiers', 3);
        $this->assertDatabaseCount('fiscal_operations', 0);
        $this->assertDatabaseCount('fiscal_api_calls', 0);
    }
}
