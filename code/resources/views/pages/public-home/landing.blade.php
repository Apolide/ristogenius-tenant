@php
    $currentLocale = app()->getLocale();
    $locales = [
        'it' => ['short' => 'IT', 'label' => 'Italiano'],
        'en' => ['short' => 'EN', 'label' => 'English'],
        'de' => ['short' => 'DE', 'label' => 'Deutsch'],
        'gr' => ['short' => 'GR', 'label' => 'Ελληνικά'],
    ];
    $features = [
        //['key' => 'ai', 'tone' => 'violet', 'path' => 'M12 3l1.35 4.15L17.5 8.5l-4.15 1.35L12 14l-1.35-4.15L6.5 8.5l4.15-1.35L12 3Zm6 10 .8 2.2L21 16l-2.2.8L18 19l-.8-2.2L15 16l2.2-.8L18 13ZM5 14l.95 2.55L8.5 17.5l-2.55.95L5 21l-.95-2.55-2.55-.95 2.55-.95L5 14Z'],
        ['key' => 'customers', 'tone' => 'blue', 'path' => 'M16 20v-1.7a4.3 4.3 0 0 0-4.3-4.3H6.3A4.3 4.3 0 0 0 2 18.3V20m7-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm13 10v-1.7a4.3 4.3 0 0 0-3.2-4.15M16.2 2.15a4 4 0 0 1 0 7.7'],
        ['key' => 'bookings', 'tone' => 'aqua', 'path' => 'M7 3v3m10-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Zm3 8 2 2 5-5'],
        //['key' => 'phone', 'tone' => 'coral', 'path' => 'M6.6 2h3l1.5 5-2.2 1.7a15.8 15.8 0 0 0 6.4 6.4l1.7-2.2 5 1.5v3c0 2.1-1.7 3.8-3.8 3.6C9.9 20.3 3.7 14.1 3 5.8 2.8 3.7 4.5 2 6.6 2Z'],
        //['key' => 'shopping', 'tone' => 'gold', 'path' => 'M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 2-1.6L21 7H6m4 13a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm9 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z'],
        //['key' => 'calendar', 'tone' => 'blue', 'path' => 'M7 2v3m10-3v3M4 8h16M5 4h14a1 1 0 0 1 1 1v16H4V5a1 1 0 0 1 1-1Zm5 9 2 2 4-4'],
        //['key' => 'time', 'tone' => 'coral', 'path' => 'M12 22a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0-14v5l3 2M9 2h6'],
        //['key' => 'shifts', 'tone' => 'slate', 'path' => 'M4 5h16v15H4V5Zm0 5h16M8 2v6m8-6v6M8 14h3m2 0h3m-8 3h3'],
        ['key' => 'pos', 'tone' => 'violet', 'path' => 'M4 3h16v18H4V3Zm3 3h10v4H7V6Zm0 8h2m3 0h2m3 0h1m-11 3h2m3 0h2m3 0h1'],
        ['key' => 'fiscal', 'tone' => 'slate', 'path' => 'M5 3h14v18l-2-1.5-2 1.5-2-1.5-2 1.5-2-1.5L5 21V3Zm4 5h6m-6 4h6m-6 4h4'],
        ['key' => 'statistics', 'tone' => 'blue', 'path' => 'M4 20V10m5 10V4m6 16v-7m5 7V7M2 20h20'],
        ['key' => 'customer_orders', 'tone' => 'aqua', 'path' => 'M8 2h8a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm2 4h4m-5 5h6m-6 4h4m-2 4h2'],
        ['key' => 'kds', 'tone' => 'blue', 'path' => 'M3 4h18v13H3V4Zm6 17h6m-3-4v4M7 8h4m-4 4h7m3-4h1m-1 4h1'],
        ['key' => 'rooms', 'tone' => 'gold', 'path' => 'M3 4h8v7H3V4Zm10 0h8v7h-8V4ZM3 13h8v7H3v-7Zm10 0h8v7h-8v-7Z'],
        ['key' => 'takeaway', 'tone' => 'coral', 'path' => 'M5 8h14l-1 13H6L5 8Zm3 0a4 4 0 0 1 8 0M9 13h6'],
        ['key' => 'loyalty', 'tone' => 'violet', 'path' => 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z'],
        ['key' => 'surveys', 'tone' => 'aqua', 'path' => 'M8 3h8l1 3h3v15H4V6h3l1-3Zm0 3h8M8 11l1.5 1.5L12 10m2 2h3m-9 5 1.5 1.5L12 16m2 2h3'],
        ['key' => 'gift', 'tone' => 'gold', 'path' => 'M3 10h18v11H3V10Zm-1-4h20v4H2V6Zm10 0v15M7.5 6C5 6 4 4.8 4 3.5S5.2 1 6.5 1C9 1 12 6 12 6m4.5 0C19 6 20 4.8 20 3.5S18.8 1 17.5 1C15 1 12 6 12 6'],
    ];
@endphp

<header class="ph-header">
    <div class="ph-shell ph-nav">
        <img class="ph-logo" src="/assets/ristora/logos/logo-primary.svg" alt="Ristora.app">
        <nav class="ph-languages" aria-label="{{ __('public_home.language_label') }}">
            @foreach ($locales as $locale => $meta)
                <a href="/{{ $locale }}" hreflang="{{ $locale === 'gr' ? 'el' : $locale }}" lang="{{ $locale === 'gr' ? 'el' : $locale }}" class="{{ $currentLocale === $locale ? 'is-active' : '' }}" @if ($currentLocale === $locale) aria-current="page" @endif>
                    <span class="ph-language-full">{{ $meta['label'] }}</span>
                    <span class="ph-language-short">{{ $meta['short'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>
</header>

<main>
    <section class="ph-hero">
        <div class="ph-hero-glow ph-hero-glow-one"></div>
        <div class="ph-hero-glow ph-hero-glow-two"></div>
        <div class="ph-shell ph-hero-grid">
            <div class="ph-hero-copy">
                <p class="ph-kicker"><span></span>{{ __('public_home.hero.kicker') }}</p>
                <h1>{{ __('public_home.hero.title_start') }} <em>{{ __('public_home.hero.title_accent') }}</em></h1>
                <p class="ph-hero-lead">{{ __('public_home.hero.description') }}</p>
                <div class="ph-proof" aria-label="{{ __('public_home.hero.proof_label') }}">
                    <span><i>✓</i>{{ __('public_home.hero.proof_control') }}</span>
                    <span><i>✓</i>{{ __('public_home.hero.proof_time') }}</span>
                    <span><i>✓</i>{{ __('public_home.hero.proof_guests') }}</span>
                </div>
            </div>

            <div class="ph-dashboard" aria-label="{{ __('public_home.preview.label') }}">
                <div class="ph-dashboard-top">
                    <div>
                        <span class="ph-dashboard-eyebrow">{{ __('public_home.preview.today') }}</span>
                        <strong>{{ __('public_home.preview.restaurant') }}</strong>
                    </div>
                    <span class="ph-live"><i></i>{{ __('public_home.preview.active') }}</span>
                </div>
                <div class="ph-dashboard-total">
                    <strong>78</strong>
                    <div>
                        <span>{{ __('public_home.preview.bookings') }}</span>
                        <small>↗ {{ __('public_home.preview.growth') }}</small>
                    </div>
                </div>
                <svg class="ph-chart" viewBox="0 0 520 160" role="img" aria-label="{{ __('public_home.preview.chart') }}">
                    <defs>
                        <linearGradient id="public-home-chart" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#8ee8d2" stop-opacity=".42"/>
                            <stop offset="1" stop-color="#8ee8d2" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M0 148V126L56 116 112 128 168 92 224 99 280 69 336 85 392 42 448 57 520 18V148Z" fill="url(#public-home-chart)"/>
                    <path d="M0 126 56 116 112 128 168 92 224 99 280 69 336 85 392 42 448 57 520 18" fill="none" stroke="#2ec4a6" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="ph-dashboard-tags">
                    <span>{{ __('public_home.preview.tag_bookings') }}</span>
                    <span>{{ __('public_home.preview.tag_rooms') }}</span>
                    <span>{{ __('public_home.preview.tag_marketing') }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="ph-features" id="features">
        <div class="ph-shell">
            <div class="ph-section-heading">
                <div>
                    <p class="ph-kicker"><span></span>{{ __('public_home.features_kicker') }}</p>
                    <h2>{{ __('public_home.features_title') }}</h2>
                </div>
                <p>{{ __('public_home.features_intro') }}</p>
            </div>
            <div class="ph-feature-grid">
                @foreach ($features as $feature)
                    <article class="ph-feature-card ph-tone-{{ $feature['tone'] }}">
                        <div class="ph-feature-head">
                            <span class="ph-feature-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="{{ $feature['path'] }}"/></svg>
                            </span>
                            <h3>{{ __('public_home.features.'.$feature['key'].'.title') }}</h3>
                        </div>
                        <p>{{ __('public_home.features.'.$feature['key'].'.description') }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ph-seo">
        <div class="ph-shell ph-seo-layout">
            <div class="ph-seo-title">
                <p class="ph-kicker ph-kicker-light"><span></span>{{ __('public_home.seo.kicker') }}</p>
                <h2>{{ __('public_home.seo.title') }}</h2>
                <p>{{ __('public_home.seo.lead') }}</p>
            </div>
            <div class="ph-seo-copy">
                <section>
                    <h3>{{ __('public_home.seo.operations_title') }}</h3>
                    <p>{{ __('public_home.seo.operations_text') }}</p>
                </section>
                <section>
                    <h3>{{ __('public_home.seo.relationship_title') }}</h3>
                    <p>{{ __('public_home.seo.relationship_text') }}</p>
                </section>
                <section>
                    <h3>{{ __('public_home.seo.control_title') }}</h3>
                    <p>{{ __('public_home.seo.control_text') }}</p>
                </section>
            </div>
        </div>
    </section>
</main>

<footer class="ph-footer">
    <div class="ph-shell">
        <img src="/assets/ristora/logos/logo-primary.svg" alt="Ristora.app">
        <p><a href="{{ route('contact.show', $currentLocale) }}">{{ __('public_contact.footer_link') }}</a> · {{ __('public_home.footer') }}</p>
    </div>
</footer>
