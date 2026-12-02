<?php

namespace App\Livewire\Orders\Concerns;

use App\Models\DigitalMenu;
use App\Models\DigitalMenuCategory;
use App\Models\DigitalMenuIngredient;
use App\Models\DigitalMenuProduct;

trait WithOrderCatalog
{
    public string $menuId = '';

    public string $categoryId = '';

    public string $search = '';

    protected function initializeCatalog(): void
    {
        $this->menuId = (string) DigitalMenu::where('is_visible', true)->orderBy('position')->value('id');
        $this->selectFirstCategory();
    }

    private function selectFirstCategory(): void
    {
        $this->categoryId = (string) DigitalMenuCategory::where('digital_menu_id', $this->menuId)
            ->where('is_enabled', true)->orderBy('position')->value('id');
    }

    public function updatedMenuId(): void
    {
        $this->selectFirstCategory();
        $this->search = '';
    }

    protected function catalogData(bool $takeaway = false): array
    {
        $menu = DigitalMenu::where('is_visible', true)->find($this->menuId);
        $categories = $menu ? $menu->categories()->where('is_enabled', true)->get() : collect();
        $category = $categories->firstWhere('id', $this->categoryId);
        $products = $category ? $category->products()->where('is_active', true)->wherePivot('is_visible', true)
            ->when($takeaway, fn ($query) => $query->where('disallow_takeaway', false))
            ->get()->filter(fn ($product) => $this->search === '' || mb_stripos($product->translatedName(), $this->search) !== false) : collect();
        $product = $this->productModal && $this->productId !== '' ? DigitalMenuProduct::with('ingredients')->find($this->productId) : null;

        return compact('categories', 'products', 'product') + [
            'menus' => DigitalMenu::where('is_visible', true)->orderBy('position')->get(),
            'ingredients' => $product ? DigitalMenuIngredient::all()->sortBy(fn ($ingredient) => $ingredient->translatedName()) : collect(),
        ];
    }
}
