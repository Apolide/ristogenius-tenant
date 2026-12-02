@if($productModal)
    <div class="o-modal o-product-modal" wire:click.self="$set('productModal', false)" role="dialog" aria-modal="true" aria-labelledby="order-product-title">
        <form wire:submit="saveItem" class="o-dialog">
            <div class="flex items-start justify-between gap-3">
                <h2 id="order-product-title" class="text-xl font-semibold">{{ $editingProduct ? __('orders.editor.edit_product') : $product?->translatedName() }}</h2>
                <x-modal-close-button wire:click="$set('productModal', false)" />
            </div>
            @include('orders.errors')
            <label class="o-field">
                <span>{{ __('cash_desk.assign_items.quantity') }}</span>
                <input type="number" min="1" max="{{ $maxQuantity }}" wire:model="quantity" class="form-control">
            </label>
            <label class="o-field">
                <span>{{ __('orders.editor.department_notes') }}</span>
                <textarea wire:model="{{ $notesField }}" maxlength="2000" class="form-control w-full" rows="3"></textarea>
            </label>
            @if($product)
                @if($product->ingredients->isNotEmpty())
                    <fieldset class="o-field">
                        <legend class="font-semibold mb-2">{{ __('orders.editor.remove_recipe_ingredients') }}</legend>
                        @foreach($product->ingredients as $ingredient)
                            <label class="block mb-2">
                                <input class="form-check-input" type="checkbox" value="{{ $ingredient->id }}" wire:model="removed">
                                {{ $ingredient->translatedName() }} <span class="o-muted">{{ number_format($ingredient->remove_price, 2, ',', '.') }} €</span>
                            </label>
                        @endforeach
                    </fieldset>
                @endif
                <fieldset class="o-field">
                    <legend class="font-semibold mb-2">{{ __('orders.editor.add_ingredients') }}</legend>
                    <div style="max-height:200px;overflow:auto">
                        @foreach($ingredients as $ingredient)
                            <label class="block mb-2">
                                <input class="form-check-input" type="checkbox" value="{{ $ingredient->id }}" wire:model="added">
                                {{ $ingredient->translatedName() }} <span class="o-muted">+{{ number_format($ingredient->add_price, 2, ',', '.') }} €</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endif
            <div class="o-row mt-4">
                <button type="button" class="ti-btn ti-btn-light" wire:click="$set('productModal', false)">
                    <i class="las la-times" aria-hidden="true"></i> {{ __('cash_desk.checkout.close') }}
                </button>
                <button type="submit" class="ti-btn ti-btn-primary-full" wire:loading.attr="disabled">
                    <i class="las la-save" aria-hidden="true"></i> {{ $editingProduct ? __('orders.editor.save') : $addLabel }}
                </button>
            </div>
        </form>
    </div>
@endif
