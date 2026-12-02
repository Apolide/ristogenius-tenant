<div class="content ristora-bookings"><div class="main-content">
    @php
        $iconActions = [
            'waitlist' => ['la-hourglass-half', 'icon_actions.waitlist'],
            'walk_in' => ['la-walking', 'icon_actions.walk_in'],
            'new' => ['la-plus', 'icon_actions.new'],
            'rooms' => ['la-chair', 'bookings.room_label'],
            'refresh' => ['la-redo-alt', 'icon_actions.refresh'],
            'previous_day' => ['la-arrow-left', 'icon_actions.previous_day'],
            'next_day' => ['la-arrow-right', 'icon_actions.next_day'],
            'close_slot' => ['la-lock-open', 'icon_actions.close_slot'],
            'reopen_slot' => ['la-lock', 'icon_actions.reopen_slot'],
            'details' => ['la-cog', 'icon_actions.details'],
            'accept' => ['la-check', 'icon_actions.accept'],
            'deny' => ['la-times', 'icon_actions.deny'],
            'tables' => ['la-chair', 'icon_actions.tables'],
            'seat' => ['la-user-check', 'icon_actions.seat'],
            'no_show' => ['la-user-slash', 'icon_actions.no_show'],
            'finalize' => ['la-check-double', 'icon_actions.finalize'],
            'edit' => ['la-edit', 'icon_actions.edit'],
            'notes' => ['la-comment', 'icon_actions.notes'],
        ];
    @endphp
    <style>
        :is(.dark .booking-table-badge) { color: #f8fafc !important; }
        #selectedDate { max-width: 190px; }

        @media (max-width: 767.98px) {
            .booking-date-navigation {
                grid-template-columns: auto minmax(0, 1fr) auto;
                gap: 0.25rem;
            }

            .booking-date-controls { gap: 0.25rem; }
            .booking-date-controls > button { flex-shrink: 0; }
            #selectedDate {
                min-width: 0;
                max-width: none;
                padding-inline: 0.375rem;
            }
        }
    </style>
    <div class="flex flex-wrap items-center justify-between gap-2 mb-6 page-header-breadcrumb">
        <div><h5 class="page-title text-[1.3125rem] font-medium">{{ __('bookings.title') }}</h5></div>
        <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
            <x-manage-icon-action :action="$iconActions['waitlist']" :href="route('bookings.waitlist')" class="ti-btn-warning-full text-white" />
            <x-manage-icon-action :action="$iconActions['walk_in']" :href="route('bookings.walk-in')" class="ti-btn-success-full text-white" />
            <x-manage-icon-action :action="$iconActions['new']" :href="route('bookings.create')"
                :description="__('bookings.new')" class="ti-btn-info-full text-white" />
            <x-manage-icon-action :action="$iconActions['rooms']" :href="route('bookings.rooms', ['date' => $date, 'meal' => $meal])"
                class="ti-btn-primary" />
            <x-manage-icon-action :action="$iconActions['refresh']" wire:click="$refresh" class="ti-btn-warning-full text-white" />
            <x-manage-icon-legend id="booking-icon-legend" :actions="$iconActions" />
        </div>
    </div>
    @if(session('success'))<div class="alert alert-success mb-5">{{ session('success') }}</div>@endif
    <div class="box"><div wire:poll.15s class="box-body">
        <div class="booking-date-navigation grid grid-cols-3 gap-3">
            <div class="flex justify-start">
                <x-manage-icon-action :action="$iconActions['previous_day']" wire:click="previousDay" class="ti-btn-primary" />
            </div>
            <div class="booking-date-controls flex justify-center gap-2">
                <input type="date" wire:model.live="date" id="selectedDate" class="form-control" onchange="this.blur()">
                <button type="button" wire:click="selectToday" class="ti-btn ti-btn-primary" title="{{ __('bookings.today') }}">{{ __('bookings.today') }}</button>
            </div>
            <div class="flex justify-end">
                <x-manage-icon-action :action="$iconActions['next_day']" wire:click="nextDay" class="ti-btn-primary flex-row-reverse" />
            </div>
        </div>

        <div x-data="{ open: $wire.entangle('timeslotAccordionOpen').live }" class="mb-1 mt-5">
            <div class="overflow-hidden bg-white border -mt-px first:rounded-t-sm last:rounded-b-sm dark:bg-bodybg dark:border-white/10">
                <button type="button" class="bg-primary/10 text-primary group py-4 px-5 inline-flex items-center justify-between gap-x-3 w-full text-start transition hover:text-success dark:text-gray-200 dark:hover:text-white/80" @click="open = !open" :aria-expanded="open.toString()">
                    <span class="inline-flex items-center gap-2"><i class="las la-clock text-xl"></i> {{ __('bookings.timeslots') }}</span>
                    <svg x-show="!open" class="w-3 h-3" viewBox="0 0 16 16" fill="none"><path d="M2 5L8.16086 10.6869C8.35239 10.8637 8.64761 10.8637 8.83914 10.6869L15 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    <svg x-show="open" x-cloak class="w-3 h-3" viewBox="0 0 16 16" fill="none"><path d="M2 11L8.16086 5.31305C8.35239 5.13625 8.64761 5.13625 8.83914 5.31305L15 11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
                <div x-show="open" x-transition x-cloak class="w-full overflow-hidden">
                    @if($isToday)
                        <div class="box-header flex flex-wrap items-center gap-2">
                            <button type="button" wire:click="setDayClosed({{ $dayClosed ? 'false' : 'true' }})" wire:loading.attr="disabled"
                                    class="ti-btn {{ $dayClosed ? 'ti-btn-danger' : 'ti-btn-success' }}">
                                <i class="las {{ $dayClosed ? 'la-lock' : 'la-lock-open' }}" aria-hidden="true"></i>
                                {{ __($dayClosed ? 'bookings.closures.reopen_day' : 'bookings.closures.close_day') }}
                            </button>
                            @if($scheduledSlots !== [])
                                <button type="button" wire:click="$toggle('showEmptySlots')" aria-pressed="{{ $showEmptySlots ? 'true' : 'false' }}" class="ti-btn ti-btn-light">
                                    {{ __($showEmptySlots ? 'bookings.closures.hide_empty' : 'bookings.closures.show_empty') }}
                                </button>
                            @endif
                            @if($dayClosed)
                                <span class="text-danger" role="status">{{ __('bookings.closures.day_closed') }}</span>
                            @endif
                        </div>
                    @endif
                    <div class="box-body"><div class="table-responsive"><table class="ti-custom-table w-full"><thead><tr><th>{{ __('bookings.slot') }}</th><th>{{ __('bookings.booked') }}</th><th>{{ __('bookings.title') }}</th></tr></thead><tbody>
                        @forelse($timeslotStats as $slot)
                            @php
                                $time = $slot['time'];
                                $slotClosed = isset($closedSlots[$time]);
                                $lockLabel = $dayClosed ? __('bookings.closures.day_closed') : __($slotClosed ? 'bookings.closures.reopen_slot' : 'bookings.closures.close_slot', ['time' => $time]);
                            @endphp
                            <tr wire:key="timeslot-{{ $date }}-{{ $time }}">
                                <td>
                                    <span class="inline-flex items-center gap-2">
                                        {{ $time }}
                                        @if($slot['can_close'])
                                            <x-manage-icon-action
                                                :action="$iconActions[$dayClosed || $slotClosed ? 'reopen_slot' : 'close_slot']"
                                                :description="$lockLabel" :disabled="$dayClosed"
                                                wire:click="setSlotClosed('{{ $time }}', {{ $slotClosed ? 'false' : 'true' }})" wire:loading.attr="disabled"
                                                :class="$dayClosed || $slotClosed ? 'ti-btn-danger' : 'ti-btn-success'" />
                                        @endif
                                        @if($slot['at_capacity'])
                                            <span class="text-sm text-warning">{{ __('bookings.closures.at_capacity') }}</span>
                                        @endif
                                    </span>
                                </td>
                                <td>{{ $slot['pax'] }}</td>
                                <td>{{ $slot['bookings'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center">{{ __('bookings.closures.no_slots_shown') }}</td></tr>
                        @endforelse
                    </tbody></table></div></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-5 gap-2 mb-1 mt-2">
            <input wire:model.live.debounce.300ms="search" class="form-control md:col-span-2 col-span-5 h-12" placeholder="{{ __('bookings.search') }}">
            <button wire:click="toggleShowAllToday" class="ti-btn ti-btn-primary col-span-3 md:col-span-1 h-12">{{ __('bookings.all_day') }}</button>
            <button wire:click="selectMeal('pranzo')" class="ti-btn h-12 {{ $meal === 'pranzo' ? 'ti-btn-primary' : 'ti-btn-light' }}">{{ __('bookings.lunch') }}</button>
            <button wire:click="selectMeal('cena')" class="ti-btn h-12 {{ $meal === 'cena' ? 'ti-btn-primary' : 'ti-btn-light' }}">{{ __('bookings.dinner') }}</button>
        </div>
        <div class="flex flex-wrap items-center justify-start gap-x-6 gap-y-1 mt-3 mb-1">
            <div class="flex items-center gap-2 px-1 py-2"><i class="las la-users text-2xl text-primary" aria-hidden="true"></i><strong class="text-xs md:text-sm">{{ __('bookings.guest_count_label') }} {{ $totalPax }}</strong></div>
            <div class="flex items-center gap-2 px-1 py-2"><i class="las la-user-clock text-2xl text-warning" aria-hidden="true"></i><strong class="text-xs md:text-sm">{{ __('bookings.arriving_label') }} {{ $arrivingPax }}</strong></div>
            <div class="flex items-center gap-2 px-1 py-2"><i class="las la-concierge-bell text-2xl text-success" aria-hidden="true"></i><strong class="text-xs md:text-sm">{{ __('bookings.serving_label') }} {{ $servingPax }}</strong></div>
        </div>
        <div class="table-responsive mt-4">
            <table class="table table-bordered whitespace-nowrap min-w-full">
                <thead>
                <tr>
                <th>{{ __('bookings.customer_booking') }}</th>
                <th>{{ __('bookings.tables_stay') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse($bookings as $booking)
                    @php
                        $status = $statuses[$booking->status] ?? ['label' => $booking->status, 'color' => 'secondary'];
                        $language = app(\App\Services\CustomerLanguageService::class)->meta($booking->language);
                        $eventForm = $booking->eventFormSubmission?->form;
                        $eventTitle = $eventForm?->title($booking->language) ?: $eventForm?->title();
                    @endphp
                    <tr>
                        <td>
                        <p>
                        @if($booking->customer)<a href="{{ route('customers.show', $booking->customer) }}" class="text-primary"><b>{{ $booking->customer->display_name ?: trim($booking->customer->firstname.' '.$booking->customer->lastname) }}</b></a> 
                        @if($card = $booking->customer->fidelityCard)<span class="badge bg-success/10 text-success">{{ __('fidelity.balance', ['points' => max(0, $card->points)]) }}</span>@endif
                        @else<b><i class="las la-walking"></i> Walk In</b>@endif <small title="{{ $language['label'] }}">{{ $language['flag'] }} {{ strtoupper($booking->language) }}</small></p><p><i class="las la-users"></i> {{ $booking->pax }} <i class="las la-clock"></i> {{ substr($booking->booking_time,0,5) }} @if($eventForm)<span class="badge bg-info/10 text-info" title="{{ $eventTitle }}">{{ __('bookings.show.event') }}</span> @endif<span class="badge bg-{{ $status['color'] }}/10 text-{{ $status['color'] }}">{{ __('bookings.statuses.'.$booking->status) }}</span></p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <x-manage-icon-action :action="$iconActions['details']" :href="route('bookings.show', $booking)" class="bg-info text-white" />
                            @if (in_array($booking->status, ['pending', 'waiting']))
                                <x-manage-icon-action :action="$iconActions['accept']" wire:click="openAction('accept', '{{ $booking->id }}')" class="bg-success text-white" />
                                <x-manage-icon-action :action="$iconActions['deny']" wire:click="openAction('deny', '{{ $booking->id }}')" class="bg-danger text-white" />
                            @endif
                            @if ($booking->status === 'accepted')
                                <x-manage-icon-action :action="$iconActions['tables']" wire:click="openAction('tables', '{{ $booking->id }}')" class="bg-green-500 text-white" />
                                @if ($booking->booking_date->isToday() || $booking->booking_date->isPast())
                                    <x-manage-icon-action :action="$iconActions['seat']" wire:click="openAction('seat', '{{ $booking->id }}')" class="bg-green-500 text-white" />
                                    <x-manage-icon-action :action="$iconActions['no_show']" wire:click="openAction('no-show', '{{ $booking->id }}')" class="bg-red-500 text-white" />
                                @endif
                            @endif
                            @if ($booking->status === 'seated')
                                <x-manage-icon-action :action="$iconActions['finalize']" wire:click="openAction('finalize', '{{ $booking->id }}')" class="bg-green-500 text-white" />
                            @endif
                            @unless ($booking->isWalkIn())
                                <x-manage-icon-action :action="$iconActions['edit']" :href="route('bookings.edit', $booking)" class="bg-orange-500 text-white" />
                            @endunless
                            @if ($booking->note)
                                <x-manage-icon-action :action="$iconActions['notes']" wire:click="openAction('note', '{{ $booking->id }}')" class="bg-info text-white" />
                            @endif
                        </div>
                        </td>
                        <td>@foreach($booking->tables as $table)<span class="badge booking-table-badge bg-secondary/10 text-black">{{ $table->name }}</span> @endforeach @if($booking->status === 'seated') @php $p = $this->progress($booking, $maxSitting); @endphp<div class="progress mt-3"><div class="progress-bar {{ $p < 60 ? '!bg-success' : ($p < 85 ? '!bg-warning' : '!bg-danger') }}" style="width:{{ $p }}%"></div></div><small>{{ $p }}%</small>@endif</td></tr>
                @empty<tr><td colspan="2" class="text-center py-5">{{ __('bookings.empty') }}</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </div></div>
    @if($modal === 'tables')
        @include('livewire.bookings.partials.table-picker-modal', ['saveAction' => 'saveTables', 'closeAction' => 'closeModal'])
    @elseif($modal)<div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"><div class="bg-white dark:bg-bodybg dark:text-defaulttextcolor rounded p-5 w-[500px] max-w-[95vw]">
        @if($modal === 'note')<h2 class="text-xl font-bold mb-3">{{ __('bookings.booking_notes') }}</h2><p>{{ $bookings->firstWhere('id',$selectedBookingId)?->note }}</p>
        @else<h2 class="text-xl font-bold mb-3">{{ __('bookings.operation_confirm_label') }}</h2><p class="mb-4">{{ __('bookings.status_confirm') }}</p><button wire:click="changeStatus('{{ ['accept'=>'accepted','deny'=>'denied','no-show'=>'no-show','seat'=>'seated','finalize'=>'finalized'][$modal] }}')" class="ti-btn ti-btn-primary">{{ __('bookings.confirm') }}</button>@endif
        <button wire:click="closeModal" class="ti-btn ti-btn-secondary dark:bg-gray-300 dark:text-gray-900 dark:hover:bg-gray-200 dark:hover:text-gray-900 mt-4">{{ __('bookings.close') }}</button></div></div>@endif
</div></div>
