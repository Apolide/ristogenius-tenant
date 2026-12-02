<section class="box o-catalog-panel">
    <div class="box-body">
        <div class="o-toolbar">
            <select aria-label="{{ __('orders.editor.menu') }}" class="form-control" wire:model.live="menuId">
                @forelse($menus as $menu)
                    <option value="{{ $menu->id }}">{{ $menu->translatedName() }}</option>
                @empty
                    <option>{{ __('orders.editor.no_visible_menus') }}</option>
                @endforelse
            </select>
            <input class="form-control" type="search" placeholder="{{ __('orders.editor.search_for_a_product') }}" aria-label="{{ __('orders.editor.search_product') }}" wire:model.live.debounce.300ms="search">
        </div>
        <div class="o-categories">
            @foreach($categories as $category)
                <button type="button" class="o-chip {{ $categoryId === $category->id ? 'active' : '' }}" wire:click="$set('categoryId', '{{ $category->id }}')">
                    {{ $category->translatedName() }}
                </button>
            @endforeach
        </div>
        <div class="o-products">
            @forelse($products as $productRow)
                <button type="button" class="o-product" wire:key="catalog-product-{{ $categoryId }}-{{ $productRow->id }}" wire:click="chooseProduct('{{ $productRow->id }}')" @disabled($catalogDisabled ?? false)>
                    <strong>{{ $productRow->translatedName() }}</strong>
                    <span class="text-primary font-semibold">
                        {{ number_format($productRow->pivot->menu_price ?? $productRow->price, 2, ',', '.') }} €
                        <i class="las la-plus float-end" aria-hidden="true"></i>
                    </span>
                </button>
            @empty
                <p class="o-empty">{{ __('orders.editor.no_products_available') }}</p>
            @endforelse
        </div>
    </div>
</section>
