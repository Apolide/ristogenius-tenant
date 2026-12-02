<div class="content">
    @php
        $iconActions = [
            'add' => ['la-plus', 'icon_actions.add'],
            'tables' => ['la-table', 'icon_actions.tables'],
            'qr_codes' => ['la-print', 'icon_actions.qr_codes'],
            'refresh' => ['la-redo-alt', 'icon_actions.refresh'],
            'details' => ['la-eye', 'icon_actions.details'],
            'edit' => ['la-pen', 'icon_actions.edit'],
            'delete' => ['la-trash', 'icon_actions.delete'],
        ];
    @endphp
    <div class="main-content">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">{{ __('room_settings.rooms.title') }}</h5>
                <nav>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[12px]">
                            <a class="flex items-center text-primary hover:text-primary" href="/">
                                {{ __('room_settings.home') }}
                                <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-textmuted rtl:rotate-180"></i>
                            </a>
                        </li>
                        <li class="text-[12px]">
                            <a href="{{ route('settings.rooms') }}" class="flex items-center text-textmuted">{{ __('room_settings.rooms.breadcrumb') }}</a>
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
                <x-manage-icon-action :action="$iconActions['add']" wire:click="$dispatch('click-create-room')" class="ti-btn-info-full text-white" />
                <x-manage-icon-action :action="$iconActions['tables']" :href="route('settings.room-tables')" class="ti-btn-info-full text-white" />
                <x-manage-icon-action :action="$iconActions['qr_codes']" :href="route('settings.rooms.order-qr-codes')" class="ti-btn-info-full text-white" />
                <x-manage-icon-action :action="$iconActions['refresh']" :href="route('settings.rooms')" class="ti-btn-warning-full text-white" />
                <x-manage-icon-legend id="room-index-icon-legend" :actions="$iconActions" />
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success !mb-5" role="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger !mb-5" role="alert">{{ $errors->first() }}</div>
        @endif

        @if ($isVisible)
            <div class="box">
                <div class="box-header border-none">
                    <div>
                        <div class="box-title pb-0">{{ __('room_settings.rooms.list') }}</div>
                    </div>
                </div>

                <div class="box-body">
                    <div class="pb-3">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('room_settings.rooms.search') }}" class="form-control">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered whitespace-nowrap min-w-full">
                            <thead>
                                <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                    <th class="border border-defaultborder dark:border-defaultborder/10 text-start">{{ __('room_settings.actions') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.rooms.name') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.rooms.active') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.rooms.service_charge') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.rooms.service_charge_percentage') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.rooms.order') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.rooms.capacity') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.rooms.smoking') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($rooms as $room)
                                    <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                        <td class="whitespace-nowrap text-sm font-medium">
                                            <div class="flex flex-wrap gap-2">
                                                <x-manage-icon-action :action="$iconActions['details']" :href="route('rooms.planner', ['room' => $room->id, 'mode' => 'view'])" class="bg-info text-white hover:bg-info" />
                                                <x-manage-icon-action :action="$iconActions['edit']" wire:click="$dispatch('click-edit-room', { id: '{{ $room->id }}' })" class="bg-warning text-white hover:bg-warning" />
                                                <x-manage-icon-action :action="$iconActions['delete']" wire:click="$dispatch('click-delete-room', { id: '{{ $room->id }}' })" class="bg-danger text-white hover:bg-danger" />
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ $room->name }}</td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">
                                            @if ($room->active)
                                                <span class="badge bg-success/10 !text-success">{{ __('room_settings.yes') }}</span>
                                            @else
                                                <span class="badge bg-danger/10 !text-danger">{{ __('room_settings.no') }}</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ number_format((float) $room->service_charge, 2, ',', '.') }} &euro;</td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ number_format((float) $room->service_charge_percentage, 2, ',', '.') }} %</td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ $room->order }}</td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ $room->capacity }}</td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">
                                            @if ($room->smoking_allowed)
                                                <span class="badge bg-success/10 !text-success">{{ __('room_settings.yes') }}</span>
                                            @else
                                                <span class="badge bg-danger/10 !text-danger">{{ __('room_settings.no') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                        <td colspan="8" class="text-center text-sm text-gray-500">{{ __('room_settings.rooms.empty') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $rooms->links() }}
                    </div>
                </div>
            </div>
        @endif

        <livewire:settings.rooms.room-show />
        <livewire:settings.rooms.room-create />
        <livewire:settings.rooms.room-edit />
        <livewire:settings.rooms.room-delete />
    </div>
</div>
