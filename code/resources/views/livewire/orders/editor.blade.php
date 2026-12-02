<div class="content order-workspace">
<div class="main-content">
@include('orders.styles')
@include('orders.workspace-styles')
@php
    $courseActions = [
        'previous' => ['la-arrow-up', 'icon_actions.previous_course'],
        'next' => ['la-arrow-down', 'icon_actions.next_course'],
    ];
    $editorLegendActions = [...array_values($courseActions), ['la-times', 'icon_actions.close']];
@endphp
<x-orders.workspace :responsive-actions="true" :additional-legend-actions="$editorLegendActions" :title="__('orders.table').' '.$order->table_name" icon="la-utensils">
    <x-slot:actions><a class="ti-btn ti-btn-light !m-0" href="{{ route('orders.index') }}"><i class="las la-arrow-left" aria-hidden="true"></i> {{ __('cash_desk.dining_room') }}</a>@if(auth()->user()->can(\App\Services\Personnel\PersonnelPermissionsService::CASH_REGISTER))<a class="ti-btn ti-btn-primary-full !m-0" href="{{ route('cash-desk.show',$order) }}"><i class="las la-cash-register" aria-hidden="true"></i> {{ __('orders.editor.go_to_cash_desk') }}</a>@endif</x-slot:actions>
    <x-slot:stats>{{ $order->room_name }} · {{ $order->service_date->format('d/m/Y') }} · {{ ['open'=>__('cash_desk.open'),'paid'=>__('cash_desk.paid'),'cancelled'=>__('cash_desk.cancelled')][$order->status] }}</x-slot:stats>
    <x-slot:viewSwitch>
        <div class="o-layout-switch o-layout-switch-toolbar" role="group" aria-label="{{ __('orders.editor.view_mode') }}">
            <span class="o-layout-switch-label">{{ __('orders.editor.view_mode') }}</span>
            <button type="button" class="o-layout-option" :class="{ 'active': viewMode === 'waiter' }" :aria-pressed="(viewMode === 'waiter').toString()" @click="setViewMode('waiter')">
                <i class="las la-tablet-alt" aria-hidden="true"></i><span>{{ __('orders.editor.waiter_view') }}</span>
            </button>
            <button type="button" class="o-layout-option" :class="{ 'active': viewMode === 'classic' }" :aria-pressed="(viewMode === 'classic').toString()" @click="setViewMode('classic')">
                <i class="las la-columns" aria-hidden="true"></i><span>{{ __('orders.editor.classic_view') }}</span>
            </button>
        </div>
    </x-slot:viewSwitch>

@include('orders.errors')
@php($orderItemsCount = $order->courses->sum(fn ($course) => $course->items->sum('quantity')))
<div class="order-editor-shell"
     :class="{ 'is-waiter': viewMode === 'waiter', 'is-classic': viewMode === 'classic', 'mobile-order-open': mobileOrderOpen }"
     @keydown.escape.window="mobileOrderOpen = false">
<div class="o-grid o-editor-grid">
<section class="box o-catalog-panel"><div class="box-body">
<div class="o-toolbar">
<select aria-label="{{ __('orders.editor.menu') }}" class="form-control" wire:model.live="menuId">@forelse($menus as $menu)<option value="{{ $menu->id }}">{{ $menu->translatedName() }}</option>@empty
<option>{{ __('orders.editor.no_visible_menus') }}</option>@endforelse
</select>
<input class="form-control" type="search" placeholder="{{ __('orders.editor.search_for_a_product') }}" aria-label="{{ __('orders.editor.search_product') }}" wire:model.live.debounce.300ms="search">
</div>
<div class="o-categories">@foreach($categories as $category)<button class="o-chip {{ $categoryId === $category->id ? 'active' : '' }}" wire:click="$set('categoryId','{{ $category->id }}')">{{ $category->translatedName() }}</button>@endforeach
</div>
<div class="o-products">@forelse($products as $productRow)<button class="o-product" wire:click="chooseProduct('{{ $productRow->id }}')" @disabled($order->status !== 'open')>
<strong>{{ $productRow->translatedName() }}</strong>
<span class="text-primary font-semibold">{{ number_format($productRow->pivot->menu_price ?? $productRow->price,2,',','.') }} € <i class="las la-plus float-end" aria-hidden="true"></i>
</span>
</button>@empty
<p class="o-empty">{{ __('orders.editor.no_products_available') }}</p>@endforelse
</div>
</div></section>
<button type="button" class="o-mobile-order-button" @click="mobileOrderOpen = true" :aria-expanded="mobileOrderOpen.toString()" aria-controls="order-editor-summary">
    <i class="las la-receipt" aria-hidden="true"></i>
    <span>{{ __('orders.editor.open_order') }}</span>
    @if($orderItemsCount > 0)<strong>{{ $orderItemsCount }}</strong>@endif
</button>
<div class="o-mobile-order-backdrop" @click="mobileOrderOpen = false" aria-hidden="true"></div>
<section id="order-editor-summary" class="box o-order-panel" :aria-hidden="(viewMode === 'waiter' && !mobileOrderOpen && window.matchMedia('(max-width: 900px)').matches).toString()" :inert="viewMode === 'waiter' && !mobileOrderOpen && window.matchMedia('(max-width: 900px)').matches"><div class="box-body">
<button type="button" class="o-mobile-order-close" @click="mobileOrderOpen = false" aria-label="{{ __('orders.editor.close_order') }}"><i class="las la-times" aria-hidden="true"></i></button>
<div class="o-row">
<h2 class="font-semibold text-lg">{{ __('orders.editor.order') }}</h2>@if($order->status === 'open')<button class="ti-btn ti-btn-primary-full" wire:click="addCourse" wire:loading.attr="disabled"><i class="las la-plus" aria-hidden="true"></i> {{ __('orders.editor.add_course') }}</button>@endif
</div>
<form wire:submit="updateCovers" class="service-form-grid mt-3">
<div class="o-line">
<div class="o-row">
<label class="flex items-center gap-2"><span>{{ __('orders.covers') }}</span><input aria-label="{{ __('orders.covers') }}" type="number" min="1" max="1000" style="width:80px" class="form-control" wire:model="covers" @disabled($order->status !== 'open')></label>
@if($order->status === 'open')<button class="ti-btn ti-btn-light"><i class="las la-sync" aria-hidden="true"></i> {{ __('cash_desk.reconciliation.refresh') }}</button>@endif
<span class="o-muted">{{ number_format($order->cover_price_cents/100,2,',','.') }} {{ __('orders.editor.euros_per_person') }}</span>
</div>
</div>
</form>
<div wire:poll.5s>
@php($orderedCourses = $order->courses->values())
@foreach($order->courses as $course)
@php($editable = $order->status === 'open' && !$course->rejected_at && !$course->tickets->contains(fn($ticket) => !in_array($ticket->status,['queued','cancelled'])))
@php($courseIndex = $orderedCourses->search(fn ($candidate) => $candidate->id === $course->id))
@php($previousCourse = $courseIndex > 0 ? $orderedCourses->get($courseIndex - 1) : null)
@php($nextCourse = $courseIndex < $orderedCourses->count() - 1 ? $orderedCourses->get($courseIndex + 1) : null)
<div class="o-line" wire:key="course-{{ $course->id }}">
<div class="o-row">
<div class="flex items-center gap-2">@if(!$course->sent_at && !$course->submission_key && $order->status === 'open')<input type="radio" aria-label="{{ __('orders.editor.select_course_number', ['number' => $course->number]) }}" wire:model.live="courseId" value="{{ $course->id }}">@endif
<strong>{{ __('orders.course_number', ['number' => $course->number]) }}</strong>@if($course->customer_name)<span class="o-badge">{{ __('orders.editor.customer') }} {{ $course->customer_name }}</span>@endif
</div>
@if($order->status === 'open' && $order->courses->count() > 1 && $course->items->isEmpty() && !$course->sent_at && !$course->submission_key && !$course->rejected_at && $course->tickets->isEmpty())
<button type="button" class="ti-btn ti-btn-danger !m-0" wire:click="removeCourse('{{ $course->id }}')" wire:loading.attr="disabled" wire:confirm="{{ __('orders.editor.confirm_remove_empty_course', ['number' => $course->number]) }}"><i class="las la-trash" aria-hidden="true"></i> {{ __('orders.editor.remove_course') }}</button>
@endif
@if($course->rejected_at)<span class="o-badge">{{ __('orders.editor.rejected') }}</span>@elseif($course->sent_at)<span class="o-badge">{{ __('orders.editor.sent') }} {{ $course->sent_at->format('H:i') }}</span>@elseif($order->status === 'open' && $course->items->isNotEmpty())<button class="ti-btn ti-btn-primary-full" wire:click="sendCourse('{{ $course->id }}')" wire:loading.attr="disabled"><i class="las la-paper-plane" aria-hidden="true"></i> {{ __('orders.editor.send_course') }}</button>@if($course->submission_key)<button class="ti-btn ti-btn-danger" wire:click="rejectCourse('{{ $course->id }}')" wire:confirm="{{ __('orders.editor.confirm_customer_course_rejection') }}">{{ __('orders.editor.reject') }}</button>@endif @endif
</div>
@if($course->customer_notes)<p class="o-muted">{{ __('orders.editor.customer_notes') }} {{ $course->customer_notes }}</p>@endif
@forelse($course->items as $item)<div class="o-line" wire:key="item-{{ $item->id }}">
<div class="o-row">
<strong>{{ $item->quantity }} × {{ $item->product_name }}</strong>
<span>{{ number_format($item->unit_price_cents*$item->quantity/100,2,',','.') }} €</span>
</div>
@foreach($item->modifiers as $modifier)<p class="o-muted"><i @class(['las', 'la-plus' => $modifier->action === 'add', 'la-minus' => $modifier->action !== 'add']) aria-hidden="true"></i><span class="sr-only">{{ $modifier->action === 'add' ? __('orders.editor.add_ingredients') : __('orders.editor.remove_recipe_ingredients') }}</span> {{ $modifier->ingredient_name }} ({{ number_format($modifier->price_cents/100,2,',','.') }} €)</p>@endforeach
@if($item->notes)<p class="o-muted">{{ __('cash_desk.print.notes') }} {{ $item->notes }}</p>@endif
<div class="o-row mt-2">
<span class="o-badge">{{ $item->statusLabel() }}</span>@if($editable)<div class="flex flex-wrap justify-end gap-1">
@php($itemMovable = !$course->sent_at && !$course->submission_key && !$course->rejected_at && !$item->production_ticket_id)
@if($itemMovable && $previousCourse && !$previousCourse->sent_at && !$previousCourse->submission_key && !$previousCourse->rejected_at)
<x-manage-icon-action :action="$courseActions['previous']"
    :description="__('orders.editor.move_to_previous_course', ['number' => $previousCourse->number])"
    wire:click="moveItem('{{ $item->id }}','{{ $previousCourse->id }}')" wire:loading.attr="disabled"
    class="ti-btn-light !p-1" />
@endif
@if($itemMovable && $nextCourse && !$nextCourse->sent_at && !$nextCourse->submission_key && !$nextCourse->rejected_at)
<x-manage-icon-action :action="$courseActions['next']"
    :description="__('orders.editor.move_to_next_course', ['number' => $nextCourse->number])"
    wire:click="moveItem('{{ $item->id }}','{{ $nextCourse->id }}')" wire:loading.attr="disabled"
    class="ti-btn-light !p-1" />
@endif
<button class="ti-btn ti-btn-warning-full !p-1" wire:click="editItem('{{ $item->id }}')"><i class="las la-pen" aria-hidden="true"></i> {{ __('orders.editor.edit') }}</button>
<button class="ti-btn ti-btn-danger !p-1" wire:click="removeItem('{{ $item->id }}')" wire:confirm="{{ __('orders.editor.remove_this_product_from_the_order') }}"><i class="las la-trash" aria-hidden="true"></i> {{ __('orders.editor.remove') }}</button>
</div>@endif
</div>
</div>@empty
<p class="o-muted mt-3">{{ __('orders.editor.select_this_course_and_add_products_from_the_menu') }}</p>@endforelse
</div>
@endforeach
<div class="o-row mt-5">
<strong>{{ __('orders.editor.total_including_covers') }}</strong>
<strong class="text-xl">{{ number_format($order->totalCents()/100,2,',','.') }} €</strong>
</div>
</div>
</div></section>
</div>
</div>
@if($productModal)
<div class="o-modal">
<form wire:submit="saveItem" class="o-dialog">
<h2 class="text-xl font-semibold">{{ $editingItemId ? __('orders.editor.edit_product') : $product?->translatedName() }}</h2>
@include('orders.errors')
<label class="o-field">
<span>{{ __('cash_desk.assign_items.quantity') }}</span>
<input type="number" min="1" max="1000" wire:model="quantity" class="form-control">
</label>
<label class="o-field">
<span>{{ __('orders.editor.department_notes') }}</span>
<textarea wire:model="notes" maxlength="2000" class="form-control w-full" rows="3">
</textarea>
</label>
@if($product)
@if($product->ingredients->isNotEmpty())<fieldset class="o-field">
<legend class="font-semibold mb-2">{{ __('orders.editor.remove_recipe_ingredients') }}</legend>@foreach($product->ingredients as $ingredient)<label class="block mb-2">
<input class="form-check-input" type="checkbox" value="{{ $ingredient->id }}" wire:model="removed"> {{ $ingredient->translatedName() }} <span class="o-muted">{{ number_format($ingredient->remove_price,2,',','.') }} €</span>
</label>@endforeach
</fieldset>@endif
<fieldset class="o-field">
<legend class="font-semibold mb-2">{{ __('orders.editor.add_ingredients') }}</legend>
<div style="max-height:200px;overflow:auto">@foreach($ingredients as $ingredient)<label class="block mb-2">
<input class="form-check-input" type="checkbox" value="{{ $ingredient->id }}" wire:model="added"> {{ $ingredient->translatedName() }} <span class="o-muted">+{{ number_format($ingredient->add_price,2,',','.') }} €</span>
</label>@endforeach
</div>
</fieldset>
@endif
<div class="o-row mt-4">
<button type="button" class="ti-btn ti-btn-light" wire:click="$set('productModal',false)"><i class="las la-times" aria-hidden="true"></i> {{ __('cash_desk.checkout.close') }}</button>
<button class="ti-btn ti-btn-primary-full" wire:loading.attr="disabled"><i class="las la-save" aria-hidden="true"></i> {{ $editingItemId ? __('orders.editor.save') : __('orders.editor.add_to_selected_course') }}</button>
</div>
</form>
</div>
@endif
</x-orders.workspace>
</div>
</div>
