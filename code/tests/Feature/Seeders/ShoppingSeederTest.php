<?php

namespace Tests\Feature\Seeders;

use App\Models\ShoppingProduct;
use App\Models\ShoppingSupplier;
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\DigitalMenuSeeder;
use Database\Seeders\ShoppingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShoppingSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_suppliers_are_orderable_linked_to_recipes_and_safe_to_seed_again(): void
    {
        $this->seed([DepartmentSeeder::class, DigitalMenuSeeder::class, ShoppingSeeder::class]);

        $this->assertDatabaseCount('shopping_suppliers', 5);
        $this->assertDatabaseCount('shopping_products', 26);
        $this->assertCount(26, ShoppingProduct::whereHas('ingredient.products')->get());

        foreach (ShoppingSupplier::with('products')->get() as $supplier) {
            $this->assertTrue($supplier->active);
            $this->assertStringEndsWith('@example.test', $supplier->email);
            $this->assertNotEmpty($supplier->schedule);
            $this->assertNotEmpty($supplier->departments);
            foreach ($supplier->products as $product) {
                $this->assertContains($product->department_id, $supplier->departments);
                $this->assertSame($product->ingredient->unit, $product->unit_name);
            }
        }

        $product = ShoppingProduct::where('product_id', 'ORT-001')->sole();
        $product->update(['price' => '99']);
        $this->seed(ShoppingSeeder::class);
        $this->assertDatabaseCount('shopping_suppliers', 5);
        $this->assertDatabaseCount('shopping_products', 26);
        $this->assertSame('99.0000', $product->refresh()->price);
    }
}
