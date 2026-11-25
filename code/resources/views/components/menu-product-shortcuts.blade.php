@props(['product', 'menuContext' => []])

<div class="mt-1 flex flex-wrap gap-1">
    @foreach(['tags' => ['tag', 'tags'], 'upsell' => ['level-up-alt', 'upsell'], 'cross_sell' => ['plus', 'cross_sell']] as $section => [$icon, $label])
        @php($title = __('menu.products.'.$label))
        @if($menuContext)
            <a href="{{ route('menu.products', $menuContext + ['product' => $product->id, 'section' => $section]) }}"
                class="ti-btn ti-btn-icon ti-btn-light !mb-0" title="{{ $title }}" aria-label="{{ $title }}">
                <i class="las la-{{ $icon }}" aria-hidden="true"></i>
            </a>
        @else
            <button type="button" wire:click="edit('{{ $product->id }}', '{{ $section }}')"
                class="ti-btn ti-btn-icon ti-btn-light !mb-0" title="{{ $title }}" aria-label="{{ $title }}">
                <i class="las la-{{ $icon }}" aria-hidden="true"></i>
            </button>
        @endif
    @endforeach
</div>
