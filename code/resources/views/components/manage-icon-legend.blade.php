@props(['id', 'actions'])

<style>
    .manage-icon-action > .manage-icon-label { display: none; }
    .manage-icon-action > i { font-size: 1.5rem; }
    .manage-icon-legend {
        width: min(24rem, 90vw);
        max-height: 85vh;
        overflow-y: auto;
    }
    .manage-icon-legend::backdrop { background: rgb(0 0 0 / 55%); }

    @media (min-width: 992px) {
        .ti-btn.manage-icon-action { width: auto !important; min-width: 2.313rem; }
        .manage-icon-action > .manage-icon-label { display: inline; }
        .ti-btn.manage-icon-legend-trigger { display: none; }
    }
</style>

<div x-data class="contents">
    <button type="button" class="ti-btn ti-btn-icon ti-btn-light manage-icon-legend-trigger"
        aria-haspopup="dialog" aria-controls="{{ $id }}" aria-label="{{ __('icon_actions.legend') }}"
        title="{{ __('icon_actions.legend') }}" x-on:click="$refs.legend.showModal()">
        <i class="las la-info-circle text-2xl" aria-hidden="true"></i>
    </button>
    <dialog id="{{ $id }}" x-ref="legend" wire:ignore.self
        x-on:click.self="
            const bounds = $el.getBoundingClientRect();
            if ($event.clientX < bounds.left || $event.clientX >= bounds.right ||
                $event.clientY < bounds.top || $event.clientY >= bounds.bottom) $el.close();
        "
        aria-labelledby="{{ $id }}-title"
        class="manage-icon-legend m-auto rounded-md bg-white p-5 text-defaulttextcolor shadow-lg dark:bg-bodybg">
        <div class="mb-3 flex items-start justify-between gap-3">
            <h2 id="{{ $id }}-title" class="text-lg font-semibold">{{ __('icon_actions.legend') }}</h2>
            <x-modal-close-button x-on:click="$refs.legend.close()" />
        </div>
        <ul class="mb-4 grid gap-2">
            @foreach ($actions as [$icon, $label])
                <li class="flex items-center gap-2">
                    @if (str_starts_with($icon, 'la-'))
                        <i class="las {{ $icon }} text-2xl" aria-hidden="true"></i>
                    @else
                        <span class="text-xl" aria-hidden="true">{{ $icon }}</span>
                    @endif
                    <span>{{ __($label) }}</span>
                </li>
            @endforeach
        </ul>
        <form method="dialog">
            <button type="submit" class="ti-btn ti-btn-primary">{{ __('icon_actions.close') }}</button>
        </form>
    </dialog>
</div>
