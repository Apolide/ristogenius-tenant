@foreach($lines as $index => $line)
    @php($quote = $priced['lines'][$index] ?? null)
    <div class="o-line" wire:key="staff-order-line-{{ $index }}-{{ $line['product_id'] }}">
        <div class="o-row">
            <strong>{{ $line['quantity'] }} × {{ $quote['attributes']['product_name'] ?? __('orders.details.product') }}</strong>
            @if($quote)
                <span>{{ number_format($quote['attributes']['unit_price_cents'] * $line['quantity'] / 100, 2, ',', '.') }} €</span>
            @endif
        </div>
        @foreach($quote['modifiers'] ?? [] as $modifier)
            <p class="o-muted">
                <i @class(['las', 'la-plus' => $modifier['action'] === 'add', 'la-minus' => $modifier['action'] !== 'add']) aria-hidden="true"></i>
                <span class="sr-only">{{ $modifier['action'] === 'add' ? __('orders.editor.add_ingredients') : __('orders.editor.remove_recipe_ingredients') }}</span>
                {{ $modifier['ingredient_name'] }} ({{ number_format($modifier['price_cents'] / 100, 2, ',', '.') }} €)
            </p>
        @endforeach
        @if($line['notes'])
            <p class="o-muted">{{ __('cash_desk.print.notes') }} {{ $line['notes'] }}</p>
        @endif
        @if($editableLines ?? false)
            <div class="flex flex-wrap justify-end gap-1 mt-2">
                <button type="button" class="ti-btn ti-btn-warning-full !p-1" wire:click="editLine({{ $index }})">
                    <i class="las la-pen" aria-hidden="true"></i> {{ __('orders.editor.edit') }}
                </button>
                <button type="button" class="ti-btn ti-btn-danger !p-1" wire:click="removeLine({{ $index }})" wire:confirm="{{ __('orders.editor.remove_this_product_from_the_order') }}">
                    <i class="las la-trash" aria-hidden="true"></i> {{ __('orders.editor.remove') }}
                </button>
            </div>
        @endif
    </div>
@endforeach
