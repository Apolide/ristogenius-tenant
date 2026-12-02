<?php

namespace Tests\Feature\DigitalMenu;

use App\Models\DigitalMenu;
use App\Models\DigitalMenuIngredient;
use App\Models\DigitalMenuProduct;
use App\Models\DigitalMenuProductRecommendation;
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\DigitalMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DigitalMenuSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_three_complete_multilingual_menus(): void
    {
        config(['tenant.customer_languages' => 'it,en,de,gr']);
        $this->seed(DepartmentSeeder::class);
        $this->seed(DigitalMenuSeeder::class);

        $this->assertSame(3, DigitalMenu::count());
        $this->assertSame(23, DigitalMenuProduct::count());
        $this->assertSame(26, DigitalMenuIngredient::count());
        $this->assertSame(10, DigitalMenuProductRecommendation::count());
        $this->assertDatabaseHas('digital_menu_menus', ['slug' => 'menu-bar', 'is_published' => true]);
        $this->assertDatabaseHas('digital_menu_menus', ['slug' => 'menu-ristorante-pizzeria', 'is_published' => true]);
        $this->assertDatabaseHas('digital_menu_menus', ['slug' => 'menu-piatti-del-giorno', 'is_published' => true]);

        foreach (DigitalMenu::with('categories.products')->get() as $menu) {
            $this->assertSame(['it', 'en', 'de', 'gr'], $menu->enabled_languages);
            foreach ($menu->enabled_languages as $language) {
                $this->assertNotEmpty($menu->name[$language]);
                $this->assertNotEmpty($menu->description[$language]);
                $this->assertTrue($menu->categories->every(fn ($category) => filled($category->name[$language] ?? null)));
                $this->assertTrue($menu->categories->every(
                    fn ($category) => $category->products->every(
                        fn ($product) => filled($product->name[$language] ?? null) && filled($product->description[$language] ?? null),
                    ),
                ));
            }
            $this->assertTrue($menu->is_published);
            $this->assertTrue($menu->is_visible);
            $this->assertNotEmpty($menu->categories);
            $this->assertTrue($menu->categories->every(fn ($category) => $category->products->isNotEmpty()));
        }
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(DepartmentSeeder::class);
        $this->seed(DigitalMenuSeeder::class);
        $counts = $this->counts();

        $this->seed(DigitalMenuSeeder::class);

        $this->assertSame($counts, $this->counts());
    }

    public function test_translation_sync_preserves_existing_menu_customizations(): void
    {
        config(['tenant.customer_languages' => 'it,en,de,gr']);
        $this->seed(DepartmentSeeder::class);
        $this->seed(DigitalMenuSeeder::class);

        $menu = DigitalMenu::where('slug', 'menu-bar')->firstOrFail();
        $menu->update([
            'name' => array_diff_key($menu->name, ['gr' => true]),
            'enabled_languages' => ['it', 'en', 'de'],
            'service_charge' => 7.5,
            'theme' => ['primary' => '#123456'],
        ]);
        $product = DigitalMenuProduct::where('name->it', 'Caffè espresso')->firstOrFail();
        $product->update(['name' => array_diff_key($product->name, ['gr' => true]), 'price' => 9.99]);

        $category = $menu->categories()->firstOrFail();
        $firstProduct = $category->products()->firstOrFail();
        $category->products()->updateExistingPivot($firstProduct->id, ['badge' => json_encode(['it' => 'Novità'])]);

        app(DigitalMenuSeeder::class)->syncConfiguredTranslations();

        $this->assertSame(['it' => 'Novità'], json_decode($category->products()->firstOrFail()->pivot->badge, true));

        $this->assertSame(['it', 'en', 'de', 'gr'], $menu->fresh()->enabled_languages);
        $this->assertSame('Μενού Beach Bar', $menu->fresh()->name['gr']);
        $this->assertSame('7.50', $menu->fresh()->service_charge);
        $this->assertSame(['primary' => '#123456'], $menu->fresh()->theme);
        $this->assertSame('Εσπρέσο', $product->fresh()->name['gr']);
        $this->assertSame('9.99', $product->fresh()->price);
    }

    /** @return array<string, int> */
    private function counts(): array
    {
        return [
            'menus' => DigitalMenu::count(),
            'products' => DigitalMenuProduct::count(),
            'ingredients' => DigitalMenuIngredient::count(),
            'recommendations' => DigitalMenuProductRecommendation::count(),
        ];
    }
}
