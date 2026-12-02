<div class="content">
    @php
        $iconActions = [
            'add' => ['la-plus', 'icon_actions.add'],
            'refresh' => ['la-redo-alt', 'icon_actions.refresh'],
            'edit' => ['la-pen', 'icon_actions.edit'],
            'delete' => ['la-trash', 'icon_actions.delete'],
        ];
    @endphp
    <div class="main-content">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">{{ __('room_settings.tables.title') }}</h5>
                <nav>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[12px]">
                            <a class="flex items-center text-primary hover:text-primary" href="/">
                                {{ __('room_settings.home') }}
                                <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-textmuted rtl:rotate-180"></i>
                            </a>
                        </li>
                        <li class="text-[12px]">
                            <a class="flex items-center text-primary hover:text-primary" href="{{ route('settings.rooms') }}">
                                {{ __('room_settings.rooms.breadcrumb') }}
                                <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-textmuted rtl:rotate-180"></i>
                            </a>
                        </li>
                        <li class="text-[12px]">
                            <a class="flex items-center text-textmuted" href="javascript:void(0);">{{ __('room_settings.tables.breadcrumb') }}</a>
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
                <x-manage-icon-action :action="$iconActions['add']" wire:click="$dispatch('click-create-room-table')" class="ti-btn-info-full text-white" />
                <x-manage-icon-action :action="$iconActions['refresh']" :href="route('settings.room-tables')" class="ti-btn-warning-full text-white" />
                <x-manage-icon-legend id="room-table-index-icon-legend" :actions="$iconActions" />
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
                <div class="box-body">
                    <div class="pb-3">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('room_settings.tables.search') }}" class="form-control">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered whitespace-nowrap min-w-full">
                            <thead>
                                <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                    <th class="border border-defaultborder dark:border-defaultborder/10 text-start">{{ __('room_settings.actions') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.tables.name') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.tables.type') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.tables.room') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.tables.min_people') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('room_settings.tables.max_people') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($roomTables as $roomTable)
                                    <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                        <td class="whitespace-nowrap text-sm font-medium">
                                            <div class="flex flex-wrap gap-2">
                                                <x-manage-icon-action :action="$iconActions['edit']" wire:click="$dispatch('click-edit-room-table', { id: '{{ $roomTable->id }}' })" class="bg-warning text-white hover:bg-warning" />
                                                <x-manage-icon-action :action="$iconActions['delete']" wire:click="$dispatch('click-delete-room-table', { id: '{{ $roomTable->id }}' })" class="bg-danger text-white hover:bg-danger" />
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ $roomTable->name }}</td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ $roomTable->type }}</td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ $roomTable->room?->name }}</td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ $roomTable->min_people }}</td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ $roomTable->max_people }}</td>
                                    </tr>
                                @empty
                                    <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                        <td colspan="6" class="text-center text-sm text-gray-500">{{ __('room_settings.tables.empty') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $roomTables->links() }}
                    </div>
                </div>
            </div>
        @endif

        <livewire:settings.room-tables.room-table-create />
        <livewire:settings.room-tables.room-table-edit />
        <livewire:settings.room-tables.room-table-delete />
    </div>
</div>
