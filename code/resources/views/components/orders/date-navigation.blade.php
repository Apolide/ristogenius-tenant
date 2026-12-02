@props(['responsive' => true])

<div {{ $attributes->class(['service-date-navigation']) }}>
    @if ($responsive)
        <x-manage-icon-action :action="['la-arrow-left', 'icon_actions.previous_day']" wire:click="previousDay" class="ti-btn-primary !m-0" />
    @else
        <button type="button" wire:click="previousDay" class="ti-btn ti-btn-primary !m-0" aria-label="{{ __('bookings.back') }}"><i class="las la-arrow-left text-xl" aria-hidden="true"></i><span class="hidden md:block">{{ __('bookings.back') }}</span></button>
    @endif
    <div class="manage-date-controls flex items-center justify-center gap-2">
        <input type="date" wire:model.live="date" class="form-control" aria-label="{{ __('orders.service_date') }}" onchange="this.blur()">
        <button type="button" wire:click="selectToday" class="ti-btn ti-btn-primary !m-0">{{ __('bookings.today') }}</button>
    </div>
    @if ($responsive)
        <x-manage-icon-action :action="['la-arrow-right', 'icon_actions.next_day']" wire:click="nextDay" class="ti-btn-primary !m-0 flex-row-reverse" />
    @else
        <button type="button" wire:click="nextDay" class="ti-btn ti-btn-primary !m-0" aria-label="{{ __('bookings.next') }}"><span class="hidden md:block">{{ __('bookings.next') }}</span><i class="las la-arrow-right text-xl" aria-hidden="true"></i></button>
    @endif
</div>
