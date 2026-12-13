<nav class="service-tabs" aria-label="{{ __('cash_desk.cash_desk_navigation') }}">
    @foreach([
        ['cash-desk.index', 'la-chair', __('cash_desk.dining_room')],
        ['cash-desk.customer-orders', 'la-shopping-bag', __('cash_desk.pickup_and_deliveries')],
        ['cash-desk.shifts', 'la-business-time', __('cash_desk.cash_shifts')],
    ] as [$route, $icon, $label])
        <a class="service-tab {{ request()->routeIs($route) ? 'active' : '' }}" href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif><i class="las {{ $icon }}" aria-hidden="true"></i> {{ $label }}</a>
    @endforeach
</nav>
