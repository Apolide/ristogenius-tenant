@props(['cashNavigation' => false, 'title', 'icon' => 'la-chair', 'summary' => null, 'sidebarOpen' => true, 'responsiveActions' => false, 'dateNavigation' => false, 'additionalLegendActions' => []])
@php
    $cashActions = [];
    if ($cashNavigation) {
        $responsiveActions = true;
        $cashActions = [
            'cash-desk.history' => ['la-history', 'cash_desk.payment_history'],
            'cash-desk.reconciliation' => ['la-balance-scale', 'cash_desk.reconciliation_label'],
        ];
        if (auth()->user()->hasRole('admin')) {
            $cashActions['settings.fiscal'] = ['la-file-invoice-dollar', 'cash_desk.fiscal_configuration'];
        }
    }
    $refreshAction = ['la-redo-alt', 'icon_actions.refresh'];
    $legendActions = [
        $refreshAction,
        ['la-expand', 'bookings.fullscreen'],
        ['la-compress', 'bookings.exit_fullscreen'],
    ];
    if ($dateNavigation) {
        $legendActions[] = ['la-arrow-left', 'icon_actions.previous_day'];
        $legendActions[] = ['la-arrow-right', 'icon_actions.next_day'];
    }
@endphp

<div class="service-workspace" x-ref="serviceWorkspace"
     x-data="{
         controlsOpen: false, isFullscreen: false, sidebarOpen: @js($sidebarOpen),
         viewMode: 'waiter', mobileOrderOpen: false,
         init() {
             try {
                 this.viewMode = localStorage.getItem('ristora-order-editor-layout') || 'waiter';
             } catch (error) {
                 this.viewMode = 'waiter';
             }
         },
         setViewMode(value) {
             this.viewMode = value;
             this.mobileOrderOpen = false;
             try { localStorage.setItem('ristora-order-editor-layout', value); } catch (error) {}
         },
         syncFullscreen() { this.isFullscreen = (document.fullscreenElement || document.webkitFullscreenElement) === this.$refs.serviceWorkspace; },
         async toggleFullscreen() {
             try {
                 if (document.fullscreenElement || document.webkitFullscreenElement) {
                     if (document.exitFullscreen) await document.exitFullscreen();
                     else document.webkitExitFullscreen?.();
                 } else {
                     const widget = this.$refs.serviceWorkspace;
                     if (widget.requestFullscreen) await widget.requestFullscreen();
                     else widget.webkitRequestFullscreen?.();
                 }
             } catch (error) { console.warn('Fullscreen non disponibile', error); }
         }
     }"
     @fullscreenchange.document="syncFullscreen()" @webkitfullscreenchange.document="syncFullscreen()">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6 page-header-breadcrumb">
        <h5 class="page-title text-[1.3125rem] font-medium"><i class="las {{ $icon }}" aria-hidden="true"></i> {{ $title }}</h5>
        <div @class(['flex flex-wrap items-center gap-2', 'ms-auto justify-end' => $responsiveActions])>
            @foreach ($cashActions as $route => $action)
                <x-manage-icon-action :action="$action" :href="route($route)"
                    :aria-current="request()->routeIs($route) ? 'page' : null"
                    :class="request()->routeIs($route) ? 'ti-btn-primary-full !m-0' : 'ti-btn-light !m-0'" />
            @endforeach
            {{ $actions ?? '' }}
            @if ($responsiveActions)
                <x-manage-icon-action :action="$refreshAction" wire:click="$refresh" class="ti-btn-warning-full text-white !m-0" />
                <x-manage-icon-legend :id="'service-icon-legend-'.md5($title)" :actions="array_merge(array_values($cashActions), $legendActions, $additionalLegendActions)" />
            @else
                <button type="button" wire:click="$refresh" class="ti-btn ti-btn-warning-full ti-btn-icon text-white !m-0" title="{{ __('cash_desk.reconciliation.refresh') }}" aria-label="{{ __('cash_desk.reconciliation.refresh') }}"><i class="las la-redo-alt text-xl" aria-hidden="true"></i></button>
            @endif
        </div>
    </div>
    <div class="box service-controls-box"><div class="box-body">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-4 text-sm font-semibold">{{ $stats ?? '' }}</div>
            <div class="inline-flex items-center gap-3">
                @isset($controls)
                    <button type="button" class="inline-flex items-center gap-2 text-primary font-semibold" @click="controlsOpen = !controlsOpen" :aria-expanded="controlsOpen.toString()" aria-controls="service-controls-{{ md5($title) }}">
                        @if($summary)<span>{{ $summary }}</span><span aria-hidden="true">—</span>@endif
                        <span x-text="controlsOpen ? @js(__('bookings.collapse')) : @js(__('bookings.expand'))"></span>
                        <i class="las" :class="controlsOpen ? 'la-angle-up' : 'la-angle-down'" aria-hidden="true"></i>
                    </button>
                @endisset
                {{ $viewSwitch ?? '' }}
                <x-manage-fullscreen-action :responsive="$responsiveActions" />
            </div>
        </div>
        @isset($controls)
            <div id="service-controls-{{ md5($title) }}" x-show="controlsOpen" x-cloak x-transition class="pt-4 mt-2 border-t dark:border-white/10">{{ $controls }}</div>
        @endisset
    </div></div>
    <div class="box service-content-box">
        {{ $tabs ?? '' }}
        <div class="box-body service-content-body">{{ $slot }}</div>
    </div>
</div>
