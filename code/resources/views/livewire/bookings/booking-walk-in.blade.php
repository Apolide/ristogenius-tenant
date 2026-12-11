<div class="content">
    <div class="main-content">
        @php
            $iconActions = [
                'list_view' => ['la-calendar', 'icon_actions.list_view'],
                'rooms' => ['la-chair', 'bookings.room_label'],
                'refresh' => ['la-redo-alt', 'icon_actions.refresh'],
            ];
        @endphp

        <div class="flex items-center justify-between mb-6 page-header-breadcrumb">
            <h5 class="page-title text-[1.3125rem] font-medium">{{ __('bookings.walk_in') }}</h5>
            <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
                <x-manage-icon-action :action="$iconActions['list_view']" :href="route('bookings.index')"
                    :description="__('bookings.list_view')" class="ti-btn-primary-full text-white" />
                <x-manage-icon-action :action="$iconActions['rooms']" :href="route('bookings.rooms')"
                    class="ti-btn-info-full text-white" />
                <x-manage-icon-action :action="$iconActions['refresh']" wire:click="$refresh" class="ti-btn-warning-full text-white" />
                <x-manage-icon-legend id="booking-room-icon-legend" :actions="$iconActions" />
            </div>
            
            {{-- <a
                class="ti-btn ti-btn-light"
                href="{{ route('bookings.index') }}"
            ><i class="las la-arrow-left"></i> {{ __('bookings.back') }}</a> --}}
        </div>
        <div class="box">
            <div class="box-header">
                <div>
                    <div class="box-title">{{ __('bookings.walkin_page.create') }}</div>
                    <p class="text-textmuted">{{ __('bookings.walkin_page.description') }}</p>
                </div>
            </div>
            <div class="box-body">
                @if ($errors->any())
                    <div class="alert alert-danger mb-5">{{ $errors->first() }}</div>
                @endif
                <form wire:submit="save">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <div><label class="block text-sm font-medium">{{ __('bookings.form.date') }}</label><input
                                class="form-control"
                                min="{{ now()->toDateString() }}"
                                required
                                type="date"
                                wire:model.live="booking_date"
                            ></div>
                        <div><label class="block text-sm font-medium">{{ __('bookings.form.time') }}</label><select
                                class="form-control"
                                required
                                wire:model.live="booking_time"
                            >
                                <option value="">{{ __('bookings.form.select_time') }}</option>
                                @foreach ($slots as $value => $slot)
                                    <option value="{{ $value }}">{{ $slot['label'] }}</option>
                                @endforeach
                            </select>
                            @error('booking_time')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div><label class="block text-sm font-medium">{{ __('bookings.form.people') }}</label><input
                                class="form-control"
                                min="1"
                                required
                                type="number"
                                wire:model="pax"
                            ></div>
                        <div><label
                                class="block text-sm font-medium">{{ __('bookings.form.customer_language') }}</label><select
                                class="form-control"
                                required
                                wire:model="lang"
                            >
                                @foreach ($languages as $code => $language)
                                    <option value="{{ $code }}">{{ $language['flag'] }}
                                        {{ strtoupper($code) }} — {{ $language['label'] }}</option>
                                @endforeach
                            </select></div>
                    </div>
                    <div class="mt-3"><label
                            class="block text-sm font-medium">{{ __('bookings.walkin_page.table_assignment') }}</label>
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                class="ti-btn ti-btn-primary"
                                type="button"
                                wire:click="openTablePicker"
                            ><i class="las la-chair"></i> {{ __('bookings.walkin_page.select_tables') }}</button>
                            @if ($booking_time === '')
                                <small class="text-textmuted">{{ __('bookings.tables.select_first') }}</small>
                            @elseif(count($selectedTablesIds))
                                <span class="badge bg-success/10 text-success">{{ count($selectedTablesIds) }}
                                {{ count($selectedTablesIds) === 1 ? __('bookings.tables.one') : __('bookings.tables.many') }}</span>@else<small
                                    class="text-textmuted"
                                >{{ __('bookings.tables.none') }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3"><label
                            class="block text-sm font-medium">{{ __('bookings.form.notes') }}</label>
                        <textarea
                            class="form-control"
                            wire:model="note"
                        ></textarea>
                    </div><button
                        class="ti-btn ti-btn-primary mt-5"
                        type="submit"
                    >{{ __('bookings.walkin_page.save') }}</button>
                </form>
            </div>
        </div>
        <div class="box">
            <div class="box-header">
                <div class="box-title">
                    {{ __('bookings.walkin_page.stats', ['date' => \Carbon\Carbon::parse($booking_date)->format('d/m/Y')]) }}
                </div>
            </div>
            <div class="box-body">@include('livewire.bookings.partials.timeslot-stats')</div>
        </div>
        @if ($tablePickerOpen)
            @include('livewire.bookings.partials.table-picker-modal', [
                'saveAction' => 'confirmTables',
                'closeAction' => 'closeTablePicker',
            ])
        @endif
    </div>
</div>
