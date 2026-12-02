@extends('layouts.landing')


@section('title')
Restaurant Software Features: Reservations, POS, Marketing & Operations | Ristora.app
@endsection

@section('meta_description')
Explore Ristora.app's restaurant software features: reservations, phone system, table management, POS, KDS, takeaway, marketing automation, loyalty, gift cards and AI tools.
@endsection

@section('og_title')
Restaurant Software Features: Reservations, POS, Marketing & Operations | Ristora.app
@endsection

@section('og_description')
Discover restaurant software features for reservations, phone bookings, table management, POS, KDS, takeaway, loyalty, gift cards, marketing automation and AI.
@endsection

@section('meta_keywords')
Restaurant-Management-Software, Restaurant Software, Funktionen Restaurantsoftware, Restaurant Reservierungen, Telefonzentrale Restaurant, Tischverwaltung, Kassensystem Restaurant, Bestellmanagement Restaurant, KDS Restaurant, Take-away Restaurant, automatisiertes Restaurantmarketing, Treueprogramm Restaurant, Geschenkkarten Restaurant, KI für Restaurants
@endsection


@section('contact-btn-href')
/{{app()->getLocale()}}/request-demo#contact
@endsection

@section('content')

@include('layouts.sidebar.landing')


<div class="main-content ristora-public-features !p-0 landing-main dark:text-defaulttextcolor/70">

    <style>
        [data-nav-layout=horizontal] .landing-body .landing-banner:before {
            background-color: rgba(20, 15, 58, 1);
        }

        body {
            font-size: 1.1rem;
        }

        h6 {
            font-size: 1.2rem;
        }

        [data-nav-layout=horizontal] .landing-body h3 {
            font-size: 1.55rem;
        }

        [data-nav-layout=horizontal] .landing-body .landing-banner {
            background-image: url('{{asset('assets/images/media/categories-home/suite-completa-gestionale-ristorante-ristopilot.jpg')}}');
        }
    </style>

    <div class="landing-banner" id="home">
        <section class="section !pt-[6rem]">
            <div class="container main-banner-container !pt-3 sm:!pt-[6rem]">
                <div class="grid grid-cols-12 gap-x-6">
                    <div class="xxl:col-span-1 xl:col-span-1 lg:col-span-1 md:col-span-1 col-span-1"></div>
                    <div class="xxl:col-span-10 xl:col-span-10 lg:col-span-10 md:col-span-10 col-span-10">
                        <div class="py-4 pb-lg-0 text-center">
                            <div class="mb-3 hidden lg:block md:block">
                                <h5 class="font-semibold text-fixed-white op-9">
                                    Ristora.app features: more control, less complexity in your venue
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                All your restaurant functions in a single app, always synchronized
                            </p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                A complete suite that connects reservations, dining room, kitchen, warehouse, customers, and accounting in one system. The result? Less operational chaos, fewer errors, and more time to grow
                                your restaurant.
                            </div>
                            <div class="py-14 pb-4 text-center">
                                <a href="/{{app()->getLocale()}}/request-demo#contact" class="ti-btn-primary border-2 border-white p-6 rounded-md !text-white py-6 text-2xl">
                                    Request a demo
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="xxl:col-span-1 xl:col-span-1 lg:col-span-1 md:col-span-1 col-span-1"></div>
                </div>
            </div>
        </section>
    </div>

    <section class="section text-defaulttextcolor dark:text-defaulttextcolor/70 section-bg !pt-2" id="features">
        <div class="container">
            <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
               What are the features of Ristora.app?
            </h1>

            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl mb-2">
                Discover the features of the complete restaurant management suite 🚀
            </h2>

            <!-- Start::row-1 -->
            <div class="grid grid-cols-12 gap-x-6">
                <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                    <div class="box overflow-hidden">
                        <div class="box-body !p-0">
                            <div class="swiper mySwiper8">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="rtl:dir-rtl">
                                            <a href="/en/features/statistics" title="Statistics in the Ristora.app management system for restaurants">
                                                <img alt="Statistics in the Ristora.app restaurant suite" class="block-full"
                                                     src="{{asset('assets/images/media/categories-home/statistiche-ristorante-per-decisioni-consapevoli-in-app-ristorante.jpg')}}"
                                                     title="Statistiche nel gestionale per ristoranti Ristora.app" />
                                                <div class="blog-caption text-start bg-black bg-opacity-50 !px-[0.75rem] !py-[0.75rem]">
                                                    <p class="mb-2 text-xs">
                                                        The Ristora.app restaurant app shows reports and charts on sales, costs, and performance to understand what works, what needs improvement, and make faster, more informed decisions.
                                                    </p>
                                                    <h6 class="text-base font-semibold mb-2">Statistics and Graphic Reports</h6>
                                                </div>
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-6 xl:col-span-6 lg:col-span-6 md:col-span-6 col-span-12">
                            <div class="box">
                                <a href="/en/features/bookings" title="Booking Management in the Ristora.app management system for restaurants">
                                    <img alt="Booking Management in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                         src="{{asset('assets/images/media/categories-home/prenotazioni-ristorante-app-gestione-ristorante.jpg')}}"
                                         title="Gestione Prenotazioni nel gestionale per ristoranti Ristora.app" />
                                </a>
                                <div class="box-body">
                                    <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/bookings" title="Booking Management in the Ristora.app management system for restaurants">Booking Management</a>
                                    <p class="card-text text-textmuted mb-3">
                                        The restaurant booking system allows customers to book online, receive automatic confirmation, and allows the restaurateur to manage tables, schedules, and availability in a simple way.
                                    </p>
                                    <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/bookings" title="Discover Booking Management - Ristora.app">Learn more</a>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-6 xl:col-span-6 lg:col-span-6 md:col-span-6 col-span-12">
                            <div class="box">
                                <a href="/en/features/phone-switchboard-for-automatic-reservations" title="Telephone Switchboard in the Ristora.app management system for restaurants">
                                    <img alt="Telephone Switchboard in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                         src="{{asset('assets/images/media/categories-home/centralino-telefonico-prenotazioni-ristorante-ristopilot.jpg')}}"
                                         title="Centralino Telefonico nel gestionale per ristoranti Ristora.app" />
                                </a>
                                <div class="box-body">
                                    <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/phone-switchboard-for-automatic-reservations"
                                       title="Telephone Switchboard in the Ristora.app management system for restaurants">Telephone Switchboard</a>
                                    <p class="card-text text-textmuted mb-3">
                                        The management system’s telephone switchboard answers calls, directs customers to automatic bookings or information, and reduces the phone workload on staff. </p>
                                    <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/phone-switchboard-for-automatic-reservations" title="Discover Telephone Switchboard - Ristora.app">Learn more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 xxl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/tables-and-rooms-management" title="Intuitive Table Management in the Ristora.app management system for restaurants">
                                            <img alt="Intuitive Table Management in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/sala-tavoli-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Gestione Tavoli Intuitiva nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/tables-and-rooms-management"
                                               title="Intuitive Table Management in the Ristora.app management system for restaurants">Dining Room Table Management</a>
                                            <p class="card-text text-textmuted mb-3">
                                                The Ristora.app app makes it easy to configure dining rooms and tables to optimize space, improve service flow, and reduce customer waiting times.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/tables-and-rooms-management" title="Discover Intuitive Table Management - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/supplier-orders-and-shopping-list" title="Smart Shopping List in the Ristora.app management system for restaurants">
                                            <img alt="Smart Shopping List in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/lista-della-spesa-e-ordini-fornitori-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Lista Spesa Intelligente nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/supplier-orders-and-shopping-list" title="Smart Shopping List in the Ristora.app management system for restaurants">Smart Shopping List</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Directly in the app, it creates automatic shopping lists, suggests supplier reorders, compares prices, and helps reduce waste, shortages, and procurement costs.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/supplier-orders-and-shopping-list" title="Discover Smart Shopping List - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/calendar-with-reminders" title="Calendar in the Ristora.app management system for restaurants">
                                            <img alt="Calendar in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/calendario-scadenze--ed-eventi-ristorante-app-gestionale-ristorante.jpg')}}"
                                                 title="Calendario nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/calendar-with-reminders" title="Calendar in the Ristora.app management system for restaurants">Calendar</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Directly from the application, you organize events, deadlines, and operational activities and send automatic reminders to avoid forgetfulness, delays, and organizational problems in the venue.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/calendar-with-reminders" title="Discover Calendar - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 xxl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/staff-time-tracking" title="Time Tracking &amp; Employees in the Ristora.app management system for restaurants">
                                            <img alt="Time Tracking &amp; Employees in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/timbrature-ore-lavoro-personale-app-gestione-ristorante.jpg')}}"
                                                 title="Timbrature &amp; Dipendenti nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/staff-time-tracking"
                                               title="Time Tracking &amp; Employees in the Ristora.app management system for restaurants">Time Tracking &amp; Employees</a>
                                            <p class="card-text text-textmuted mb-3">
                                                With the Ristora.app app, record staff attendance, calculate hours worked, estimate hourly costs, and generate useful reports for staff management.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/staff-time-tracking" title="Discover Time Tracking &amp; Employees - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/shift-schedule" title="Shift Schedule in the Ristora.app management system for restaurants">
                                            <img alt="Shift Schedule in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/turni-personale-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Agenda Turni nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/shift-schedule" title="Shift Schedule in the Ristora.app management system for restaurants">Shift Schedule</a>
                                            <p class="card-text text-textmuted mb-3">
                                                The restaurant software allows you to plan shifts, manage changes and replacements, and communicate with staff clearly to avoid errors and overlaps.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/shift-schedule" title="Discover Shift Schedule - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/orders-and-cash-register" title="Orders and Cash Register in the Ristora.app management system for restaurants">
                                            <img alt="Orders and Cash Register in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/comande-e-cassa-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Comande e Cassa nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/orders-and-cash-register" title="Orders and Cash Register in the Ristora.app management system for restaurants">Orders and Cash Register</a>
                                            <p class="card-text text-textmuted mb-3">
                                                The Ristora.app application allows you to create digital orders, monitor order status, and check consumption, payments, and receipts at the register in real time.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/orders-and-cash-register" title="Discover Orders and Cash Register - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 xxl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/customer-orders" title="Customer Orders in the Ristora.app management system for restaurants">
                                            <img alt="Table Orders from Customers in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/ordine-clienti-al-tavolo-del-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Ordini al tavolo dai Clienti nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/customer-orders" title="Customer Orders in the Ristora.app management system for restaurants">Customer Orders</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Customers order from the table with digital menus, send the order to the kitchen, and the restaurant management system automatically handles the flow between dining room, kitchen, and cash register.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/customer-orders" title="Discover Customer Orders - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/kitchen-display-system" title="KDS in the Ristora.app management system for restaurants">
                                            <img alt="KDS in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/kds-e-stampante-reparti-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="KDS nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/kitchen-display-system" title="KDS in the Ristora.app management system for restaurants">KDS</a>
                                            <p class="card-text text-textmuted mb-3">
                                                The Kitchen Display System receives orders in real time, organizes production priorities, and helps the kitchen work faster, more neatly, and without errors.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/kitchen-display-system" title="Discover KDS - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/takeaway-orders" title="Takeaway in the Ristora.app management system for restaurants">
                                            <img alt="Takeaway in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/takeaway-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Takeaway nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/takeaway-orders" title="Takeaway in the Ristora.app management system for restaurants">Takeaway</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Customers order from home, pay by card or cash, choose delivery or pickup at the restaurant, and the restaurant management system automatically organizes each order.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/takeaway-orders" title="Discover Takeaway - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 xxl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/loyalty-card" title="Loyalty Card in the Ristora.app management system for restaurants">
                                            <img alt="Loyalty Card in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/fidelity-card-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Fidelity Card nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/loyalty-card" title="Loyalty Card in the Ristora.app management system for restaurants">Loyalty Card</a>
                                            <p class="card-text text-textmuted mb-3">
                                                The restaurant management system handles digital loyalty cards, assigns points for each visit, and encourages customers to return more often by increasing loyalty.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/loyalty-card" title="Discover Loyalty Card - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/customer-surveys" title="Customer Survey in the Ristora.app management system for restaurants">
                                            <img alt="Customer Survey in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/sondaggio-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Sondaggio Clienti nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/customer-surveys" title="Customer Survey in the Ristora.app management system for restaurants">Customer Survey</a>
                                            <p class="card-text text-textmuted mb-3">
                                                The restaurant management system sends post-service surveys, collects feedback, rewards completion with coupons, and turns satisfied customers into positive reviews.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/customer-surveys" title="Discover Customer Survey - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/ai-assistant" title="AI Assistant in the Ristora.app management system for restaurants">
                                            <img alt="Restaurant AI Assistant in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/assistente-ai-ristorante-in-app-gestione-ristorante.jpg')}}" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/ai-assistant" title="AI Assistant in the Ristora.app management system for restaurants">AI
                                                Assistant</a>
                                            <p class="card-text text-textmuted mb-3">
                                                The AI assistant analyzes data, suggests operational actions, and automates responses to help the restaurateur work better, faster, and with fewer errors every
                                                day.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/ai-assistant" title="Discover Restaurant AI Assistant - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 xxl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/customers-management-and-marketing" title="Customer Management &amp; Marketing in the Ristora.app management system for restaurants">
                                            <img alt="Customer Management &amp; Marketing in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/marketing-clienti-ristorante-app-gestione-ristorante.jpg')}}" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/customers-management-and-marketing"
                                               title="Customer Management &amp; Marketing in the Ristora.app management system for restaurants">Automatic Customer Marketing</a>
                                            <p class="card-text text-textmuted mb-3">
                                                The restaurant app allows you to create personalized promotions, with email marketing and targeted coupons, to build customer loyalty based on preferences or their visits.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/customers-management-and-marketing" title="Discover Restaurant Customer Marketing - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
{{--
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/telematic-cash-register" title="Telematic Cash Register and Electronic Receipt in the Ristora.app management system for restaurants">
                                            <img alt="Customer Management &amp; Marketing in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/registratore-telematico-scontrino-elettronico-app-gestione-ristorante.jpg')}}" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/telematic-cash-register"
                                               title="Electronic Receipt and Telematic Cash Register Management in the Ristora.app management system for restaurants">Cash Register with Telematic Cash Register</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Ristora.app includes the cash register with the Telematic Cash Register (according to regulations in force from 2026), the electronic receipt, electronic invoices, and the POS connected to the RT.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/telematic-cash-register" title="Discover Telematic Cash Register and Electronic Receipt for Restaurants - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>
--}}
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/en/features/gift-card" title="Gift Card in the Ristora.app management system for restaurants">
                                            <img alt="Gift Card in the Ristora.app restaurant suite" class="card-img-top !rounded-t"
                                                src="{{asset('assets/images/media/categories-home/gift-card-ristorante-infografica-flow-ristopilot.jpg')}}"
                                                title="Gift Card nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/en/features/gift-card" title="Gift Card in the Ristora.app management system for restaurants">Gift Card</a>
                                            <p class="card-text text-textmuted mb-3">
                                                The restaurant management system handles digital and physical Gift Cards, allowing immediate revenue collection and turning a gift into a guaranteed visit to the venue, increasing bookings and repeat visits.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/en/features/gift-card" title="Discover Gift Card - Ristora.app">Learn more</a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <section class="bg-white pt-5">
        <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">

            <!-- HERO -->
            <div class="mx-auto max-w-3xl">

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    If you run a restaurant, you know this: the problem is not “doing everything,” it is <strong>doing everything well</strong> with little time.
                    A useful <strong>Restaurant Management Application</strong> is one that simplifies daily work, connects information,
                    and helps you make faster decisions (without a thousand scattered tools).
                </p>

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Ristora.app is a <strong>Restaurant Management Software</strong> designed to bring order: reservations, dining room, cash register, production,
                    marketing, suppliers, staff, and analytics... all in one flow. The result? <strong>Less operational chaos</strong>, more control,
                    and management that finally “runs smoothly.” 😄
                </p>

                <div class="mt-10 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        The features of a restaurant application are useless if they remain separate.
                        Here they work together: every reservation becomes customer data, every order becomes production and cash register,
                        every feedback becomes reputation, every number becomes a choice. ✅
                    </p>
                </div>
            </div>

            <!-- CONTENUTO: PER CHI È -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    The restaurant application for those who want to work better, not more 🍽️
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    A truly useful application must cover three practical needs:
                    <strong>organizing the dining room</strong>, <strong>keeping production flowing</strong>, and <strong>bringing customers back</strong>.
                    Ristora.app was built with this logic: a complete, clear suite, with automation and integrated tools that reduce repetitive tasks.
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>Lean operations</strong>: fewer manual steps between phone calls, chats, spreadsheets, and different apps.</li>
                    <li><strong>Control and tracking</strong>: you know what is happening, when it is happening, and who is managing it.</li>
                    <li><strong>Sustainable growth</strong>: customers, marketing, and reputation work together (with clear consent).</li>
                </ul>
            </div>

            <!-- APPROCCIO “SUITE” -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    The features of a restaurant suite matter more when they are integrated 🧠🧩
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    A restaurant does not need ten tools that do not talk to each other: it needs one unified path.
                    Here is what changes when you use an integrated suite:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>
                        <strong>Reservations</strong> → become registered customers → feed marketing, surveys, and loyalty programs.
                    </li>
                    <li>
                        <strong>Orders and tickets</strong> → enter production (KDS) → arrive at the cash register consistently.
                    </li>
                    <li>
                        <strong>Suppliers and shopping</strong> → become an organized flow → you reduce waste and forgotten items.
                    </li>
                    <li>
                        <strong>Restaurant statistics</strong> → turn everything into trends → you improve shift after shift.
                    </li>
                </ul>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    This is the meaning of a modern restaurant suite: not adding work, but taking it away. 🙂
                </p>
            </div>

            <!-- CTA -->
            <div class="mx-auto mt-16 max-w-3xl text-center sm:mt-20">
                <h3 class="text-xl font-semibold text-gray-900">✅ Want to see the complete suite in action?</h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Request a demo and we will show you the features that are truly useful for your venue: dining room, production, cash register, customers, and analytics.
                    <strong>Available trial versions are limited</strong>: if you want to secure yours, do it now. 😉
                </p>

                <div class="mt-6">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Request a demo
                    </a>
                </div>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    If you are looking for a complete, practical, and integrated <strong>Restaurant Management Software</strong>,
                    this is the right page: the suite is designed for restaurateurs who want more order, more control, and more time. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17709737813"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());

    gtag('config', 'AW-17709737813');
</script>

@endsection
