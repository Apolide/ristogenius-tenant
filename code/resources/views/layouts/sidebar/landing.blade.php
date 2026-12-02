@php($landingHomeUrl = '/'.app()->getLocale())

<header class="app-header">

    <div class="main-header-container container-fluid">

        <div class="header-content-left">

            <div class="header-element">
                <div class="horizontal-logo">
                    <a href="{{ $landingHomeUrl }}" class="header-logo">
                        <img src="/assets/ristora/logos/symbol-primary.svg" alt="Ristora.app" class="toggle-logo">
                        <img src="/assets/ristora/logos/symbol-on-dark.svg" alt="Ristora.app" class="toggle-dark">
                    </a>
                </div>
            </div>

            <div class="header-element">
                <a aria-label="anchor" href="javascript:void(0);" class="sidemenu-toggle header-link">
                    <span class="open-toggle">
                        <i class="ri-menu-3-line text-xl"></i>
                    </span>
                </a>
            </div>

        </div>

        <div class="header-content-right">

            <div class="header-element !items-center">
                <div class="lg:hidden block">
                    <a href="{{ $landingHomeUrl }}#contact" class="ti-btn ti-btn-primary !m-0">
                        {{ __('website/landing.contact-us') }}
                    </a>
                </div>

                <div class="ml-2 block">
                    <select
                        id="locale-mobile"
                        onchange="window.location.href=this.value"
                        class="appearance-none rounded-lg border border-gray-300 px-5 py-2 pr-8 text-sm focus:border-gray-500 focus:outline-none"
                        aria-label="Select language"
                    >
                        <option value="/it" {{ app()->getLocale() === 'it' ? 'selected' : '' }}>
                            🇮🇹 It
                        </option>
                        <option value="{{ route('welcome-home', ['locale' => 'en']) }}" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>
                            🇬🇧 En
                        </option>
                        <option value="{{ route('welcome-home', ['locale' => 'de']) }}" {{ app()->getLocale() === 'de' ? 'selected' : '' }}>
                            🇩🇪 De
                        </option>
                    </select>
                </div>
            </div>


        </div>

    </div>

</header>

<aside class="app-sidebar sticky !top-0" id="sidebar">
    <div class="container-xl !p-0">
        <div class="main-sidebar">
            <nav class="main-menu-container nav nav-pills flex-column sub-open">
                <div class="landing-logo-container my-auto hidden lg:block">
                    <div class="responsive-logo">
                        <a class="responsive-logo-light" href="{{ $landingHomeUrl }}" aria-label="Ristora.app"><img src="/assets/ristora/logos/logo-primary.svg" alt="Ristora.app"></a>
                        <a class="responsive-logo-dark" href="{{ $landingHomeUrl }}" aria-label="Ristora.app"><img src="/assets/ristora/logos/logo-on-dark.svg" alt="Ristora.app"></a>
                    </div>
                </div>
                <div class="slide-left hidden" id="slide-left">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                        <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                    </svg>
                </div>
                <ul class="main-menu">
                    <li class="slide">
                        <a class="side-menu__item" href="{{ $landingHomeUrl }}">
                            <span class="side-menu__label">Home</span>
                        </a>
                    </li>
                    <li class="slide">
                        <a href="{{ __('website/landing.features-url') }}" class="side-menu__item">
                            <span class="side-menu__label">{{ __('website/landing.features') }}</span>
                        </a>
                    </li>
                    @if(app()->getLocale() === 'it')
                    <li class="slide has-sub open">
                        <a href="javascript:void(0);" class="side-menu__item">
                            <span class="side-menu__label me-2">Video</span>
                            <i class="fe fe-chevron-right side-menu__angle op-8"></i>
                        </a>
                        <ul class="slide-menu child1 active" data-popper-placement="bottom"
                            style="position: relative; left: 0px; top: 0px; margin: 0px; box-sizing: border-box; transform: translate3d(410.5px, 39px, 0px); display: block;">
                            <li class="slide">
                                <a href="/prenotazioni-ristoranti" class="side-menu__item">{{ __('website/landing.reservations') }}</a>
                            </li>
                            <li class="slide">
                                <a href="/marketing-ristoranti" class="side-menu__item">Marketing</a>
                            </li>
    
                        </ul>
                    </li>
                    @endif
                    <li class="slide">
                        <a href="{{ $landingHomeUrl }}#faq" class="side-menu__item">
                            <span class="side-menu__label">FAQ</span>
                        </a>
                    </li>
                    <li class="slide">
                        <a href="{{ $landingHomeUrl }}#contact" class="side-menu__item">
                            <span class="side-menu__label">{{ __('website/landing.contacts') }}</span>
                        </a>
                    </li>
                    <li class="slide">
                        <a href="{{ route('login') }}" class="side-menu__item">
                            <span class="side-menu__label">{{ __('website/landing.user-area') }}</span>
                        </a>
                    </li>
                </ul>

                <div class="slide-right hidden" id="slide-right">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                        <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z">
                        </path>
                    </svg>
                </div>
                <div class="lg:flex hidden space-x-2 rtl:space-x-reverse">
                    <a href="{{ $landingHomeUrl }}#contact" class="ti-btn w-[6.375rem] ti-btn-primary-full m-0 p-2">{{ __('website/landing.contact-us') }}</a>
                </div>

                <select
                    id="locale"
                    onchange="window.location.href=this.value"
                    class="appearance-none rounded-lg border border-gray-300 px-5 py-2 pr-8 text-sm focus:border-gray-500 focus:outline-none hidden sm:block md:block"
                    aria-label="Select language"
                >
                    <option value="/it" {{ app()->getLocale() === 'it' ? 'selected' : '' }}>
                        🇮🇹 It
                    </option>
                    <option value="{{ route('welcome-home', ['locale' => 'en']) }}" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>
                        🇬🇧 En
                    </option>
                    <option value="{{ route('welcome-home', ['locale' => 'de']) }}" {{ app()->getLocale() === 'de' ? 'selected' : '' }}>
                        🇩🇪 De
                    </option>
                </select>

            </nav>

        </div>
    </div>
</aside>
