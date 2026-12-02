<div>
    @php
        $iconActions = [
            'add' => ['la-plus', 'icon_actions.add'],
            'permissions' => ['la-shield-alt', 'icon_actions.permissions'],
            'refresh' => ['la-redo-alt', 'icon_actions.refresh'],
            'edit' => ['la-pen', 'icon_actions.edit'],
            'delete' => ['la-trash', 'icon_actions.delete'],
        ];
    @endphp
    <div class="content">
    <div class="main-content">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">{{ __('personnel.title') }}</h5>
                <nav><ol class="flex items-center whitespace-nowrap min-w-0"><li class="text-[12px] text-primary">{{ __('personnel.title') }}</li></ol></nav>
            </div>
            <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
                <x-manage-icon-action :action="$iconActions['add']" :href="route('personnel.create')"
                    :description="__('personnel.add')" class="ti-btn-info-full text-white" />
                <x-manage-icon-action :action="$iconActions['permissions']" :href="route('personnel.permissions')"
                    :description="__('personnel.permissions.title')" class="ti-btn-primary-full text-white" />
                <x-manage-icon-action :action="$iconActions['refresh']" :href="route('personnel.index')"
                    class="ti-btn-warning-full text-white" />
                <x-manage-icon-legend id="personnel-icon-legend" :actions="$iconActions" />
            </div>
        </div>
    @if (session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    <div class="box">
        <div class="box-body">
            <div class="pb-3">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('personnel.index.search') }}" aria-label="{{ __('personnel.index.search') }}" class="form-control" id="search">
            </div>

            <div class="table-responsive">
                <table class="table table-bordered whitespace-nowrap min-w-full">
                    <thead>
                        <tr class="!border-defaultborder dark:!border-defaultborder/10">
                            <th class="text-start">{{ __('personnel.index.actions') }}</th>
                            <th class="text-start">{{ __('personnel.index.name') }}</th>
                            <th class="text-start">{{ __('personnel.index.status') }}</th>
                            <th class="text-start">{{ __('personnel.index.role') }}</th>
                            <th class="text-start">{{ __('personnel.index.whatsapp_notifications') }}</th>
                            <th class="text-start">{{ __('personnel.index.telegram_notifications') }}</th>
                            <th class="text-start">{{ __('personnel.language') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($users as $user)
                            <tr wire:key="user-{{ $user->id }}" class="!border-defaultborder dark:!border-defaultborder/10">
                                <td class="whitespace-nowrap text-sm font-medium">
                                    <div class="flex gap-2">
                                        <x-manage-icon-action :action="$iconActions['edit']" :href="route('personnel.edit', $user)"
                                            :description="__('personnel.edit')" class="bg-info text-white" />
                                        @if ($user->id !== auth()->id())
                                            <x-manage-icon-action :action="$iconActions['delete']" wire:click="deletePersonnel({{ $user->id }})"
                                                wire:confirm="{{ __('personnel.index.delete_confirmation') }}" class="bg-danger text-white" />
                                        @endif
                                    </div>
                                </td>
                                <td class="whitespace-nowrap text-sm">
                                    <strong>{{ $user->name }}</strong><br>
                                    @if ($user->phone)<a class="text-primary" href="tel:{{ $user->phone }}">{{ $user->phone }}</a><br>@endif
                                    <a class="text-primary" href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                </td>
                                <td class="whitespace-nowrap text-sm">
                                    @if ($user->activated_at || (! $user->invited_at && $user->enabled))
                                        <span class="badge bg-primary/10 !text-primary">{{ __('personnel.index.active') }}</span>
                                    @else
                                        <span class="badge bg-warning/10 !text-warning">{{ __('personnel.index.invited') }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap text-sm">
                                    @foreach ($user->roles as $role)
                                        <span class="badge bg-secondary/10 !text-secondary">{{ __("personnel.roles.{$role->name}") }}</span>
                                    @endforeach
                                </td>
                                <td class="whitespace-nowrap text-sm">
                                    <span class="badge {{ $user->receive_whatsapp_notifications ? 'bg-success/10 !text-success' : 'bg-danger/10 !text-danger' }}">
                                        {{ $user->receive_whatsapp_notifications ? __('personnel.yes') : __('personnel.no') }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap text-sm">
                                    <span class="badge {{ $user->receive_telegram_notifications ? 'bg-success/10 !text-success' : 'bg-danger/10 !text-danger' }}">
                                        {{ $user->receive_telegram_notifications ? __('personnel.yes') : __('personnel.no') }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap text-sm">{{ strtoupper($user->lang ?: 'it') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-6 text-gray-500">{{ __('personnel.index.empty') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
    </div>
    </div>
</div>
