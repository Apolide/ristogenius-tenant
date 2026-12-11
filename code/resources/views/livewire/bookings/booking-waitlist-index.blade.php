<div class="content"><div class="main-content">
    @php
        $iconActions = [
            'list_view' => ['la-calendar', 'icon_actions.list_view'],
            'rooms' => ['la-chair', 'bookings.room_label'],
            'refresh' => ['la-redo-alt', 'icon_actions.refresh'],
        ];
    @endphp

    <div class="flex items-center justify-between mb-6 page-header-breadcrumb">
        <h5 class="page-title text-[1.3125rem] font-medium">{{ __('bookings.waitlist_page.title') }}</h5>
        <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
            <x-manage-icon-action :action="$iconActions['list_view']" :href="route('bookings.index')"
                :description="__('bookings.list_view')" class="ti-btn-primary-full text-white" />
            <x-manage-icon-action :action="$iconActions['rooms']" :href="route('bookings.rooms')"
                class="ti-btn-info-full text-white" />
            <x-manage-icon-action :action="$iconActions['refresh']" wire:click="$refresh" class="ti-btn-warning-full text-white" />
            <x-manage-icon-legend id="booking-room-icon-legend" :actions="$iconActions" />
        </div>

        {{-- <a href="{{ route('bookings.index') }}" class="ti-btn ti-btn-light"><i class="las la-arrow-left"></i> {{ __('bookings.back') }}</a> --}}
    </div>

    @if(session('success'))<div class="alert alert-success mb-5">{{ session('success') }}</div>@endif
    @error('notification')<div class="alert alert-danger mb-5">{{ $message }}</div>@enderror

    <div class="box">
        <div class="box-header border-none"><div class="box-title">{{ __('bookings.waitlist_page.manage') }}</div></div>
        <div class="box-body">
            <div class="flex flex-wrap items-end gap-3 mb-4">
                <div class="relative w-[500px] max-w-full">
                    <label for="waitlist-search" class="block text-sm font-medium">{{ __('bookings.waitlist_page.search') }}</label>
                    <input id="waitlist-search" type="text" wire:model.live.debounce.500ms="search" placeholder="{{ __('bookings.waitlist_page.search_placeholder') }}" class="form-control">
                    @include('livewire.bookings.partials.customer-suggestions', ['field' => 'search'])
                </div>
                <button type="button" wire:click="toggleForm" class="ti-btn ti-btn-info">{{ $showForm ? __('customers.cancel') : __('bookings.waitlist_page.add_customer') }}</button>
            </div>

            @if($showForm)
                <form wire:submit="createWaitlistBooking" class="box border mb-5">
                    <div class="box-header"><h3 class="box-title">{{ __('bookings.waitlist_page.new_customer') }}</h3></div>
                    <div class="box-body">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div>
                                <label for="waitlist-firstname" class="block text-sm font-medium">{{ __('bookings.form.firstname') }} *</label>
                                <input id="waitlist-firstname" type="text" wire:model="firstname" class="form-control" required>
                                @error('firstname')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="waitlist-lastname" class="block text-sm font-medium">{{ __('bookings.form.lastname') }}</label>
                                <input id="waitlist-lastname" type="text" wire:model="lastname" class="form-control">
                                @error('lastname')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="waitlist-email" class="block text-sm font-medium">{{ __('bookings.form.email') }}</label>
                                <input id="waitlist-email" type="email" wire:model="email" class="form-control">
                                @error('email')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="waitlist-pax" class="block text-sm font-medium">{{ __('bookings.form.people') }} *</label>
                                <input id="waitlist-pax" type="number" wire:model="pax" class="form-control" min="1" required>
                                @error('pax')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="waitlist-phone" class="block text-sm font-medium">{{ __('bookings.form.phone') }}</label>
                                <div class="flex gap-2">
                                    <div class="w-24 shrink-0">
                                        <select wire:model="phone_region" class="form-control" aria-label="{{ __('bookings.form.prefix') }}" autocomplete="tel-country-code">
                                            @foreach($countries as $country)
                                                <option value="{{ $country['region'] }}">{{ $country['flag'] }} {{ $country['prefix'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <input id="waitlist-phone" type="tel" wire:model="phone" class="form-control min-w-0 flex-1" inputmode="tel" autocomplete="tel-national" maxlength="25">
                                </div>
                                @error('phone')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                                @error('phone_region')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="mt-3">
                            <label for="waitlist-note" class="block text-sm font-medium">{{ __('bookings.form.notes') }}</label>
                            <textarea id="waitlist-note" wire:model="note" class="form-control" maxlength="5000"></textarea>
                            @error('note')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                        </div>
                        @if($customer_id)<p class="mt-2 text-sm text-success"><i class="las la-check-circle"></i> {{ __('bookings.waitlist_page.existing') }}</p>@endif
                        <button type="submit" class="ti-btn ti-btn-primary mt-5">{{ __('bookings.waitlist_page.add') }}</button>
                    </div>
                </form>
            @endif

            <div wire:poll.15s class="table-responsive rounded-md bg-defaultbackground">
                <table class="table table-bordered min-w-full bg-defaultbackground"><thead><tr><th>{{ __('bookings.waitlist_page.actions') }}</th><th>{{ __('bookings.waitlist_page.customer') }}</th><th>{{ __('bookings.waitlist_page.people') }}</th><th>{{ __('bookings.waitlist_page.added_at') }}</th><th>{{ __('bookings.waitlist_page.wait') }}</th><th>{{ __('bookings.waitlist_page.status') }}</th></tr></thead><tbody>
                    @forelse($entries as $entry)
                        <tr>
                            <td><div class="flex gap-2">
                                <button wire:click="notify('{{ $entry->id }}')" wire:confirm="{{ __('bookings.confirm_table_ready_notification') }}" class="ti-btn ti-btn-icon bg-warning text-white" title="{{ __('bookings.waitlist_page.notify') }}"><i class="las la-bell text-2xl"></i></button>
                                <button wire:click="seat('{{ $entry->id }}')" wire:confirm="{{ __('bookings.confirm_customer_seated') }}" class="ti-btn ti-btn-icon bg-success text-white" title="{{ __('bookings.seat_guests') }}"><i class="las la-chair text-2xl"></i></button>
                                <button wire:click="cancel('{{ $entry->id }}')" wire:confirm="{{ __('bookings.confirm_waitlist_removal') }}" class="ti-btn ti-btn-icon bg-danger text-white" title="{{ __('bookings.waitlist_page.remove') }}"><i class="las la-times text-2xl"></i></button>
                            </div></td>
                            <td><b>{{ $entry->customer->display_name }}</b><br><small>{{ $entry->customer->phone ?: $entry->customer->email }}</small></td>
                            <td>{{ $entry->pax }}</td>
                            <td>{{ $entry->created_at->format('H:i') }}</td>
                            <td>{{ $entry->created_at->diffForHumans(null, true) }}</td>
                            <td>@if($entry->status === 'notified')<span class="badge bg-info/10 text-info">{{ __('bookings.waitlist_page.notified') }} {{ $entry->notified_at?->format('H:i') }}</span>@else<span class="badge bg-warning/10 text-warning">{{ __('bookings.waitlist_page.waiting') }}</span>@endif</td>
                        </tr>
                    @empty<tr><td colspan="6" class="text-center text-textmuted py-5">{{ __('bookings.waitlist_page.empty') }}</td></tr>@endforelse
                </tbody></table>
            </div>
            <div class="mt-3">{{ $entries->links() }}</div>
        </div>
    </div>
</div></div>
