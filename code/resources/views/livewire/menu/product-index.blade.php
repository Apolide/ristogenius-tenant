<div class="content"><div class="main-content">
    @php
        $iconActions = [
            'edit' => ['la-pen', 'icon_actions.edit'],
            'delete' => ['la-trash', 'icon_actions.delete'],
            'close' => ['la-times', 'icon_actions.close'],
        ];
        $shortcutActions = [
            'tags' => ['la-tag', 'menu.products.tags'],
            'upsell' => ['la-level-up-alt', 'menu.products.upsell'],
            'cross_sell' => ['la-plus', 'menu.products.cross_sell'],
        ];
    @endphp
 <div class="flex flex-wrap items-center justify-between gap-2 mb-6 page-header-breadcrumb">
     <div>
         <h5 class="page-title text-[1.3125rem] font-medium mb-0">{{ __('menu.products.products') }}</h5>
         <p class="text-textmuted text-sm mt-1">{{ __('menu.products.central_catalog_for_menus_takeaway_and_orders') }}</p>
     </div>
     <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
         <button wire:click="create" class="ti-btn ti-btn-primary-full"><i class="las la-plus"></i> {{ __('menu.products.new_product') }}</button>
         <x-manage-icon-legend id="product-index-icon-legend" :actions="$iconActions + $shortcutActions" />
     </div>
 </div>
 @if($menuContext)
  <a href="{{ route('menu.menus', $menuContext) }}" class="ti-btn ti-btn-light mb-4"><i class="las la-arrow-left" aria-hidden="true"></i> {{ __('menu.products.back_to_menu') }}</a>
 @endif
 @if(session('success'))<div class="alert alert-success mb-4">{{ session('success') }}</div>@endif
 <div class="grid md:grid-cols-4 gap-4 mb-5"><div class="box !mb-0"><div class="box-body"><span class="text-xs text-textmuted">{{ __('menu.products.products') }}</span><b class="block text-2xl">{{ $products->total() }}</b></div></div><div class="box !mb-0"><div class="box-body"><span class="text-xs text-textmuted">{{ __('menu.products.active_recommendations') }}</span><b class="block text-2xl">{{ $products->getCollection()->sum(fn($p) => $p->recommendations->count()) }}</b></div></div></div>
 <div class="box"><div class="box-body"><div class="flex gap-3 mb-5"><input wire:model.live.debounce.300ms="search" class="form-control flex-1" placeholder="{{ __('menu.common.search_products') }}"><select wire:model.live="departmentFilter" class="form-control !w-auto"><option value="">{{ __('menu.products.all_departments') }}</option>@foreach($departments as $department)<option value="{{ $department->id }}">{{ $department->translatedName() }}</option>@endforeach</select></div><div class="table-responsive"><table class="table table-bordered min-w-full"><thead><tr><th>{{ __('menu.products.product') }}</th><th>{{ __('menu.products.department') }}</th><th>{{ __('menu.common.ingredients') }}</th><th>{{ __('menu.common.recommendations') }}</th><th>{{ __('menu.products.price') }}</th><th>{{ __('menu.common.actions') }}</th></tr></thead><tbody>
 @forelse($products as $product)<tr><td><b>{{ $product->translatedName() }}</b><div class="text-xs text-textmuted">{{ $product->translatedName('en') }}</div><x-menu-product-shortcuts :product="$product" :actions="$shortcutActions" /></td><td>{{ $product->department?->translatedName() ?? '—' }}</td><td>{{ $product->ingredients_count }}</td><td>@if($product->recommendations->where('type','upsell')->count())<span class="badge bg-warning/10 !text-warning"><i class="las la-arrow-up" aria-hidden="true"></i> {{ __('menu.products.upsell') }}</span>@endif @if($product->recommendations->where('type','cross_sell')->count())<span class="badge bg-primary/10 !text-primary"><i class="las la-plus" aria-hidden="true"></i> {{ __('menu.products.cross_sell') }}</span>@endif</td><td><b>{{ Number::currency($product->price,'EUR',app()->getLocale()) }}</b></td><td><div class="flex gap-2"><x-manage-icon-action :action="$iconActions['edit']" wire:click="edit('{{ $product->id }}')" class="bg-warning text-white" /><x-manage-icon-action :action="$iconActions['delete']" wire:click="delete('{{ $product->id }}')" wire:confirm="{{ __('menu.products.delete_the_product') }}" class="bg-danger text-white" /></div></td></tr>@empty<tr><td colspan="6" class="text-center text-textmuted py-10">{{ __('menu.products.no_products_in_the_catalog') }}</td></tr>@endforelse
 </tbody></table></div><div class="mt-4">{{ $products->links() }}</div></div></div>
 @if($showForm)<div wire:key="product-editor-{{ $editingId ?? 'new' }}-{{ $editorSection }}"
  x-data="{ tab: '{{ in_array($editorSection, ['upsell', 'cross_sell'], true) ? 'selling' : $editorSection }}', activeLanguage: '{{ $defaultLanguage }}', quickIngredient: '' }"
  @if(in_array($editorSection, ['upsell', 'cross_sell'], true)) x-init="$nextTick(() => $refs.{{ $editorSection }}.focus())" @endif
  class="fixed inset-0 z-[1000] flex items-start justify-center overflow-y-auto bg-black/50 px-3 pb-3 pt-20 sm:px-4 sm:pb-4" wire:click.self="$set('showForm', false)"><div class="box flex max-h-[calc(100dvh-6rem)] w-full max-w-5xl flex-col overflow-hidden !mb-0"><div class="box-header z-10 flex shrink-0 items-center justify-between gap-4 border-b border-defaultborder bg-white dark:bg-bodybg"><h3 class="box-title !mb-0">{{ $editingId ? __('menu.products.edit_product') : __('menu.products.new_product') }}</h3><x-manage-icon-action :action="$iconActions['close']" wire:click="$set('showForm', false)" class="ti-btn-light ms-auto shrink-0 !mb-0" /></div>
  <div class="flex shrink-0 gap-6 overflow-x-auto border-b px-5"><button type="button" @click="tab='info'" :class="tab==='info'?'text-primary border-primary':'text-textmuted border-transparent'" class="whitespace-nowrap border-b-2 py-3">{{ __('menu.products.information') }}</button><button type="button" @click="tab='recipe'" :class="tab==='recipe'?'text-primary border-primary':'text-textmuted border-transparent'" class="whitespace-nowrap border-b-2 py-3">{{ __('menu.products.ingredients_and_allergens') }}</button><button type="button" @click="tab='selling'" :class="tab==='selling'?'text-primary border-primary':'text-textmuted border-transparent'" class="whitespace-nowrap border-b-2 py-3">{{ __('menu.products.upsell_and_cross_sell') }}</button><button type="button" @click="tab='tags'" :class="tab==='tags'?'text-primary border-primary':'text-textmuted border-transparent'" class="whitespace-nowrap border-b-2 py-3">{{ __('menu.products.tags') }}</button></div>
  <form wire:submit="save" class="flex min-h-0 flex-1 flex-col"><div class="box-body min-h-0 flex-1 overflow-y-auto overscroll-contain"><div x-show="tab==='info'" class="space-y-5">
   <section>
    <h4 class="mb-3 font-semibold">{{ __('menu.common.name_and_description') }}</h4>
    <div class="-mx-1 overflow-x-auto px-1"><nav role="tablist" aria-label="{{ __('menu.products.product_languages') }}" class="--prevent-on-load-init flex min-w-max gap-2 rounded-xl border border-defaultborder bg-defaultbackground p-1">
     @foreach($languageMeta as $language => $meta)
      <button type="button" role="tab" :aria-selected="activeLanguage === '{{ $language }}'" @click="activeLanguage = '{{ $language }}'" class="ti-btn !mb-0 inline-flex items-center justify-center gap-2 rounded-lg !px-4 !py-2 text-sm font-semibold transition" :class="activeLanguage === '{{ $language }}' ? 'ti-btn-primary-full shadow-sm' : 'ti-btn-light text-defaulttextcolor'"><x-language-label :meta="$meta" /></button>
     @endforeach
    </nav></div>
    <div class="mt-3 rounded border border-defaultborder bg-defaultbackground p-4">
     @foreach($languageMeta as $language => $meta)
<section x-cloak x-show="activeLanguage === '{{ $language }}'" x-transition.opacity role="tabpanel" class="grid grid-cols-1 gap-4 md:grid-cols-2"><div><label for="product-name-{{ $language }}" class="mb-2 block text-sm font-medium">{{ __('menu.common.name') }}</label><input id="product-name-{{ $language }}" wire:model="name.{{ $language }}" class="form-control">@error('name.'.$language)<span class="mt-1 block text-xs text-danger">{{ $message }}</span>@enderror</div><div><label for="product-description-{{ $language }}" class="mb-2 block text-sm font-medium">{{ __('menu.common.description') }}</label><textarea id="product-description-{{ $language }}" wire:model="description.{{ $language }}" rows="2" class="form-control"></textarea></div></section>
@endforeach
    </div>
   </section>
   <section class="grid grid-cols-1 gap-4 border-t border-defaultborder pt-4 md:grid-cols-[12rem_minmax(0,1fr)]"><div>@if($image)<img src="{{ $image->temporaryUrl() }}" alt="{{ __('menu.products.product_preview') }}" class="h-32 w-full rounded-lg object-cover">@elseif($existingImagePath)<img src="{{ Storage::url($existingImagePath) }}" alt="{{ __('menu.products.product_image') }}" class="h-32 w-full rounded-lg object-cover">@else<div class="grid h-32 place-items-center rounded-lg border border-dashed border-defaultborder bg-light text-center text-xs text-textmuted"><i class="las la-image mb-1 block text-3xl"></i>{{ __('menu.common.no_image') }}</div>@endif</div><div><label for="product-image" class="mb-2 block text-sm font-medium">{{ __('menu.products.product_image') }}</label><input id="product-image" wire:model="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-control"><p class="mt-2 text-xs text-textmuted">{{ __('menu.products.jpg_png_or_webp_maximum_5_mb_recommended_landscape_4') }}</p>@error('image')<span class="mt-1 block text-xs text-danger">{{ $message }}</span>@enderror<div wire:loading wire:target="image" class="mt-2 text-xs text-primary">{{ __('menu.products.loading_preview') }}</div>@if($existingImagePath || $image)<button type="button" wire:click="removeImage" class="ti-btn ti-btn-light mt-3 !mb-0 !text-danger">{{ __('menu.common.remove_image') }}</button>@endif</div></section>
   <section class="grid grid-cols-1 gap-4 border-t border-defaultborder pt-4 md:grid-cols-3"><div><label for="product-price" class="mb-2 block text-sm font-medium">{{ __('menu.products.price') }}</label><div class="input-group"><span class="input-group-text">€</span><input id="product-price" wire:model="price" type="number" min="0" step=".01" class="form-control"></div></div><div><label for="product-department" class="mb-2 block text-sm font-medium">{{ __('menu.products.department') }}</label><select id="product-department" wire:model="departmentId" class="form-control"><option value="">{{ __('menu.products.none') }}</option>@foreach($departments as $department)<option value="{{ $department->id }}">{{ $department->translatedName() }}</option>@endforeach</select></div><div><label for="product-vat" class="mb-2 block text-sm font-medium">{{ __('menu.products.vat') }}</label><input id="product-vat" wire:model="vat" type="number" min="0" max="100" class="form-control"></div></section>
   <section class="flex flex-col gap-3 border-t border-defaultborder pt-4 md:flex-row md:flex-nowrap"><label class="flex min-w-0 cursor-pointer items-center gap-3 rounded border border-defaultborder p-3 md:w-1/2"><input wire:model="isActive" type="checkbox" class="ti-switch shrink-0"><span class="font-medium">{{ __('menu.products.available') }}</span></label><label class="flex min-w-0 cursor-pointer items-center gap-3 rounded border border-defaultborder p-3 md:w-1/2"><input wire:model="disallowTakeaway" type="checkbox" class="ti-switch shrink-0"><span class="font-medium">{{ __('menu.products.exclude_from_takeaway') }}</span></label></section>
  </div>
   <div x-show="tab==='recipe'" x-cloak><div class="mb-5"><label class="form-label">{{ __('menu.products.create_an_ingredient_without_leaving_the_product') }}</label><div class="flex mt-2 gap-2"><input x-model="quickIngredient" class="form-control" placeholder="{{ __('menu.common.ingredient_name') }}"><button type="button" class="ti-btn ti-btn-light" @click="$wire.quickIngredient(quickIngredient); quickIngredient=''"><i class="las la-plus" aria-hidden="true"></i> {{ __('menu.products.create_and_link') }}</button></div></div><div class="grid md:grid-cols-2 gap-3">@foreach($ingredients as $ingredient)<label class="border rounded p-3 flex items-center gap-3"><input type="checkbox" @checked(array_key_exists($ingredient->id,$ingredientQuantities)) x-on:change="$event.target.checked ? $wire.set('ingredientQuantities.{{ $ingredient->id }}', 1) : $wire.set('ingredientQuantities.{{ $ingredient->id }}', null)"><span class="flex-1">{{ $ingredient->translatedName() }}</span><input wire:model="ingredientQuantities.{{ $ingredient->id }}" type="number" step=".001" class="form-control !w-24" placeholder="{{ __('menu.products.qty') }}"><small>{{ $ingredient->unit }}</small></label>@endforeach</div><h6 class="mt-6 mb-3 font-semibold">{{ __('menu.products.allergens') }}</h6><div class="grid md:grid-cols-3 gap-2">@foreach(__('menu.allergens', [], 'it') as $code => $allergen)<label class="border rounded p-2"><input wire:model="allergens" value="{{ $allergen }}" type="checkbox"> <span class="capitalize">{{ __('menu.allergens.'.$code) }}</span></label>@endforeach</div></div>
   <div x-show="tab==='selling'" x-cloak class="grid md:grid-cols-2 gap-5"><div class="border border-warning/30 bg-warning/5 rounded p-4"><h5 class="font-semibold"><i class="las la-arrow-up" aria-hidden="true"></i> {{ __('menu.products.upsell') }}</h5><p class="text-xs text-textmuted mb-3">{{ __('menu.products.a_higher_value_version_or_alternative') }}</p><select wire:model="upsellIds" x-ref="upsell" aria-label="{{ __('menu.products.upsell') }}" multiple class="form-control min-h-40">@foreach($recommendableProducts as $candidate)<option value="{{ $candidate->id }}">{{ $candidate->translatedName() }} · {{ Number::currency($candidate->price,'EUR',app()->getLocale()) }}</option>@endforeach</select></div><div class="border border-primary/30 bg-primary/5 rounded p-4"><h5 class="font-semibold"><i class="las la-plus" aria-hidden="true"></i> {{ __('menu.products.cross_sell') }}</h5><p class="text-xs text-textmuted mb-3">{{ __('menu.products.complementary_products_to_suggest_after_adding') }}</p><select wire:model="crossSellIds" x-ref="cross_sell" aria-label="{{ __('menu.products.cross_sell') }}" multiple class="form-control min-h-40">@foreach($recommendableProducts as $candidate)<option value="{{ $candidate->id }}">{{ $candidate->translatedName() }} · {{ Number::currency($candidate->price,'EUR',app()->getLocale()) }}</option>@endforeach</select></div></div>
   <div x-show="tab==='tags'" x-cloak class="space-y-5">
    <fieldset>
     <legend class="mb-2 font-semibold">{{ __('menu.products.available_tags') }}</legend>
     <p class="mb-3 text-sm text-textmuted">{{ __('menu.products.tag_assignment_help') }}</p>
     <div class="grid gap-2 md:grid-cols-2">
      @forelse($tags as $tag)
       <label wire:key="product-tag-{{ $tag->id }}" class="flex items-center gap-2 rounded border border-defaultborder p-3">
        <input type="checkbox" wire:model="tagIds" value="{{ $tag->id }}">
        <span>{{ $tag->translatedLabel(app()->getLocale()) }}</span>
       </label>
      @empty
       <p class="text-sm text-textmuted">{{ __('menu.products.no_tags') }}</p>
      @endforelse
     </div>
     @error('tagIds')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
     @error('tagIds.*')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
    </fieldset>
    @if($badgeCategories->isNotEmpty())
     <fieldset class="space-y-2 border-t border-defaultborder pt-4">
      <legend class="font-semibold">{{ __('menu.products.tag_placement') }}</legend>
      @foreach($badgeCategories as $category)
       @php
        $labels = is_array($category->pivot->badge) ? $category->pivot->badge : json_decode($category->pivot->badge, true);
        $currentLabel = $labels[app()->getLocale()] ?? $labels['it'] ?? array_values((array) $labels)[0] ?? '';
       @endphp
       <label class="block text-sm" wire:key="category-tag-{{ $category->id }}">
        <span class="form-label">{{ $category->menu->translatedName() }} · {{ $category->translatedName() }}</span>
        <select wire:model="placementTagChanges.{{ $category->id }}" class="form-control">
         <option value="keep">{{ $currentLabel !== '' ? $currentLabel : __('menu.products.none') }}</option>
         @if($currentLabel !== '')
          <option value="remove">{{ __('menu.products.remove_tag') }}</option>
         @endif
         @foreach($tags as $tag)
          <option value="{{ $tag->id }}">{{ $tag->translatedLabel(app()->getLocale()) }}</option>
         @endforeach
        </select>
       </label>
      @endforeach
      @error('placementTagChanges')<p class="text-sm text-danger">{{ $message }}</p>@enderror
     @error('placementTagChanges.*')<p class="text-sm text-danger">{{ $message }}</p>@enderror
     </fieldset>
    @endif
    <details x-data="{ expanded: false }" :open="expanded" @toggle="expanded = $el.open" class="rounded border border-defaultborder p-4">
     <summary class="cursor-pointer font-semibold">{{ __('menu.products.new_tag') }}</summary>
     <div class="mt-3 grid gap-3 md:grid-cols-2">
      @foreach($languageMeta as $language => $meta)
       <label class="block">
        <x-language-label :meta="$meta" />
        <input wire:model="newTagLabels.{{ $language }}" @keydown.enter.prevent="$wire.createTag()" class="form-control mt-1" maxlength="60">
        @error('newTagLabels.'.$language)<span class="text-sm text-danger">{{ $message }}</span>@enderror
       </label>
      @endforeach
     </div>
     @error('newTagLabels')<p class="text-sm text-danger">{{ $message }}</p>@enderror
     <button type="button" wire:click="createTag" class="ti-btn ti-btn-light mt-3 !mb-0">{{ __('menu.products.create_tag') }}</button>
    </details>
   </div>
  </div><div class="box-footer z-10 flex shrink-0 justify-end gap-2 border-t border-defaultborder bg-white dark:bg-bodybg"><button type="button" wire:click="$set('showForm', false)" class="ti-btn ti-btn-light !mb-0">{{ __('menu.common.cancel') }}</button><button class="ti-btn ti-btn-primary-full !mb-0">{{ __('menu.products.save_product') }}</button></div></form>
 </div></div>@endif
 </div></div>
