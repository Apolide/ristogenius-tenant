@props(['responsive' => true])

<button type="button" @class(['ti-btn ti-btn-light ti-btn-icon !m-0', 'manage-icon-action' => $responsive])
    @click="toggleFullscreen()" title="{{ __('bookings.fullscreen') }}"
    :aria-pressed="isFullscreen.toString()"
    :aria-label="isFullscreen ? @js(__('bookings.exit_fullscreen')) : @js(__('bookings.fullscreen'))"
    :title="isFullscreen ? @js(__('bookings.exit_fullscreen')) : @js(__('bookings.fullscreen'))">
    <i class="las text-xl" :class="isFullscreen ? 'la-compress' : 'la-expand'" aria-hidden="true"></i>
    <span @class(['manage-icon-label' => $responsive, 'sr-only' => !$responsive])
        x-text="isFullscreen ? @js(__('bookings.exit_fullscreen')) : @js(__('bookings.fullscreen'))">{{ __('bookings.fullscreen') }}</span>
</button>
