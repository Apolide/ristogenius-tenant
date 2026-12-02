@if($previewError)
    <p class="o-error mt-3" role="status">{{ $previewError }}</p>
@elseif($displayedTotal !== null)
    @if($type === 'delivery')
        <div class="o-row mt-3"><span>{{ __('public_orders.summary.product_subtotal') }}</span><strong>{{ number_format($priced['subtotal'] / 100, 2, ',', '.') }} €</strong></div>
        <div class="o-row"><span>{{ __('customer_orders.create.delivery_fee') }}</span><strong>{{ number_format($fee / 100, 2, ',', '.') }} €</strong></div>
    @endif
    <div class="o-row text-lg mt-3"><strong>{{ __('public_orders.total') }}</strong><strong>{{ number_format($displayedTotal / 100, 2, ',', '.') }} €</strong></div>
@else
    <p class="o-muted mt-3">{{ __('customer_orders.create.add_products') }}</p>
@endif
