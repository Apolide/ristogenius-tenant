@props(['wireModel' => null, 'action'])
@if(config('services.turnstile.enabled') && config('services.turnstile.site_key'))
    <div wire:ignore class="turnstile-field" data-turnstile-widget data-sitekey="{{ config('services.turnstile.site_key') }}" data-action="{{ $action }}" @if($wireModel) data-wire-model="{{ $wireModel }}" @endif></div>
    @error('turnstile')<p class="mt-2 text-sm text-danger" role="alert">{{ $message }}</p>@enderror
@endif
