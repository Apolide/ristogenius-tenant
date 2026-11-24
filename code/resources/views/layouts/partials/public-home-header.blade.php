@php
    $locale = app()->getLocale();
    $onContactPage = request()->routeIs('contact.show');
    $languages = array_intersect_key(config('locales'), array_flip(['it', 'en', 'de', 'gr']));
@endphp

<header class="ph-header">
    <div class="ph-shell ph-nav">
        <a href="{{ route('public-home.'.$locale) }}">
            <img class="ph-logo" src="/assets/ristora/logos/logo-primary.svg" alt="Ristora.app">
        </a>
        <nav class="ph-nav-actions">
            <select class="ph-language-select ph-language-select--full" aria-label="{{ __('public_home.language_label') }}"
                    onchange="window.location.assign(this.value)">
                @foreach ($languages as $code => $language)
                    <option value="{{ $onContactPage ? route('contact.show', $code) : route('public-home.'.$code) }}"
                            lang="{{ $code === 'gr' ? 'el' : $code }}" @selected($locale === $code)>
                        {{ $language['flag'] }} {{ $language['label'] }}
                    </option>
                @endforeach
            </select>
            <select class="ph-language-select ph-language-select--compact" aria-label="{{ __('public_home.language_label') }}"
                    onchange="window.location.assign(this.value)">
                @foreach ($languages as $code => $language)
                    <option value="{{ $onContactPage ? route('contact.show', $code) : route('public-home.'.$code) }}"
                            lang="{{ $code === 'gr' ? 'el' : $code }}" @selected($locale === $code)>
                        {{ $language['flag'] }}
                    </option>
                @endforeach
            </select>
            <a href="{{ route('contact.show', $locale) }}" class="ph-contact-button"
               @if ($onContactPage) aria-current="page" @endif>{{ __('public_contact.nav_link') }}</a>
        </nav>
    </div>
</header>
