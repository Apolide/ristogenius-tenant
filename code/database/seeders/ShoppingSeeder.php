<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\DigitalMenuIngredient;
use App\Models\ShoppingSupplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShoppingSeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = DigitalMenuIngredient::has('products')->get()->keyBy(
            fn (DigitalMenuIngredient $ingredient) => $ingredient->translatedName('it'),
        );
        $departments = Department::pluck('id', 'name');
        $missing = [];

        DB::transaction(function () use ($ingredients, $departments, &$missing) {
            foreach ($this->catalogs() as $catalog) {
                $items = array_filter($catalog['items'], function (array $item) use ($ingredients, &$missing) {
                    if ($ingredients->has($item[1])) {
                        return true;
                    }

                    $missing[] = $item[1];

                    return false;
                });
                if (!$items) {
                    continue;
                }

                $supplier = ShoppingSupplier::firstOrCreate(
                    ['name' => $catalog['name']],
                    [
                        'email' => $catalog['email'],
                        'agent' => $catalog['agent'],
                        'language' => 'it',
                        'active' => true,
                        'official' => true,
                        'departments' => collect($items)->pluck(2)->unique()
                            ->map(fn (string $name) => $departments->get($name))->filter()->values()->all(),
                        'schedule' => collect($catalog['deliveries'])->map(fn (array $rule) => [
                            'enabled' => true,
                            'lead_days' => $rule[0],
                            'cutoff' => $rule[1],
                        ])->all(),
                    ],
                );

                foreach ($items as [$code, $name, $department, $pack, $price, $vat, $minimum, $stock]) {
                    $ingredient = $ingredients->get($name);
                    $supplier->products()->firstOrCreate(
                        ['product_id' => $code],
                        [
                            'name' => $ingredient->translatedName('it'),
                            'category_name' => $catalog['category'],
                            'ingredient_id' => $ingredient->id,
                            'department_id' => $departments->get($department),
                            'unit_name' => $ingredient->unit,
                            'pack_quantity' => $pack,
                            'minimum_order_quantity' => $minimum,
                            'stock_quantity' => $stock,
                            'price' => $price,
                            'vat' => $vat,
                            'active' => true,
                        ],
                    );
                }
            }
        });

        if ($missing) {
            $this->command?->warn('Ingredienti demo non presenti nelle ricette: ' . implode(', ', $missing) . '. Puoi caricarli con DigitalMenuSeeder in ambiente demo.');
        }
    }

    private function catalogs(): array
    {
        return [
            [
                'name' => 'Ortofrutta del Salento (demo)',
                'email' => 'ordini.ortofrutta@example.test',
                'agent' => 'Referente ortofrutta demo',
                'category' => 'Ortofrutta',
                'deliveries' => [1 => [1, '16:00'], 3 => [1, '16:00'], 5 => [1, '16:00']],
                'items' => [
                    ['ORT-001', 'Arancia', 'Bar', 8, 14.40, 4, 1, 18],
                    ['ORT-002', 'Pomodoro', 'Cucina', 5, 10.50, 4, 1, 24],
                    ['ORT-003', 'Cime di rapa', 'Cucina', 3, 7.20, 4, 1, 18],
                    ['ORT-004', 'Patate', 'Cucina', 10, 12.50, 4, 1, 22],
                    ['ORT-005', 'Mandorle pugliesi', 'Cucina', 1, 12.80, 4, 2, 12],
                ],
            ],
            [
                'name' => 'Caseificio del Levante (demo)',
                'email' => 'ordini.caseificio@example.test',
                'agent' => 'Referente latticini demo',
                'category' => 'Latticini',
                'deliveries' => [2 => [1, '11:00'], 4 => [1, '11:00'], 6 => [1, '11:00']],
                'items' => [
                    ['LAT-001', 'Latte', 'Bar', 6, 8.40, 4, 1, 20],
                    ['LAT-002', 'Burrata pugliese', 'Cucina', 6, 11.40, 4, 1, 18],
                    ['LAT-003', 'Mozzarella', 'Pizzeria', 2, 13.60, 4, 2, 30],
                    ['LAT-004', 'Mascarpone', 'Cucina', 1, 6.90, 4, 1, 15],
                    ['LAT-005', 'Uova', 'Cucina', 30, 8.70, 10, 1, 24],
                ],
            ],
            [
                'name' => 'Pescheria Adriatica (demo)',
                'email' => 'ordini.pescheria@example.test',
                'agent' => 'Referente pescheria demo',
                'category' => 'Pesce e frutti di mare',
                'deliveries' => [2 => [1, '18:00'], 5 => [1, '18:00'], 6 => [0, '06:30']],
                'items' => [
                    ['PES-001', 'Cozze', 'Cucina', 5, 23.50, 10, 1, 12],
                    ['PES-002', 'Vongole', 'Cucina', 3, 30.90, 10, 1, 10],
                    ['PES-003', 'Polpo', 'Cucina', 2, 31.80, 10, 1, 10],
                    ['PES-004', 'Pescato locale', 'Cucina', 3, 40.50, 10, 1, null],
                    ['PES-005', 'Calamari', 'Cucina', 2, 24.40, 10, 1, 14],
                    ['PES-006', 'Gamberi', 'Cucina', 2, 33.00, 10, 1, 17],
                ],
            ],
            [
                'name' => 'Dispensa della Masseria (demo)',
                'email' => 'ordini.dispensa@example.test',
                'agent' => 'Referente dispensa demo',
                'category' => 'Dispensa',
                'deliveries' => [1 => [2, '12:00'], 4 => [1, '15:00']],
                'items' => [
                    ['DIS-001', 'Pane e focaccia', 'Pizzeria', 2, 7.60, 4, 1, 16],
                    ['DIS-002', 'Olio extravergine di oliva', 'Cucina', 5, 44.50, 4, 1, 14],
                    ['DIS-003', 'Orecchiette fresche', 'Cucina', 3, 11.10, 4, 1, 15],
                    ['DIS-004', 'Impasto pizza', 'Pizzeria', 20, 15.00, 10, 1, 18],
                    ['DIS-005', 'Capocollo di Martina Franca', 'Pizzeria', 1.5, 29.25, 10, 1, 9],
                ],
            ],
            [
                'name' => 'Forniture Bar del Porto (demo)',
                'email' => 'ordini.bar@example.test',
                'agent' => 'Referente bar demo',
                'category' => 'Caffetteria e bevande',
                'deliveries' => [2 => [1, '14:00'], 5 => [2, '14:00']],
                'items' => [
                    ['BAR-001', 'Caffè', 'Bar', 1, 19.80, 22, 2, 28],
                    ['BAR-002', 'Aperol', 'Bar', 6, 66.00, 22, 1, 12],
                    ['BAR-003', 'Prosecco', 'Bar', 4.5, 32.40, 22, 1, 18],
                    ['BAR-004', 'Gin', 'Bar', 0.7, 17.50, 22, 2, 24],
                    ['BAR-005', 'Acqua tonica', 'Bar', 24, 15.60, 22, 1, 24],
                ],
            ],
        ];
    }
}
