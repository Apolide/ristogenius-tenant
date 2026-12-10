<?php

namespace Tests\Feature\DigitalMenu;

use App\Livewire\Menu\IngredientIndex;
use App\Livewire\Menu\MenuIndex;
use App\Livewire\Menu\ProductIndex;
use App\Models\Department;
use App\Models\DigitalMenu;
use App\Models\DigitalMenuCategory;
use App\Models\DigitalMenuIngredient;
use App\Models\DigitalMenuProduct;
use App\Models\DigitalMenuTag;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DigitalMenuLivewireTest extends TestCase
{
    use RefreshDatabase;

    public function test_ingredient_can_be_created_edited_searched_and_deleted(): void
    {
        Livewire::test(IngredientIndex::class)
            ->call('create')
            ->set('name.it', 'Burrata pugliese')
            ->set('name.en', 'Apulian burrata')
            ->set('unit', 'pz')
            ->set('stockQuantity', 12)
            ->set('minimumQuantity', 3)
            ->set('addPrice', 3)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showForm', false);

        $ingredient = DigitalMenuIngredient::firstOrFail();
        $this->assertSame('Burrata pugliese', $ingredient->name['it']);

        Livewire::test(IngredientIndex::class)
            ->call('edit', $ingredient->id)
            ->set('stockQuantity', 20)
            ->set('removePrice', -1)
            ->call('save')
            ->assertHasNoErrors()
            ->set('search', 'bURRATA')
            ->assertSee('Burrata pugliese')
            ->call('delete', $ingredient->id);

        $this->assertDatabaseMissing('digital_menu_ingredients', ['id' => $ingredient->id]);
    }

    public function test_product_can_be_saved_with_recipe_allergens_and_recommendations(): void
    {
        $department = Department::create(['name' => 'Cucina', 'production' => true]);
        $ingredient = DigitalMenuIngredient::create(['name' => ['it' => 'Polpo'], 'unit' => 'kg']);
        $upsell = $this->product('Polpo XL', 28);
        $crossSell = $this->product('Verdeca', 7);

        Livewire::test(ProductIndex::class)
            ->call('create')
            ->set('name.it', 'Polpo alla brace')
            ->set('name.en', 'Grilled octopus')
            ->set('description.it', 'Polpo locale e crema di patate')
            ->set('price', 20)
            ->set('vat', 10)
            ->set('departmentId', $department->id)
            ->set('allergens', ['molluschi'])
            ->set('ingredientQuantities', [$ingredient->id => 0.250])
            ->set('upsellIds', [$upsell->id])
            ->set('crossSellIds', [$crossSell->id])
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showForm', false);

        $product = DigitalMenuProduct::where('name->it', 'Polpo alla brace')->firstOrFail();
        $this->assertSame($ingredient->id, $product->ingredients->first()->id);
        $this->assertSame('0.250', $product->ingredients->first()->pivot->quantity);
        $this->assertEqualsCanonicalizing(['upsell', 'cross_sell'], $product->recommendations->pluck('type')->all());
        $this->assertSame(['molluschi'], $product->allergens);
    }

    public function test_product_editor_renders_saves_and_searches_greek_translations(): void
    {
        config(['tenant.customer_languages' => 'it,en,gr']);

        Livewire::test(ProductIndex::class)
            ->call('create')
            ->assertSee('🇬🇷')
            ->assertSee('Ελληνικά')
            ->set('name.it', 'Polpo')
            ->set('name.gr', 'Χταπόδι')
            ->set('description.gr', 'Στη σχάρα')
            ->call('save')
            ->assertHasNoErrors();

        $product = DigitalMenuProduct::sole();
        $this->assertSame('Χταπόδι', $product->translatedName('gr'));
        $this->assertSame('Στη σχάρα', $product->translatedDescription('gr'));
        $this->assertTrue(DigitalMenuProduct::query()->whereTranslatedNameContains('ΧΤΑΠΌΔΙ')->exists());

        Livewire::test(ProductIndex::class)
            ->call('edit', $product->id)
            ->assertSet('name.gr', 'Χταπόδι')
            ->assertSet('description.gr', 'Στη σχάρα');
    }

    public function test_product_tag_shortcut_creates_reusable_tags_and_keeps_menu_placement_labels(): void
    {
        config(['tenant.customer_languages' => 'it,en']);
        $menu = $this->menu();
        $first = $menu->categories()->create(['name' => ['it' => 'Primi'], 'position' => 0]);
        $second = $menu->categories()->create(['name' => ['it' => 'Specialità'], 'position' => 1]);
        $product = $this->product('Pasta', 12);
        $otherProduct = $this->product('Pizza', 13);
        $first->products()->attach($product->id, ['badge' => json_encode(['it' => 'Consigliato'])]);
        $second->products()->attach($product->id, ['badge' => json_encode(['it' => 'Novità']), 'menu_price' => 14]);

        $editor = Livewire::withQueryParams([
            'product' => $product->id,
            'section' => 'tags',
            'menu' => $menu->id,
            'category' => $second->id,
        ])->test(ProductIndex::class)
            ->assertSet('editorSection', 'tags')
            ->assertSee('Novità')
            ->set('newTagLabels.it', 'Piccante')
            ->set('newTagLabels.en', 'Spicy')
            ->call('createTag')
            ->assertHasNoErrors();

        $tag = DigitalMenuTag::sole();
        $editor
            ->assertSet('tagIds', [$tag->id])
            ->set('placementTagChanges.' . $second->id, 'remove')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showForm', false);

        $this->assertSame(['it' => 'Consigliato'], json_decode($first->products()->firstOrFail()->pivot->badge, true));
        $placement = $second->products()->firstOrFail()->pivot;
        $this->assertNull($placement->badge);
        $this->assertEquals(14, $placement->menu_price);
        $this->assertSame([$tag->id], $product->tags()->get()->modelKeys());

        Livewire::withQueryParams([])->test(ProductIndex::class)
            ->call('edit', $otherProduct->id)
            ->assertSee('Piccante')
            ->set('tagIds', [$tag->id])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame([$tag->id], $otherProduct->tags()->get()->modelKeys());
        $this->get(route('menu.public', ['language' => 'en', 'menu' => $menu]))
            ->assertOk()
            ->assertSee('Spicy')
            ->assertSee('Consigliato');
    }

    public function test_product_validation_requires_an_italian_name_and_valid_price(): void
    {
        Livewire::test(ProductIndex::class)
            ->call('create')
            ->set('name.it', '')
            ->set('price', -1)
            ->call('save')
            ->assertHasErrors(['name.it' => 'required', 'price' => 'min']);
    }

    public function test_images_can_be_uploaded_for_products_menus_and_categories(): void
    {
        Storage::fake('public');

        Livewire::test(ProductIndex::class)
            ->call('create')
            ->set('name.it', 'Frittura di mare')
            ->set('price', 18)
            ->set('image', UploadedFile::fake()->image('frittura.jpg', 1200, 900))
            ->call('save')
            ->assertHasNoErrors();

        $product = DigitalMenuProduct::where('name->it', 'Frittura di mare')->firstOrFail();
        Storage::disk('public')->assertExists($product->image_path);

        $component = Livewire::test(MenuIndex::class)
            ->call('create')
            ->set('name.it', 'Menu Tramonto')
            ->set('menuImage', UploadedFile::fake()->image('tramonto.jpg', 1600, 900))
            ->call('saveMenu')
            ->assertHasNoErrors()
            ->set('newCategory.it', 'Dal mare')
            ->set('newCategoryImage', UploadedFile::fake()->image('mare.jpg', 1200, 600))
            ->call('createCategory')
            ->assertHasNoErrors();

        $menu = DigitalMenu::where('name->it', 'Menu Tramonto')->firstOrFail();
        $category = $menu->categories()->firstOrFail();
        Storage::disk('public')->assertExists($menu->image_path);
        Storage::disk('public')->assertExists($category->image_path);

        $component
            ->call('editCategory', $category->id)
            ->assertSet('showCategoryForm', true)
            ->set('categoryName.en', 'From the sea')
            ->set('categoryDescription.it', 'Il pescato della costa')
            ->set('categoryIsEnabled', false)
            ->set('categoryImage', UploadedFile::fake()->image('mare-nuovo.jpg', 1200, 600))
            ->call('saveCategory')
            ->assertHasNoErrors()
            ->assertSet('showCategoryForm', false);

        $category->refresh();
        Storage::disk('public')->assertExists($category->image_path);
        $this->assertSame('From the sea', $category->name['en']);
        $this->assertSame('Il pescato della costa', $category->description['it']);
        $this->assertFalse($category->is_enabled);
    }

    public function test_category_can_be_deleted_from_its_edit_modal(): void
    {
        $menu = $this->menu();
        $first = $menu->categories()->create(['name' => ['it' => 'Antipasti'], 'position' => 0]);
        $second = $menu->categories()->create(['name' => ['it' => 'Primi'], 'position' => 1]);

        Livewire::test(MenuIndex::class)
            ->call('openEditor', $menu->id)
            ->call('editCategory', $first->id)
            ->assertSee('Modifica categoria')
            ->call('deleteCategory')
            ->assertSet('showCategoryForm', false)
            ->assertSet('selectedCategoryId', $second->id);

        $this->assertDatabaseMissing('digital_menu_categories', ['id' => $first->id]);
        $this->assertSame(0, $second->fresh()->position);
    }

    public function test_menu_can_be_created_and_products_managed_in_a_category(): void
    {
        $productA = $this->product('Orecchiette', 14);
        $productB = $this->product('Linguine alle vongole', 18);

        $component = Livewire::test(MenuIndex::class)
            ->call('create')
            ->set('name.it', 'Menu Ristorante')
            ->set('name.en', 'Restaurant menu')
            ->set('enabledLanguages', ['it', 'en'])
            ->set('serviceCharge', 2.50)
            ->call('saveMenu')
            ->assertHasNoErrors()
            ->assertSet('mode', 'editor')
            ->set('newCategory.it', 'Primi')
            ->set('newCategory.en', 'First courses')
            ->call('createCategory');

        $menu = DigitalMenu::where('name->it', 'Menu Ristorante')->firstOrFail();
        $category = $menu->categories()->firstOrFail();

        $component
            ->assertSet('selectedCategoryId', $category->id)
            ->call('addProduct', $productA->id)
            ->call('addProduct', $productB->id)
            ->call('moveProduct', $productB->id, 'up');

        $this->assertSame([$productB->id, $productA->id], $category->products()->pluck('digital_menu_products.id')->all());

        $component->call('removeProduct', $productA->id)->call('publish');
        $this->assertTrue($menu->fresh()->is_published);
        $this->assertDatabaseMissing('digital_menu_category_product', ['menu_category_id' => $category->id, 'product_id' => $productA->id]);
    }

    public function test_categories_can_be_ordered_with_arrows_or_a_selected_position(): void
    {
        $menu = $this->menu();
        $starters = $menu->categories()->create(['name' => ['it' => 'Antipasti'], 'position' => 0]);
        $mains = $menu->categories()->create(['name' => ['it' => 'Primi'], 'position' => 1]);
        $desserts = $menu->categories()->create(['name' => ['it' => 'Dolci'], 'position' => 2]);

        $component = Livewire::test(MenuIndex::class)
            ->call('openEditor', $menu->id)
            ->call('moveCategory', $desserts->id, 'up');

        $this->assertSame(
            [$starters->id, $desserts->id, $mains->id],
            $menu->categories()->pluck('id')->all(),
        );

        $component
            ->call('setCategoryPosition', $starters->id, 3);

        $this->assertSame(
            [$desserts->id, $mains->id, $starters->id],
            $menu->categories()->pluck('id')->all(),
        );
        $this->assertSame([0, 1, 2], $menu->categories()->pluck('position')->all());
    }

    public function test_product_catalog_is_paginated_twenty_per_page_and_searchable(): void
    {
        foreach (range(1, 21) as $index) {
            $this->product('Prodotto ' . str_pad((string) $index, 2, '0', STR_PAD_LEFT), $index);
        }
        $this->product('Prodotto nascosto', 99)->update(['is_active' => false]);

        Livewire::test(MenuIndex::class)
            ->assertViewHas('products', fn ($products) => $products->perPage() === 20 && $products->total() === 21 && $products->count() === 20)
            ->set('catalogSearch', 'pRODOTTO 21')
            ->assertViewHas('products', fn ($products) => $products->total() === 1 && $products->first()->translatedName('it') === 'Prodotto 21')
            ->assertSet('paginators.catalogPage', 1);
    }

    public function test_admin_routes_require_authentication_and_admin_role(): void
    {
        $this->get(route('menu.products'))->assertRedirect();
        $this->get(route('menu.ingredients'))->assertRedirect();
        $this->get(route('menu.menus'))->assertRedirect();

        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->get(route('menu.products'))->assertOk();
        $this->actingAs($admin)->get(route('menu.ingredients'))->assertOk();
        $this->actingAs($admin)->get(route('menu.menus'))->assertOk();
    }

    public function test_public_menu_is_visible_only_when_published_visible_and_language_enabled(): void
    {
        $menu = $this->menu();
        $category = DigitalMenuCategory::create(['digital_menu_id' => $menu->id, 'name' => ['it' => 'Secondi', 'en' => 'Mains'], 'position' => 0]);
        $product = $this->product('Pescato del giorno', 24);
        $product->update(['allergens' => ['Weichtiere']]);
        $category->products()->attach($product->id, [
            'position' => 0,
            'is_visible' => true,
            'badge' => json_encode(['it' => 'Consigliato', 'en' => 'Recommended']),
        ]);

        $this->get(route('menu.public', ['language' => 'it', 'menu' => $menu]))
            ->assertOk()
            ->assertSee('Menu Mare')
            ->assertSee('Pescato del giorno')
            ->assertSee('Consigliato')
            ->assertSee('molluschi')
            ->assertSee('id="menu-language"', false)
            ->assertSee('dm-product-card', false)
            ->assertSee('dm-nav', false)
            ->assertSee(route('menu.public', ['language' => 'en', 'menu' => $menu]), false);

        $settings = app(\App\Services\PublicOrders\OrderingSettings::class);
        $settings->save(array_replace($settings->get(), ['enabled' => true]));
        $this->get(route('menu.public', ['language' => 'en', 'menu' => $menu]))
            ->assertOk()
            ->assertSee('Order for pickup or delivery')
            ->assertSee('Recommended')
            ->assertSee('molluscs')
            ->assertDontSee('Ordina per ritiro o consegna');

        $this->get(route('menu.public', ['language' => 'de', 'menu' => $menu]))->assertNotFound();
        $menu->update(['is_published' => false]);
        $this->get(route('menu.public', ['language' => 'it', 'menu' => $menu]))->assertNotFound();
    }

    private function product(string $name, float $price): DigitalMenuProduct
    {
        return DigitalMenuProduct::create(['name' => ['it' => $name, 'en' => $name], 'price' => $price, 'vat' => 10, 'is_active' => true]);
    }

    private function menu(): DigitalMenu
    {
        return DigitalMenu::create(['slug' => 'menu-mare', 'name' => ['it' => 'Menu Mare', 'en' => 'Sea menu'], 'enabled_languages' => ['it', 'en'], 'theme' => [], 'is_published' => true, 'is_visible' => true]);
    }
}
