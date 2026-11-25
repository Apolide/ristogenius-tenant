<li class="slide has-sub {{ request()->routeIs('shopping.suppliers', 'shopping.products', 'shopping.agenda', 'shopping.orders') ? 'open active' : '' }}">
    <a href="javascript:void(0);" class="side-menu__item">
        <i class="ti ti-shopping-cart side-menu__icon" aria-hidden="true"></i>
        <span class="side-menu__label">{{ __('sidebar.shopping') }}</span>
        <i class="fe fe-chevron-right side-menu__angle"></i>
    </a>
    <ul class="slide-menu child1">
        @foreach (['suppliers' => 'suppliers', 'products' => 'products', 'agenda' => 'agenda', 'orders' => 'purchase_orders'] as $page => $label)
            <li class="slide">
                <a href="{{ route('shopping.'.$page) }}" class="side-menu__item {{ request()->routeIs('shopping.'.$page) ? 'active' : '' }}" @if(request()->routeIs('shopping.'.$page)) aria-current="page" @endif>{{ __('sidebar.'.$label) }}</a>
            </li>
        @endforeach
    </ul>
</li>
