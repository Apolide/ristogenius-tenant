<?php

namespace Database\Seeders;

use App\Models\FiscalCashier;
use App\Models\FiscalProfile;
use App\Models\FiscalStore;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OpenapiFiscalSettingsSeeder extends Seeder
{
    /**
     * Seed the local snapshot shown in the Openapi fiscal settings page.
     *
     * This seeder deliberately performs no provider calls and does not seed
     * fiscal operations, API calls, documents, or other usage history.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $profile = FiscalProfile::query()->updateOrCreate(
                ['environment' => 'sandbox'],
                [
                    'provider' => 'openapi',
                    'fiscal_id' => '02594650477',
                    'name' => 'EVOLVEA SRL',
                    'email' => 'iulanto@gmail.com',
                    'address' => [
                        'street_address' => 'Roma',
                        'street_number' => '58',
                        'zip_code' => '00100',
                        'city' => 'Roma',
                        'province' => 'RM',
                    ],
                    'zero_vat_code' => null,
                    'tax_regime' => null,
                    'invoice_series' => 'F',
                    'remote_id' => '6afb5d3c077d8b14f0007518',
                    'enabled' => true,
                    'invoice_enabled' => false,
                    'synced_at' => now(),
                ]
            );

            $store = FiscalStore::query()->updateOrCreate(
                ['remote_id' => '6afb5d3c077d8b14f0007516'],
                [
                    'fiscal_profile_id' => $profile->id,
                    'label' => 'SEDE PRINCIPALE',
                    'address' => [
                        'street_address' => 'Roma',
                        'street_number' => '58',
                        'zip_code' => '00100',
                        'city' => 'Roma',
                        'province' => 'RM',
                        'country' => 'IT',
                    ],
                    'status' => 'ONLINE',
                    'operational_status' => 'OPEN',
                    'pem_serial' => 'XM0J-00005M',
                    'active' => true,
                    'registers' => [[
                        'cr_id' => '6afb5d3c077d8b14f0007517',
                        'label' => 'CASSA 1',
                        'status' => 'ONLINE',
                    ]],
                    'synced_at' => now(),
                ]
            );

            $this->seedCashiers($profile, $store);
        });
    }

    private function seedCashiers(FiscalProfile $profile, FiscalStore $store): void
    {
        $cashiers = [
            'apolideroma@gmail.com' => [
                'remote_id' => '6afb61d32905cbbb7b0a14bc',
                'fiscal_email' => 'iulanto@gmail.com',
                'status' => 'active',
                'default_store_id' => $store->id,
                'default_register_id' => '6afb5d3c077d8b14f0007517',
            ],
            'iula.anto@gmail.com' => [
                'remote_id' => null,
                'fiscal_email' => 'iula.anto@gmail.com',
                'status' => 'email_conflict',
                'default_store_id' => null,
                'default_register_id' => null,
            ],
            'manager@ristopilot.test' => [
                'remote_id' => '6afb610e14f27e96e50c8ece',
                'fiscal_email' => 'manager@ristopilot.test',
                'status' => 'active',
                'default_store_id' => null,
                'default_register_id' => null,
            ],
        ];

        foreach ($cashiers as $loginEmail => $settings) {
            $user = User::query()->where('email', $loginEmail)->first();

            if (! $user) {
                continue;
            }

            FiscalCashier::query()->updateOrCreate(
                [
                    'fiscal_profile_id' => $profile->id,
                    'user_id' => $user->id,
                ],
                [
                    'remote_id' => $settings['remote_id'],
                    'name' => $user->name,
                    'email' => $settings['fiscal_email'],
                    'status' => $settings['status'],
                    'default_store_id' => $settings['default_store_id'],
                    'default_register_id' => $settings['default_register_id'],
                    'default_manual_method' => null,
                    'allow_workstation_switch' => false,
                ]
            );
        }
    }
}
