<?php

namespace App\Livewire\Menu;

use App\Models\Department;
use App\Models\DigitalMenuIngredient;
use App\Models\DigitalMenuProduct;
use App\Models\DigitalMenuProductRecommendation;
use App\Models\DigitalMenuTag;
use App\Services\CustomerLanguageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ProductIndex extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';

    public string $departmentFilter = '';

    public bool $showForm = false;

    #[Locked]
    public ?string $editingId = null;

    #[Locked]
    public string $editorSection = 'info';

    public array $tagIds = [];

    public array $newTagLabels = [];

    public array $placementTagChanges = [];

    #[Locked]
    public array $menuContext = [];

    public array $name = [];

    public array $description = [];

    public float $price = 0;

    public int $vat = 10;

    public ?string $departmentId = null;

    public array $allergens = [];

    public array $ingredientQuantities = [];

    public array $upsellIds = [];

    public array $crossSellIds = [];

    public bool $isActive = true;

    public bool $disallowTakeaway = false;

    public ?int $dailyPieces = null;

    public $image;

    public ?string $existingImagePath = null;

    public function mount(): void
    {
        $productId = request()->query('product');
        $section = request()->query('section');
        $menuId = request()->query('menu');
        $categoryId = request()->query('category');

        if (is_string($menuId) && $menuId !== '') {
            $this->menuContext = ['menu' => $menuId];
            if (is_string($categoryId) && $categoryId !== '') {
                $this->menuContext['category'] = $categoryId;
            }
        }

        if (is_string($productId) && in_array($section, ['tags', 'upsell', 'cross_sell'], true)) {
            $this->edit($productId, $section);
        }
    }

    public function createTag(CustomerLanguageService $languages): void
    {
        $this->newTagLabels = array_map(fn ($label) => is_string($label) ? trim($label) : $label, $this->newTagLabels);
        $this->validate([
            'newTagLabels' => ['array:' . implode(',', array_keys($languages->enabled()))],
            'newTagLabels.*' => ['nullable', 'string', 'max:60'],
            'newTagLabels.' . $languages->default() => ['required', 'string', 'max:60'],
        ]);

        $tag = DigitalMenuTag::fromLabels($this->newTagLabels);
        if (!in_array($tag->id, $this->tagIds, true)) {
            $this->tagIds[] = $tag->id;
        }
        $this->reset('newTagLabels');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function quickIngredient(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            return;
        }
        $language = app(CustomerLanguageService::class)->default();
        $ingredient = DigitalMenuIngredient::firstOrCreate(['name->' . $language => $name], ['name' => [$language => $name], 'unit' => 'kg']);
        $this->ingredientQuantities[$ingredient->id] = 1;
    }

    public function edit(string $id, string $section = 'info'): void
    {
        abort_unless(in_array($section, ['info', 'tags', 'upsell', 'cross_sell'], true), 404);
        $this->resetForm();
        $this->editorSection = $section;
        $product = DigitalMenuProduct::with(['ingredients', 'recommendations', 'tags'])->findOrFail($id);
        $this->editingId = $product->id;
        $this->name = $product->name ?? [];
        $this->description = $product->description ?? [];
        $this->price = (float) $product->price;
        $this->vat = $product->vat;
        $this->departmentId = $product->department_id;
        $this->allergens = array_map(DigitalMenuProduct::canonicalAllergen(...), $product->allergens ?? []);
        $this->isActive = $product->is_active;
        $this->disallowTakeaway = $product->disallow_takeaway;
        $this->dailyPieces = $product->daily_pieces;
        $this->existingImagePath = $product->image_path;
        $this->ingredientQuantities = $product->ingredients->mapWithKeys(fn ($i) => [$i->id => (float) $i->pivot->quantity])->all();
        $this->upsellIds = $product->recommendations->where('type', DigitalMenuProductRecommendation::UPSELL)->pluck('recommended_product_id')->all();
        $this->crossSellIds = $product->recommendations->where('type', DigitalMenuProductRecommendation::CROSS_SELL)->pluck('recommended_product_id')->all();
        $this->tagIds = $product->tags->modelKeys();
        $this->placementTagChanges = array_fill_keys($product->categories()->allRelatedIds()->all(), 'keep');
        $this->showForm = true;
    }

    public function save(): void
    {
        $defaultLanguage = app(CustomerLanguageService::class)->default();
        $data = $this->validate(['name' => ['array:' . implode(',', array_keys(config('locales')))], 'name.*' => ['nullable', 'string', 'max:180'],
            'name.' . $defaultLanguage => ['required', 'string', 'max:180'],
            'description' => ['array:' . implode(',', array_keys(config('locales')))], 'description.*' => ['nullable', 'string', 'max:10000'], 'price' => ['required', 'numeric', 'min:0'], 'vat' => ['required', 'integer', 'between:0,100'], 'departmentId' => ['nullable', 'exists:departments,id'], 'dailyPieces' => ['nullable', 'integer', 'min:0'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']]);
        $this->validate([
            'tagIds' => ['array'],
            'tagIds.*' => ['bail', 'required', 'string', 'uuid', 'distinct', 'exists:digital_menu_tags,id'],
            'placementTagChanges' => ['array'],
            'placementTagChanges.*' => ['required', 'string', Rule::in([
                'keep', 'remove', ...DigitalMenuTag::query()->pluck('id')->all(),
            ])],
        ]);
        $imagePath = $this->existingImagePath;
        if ($this->image) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $this->image->store('digital-menu/products', 'public');
        }
        DB::transaction(function () use ($data, $imagePath): void {
            $product = DigitalMenuProduct::updateOrCreate(['id' => $this->editingId], ['name' => array_filter($this->name, fn ($value) => $value !== null && $value !== ''), 'description' => array_filter($this->description, fn ($value) => $value !== null && $value !== ''), 'price' => $data['price'], 'vat' => $data['vat'], 'department_id' => $data['departmentId'], 'image_path' => $imagePath, 'allergens' => $this->allergens, 'is_active' => $this->isActive, 'disallow_takeaway' => $this->disallowTakeaway, 'daily_pieces' => $data['dailyPieces']]);
            $product->tags()->sync($this->tagIds);
            $this->savePlacementTagChanges($product);
            $product->ingredients()->sync(collect($this->ingredientQuantities)->filter(fn ($qty) => is_numeric($qty) && $qty > 0)->map(fn ($qty) => ['quantity' => $qty])->all());
            $product->recommendations()->delete();
            foreach ([DigitalMenuProductRecommendation::UPSELL => $this->upsellIds, DigitalMenuProductRecommendation::CROSS_SELL => $this->crossSellIds] as $type => $ids) {
                foreach (array_unique($ids) as $position => $id) {
                    if ($id !== $product->id) {
                        $product->recommendations()->create(['recommended_product_id' => $id, 'type' => $type, 'position' => $position]);
                    }
                }
            }
        });
        $this->showForm = false;
        session()->flash('success', __('menu.products.product_saved'));
    }

    private function savePlacementTagChanges(DigitalMenuProduct $product): void
    {
        $changes = array_filter($this->placementTagChanges, fn ($id) => $id !== 'keep');
        if ($changes === []) {
            return;
        }

        $tags = DigitalMenuTag::whereKey(array_values($changes))->get()->keyBy('id');
        $placements = $product->categories()->whereKey(array_keys($changes))->get();
        foreach ($placements as $category) {
            $tag = $tags->get($changes[$category->id]);
            $product->categories()->updateExistingPivot($category->id, [
                'badge' => $tag ? json_encode($tag->labels, JSON_THROW_ON_ERROR) : null,
            ]);
        }
    }

    public function delete(string $id): void
    {
        $product = DigitalMenuProduct::findOrFail($id);
        Storage::disk('public')->delete($product->image_path);
        $product->delete();
        session()->flash('success', __('menu.products.product_deleted'));
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->reset(['editorSection', 'tagIds', 'newTagLabels', 'placementTagChanges', 'editingId', 'name', 'description', 'price', 'departmentId', 'allergens', 'ingredientQuantities', 'upsellIds', 'crossSellIds', 'dailyPieces', 'disallowTakeaway', 'image', 'existingImagePath']);
        $this->vat = 10;
        $this->isActive = true;
    }

    public function removeImage(): void
    {
        if ($this->existingImagePath) {
            Storage::disk('public')->delete($this->existingImagePath);
            DigitalMenuProduct::whereKey($this->editingId)->update(['image_path' => null]);
        }

        $this->reset(['image', 'existingImagePath']);
    }

    public function render(CustomerLanguageService $languages)
    {
        $query = DigitalMenuProduct::with(['department', 'recommendations'])->withCount('ingredients')->when($this->search, fn ($q) => $q->whereTranslatedNameContains($this->search))->when($this->departmentFilter, fn ($q) => $q->where('department_id', $this->departmentFilter));

        $tags = $this->showForm ? DigitalMenuTag::all()->sortBy(fn ($tag) => $tag->translatedLabel(app()->getLocale()), SORT_NATURAL | SORT_FLAG_CASE) : collect();
        $badgeCategories = $this->showForm && $this->editingId
            ? DigitalMenuProduct::findOrFail($this->editingId)->categories()->with('menu')->get()->sortByDesc(fn ($category) => $category->id === ($this->menuContext['category'] ?? null))
            : collect();

        return view('livewire.menu.product-index', ['tags' => $tags, 'badgeCategories' => $badgeCategories, 'languageMeta' => $languages->enabled(), 'defaultLanguage' => $languages->default(), 'products' => $query->latest()->paginate(15), 'departments' => Department::orderBy('name')->get(), 'ingredients' => DigitalMenuIngredient::orderBy('name')->get(), 'recommendableProducts' => DigitalMenuProduct::when($this->editingId, fn ($q) => $q->whereKeyNot($this->editingId))->orderBy('name')->get()])->title(__('menu.products.products'));
    }
}
