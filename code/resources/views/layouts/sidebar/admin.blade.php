<ul class="main-menu" style="margin-left: 0px; margin-right: 0px;">



    <li class="slide__category"><span class="category-name">{{ __('sidebar.categories.bookings') }}</span></li>
    <li class="slide">
        <a href="/manage/bookings" class="side-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857z"></path>
                <path
                      d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2">
                </path>
            </svg>
            <span class="side-menu__label">{{ __('sidebar.bookings') }}</span>
        </a>
    </li>
    <li class="slide">
        <a href="/manage/bookings/rooms" class="side-menu__item">


            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                <path d="M0 0h24v24H0V0z" fill="none"></path>
                <path d="M5 5h4v6H5zm10 8h4v6h-4zM5 17h4v2H5zM15 5h4v2h-4z" opacity=".3"></path>
                <path d="M3 13h8V3H3v10zm2-8h4v6H5V5zm8 16h8V11h-8v10zm2-8h4v6h-4v-6zM13 3v6h8V3h-8zm6 4h-4V5h4v2zM3 21h8v-6H3v6zm2-4h4v2H5v-2z"></path>
            </svg>
            <span class="side-menu__label">{{ __('sidebar.dining_room') }}</span>
        </a>
    </li>

    <li class="slide">
        <a href="{{ route('customers-orders.index') }}" class="side-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                <path
                      d="M12.5 4H11V3.5A3.5 3.5 0 0 0 4 3.5V4H2.5A1.5 1.5 0 0 0 1 5.5v7A1.5 1.5 0 0 0 2.5 14h10a1.5 1.5 0 0 0 1.5-1.5v-7A1.5 1.5 0 0 0 12.5 4M5 3.5a2.5 2.5 0 0 1 5 0V4H5zM13 12.5a.5.5 0 0 1-.5.5h-10a.5.5 0 0 1-.5-.5v-7a.5.5 0 0 1 .5-.5H4v1a.5.5 0 0 0 1 0V5h5v1a.5.5 0 0 0 1 0V5h1.5a.5.5 0 0 1 .5.5z">
                </path>
                <path d="M5.5 8a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1zm.5 2a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1z"></path>
            </svg>
            <span class="side-menu__label">{{ __('personnel.features.customer_orders') }}</span>
        </a>
    </li>


    <li class="slide">
        <a href="/manage/orders" class="side-menu__item">


            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                <path d="M4 1A2 2 0 0 0 2 3v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V5.5L10.5 1zm6 1.5L13 5h-2a1 1 0 0 1-1-1zM4 2h5v2a2 2 0 0 0 2 2h2v7a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1"></path>
                <path d="M5 7.5A.5.5 0 0 1 5.5 7h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0 2A.5.5 0 0 1 5.5 9h5a.5.5 0 0 1 0 1h-5A.5.5 0 0 1 5 9.5m0 2a.5.5 0 0 1 .5-.5H8a.5.5 0 0 1 0 1H5.5a.5.5 0 0 1-.5-.5"></path>
            </svg>
            <span class="side-menu__label">{{ __('sidebar.orders') }}</span>
        </a>
    </li>

    <li class="slide">
        <a href="/manage/cash-desk" class="side-menu__item">


            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                <path
                      d="M4 1a2 2 0 0 0-2 2v2.5A2.5 2.5 0 0 0 1 7.5V13a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7.5A2.5 2.5 0 0 0 14 5.5V3a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v2H3V3a1 1 0 0 1 1-1m-1 4h10a1.5 1.5 0 0 1 1.5 1.5V13a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7.5A1.5 1.5 0 0 1 3 6">
                </path>
                <path
                      d="M4 3.5A.5.5 0 0 1 4.5 3h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5m6 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5M4.5 8A.5.5 0 0 0 4 8.5v3a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5zm0 4.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1z">
                </path>
            </svg>
            <span class="side-menu__label">{{ __('sidebar.cash_desk') }}</span>
        </a>
    </li>
    @if(auth()->user()?->can(\App\Services\Personnel\PersonnelPermissionsService::KDS))
    <li class="slide"><a href="{{ route('kds.index') }}" class="side-menu__item"><i class="ri-restaurant-line side-menu__icon"></i><span class="side-menu__label">{{ __('sidebar.kds') }}</span></a></li>
    @endif
    {{-- --}}





    <li class="slide__category"><span class="category-name">{{ __('sidebar.categories.management') }}</span></li>

    <li class="slide">
        <a href="/manage/customers" class="side-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" fill="currentColor" viewBox="0 0 16 16">
                <path
                      d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4">
                </path>
            </svg>
            <span class="side-menu__label">{{ __('sidebar.customers') }}</span>
        </a>
    </li>



{{--
    <li class="slide has-sub {{ request()->routeIs('menu.*') && ! request()->routeIs('menu.public') ? 'open active' : '' }}">
        <a href="javascript:void(0);" class="side-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                <path d="M2 1h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2m0 1a1 1 0 0 0-1 1v2h14V3a1 1 0 0 0-1-1zm13 4H1v7a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1z"></path>
                <path d="M4.5 8a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 1 0v-3A.5.5 0 0 0 4.5 8m3 1a.5.5 0 0 0-.5.5v2a.5.5 0 0 0 1 0v-2A.5.5 0 0 0 7.5 9m3-2a.5.5 0 0 0-.5.5v4a.5.5 0 0 0 1 0v-4a.5.5 0 0 0-.5-.5"></path>
                <path
                      d="M11.97 2.72a.75.75 0 0 1 1.06 0l.25.25.35-.07a.75.75 0 0 1 .88.88l-.07.35.25.25a.75.75 0 0 1 0 1.06l-.25.25.07.35a.75.75 0 0 1-.88.88l-.35-.07-.25.25a.75.75 0 0 1-1.06 0l-.25-.25-.35.07a.75.75 0 0 1-.88-.88l.07-.35-.25-.25a.75.75 0 0 1 0-1.06l.25-.25-.07-.35a.75.75 0 0 1 .88-.88l.35.07z">
                </path>
            </svg>
            <span class="side-menu__label">Gestione</span>
            <i class="fe fe-chevron-right side-menu__angle"></i>
        </a>
        <ul class="slide-menu child1" data-popper-placement="bottom" style="position: relative; left: 0px; top: 0px; margin: 0px; transform: translate3d(239.143px, 444px, 0px);" data-popper-reference-hidden=""
            data-popper-escaped="">

            <li class="slide">
                <a href="/manage/notifications" class="side-menu__item">
                    <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                              d="M6 2a.5.5 0 0 1 .47.33L10 12.036l1.53-4.208A.5.5 0 0 1 12 7.5h3.5a.5.5 0 0 1 0 1h-3.15l-1.88 5.17a.5.5 0 0 1-.94 0L6 3.964 4.47 8.171A.5.5 0 0 1 4 8.5H.5a.5.5 0 0 1 0-1h3.15l1.88-5.17A.5.5 0 0 1 6 2">
                        </path>
                    </svg>
                    <span class="side-menu__label">Operations</span>
                </a>
            </li>


            <li class="slide">
                <a href="/calendar" class="side-menu__item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                        <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857z"></path>
                        <path
                              d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2">
                        </path>
                    </svg>
                    <span class="side-menu__label">Calendario</span>
                </a>
            </li>

            <li class="slide">
                <a href="/ai" class="side-menu__item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="fill:none !important;"
                         stroke-linejoin="round" class="feather feather-cpu side-menu__icon">
                        <rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect>
                        <rect x="9" y="9" width="6" height="6"></rect>
                        <line x1="9" y1="1" x2="9" y2="4"></line>
                        <line x1="15" y1="1" x2="15" y2="4"></line>
                        <line x1="9" y1="20" x2="9" y2="23"></line>
                        <line x1="15" y1="20" x2="15" y2="23"></line>
                        <line x1="20" y1="9" x2="23" y2="9"></line>
                        <line x1="20" y1="14" x2="23" y2="14"></line>
                        <line x1="1" y1="9" x2="4" y2="9"></line>
                        <line x1="1" y1="14" x2="4" y2="14"></line>
                    </svg> <span class="side-menu__label">AI</span>
                </a>
            </li>



            <li class="slide">
                <a href="/statistics" class="side-menu__item">
                    <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0V0z" fill="none"></path>
                        <path d="M5 5h4v6H5zm10 8h4v6h-4zM5 17h4v2H5zM15 5h4v2h-4z" opacity=".3"></path>
                        <path d="M3 13h8V3H3v10zm2-8h4v6H5V5zm8 16h8V11h-8v10zm2-8h4v6h-4v-6zM13 3v6h8V3h-8zm6 4h-4V5h4v2zM3 21h8v-6H3v6zm2-4h4v2H5v-2z"></path>
                    </svg>
                    <span class="side-menu__label">Statistiche</span>
                </a>
            </li>

        </ul>


    </li>
--}}

    <li class="slide has-sub {{ request()->routeIs('menu.products', 'menu.ingredients', 'menu.menus') ? 'open active' : '' }}">
        <a href="javascript:void(0);" class="side-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                <path d="M8 3a1 1 0 1 0 0 2 1 1 0 0 0 0-2"></path>
                <path d="M2 8a6 6 0 0 1 12 0h.5A1.5 1.5 0 0 1 16 9.5v.5a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1v-.5A1.5 1.5 0 0 1 1.5 8zm1.03 0h9.94A5 5 0 0 0 8 4a5 5 0 0 0-4.97 4"></path>
                <path d="M2 12h12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2"></path>
            </svg>
            <span class="side-menu__label">{{ __('sidebar.products') }}</span>
            <i class="fe fe-chevron-right side-menu__angle"></i>
        </a>
        <ul class="slide-menu child1" data-popper-placement="bottom" style="position: relative; left: 0px; top: 0px; margin: 0px; transform: translate3d(239.143px, 486px, 0px);" data-popper-reference-hidden=""
            data-popper-escaped="">
            <li class="slide side-menu__label1">
                <a href="javascript:void(0);">{{ __('sidebar.products') }}</a>
            </li>
            <li class="slide">
                <a href="{{ route('menu.products') }}" class="side-menu__item {{ request()->routeIs('menu.products') ? 'active' : '' }}" @if(request()->routeIs('menu.products')) aria-current="page" @endif>{{ __('sidebar.list') }}</a>
            </li>
            <li class="slide">
                <a href="{{ route('menu.ingredients') }}" class="side-menu__item {{ request()->routeIs('menu.ingredients') ? 'active' : '' }}" @if(request()->routeIs('menu.ingredients')) aria-current="page" @endif>{{ __('sidebar.ingredients') }}</a>
            </li>
            <li class="slide">
                <a href="{{ route('menu.menus') }}" class="side-menu__item {{ request()->routeIs('menu.menus') ? 'active' : '' }}" @if(request()->routeIs('menu.menus')) aria-current="page" @endif>{{ __('sidebar.menus') }}</a>
            </li>



        </ul>


    </li>
@include('layouts.sidebar.shopping')


    {{-- @php
        $crmLinks = [
            'contacts' => request()->is('manage/contacts'),
            'leads' => request()->routeIs('leads.index'),
            'static_leads' => request()->routeIs('leads.list'),
            'users' => request()->routeIs('users.index', 'users.create', 'users.edit'),
        ];
    @endphp
    <li class="slide has-sub {{ in_array(true, $crmLinks, true) ? 'open active' : '' }}">
        <a href="javascript:void(0);" class="side-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                <path d="M5.5 7a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"></path>
                <path d="M2 13.5C2 11.567 3.79 10 6 10c.62 0 1.208.124 1.74.347A3.5 3.5 0 0 1 11.5 7H12A3 3 0 0 0 9 4h-.53A3.5 3.5 0 0 1 9 5.5c0 1.43-.857 2.66-2.085 3.206C4.151 8.988 2 10.86 2 13.5"></path>
                <path d="M10.5 8A2.5 2.5 0 0 0 8 10.5v.5A2.5 2.5 0 0 0 10.5 13H11v1.5a.5.5 0 0 0 .8.4l1.867-1.4h.833A2.5 2.5 0 0 0 17 11v-.5A2.5 2.5 0 0 0 14.5 8z" transform="translate(-1 0)"></path>
            </svg>
            <span class="side-menu__label">{{ __('sidebar.crm') }}</span>
            <i class="fe fe-chevron-right side-menu__angle"></i>
        </a>
        <ul class="slide-menu child1" data-popper-placement="bottom" style="position: relative; left: 0px; top: 0px; margin: 0px; transform: translate3d(239.143px, 528px, 0px);" data-popper-reference-hidden=""
            data-popper-escaped="">
            <li class="slide side-menu__label1">
                <a href="javascript:void(0);">{{ __('sidebar.crm') }}</a>
            </li>

            <li class="slide">
                <a href="/manage/contacts" class="side-menu__item {{ $crmLinks['contacts'] ? 'active' : '' }}" @if($crmLinks['contacts']) aria-current="page" @endif>{{ __('sidebar.contacts') }}</a>
            </li>
            <li class="slide">
                <a href="/leads" class="side-menu__item {{ $crmLinks['leads'] ? 'active' : '' }}" @if($crmLinks['leads']) aria-current="page" @endif>{{ __('sidebar.leads') }}</a>
            </li>
            <li class="slide">
                <a href="/manage/leads" class="side-menu__item {{ $crmLinks['static_leads'] ? 'active' : '' }}" @if($crmLinks['static_leads']) aria-current="page" @endif>{{ __('sidebar.static_leads') }}</a>
            </li>
            <li class="slide">
                <a href="/manage/users" class="side-menu__item {{ $crmLinks['users'] ? 'active' : '' }}" @if($crmLinks['users']) aria-current="page" @endif>{{ __('sidebar.users') }}</a>
            </li>

        </ul>
    </li> --}}


    <li class="slide has-sub {{ request()->routeIs('notifications.*', 'statistics.index') ? 'open active' : '' }}">
        <a href="javascript:void(0);" class="side-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                <path d="M2 1h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2m0 1a1 1 0 0 0-1 1v2h14V3a1 1 0 0 0-1-1zm13 4H1v7a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1z"></path>
                <path d="M4.5 8a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 1 0v-3A.5.5 0 0 0 4.5 8m3 1a.5.5 0 0 0-.5.5v2a.5.5 0 0 0 1 0v-2A.5.5 0 0 0 7.5 9m3-2a.5.5 0 0 0-.5.5v4a.5.5 0 0 0 1 0v-4a.5.5 0 0 0-.5-.5"></path>
                <path
                      d="M11.97 2.72a.75.75 0 0 1 1.06 0l.25.25.35-.07a.75.75 0 0 1 .88.88l-.07.35.25.25a.75.75 0 0 1 0 1.06l-.25.25.07.35a.75.75 0 0 1-.88.88l-.35-.07-.25.25a.75.75 0 0 1-1.06 0l-.25-.25-.35.07a.75.75 0 0 1-.88-.88l.07-.35-.25-.25a.75.75 0 0 1 0-1.06l.25-.25-.07-.35a.75.75 0 0 1 .88-.88l.35.07z">
                </path>
            </svg>
            <span class="side-menu__label">{{ __('interface.manage') }}</span>
            <i class="fe fe-chevron-right side-menu__angle"></i>
        </a>

        <ul class="slide-menu child1" data-popper-placement="bottom" style="position: relative; left: 0px; top: 0px; margin: 0px; transform: translate3d(239.143px, 444px, 0px);" data-popper-reference-hidden=""
            data-popper-escaped="">

            <li class="slide">
                <a href="{{ route('notifications.index') }}" class="side-menu__item {{ request()->routeIs('notifications.*') ? 'active' : '' }}" @if(request()->routeIs('notifications.*')) aria-current="page" @endif>
                    <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                              d="M6 2a.5.5 0 0 1 .47.33L10 12.036l1.53-4.208A.5.5 0 0 1 12 7.5h3.5a.5.5 0 0 1 0 1h-3.15l-1.88 5.17a.5.5 0 0 1-.94 0L6 3.964 4.47 8.171A.5.5 0 0 1 4 8.5H.5a.5.5 0 0 1 0-1h3.15l1.88-5.17A.5.5 0 0 1 6 2">
                        </path>
                    </svg>
                    <span class="side-menu__label">{{ __('interface.notifications') }}</span>
                </a>
            </li>
{{--
            <li class="slide">
                <a href="/manage/calendar" class="side-menu__item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                        <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857z"></path>
                        <path
                              d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2">
                        </path>
                    </svg>
                    <span class="side-menu__label">Calendario</span>
                </a>
            </li>

            <li class="slide">
                <a href="/manage/assistant" class="side-menu__item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="fill:none !important;"
                         stroke-linejoin="round" class="feather feather-cpu side-menu__icon">
                        <rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect>
                        <rect x="9" y="9" width="6" height="6"></rect>
                        <line x1="9" y1="1" x2="9" y2="4"></line>
                        <line x1="15" y1="1" x2="15" y2="4"></line>
                        <line x1="9" y1="20" x2="9" y2="23"></line>
                        <line x1="15" y1="20" x2="15" y2="23"></line>
                        <line x1="20" y1="9" x2="23" y2="9"></line>
                        <line x1="20" y1="14" x2="23" y2="14"></line>
                        <line x1="1" y1="9" x2="4" y2="9"></line>
                        <line x1="1" y1="14" x2="4" y2="14"></line>
                    </svg> <span class="side-menu__label">Assistente AI</span>
                </a>
            </li>
--}}


            <li class="slide">
                <a href="{{ route('statistics.index') }}" class="side-menu__item {{ request()->routeIs('statistics.index') ? 'active' : '' }}" @if(request()->routeIs('statistics.index')) aria-current="page" @endif>
                    <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0V0z" fill="none"></path>
                        <path d="M5 5h4v6H5zm10 8h4v6h-4zM5 17h4v2H5zM15 5h4v2h-4z" opacity=".3"></path>
                        <path d="M3 13h8V3H3v10zm2-8h4v6H5V5zm8 16h8V11h-8v10zm2-8h4v6h-4v-6zM13 3v6h8V3h-8zm6 4h-4V5h4v2zM3 21h8v-6H3v6zm2-4h4v2H5v-2z"></path>
                    </svg>
                    <span class="side-menu__label">{{ __('interface.statistics') }}</span>
                </a>
            </li>

        </ul>


    </li>

    <li class="slide__category"><span class="category-name">{{ __('sidebar.categories.marketing') }}</span></li>

    @php
        $marketingLinks = [
            'forms' => request()->routeIs('marketing.forms.*'),
            'campaigns' => request()->routeIs('campaigns.index', 'campaigns.create', 'campaigns.edit', 'campaigns.send'),
            'coupons' => request()->routeIs('coupons.index', 'coupons.create', 'coupons.edit'),
            'loyalty' => request()->routeIs('fidelity.manage.*'),
            'gift_cards' => request()->routeIs('gift-cards.*'),
            'polls' => request()->routeIs('polls.*'),
        ];
    @endphp
    <li class="slide has-sub mb-10 {{ in_array(true, $marketingLinks, true) ? 'open active' : '' }}">
        <a href="javascript:void(0);" class="side-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" fill="currentColor" viewBox="0 0 16 16">
                <path d="M2 2h2v2H2z"></path>
                <path d="M6 0v6H0V0zM5 1H1v4h4zM4 12H2v2h2z"></path>
                <path d="M6 10v6H0v-6zm-5 1v4h4v-4zm11-9h2v2h-2z"></path>
                <path
                      d="M10 0v6h6V0zm5 1v4h-4V1zM8 1V0h1v2H8v2H7V1zm0 5V4h1v2zM6 8V7h1V6h1v2h1V7h5v1h-4v1H7V8zm0 0v1H2V8H1v1H0V7h3v1zm10 1h-1V7h1zm-1 0h-1v2h2v-1h-1zm-4 0h2v1h-1v1h-1zm2 3v-1h-1v1h-1v1H9v1h3v-2zm0 0h3v1h-2v1h-1zm-4-1v1h1v-2H7v1z">
                </path>
                <path d="M7 12h1v3h4v1H7zm9 2v2h-3v-1h2v-1z"></path>
            </svg>
            <span class="side-menu__label">{{ __('sidebar.marketing') }}</span>
            <i class="fe fe-chevron-right side-menu__angle"></i>
        </a>
        <ul class="slide-menu child1" data-popper-placement="bottom" style="position: relative; left: 0px; top: 0px; margin: 0px; transform: translate3d(239.143px, 624px, 0px);" data-popper-reference-hidden=""
            data-popper-escaped="">
            <li class="slide">
                <a href="{{ route('marketing.forms.index') }}" class="side-menu__item {{ $marketingLinks['forms'] ? 'active' : '' }}" @if($marketingLinks['forms']) aria-current="page" @endif>{{ __('sidebar.forms') }}</a>
            </li>
            <li class="slide">
                <a href="/manage/marketing/campaigns" class="side-menu__item {{ $marketingLinks['campaigns'] ? 'active' : '' }}" @if($marketingLinks['campaigns']) aria-current="page" @endif>{{ __('sidebar.campaigns') }}</a>
            </li>
            <li class="slide">
                <a href="/manage/coupons" class="side-menu__item {{ $marketingLinks['coupons'] ? 'active' : '' }}" @if($marketingLinks['coupons']) aria-current="page" @endif>{{ __('sidebar.coupons') }}</a>
            </li>
            <li class="slide">
                <a href="{{ route('fidelity.manage.index') }}" class="side-menu__item {{ $marketingLinks['loyalty'] ? 'active' : '' }}" @if($marketingLinks['loyalty']) aria-current="page" @endif>{{ __('sidebar.loyalty') }}</a>
            </li>
            <li class="slide">
                <a href="{{ route('gift-cards.index') }}" class="side-menu__item {{ $marketingLinks['gift_cards'] ? 'active' : '' }}" @if($marketingLinks['gift_cards']) aria-current="page" @endif>{{ __('sidebar.gift_cards') }}</a>
            </li>
            <li class="slide">
                <a href="{{ route('polls.index') }}" class="side-menu__item {{ $marketingLinks['polls'] ? 'active' : '' }}" @if($marketingLinks['polls']) aria-current="page" @endif>{{ __('sidebar.polls') }}</a>
            </li>
        </ul>

    </li>



    <li class="slide__category"><span class="category-name">{{ __('sidebar.categories.personnel') }}</span></li>

    @php
        $personnelLinks = [
            'list' => request()->routeIs('personnel.index', 'personnel.create', 'personnel.edit'),
            'permissions' => request()->routeIs('personnel.permissions'),
            'shifts' => request()->is('manage/users/calendar'),
            'timesheet' => request()->is('admin/calendar'),
        ];
    @endphp
    <li class="slide has-sub mb-10 {{ in_array(true, $personnelLinks, true) ? 'open active' : '' }}">
        <a href="javascript:void(0);" class="side-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                <path d="M8 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5M3.5 7A2 2 0 1 0 3.5 3a2 2 0 0 0 0 4m9 0A2 2 0 1 0 12.5 3a2 2 0 0 0 0 4"></path>
                <path d="M8 9c-2.761 0-5 1.567-5 3.5V14a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1.5C13 10.567 10.761 9 8 9"></path>
                <path d="M1.5 14v-1c0-1.115.91-2.062 2.188-2.43A3.9 3.9 0 0 0 2.5 13v1zm13 0v-1a3.9 3.9 0 0 0-1.188-2.43C14.59 10.938 15.5 11.885 15.5 13v1z"></path>
            </svg>
            <span class="side-menu__label">{{ __('sidebar.personnel') }}</span>
            <i class="fe fe-chevron-right side-menu__angle"></i>
        </a>
        <ul class="slide-menu child1" data-popper-placement="bottom" style="position: relative; left: 0px; top: 0px; margin: 0px; transform: translate3d(239.143px, 720px, 0px);" data-popper-reference-hidden=""
            data-popper-escaped="">
            <li class="slide">
                <a href="/manage/personnel" class="side-menu__item {{ $personnelLinks['list'] ? 'active' : '' }}" @if($personnelLinks['list']) aria-current="page" @endif>{{ __('sidebar.list') }}</a>
            </li>
            <li class="slide">
                <a href="/manage/personnel/permissions" class="side-menu__item {{ $personnelLinks['permissions'] ? 'active' : '' }}" @if($personnelLinks['permissions']) aria-current="page" @endif>{{ __('sidebar.permissions') }}</a>
            </li>
            {{-- <li class="slide">
                <a href="/manage/users/calendar" class="side-menu__item {{ $personnelLinks['shifts'] ? 'active' : '' }}" @if($personnelLinks['shifts']) aria-current="page" @endif>{{ __('sidebar.shifts') }}</a>
            </li>
            <li class="slide">
                <a href="/admin/calendar" class="side-menu__item {{ $personnelLinks['timesheet'] ? 'active' : '' }}" @if($personnelLinks['timesheet']) aria-current="page" @endif>{{ __('sidebar.timesheet') }}</a>
            </li> --}}

        </ul>
    </li>

    <li class="slide__category"><span class="category-name">{{ __('sidebar.categories.settings') }}</span></li>

    @php
        $settingsLinks = [
            'general' => request()->routeIs('settings.index'),
            'profile' => request()->routeIs('profile.edit'),
            'message_channels' => request()->routeIs('settings.message-channel-cases'),
            'message_texts' => request()->routeIs('settings.messages'),
            'departments' => request()->routeIs('settings.departments'),
            'rooms' => request()->routeIs('settings.rooms', 'settings.rooms.order-qr-codes'),
            'room_tables' => request()->routeIs('settings.room-tables'),
            'tracking' => request()->is('settings/tracking'),
        ];
    @endphp
    <li class="slide has-sub mb-10 {{ in_array(true, $settingsLinks, true) ? 'open active' : '' }}">
        <a href="javascript:void(0);" class="side-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="side-menu__icon" viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                      d="M6.5 1h3l.35 1.4c.27.09.53.2.77.32l1.23-.74 2.12 2.12-.74 1.23c.12.24.23.5.32.77L15 6.5v3l-1.4.35c-.09.27-.2.53-.32.77l.74 1.23-2.12 2.12-1.23-.74c-.24.12-.5.23-.77.32L9.5 15h-3l-.35-1.4a4.7 4.7 0 0 1-.77-.32l-1.23.74-2.12-2.12.74-1.23a4.7 4.7 0 0 1-.32-.77L1 9.5v-3l1.4-.35c.09-.27.2-.53.32-.77l-.74-1.23 2.12-2.12 1.23.74c.24-.12.5-.23.77-.32zM8 5.25A2.75 2.75 0 1 0 8 10.75 2.75 2.75 0 0 0 8 5.25"
                      clip-rule="evenodd"></path>
            </svg>
            <span class="side-menu__label">{{ __('sidebar.settings') }}</span>
            <i class="fe fe-chevron-right side-menu__angle"></i>
        </a>
        <ul class="slide-menu child1" data-popper-placement="bottom" style="position: relative; left: 0px; top: 0px; margin: 0px; transform: translate3d(239.143px, 816px, 0px);" data-popper-reference-hidden=""
            data-popper-escaped="">
            <li class="slide">
                <a href="{{ route('settings.index') }}" class="side-menu__item {{ $settingsLinks['general'] ? 'active' : '' }}" @if($settingsLinks['general']) aria-current="page" @endif>{{ __('sidebar.general') }}</a>
            </li>

            <li class="slide">
                <a href="{{ route('profile.edit') }}" class="side-menu__item {{ $settingsLinks['profile'] ? 'active' : '' }}" @if($settingsLinks['profile']) aria-current="page" @endif>{{ __('sidebar.profile') }}</a>
            </li>
            <li class="slide">
                <a href="{{ route('settings.message-channel-cases') }}" class="side-menu__item {{ $settingsLinks['message_channels'] ? 'active' : '' }}" @if($settingsLinks['message_channels']) aria-current="page" @endif>{{ __('sidebar.message_channels') }}</a>
            </li>
            <li class="slide">
                <a href="{{ route('settings.messages') }}" class="side-menu__item {{ $settingsLinks['message_texts'] ? 'active' : '' }}" @if($settingsLinks['message_texts']) aria-current="page" @endif>{{ __('sidebar.message_texts') }}</a>
            </li>
            <li class="slide">
                <a href="{{ route('settings.departments') }}" class="side-menu__item {{ $settingsLinks['departments'] ? 'active' : '' }}" @if($settingsLinks['departments']) aria-current="page" @endif>{{ __('sidebar.departments') }}</a>
            </li>


            <li class="slide has-sub {{ $settingsLinks['rooms'] || $settingsLinks['room_tables'] ? 'open active' : '' }}">
                <a href="javascript:void(0);" class="side-menu__item">{{ __('sidebar.room') }}
                    <i class="fe fe-chevron-right side-menu__angle"></i></a>
                <ul class="slide-menu child3">
                    <li class="slide">
                        <a href="{{ route('settings.rooms') }}" class="side-menu__item {{ $settingsLinks['rooms'] ? 'active' : '' }}" @if($settingsLinks['rooms']) aria-current="page" @endif>{{ __('sidebar.rooms') }}</a>
                    </li>
                    <li class="slide">
                        <a href="{{ route('settings.room-tables') }}" class="side-menu__item {{ $settingsLinks['room_tables'] ? 'active' : '' }}" @if($settingsLinks['room_tables']) aria-current="page" @endif>{{ __('sidebar.room_tables') }}</a>
                    </li>
                </ul>
            </li>
            {{-- <li class="slide">
                <a href="/settings/tracking" class="side-menu__item {{ $settingsLinks['tracking'] ? 'active' : '' }}" @if($settingsLinks['tracking']) aria-current="page" @endif>{{ __('sidebar.tracking') }}</a>
            </li> --}}


        </ul>
    </li>

</ul>
