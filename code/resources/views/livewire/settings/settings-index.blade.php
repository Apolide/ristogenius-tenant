<div class="content">
    @php
        $iconActions = [
            'edit' => ['la-pen', 'icon_actions.edit'],
        ];
    @endphp
    <div class="main-content">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">{{ __('reservation_settings.index.title') }}</h5>
                <nav>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[12px]">
                            <a class="flex items-center text-primary hover:text-primary" href="/">
                                {{ __('interface.home') }}
                                <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-textmuted rtl:rotate-180"></i>
                            </a>
                        </li>
                        <li class="text-[12px]">
                            <span class="flex items-center text-textmuted">{{ __('reservation_settings.index.title') }}</span>
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto"><x-manage-icon-legend id="settings-index-icon-legend" :actions="$iconActions" /></div>
        </div>

        <div class="box mb-4">
            <div class="box-header border-none">
                <div>
                    <div class="box-title pb-0">{{ __('reservation_settings.index.reservations') }}</div>
                    <p class="text-xs text-gray-500 font-normal">{{ __('reservation_settings.index.reservations_help') }}</p>
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-bordered whitespace-nowrap min-w-full">
                        <thead>
                            <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                <th class="border border-defaultborder dark:border-defaultborder/10 text-start">{{ __('reservation_settings.common.actions') }}</th>
                                <th class="border-b dark:border-defaultborder/10 text-start">{{ __('reservation_settings.common.name') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                <td class="whitespace-nowrap text-sm font-medium">
                                    <x-manage-icon-action :action="$iconActions['edit']" :href="route('settings.opening-hours')" :description="__('icon_actions.edit').' · '.__('reservation_settings.index.hours')" class="bg-warning text-white hover:bg-warning" />
                                </td>
                                <td>{{ __('reservation_settings.index.hours') }}</td>
                            </tr>
                            <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                <td class="whitespace-nowrap text-sm font-medium">
                                    <x-manage-icon-action :action="$iconActions['edit']" :href="route('settings.pax-capacity')" :description="__('icon_actions.edit').' · '.__('reservation_settings.index.pax')" class="bg-warning text-white hover:bg-warning" />
                                </td>
                                <td>{{ __('reservation_settings.index.pax') }}</td>
                            </tr>
                            <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                <td class="whitespace-nowrap text-sm font-medium">
                                    <x-manage-icon-action :action="$iconActions['edit']" :href="route('settings.max-sitting-time')" :description="__('icon_actions.edit').' · '.__('reservation_settings.index.sitting')" class="bg-warning text-white hover:bg-warning" />
                                </td>
                                <td>{{ __('reservation_settings.index.sitting') }}</td>
                            </tr>
                            <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                <td class="whitespace-nowrap text-sm font-medium">
                                    <x-manage-icon-action :action="$iconActions['edit']" :href="route('settings.notification-modes')" :description="__('icon_actions.edit').' · '.__('reservation_settings.index.notifications')" class="bg-warning text-white hover:bg-warning" />
                                </td>
                                <td>{{ __('reservation_settings.index.notifications') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="box mb-4">
            <div class="box-header border-none">
                <div>
                    <div class="box-title pb-0">{{ __('reservation_settings.index.operations') }}</div>
                    <p class="text-xs text-gray-500 font-normal">{{ __('reservation_settings.index.operations_help') }}</p>
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-bordered whitespace-nowrap min-w-full">
                        <thead>
                            <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                <th class="border border-defaultborder dark:border-defaultborder/10 text-start">{{ __('reservation_settings.common.actions') }}</th>
                                <th class="border-b dark:border-defaultborder/10 text-start">{{ __('reservation_settings.common.name') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                <td class="whitespace-nowrap text-sm font-medium">
                                    <x-manage-icon-action :action="$iconActions['edit']" :href="route('settings.departments')" :description="__('icon_actions.edit').' · '.__('reservation_settings.index.departments')" class="bg-warning text-white hover:bg-warning" />
                                </td>
                                <td>{{ __('reservation_settings.index.departments') }}</td>
                            </tr>
                            <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                <td class="whitespace-nowrap text-sm font-medium">
                                    <x-manage-icon-action :action="$iconActions['edit']" :href="route('settings.rooms')" :description="__('icon_actions.edit').' · '.__('reservation_settings.index.rooms')" class="bg-warning text-white hover:bg-warning" />
                                </td>
                                <td>{{ __('reservation_settings.index.rooms') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="box mb-4">
            <div class="box-header border-none">
                <div>
                    <div class="box-title pb-0">{{ __('reservation_settings.index.automations') }}</div>
                    <p class="text-xs text-gray-500 font-normal">{{ __('reservation_settings.index.automations_help') }}</p>
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-bordered whitespace-nowrap min-w-full">
                        <thead>
                            <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                <th class="border border-defaultborder dark:border-defaultborder/10 text-start">{{ __('reservation_settings.common.actions') }}</th>
                                <th class="border-b dark:border-defaultborder/10 text-start">{{ __('reservation_settings.common.name') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr class="!border-defaultborder dark:!border-defaultborder/10">
                                <td class="whitespace-nowrap text-sm font-medium">
                                    <x-manage-icon-action :action="$iconActions['edit']" :href="route('settings.booking-remind-hours')" :description="__('icon_actions.edit').' · '.__('reservation_settings.index.reminder_question')" class="bg-warning text-white hover:bg-warning" />
                                </td>
                                <td>{{ __('reservation_settings.index.reminder_question') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="box mb-4"><div class="box-header"><div><div class="box-title">{{ __('settings.fiscal_configuration_sandbox') }}</div><p class="text-sm text-textmuted">{{ __('settings.fiscal_sandbox_description') }}</p></div></div><div class="box-body"><a class="ti-btn ti-btn-primary-full" href="{{ route('settings.fiscal') }}">{{ __('settings.configure_sandbox_fiscal_cash_desk') }}</a></div></div>

        <div class="box mb-4"><div class="box-header"><div><div class="box-title">{{ __('personnel.features.customer_orders') }}</div><p class="text-sm text-textmuted">{{ __('settings.takeaway_and_home_delivery') }}</p></div></div><div class="box-body"><a class="ti-btn ti-btn-primary-full" href="{{ route('settings.customer-orders') }}">{{ __('settings.configure_pickup_and_delivery') }}</a></div></div>

        <div class="box mb-4"><div class="box-header"><div><div class="box-title">{{ __('marketing.settings') }}</div></div></div><div class="box-body"><a class="ti-btn ti-btn-primary-full" href="{{ route('settings.marketing') }}">{{ __('marketing.settings') }}</a></div></div>
    </div>
</div>
