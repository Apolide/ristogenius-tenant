@props(['action', 'href' => null, 'description' => null])

@php
    [$icon, $labelKey] = $action;
    $label = __($labelKey);
    $description ??= $label;
@endphp

@if ($href !== null)
    <a href="{{ $href }}" {{ $attributes->class(['ti-btn ti-btn-icon manage-icon-action']) }}
        title="{{ $description }}" aria-label="{{ $description }}">
        <i class="las {{ $icon }}" aria-hidden="true"></i>
        <span class="manage-icon-label">{{ $label }}</span>
    </a>
@else
    <button type="button" {{ $attributes->class(['ti-btn ti-btn-icon manage-icon-action']) }}
        title="{{ $description }}" aria-label="{{ $description }}">
        <i class="las {{ $icon }}" aria-hidden="true"></i>
        <span class="manage-icon-label">{{ $label }}</span>
    </button>
@endif
