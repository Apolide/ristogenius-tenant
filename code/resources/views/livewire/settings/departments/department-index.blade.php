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
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">{{ __('department_settings.title') }}</h5>
                <nav>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[12px]">
                            <a class="flex items-center text-primary hover:text-primary" href="/">
                                {{ __('interface.home') }}
                                <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-textmuted rtl:rotate-180"></i>
                            </a>
                        </li>
                        <li class="text-[12px]">
                            <a href="{{ route('settings.departments') }}" class="flex items-center text-textmuted">{{ __('department_settings.title') }}</a>
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
                <x-manage-icon-action :action="$iconActions['add']" wire:click="$dispatch('click-create-department')" class="ti-btn-info-full text-white me-2 btn-b !mb-0" />

                <x-manage-icon-action :action="$iconActions['refresh']" :href="route('settings.departments')" class="ti-btn-warning-full text-white" />
                <x-manage-icon-legend id="department-index-icon-legend" :actions="$iconActions" />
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
                        <div class="box-title pb-0">{{ __('department_settings.list_title') }}</div>
                    </div>
                </div>

                <div class="box-body">
                    <div class="pb-3">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('department_settings.search') }}" class="form-control">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered whitespace-nowrap min-w-full">
                            <thead>
                                <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                    <th class="border border-defaultborder dark:border-defaultborder/10 text-start">{{ __('department_settings.actions') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('department_settings.name') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('department_settings.production') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('department_settings.use_printer') }}</th>
                                    <th class="border-b dark:border-defaultborder/10 text-start">{{ __('department_settings.printer_number') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($departments as $department)
                                    <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                        <td class="whitespace-nowrap text-sm font-medium">
                                            <div class="flex flex-wrap gap-2">
                                                <x-manage-icon-action :action="$iconActions['edit']" wire:click="$dispatch('click-edit-department', { id: '{{ $department->id }}' })" class="bg-warning text-white hover:bg-warning" />
                                                <x-manage-icon-action :action="$iconActions['delete']" wire:click="$dispatch('click-delete-department', { id: '{{ $department->id }}' })" class="bg-danger text-white hover:bg-danger" />
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ $department->translatedName() }}</td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">
                                            @if ($department->production)
                                                <span class="badge bg-success/10 !text-success">{{ __('department_settings.yes') }}</span>
                                            @else
                                                <span class="badge bg-danger/10 !text-danger">{{ __('department_settings.no') }}</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">
                                            @if ($department->use_printer)
                                                <span class="badge bg-success/10 !text-success">{{ __('department_settings.yes') }}</span>
                                            @else
                                                <span class="badge bg-danger/10 !text-danger">{{ __('department_settings.no') }}</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">
                                            {{ $department->printer_number ?: '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                        <td colspan="5" class="text-center text-sm text-gray-500">{{ __('department_settings.empty') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $departments->links() }}
                    </div>
                </div>
            </div>
        @endif

        <livewire:settings.departments.department-create />
        <livewire:settings.departments.department-edit />
        <livewire:settings.departments.department-delete />
    </div>
</div>
