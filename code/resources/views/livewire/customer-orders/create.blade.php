<div class="content order-workspace">
    <div class="main-content">
        @include('orders.styles')
        @include('orders.workspace-styles')
        <x-orders.workspace :responsive-actions="true"
            :additional-legend-actions="[['la-times', 'icon_actions.close']]"
            :title="__('customer_orders.create.title')" icon="la-shopping-bag">
            <x-slot:actions>
                <a class="ti-btn ti-btn-light !m-0" href="{{ route('customers-orders.index', ['date' => $returnDate]) }}">
                    <i class="las la-arrow-left" aria-hidden="true"></i> {{ __('customer_orders.customer_orders') }}
                </a>
            </x-slot:actions>

            <x-slot:tabs>
                <div class="service-tabs" role="group" aria-label="{{ __('customer_orders.create.title') }}">
                    <button type="button" @class(['service-tab', 'active' => $tab === 'customer']) aria-pressed="{{ $tab === 'customer' ? 'true' : 'false' }}" wire:click="showTab('customer')">
                        {{ __('customer_orders.details.customer') }}
                    </button>
                    <button type="button" @class(['service-tab', 'active' => $tab === 'order']) aria-pressed="{{ $tab === 'order' ? 'true' : 'false' }}" wire:click="showTab('order')">
                        {{ __('orders.editor.order') }}
                    </button>
                </div>
            </x-slot:tabs>

            @include('orders.errors')
            @if($tab === 'order')
                <div wire:key="staff-order-editor" class="order-editor-shell is-waiter" :class="{ 'mobile-order-open': mobileOrderOpen }" @keydown.escape.window="mobileOrderOpen = false">
                    <div class="o-grid o-editor-grid">
                        @include('orders.catalog')
                        <button type="button" class="o-mobile-order-button" @click="mobileOrderOpen = true" :aria-expanded="mobileOrderOpen.toString()" aria-controls="staff-order-summary">
                            <i class="las la-receipt" aria-hidden="true"></i>
                            <span>{{ __('orders.editor.open_order') }}</span>
                            @if($orderItemsCount = array_sum(array_column($lines, 'quantity')))
                                <strong>{{ $orderItemsCount }}</strong>
                            @endif
                        </button>
                        <div class="o-mobile-order-backdrop" @click="mobileOrderOpen = false" aria-hidden="true"></div>
                        <section id="staff-order-summary" class="box o-order-panel"
                            :aria-hidden="(!mobileOrderOpen && window.matchMedia('(max-width: 900px)').matches).toString()"
                            :inert="!mobileOrderOpen && window.matchMedia('(max-width: 900px)').matches">
                            <div class="box-body">
                                <button type="button" class="o-mobile-order-close" @click="mobileOrderOpen = false" aria-label="{{ __('orders.editor.close_order') }}"><i class="las la-times" aria-hidden="true"></i></button>
                                <h2 class="font-semibold text-lg">{{ __('orders.editor.order') }}</h2>
                                @include('livewire.customer-orders.draft-lines', ['editableLines' => true])
                                @include('livewire.customer-orders.draft-total')
                                <button type="button" class="ti-btn ti-btn-primary-full w-full mt-4" @click="mobileOrderOpen = false" wire:click="showTab('customer')">
                                    {{ __('customer_orders.create.summary') }}
                                </button>
                            </div>
                        </section>
                    </div>
                </div>
                @include('orders.product-editor', [
                    'editingProduct' => $editingLine !== null,
                    'maxQuantity' => 100,
                    'notesField' => 'itemNotes',
                    'addLabel' => __('customer_orders.proposal_editor.add_product'),
                ])
            @else
                <form wire:key="staff-order-customer" wire:submit="save" class="o-grid">
                    <div>
                        <section class="box">
                            <div class="box-header"><h2 class="box-title">{{ __('customer_orders.details.customer') }}</h2></div>
                            <div class="box-body">
                                @if($customer)
                                    <div class="o-row">
                                        <div>
                                            <strong>{{ $customer->display_name ?: trim($customer->firstname.' '.$customer->lastname) }}</strong>
                                            <div class="o-muted">{{ $customer->phone }} {{ $customer->email }}</div>
                                        </div>
                                        <button type="button" class="ti-btn ti-btn-light" wire:click="changeCustomer">{{ __('customer_orders.create.change_customer') }}</button>
                                    </div>
                                @elseif($newCustomer)
                                    <div class="service-form-grid">
                                        <label class="o-field"><span>{{ __('bookings.form.firstname') }}</span><input class="form-control" wire:model="firstname" maxlength="100" required autocomplete="off"></label>
                                        <label class="o-field"><span>{{ __('bookings.form.lastname') }}</span><input class="form-control" wire:model="lastname" maxlength="100" autocomplete="off"></label>
                                        <label class="o-field"><span>{{ __('bookings.form.email') }}</span><input type="email" class="form-control" wire:model="email" maxlength="255" autocomplete="off"></label>
                                        <label class="o-field"><span>{{ __('bookings.form.prefix') }}</span>
                                            <select class="form-control" wire:model="phoneRegion">
                                                @foreach($countries as $country)
                                                    <option value="{{ $country['region'] }}">{{ $country['name'] }} {{ $country['prefix'] }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <label class="o-field"><span>{{ __('public_orders.menu.phone') }}</span><input type="tel" class="form-control" wire:model="phone" maxlength="25" autocomplete="off"></label>
                                    </div>
                                    <p class="o-muted">{{ __('bookings.messages.contact_required') }}</p>
                                    <button type="button" class="ti-btn ti-btn-light mt-3" wire:click="changeCustomer">{{ __('customer_orders.create.search_existing') }}</button>
                                @else
                                    <label class="o-field">
                                        <span>{{ __('customer_orders.create.customer_search') }}</span>
                                        <input type="search" class="form-control" wire:model.live.debounce.300ms="customerSearch" maxlength="100" autocomplete="off" x-on:keydown.enter.prevent>
                                    </label>
                                    @if(mb_strlen(trim($customerSearch)) >= \App\Services\BookingService::CUSTOMER_SEARCH_MIN_LENGTH)
                                        <ul>
                                            @forelse($suggestions as $suggestion)
                                                <li wire:key="customer-{{ $suggestion['id'] }}">
                                                    <button type="button" class="o-product w-full text-start" wire:click="selectCustomer('{{ $suggestion['id'] }}')">
                                                        <strong>{{ $suggestion['name'] }}</strong><br>
                                                        <span class="o-muted">{{ $suggestion['phone'] }} {{ $suggestion['email'] }}</span>
                                                    </button>
                                                </li>
                                            @empty
                                                <li class="o-muted">{{ __('customer_orders.create.no_customers') }}</li>
                                            @endforelse
                                        </ul>
                                    @endif
                                    <button type="button" class="ti-btn ti-btn-light mt-3" wire:click="startCustomer">
                                        <i class="las la-user-plus" aria-hidden="true"></i> {{ __('customer_orders.create.new_customer') }}
                                    </button>
                                @endif
                            </div>
                        </section>
                        <section class="box">
                            <div class="box-header"><h2 class="box-title">{{ __('customer_orders.create.fulfillment') }}</h2></div>
                            <div class="box-body">
                                <div class="service-form-grid">
                                    <label class="o-field"><span>{{ __('cash_desk.type') }}</span>
                                        <select class="form-control" wire:model.live="type">
                                            <option value="pickup">{{ __('public_orders.summary.pickup') }}</option>
                                            <option value="delivery">{{ __('cash_desk.delivery') }}</option>
                                        </select>
                                    </label>
                                    <label class="o-field"><span>{{ __('customer_orders.day') }}</span><input type="date" class="form-control" wire:model="date" min="{{ today()->toDateString() }}" required></label>
                                    <label class="o-field"><span>{{ $type === 'delivery' ? __('customer_orders.proposal_editor.delivery_time') : __('customer_orders.proposal_editor.pickup_time') }}</span><input type="time" class="form-control" wire:model="time" required></label>
                                </div>
                                @if($type === 'delivery')
                                    <label class="o-field"><span>{{ __('customer_orders.create.delivery_address') }}</span><input class="form-control w-full" wire:model="address" maxlength="500" required></label>
                                    @if($neighborhoods->isNotEmpty())
                                        <label class="o-field"><span>{{ __('customer_orders.create.neighborhood') }}</span>
                                            <select class="form-control" wire:model="neighborhood" required>
                                                <option value="">{{ __('customer_orders.proposal_editor.select') }}</option>
                                                @foreach($neighborhoods as $area)
                                                    <option value="{{ $area->id }}">{{ $area->name }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                    @endif
                                @endif
                                <label class="o-field"><span>{{ __('customer_orders.details.notes') }}</span><textarea class="form-control w-full" rows="2" wire:model="notes" maxlength="2000"></textarea></label>
                            </div>
                        </section>
                    </div>
                    <section class="box self-start">
                        <div class="box-header"><h2 class="box-title">{{ __('customer_orders.create.summary') }}</h2></div>
                        <div class="box-body">
                            @include('livewire.customer-orders.draft-lines')
                            @include('livewire.customer-orders.draft-total')
                            <button type="button" class="ti-btn ti-btn-light w-full mt-4" wire:click="showTab('order')">
                                <i class="las la-utensils" aria-hidden="true"></i> {{ __('orders.editor.open_order') }}
                            </button>
                            <button type="submit" class="ti-btn ti-btn-primary-full w-full mt-4" wire:loading.attr="disabled" @disabled($displayedTotal === null)>
                                {{ __('customer_orders.create.save') }}
                            </button>
                        </div>
                    </section>
                </form>
            @endif
        </x-orders.workspace>
    </div>
</div>
