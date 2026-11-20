@extends('layouts.landing')

@section('title')
Restaurant table and dining room management: interactive table layout | Ristora.app
@endsection

@section('meta_description')
Manage your restaurant’s tables and dining rooms with a clear digital floor plan: bookings, shifts, and covers always under control. With Ristora.app, you organize the dining area smoothly, reduce errors, and improve the customer experience.
@endsection

@section('og_title')
Restaurant table and dining room management: interactive table layout | Ristora.app
@endsection

@section('og_description')
Manage your restaurant’s tables and dining rooms with a clear digital floor plan: bookings, shifts, and covers always under control. With Ristora.app, you organize the dining area smoothly, reduce errors, and improve the customer experience.
@endsection

@section('meta_keywords')
restaurant table management, restaurant dining room management, restaurant table layout, digital restaurant table layout, restaurant table management software, restaurant dining room organization, restaurant table turnover, restaurant cover management, restaurant floor plan, restaurant table and dining room management software
@endsection


@section('contact-btn-href')
/{{app()->getLocale()}}/request-demo#contact
@endsection

@section('content')

@include('layouts.sidebar.landing')

<div class="main-content !p-0 landing-main dark:text-defaulttextcolor/70">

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
            background-image: url('{{asset('assets/images/media/modules/pagine-gestione-sale-tavoli-ristorante.jpg')}}');
        }

        [data-nav-layout=horizontal] .landing-body .section {
            padding-bottom: 0px;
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
                                    Manage dining rooms and tables quickly and intuitively from any device
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Every dining room becomes an organized, updated, and easy-to-use floor plan
                            </p>
                            <div class="fs-16 mb-1 text-fixed-white op-7">
                                You configure dining rooms and tables, place them with drag & drop (alignment, resize, and rotation), and organize seating more efficiently.
                            </div>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                <strong>The result? Less chaos in the dining room, fewer assignment errors, and smoother service.</strong>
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

    <section class="bg-white pt-5">
        <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
            <div class="mx-auto pb-5">
                <ol class="flex items-center whitespace-nowrap min-w-0">
                    <li class="text-sm">
                        <a class="flex items-center text-primary hover:text-primary dark:text-primary" href="/en/features">
                            Features
                            <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-gray-300 dark:text-white/10 rtl:rotate-180"></i>
                        </a>
                    </li>
                    <li class="text-sm text-gray-500 dark:text-white/70 hover:text-primary truncate" aria-current="page">
                        Tables and Dining Rooms
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">

                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Restaurant Table and Dining Room Management
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Discover how to configure dining rooms and tables intuitively and organize service with Ristora.app (from any device) 🗺️🍽️
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    The dining room is your “engine”: if tables and spaces are clear, service runs smoothly. If they are not, even the best staff ends up
                    improvising with tables to move, capacities to remember by heart, and layouts to redo a thousand times.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    With Ristora.app’s <strong>restaurant Table and Dining Room Management</strong>, you build a precise, updated, and easy-to-use map:
                    each table has its dining room, its capacity, and its position. The result is easy to see: more order, more speed, fewer mistakes. ✅
                    When the table map is clear, ordering and billing also flow better with <a href="/en/features/orders-and-cash-register" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders and Checkout">Orders and Checkout</a>.
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Configure dining rooms and capacities in just a few minutes</li>
                    <li>✅ Create tables with min/max seats and shape (square, rectangular, circular)</li>
                    <li>✅ Place them on a graphic map with drag & drop, alignment, resize, and rotation</li>
                    <li>✅ The map can scroll (overflow) to manage even “table-packed” dining rooms without going crazy</li>
                </ul>
            </div>

            
            <!-- PERCHÉ CONVIENE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                Restaurant Table and Dining Room Management: why a well-made table map immediately improves service ⚡
            </h2>

            <p class="mt-4 text-base leading-7 text-gray-700">
                Effective table management is not “aesthetic”: it is operational. When the dining room is well mapped, staff can instantly see where to place a party of 2, 4,
                a group, or a table that can expand in seating. And above all, they work with a logic: less “where do we put them?”, more “how do we make them comfortable?”.
            </p>

            <p class="mt-4 text-base leading-7 text-gray-700">
                In practice, a good <strong>Restaurant Dining Room and Table Management App</strong> helps you:
                reduce assignment errors, avoid awkward layouts, speed up dining room organization, and keep consistency between real capacity and service (which you can also read in <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics">Statistics</a>: occupancy, turnover, peak hours).
                It is one of those things that, once active, makes you wonder how you managed before. 😄
            </p>
            </div>

            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Intuitive Dining Room Management</h3>
                <h4 class="font-normal text-sm mb-4">See table availability in real time for each time slot or the status of table <a href="/en/features/bookings" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Restaurant Reservation Agenda">reservations</a></h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/gestione-sale-tavoli/gestione-sala-ristorante-vista-sala-con-tavoli-prenotati-app-ristopilot.jpg" alt="Restaurant dining room management, dining room view with reserved tables in the Ristora.app app">
                </div>
            </div>
            
            <!-- SALE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                Restaurant Dining Room and Table Management App: simple and organized Room configuration 🏷️
            </h2>

            <p class="mt-4 text-base leading-7 text-gray-700">
                <strong>Restaurant Table and Dining Room Management</strong> always starts with the rooms. Ristora.app lets you define dining rooms with the essential fields:
                <strong>name</strong> and <strong>capacity</strong>. No unnecessary frills: just the information you really need to work well.
            </p>

            <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
                <h3 class="text-lg font-semibold text-gray-900">
                Restaurant Table and Dining Room Management: what you gain by configuring rooms properly ✅
                </h3>
                <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
                <li>A clear structure: indoor dining room, outdoor area, veranda, private room... each with its own logic.</li>
                <li>A reference capacity to organize service without “guessing”.</li>
                <li>A stable base on which to place tables and make the map readable at first glance.</li>
                </ul>
            </div>
            </div>

            
            <!-- TAVOLI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                Restaurant Table and Dining Room Management: Table configuration with capacities, shapes, and position 🪑
            </h2>

            <p class="mt-4 text-base leading-7 text-gray-700">
                Every table is not just “a number”: it is an operational element. In Ristora.app, within the <strong>restaurant graphic dining room and table management</strong>,
                you can define the key fields for each table:
                <strong>room</strong>, <strong>name</strong>, <strong>min pax</strong>, <strong>max pax</strong>,
                <strong>position</strong> (coordinates), and <strong>shape</strong> (square, rectangular, circular).
            </p>

            <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900">
                Restaurant Dining Room and Table Management App: why min/max seating saves your day 👌
                </h3>
                <p class="mt-3 text-base leading-7 text-gray-700">
                Setting <strong>min pax</strong> and <strong>max pax</strong> makes the dining room more “predictable”: it prevents you from randomly assigning a small table to a group
                or wasting a large table on a couple when you cannot afford to. It is a simple choice that brings order to decision-making.
                </p>
            </div>

            <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
                <h3 class="text-lg font-semibold text-gray-900">
                Restaurant Table and Dining Room Management: table shapes (square, rectangular, circular) for a more realistic map 🧩
                </h3>
                <p class="mt-3 text-base leading-7 text-gray-700">
                Shape is not a detail: it helps you visualize spaces better and create a map that truly resembles your dining room.
                This makes it quicker to read and reduces misunderstandings during service (especially during busy moments).
                </p>
            </div>
            </div>

            
            <!-- EDITOR GRAFICO -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant graphic dining room and table management: editor with drag & drop, alignment, resize, and rotation 🧲
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The heart of <strong>restaurant Table and Dining Room Management</strong> is the graphic editor: it is used to position tables precisely,
                    with a “map-like” experience rather than a “list-like” one.
                    The goal is simple: help waitstaff and service managers work efficiently, without having to guess.
                </p>


                <div class="mt-8 space-y-8">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant graphic dining room and table management: precise positioning with drag & drop 🎯
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Tables are positioned by dragging them into the dining room. It is the fastest way to reproduce the real dining room
                            and make changes when you change the layout (seasonally, for events, or for new space requirements).
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant graphic dining room and table management: vertical and horizontal alignment “at a glance” 📐
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Before “dropping” one table next to another, it should be clear whether they are aligned.
                            For this reason, the editor includes behavior that makes vertical and horizontal alignment obvious,
                            so you can build tidy rows and keep the floor plan clean and readable.
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant graphic dining room and table management: resizable and rotatable tables to fit spaces 🔄
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Not all dining rooms are “perfect”: columns, corners, passageways, walls, narrow outdoor areas.
                            That is why tables can be <strong>resized</strong> and <strong>rotated</strong>.
                            This makes the map truly faithful to reality, rather than an approximate representation.
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant graphic dining room and table management: large dining rooms? the map scrolls (overflow) without limits 🧭
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Some venues have lots of seats, multiple dining rooms, or dense layouts.
                            The editor is designed to handle <strong>vertical and horizontal overflow</strong>: the room can scroll to contain many tables,
                            preventing the map from “breaking” or becoming unmanageable when the layout exceeds the visible space.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- CONSIGLI PRATICI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Table and Dining Room Management: practical tips to optimize space and service flow 🧠
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    A good table map is not just for “putting tables in order”: it helps people move well,
                    reduces friction, and keeps service stable even when the place is full... and the transfer of orders to the kitchen becomes smoother with <a href="/en/features/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a>.
                    Here are some practical choices that almost always work:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>Draw the walkways first</strong>: leave comfortable paths for staff and guests, then place the tables.</li>
                    <li><strong>Group by logic</strong>: create “zones” (even just visually) to improve staff organization (even better if aligned with <a href="/en/features/shift-schedule" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Staff Shift Schedule">Shift Schedule</a>).</li>
                    <li><strong>Respect real capacity</strong>: room capacity and table min/max should reflect how you actually work, not “how it would be nice”.</li>
                    <li><strong>Prepare the room for groups</strong>: plan tables with flexible capacities and a coherent layout.</li>
                    <li><strong>Update when you change the layout</strong>: an accurate map is gold, an outdated map only creates confusion.</li>
                </ul>
            </div>

            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Restaurant Dining Room and Table Management</h3>
                <h4 class="font-normal text-sm mb-4">Quickly change the table layout in the dining room and make the changes immediately available to all staff.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/gestione-sale-tavoli/gestione-sala-tavoli-ristorante-app-ristopilo-infografica.jpg" alt="Restaurant dining room and table management infographic in the Ristora.app app">
                </div>
            </div>
            
            <!-- WORKFLOW -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Dining Room and Table Management App: quick setup in 6 steps ⚙️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>Create the <strong>rooms</strong> with name and capacity.</li>
                    <li>Add the <strong>tables</strong> by choosing the room and name.</li>
                    <li>Set <strong>min pax</strong> and <strong>max pax</strong> for each table.</li>
                    <li>Choose the <strong>shape</strong> (square, rectangular, circular).</li>
                    <li>Position them on the map with <strong>drag & drop</strong>, alignment, <strong>resize</strong>, and <strong>rotation</strong>.</li>
                    <li>Save: the map is ready to be used as an operational reference.</li>
                </ol>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    It is a job you do properly once... and then it repays you every day in order, speed, and control. ✅
                </p>
            </div>

            <!-- MODULI CORRELATI -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
                    <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Related Modules 🔗
                    </h2>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        <strong>Restaurant Table and Dining Room Management</strong> is the “bridge” between reservations, service, and checkout:
                        when the modules communicate with each other, you assign covers better, serve faster, and close bills without issues.
                    </p>
                    </div>

                    <!-- 4 righe separate -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
                    <a href="/en/features/bookings"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        📅
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Reservation Management
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Book → assign flow: requests enter the agenda and you turn them into managed tables, without overbooking.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/en/features/orders-and-cash-register"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🧾
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Orders and Checkout
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Table → order → bill: from the dining room to closing, every consumption remains tracked and ready to be billed.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/en/features/kitchen-display-system"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🍳
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            KDS
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Order transfer to the kitchen: courses arrive in real time to the departments and their status becomes visible again in the dining room.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/registratore-telematico"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        💳
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Telematic Cash Register
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Pay bill → electronic receipt: tracked receipt or invoice, for the customer and for the Italian Revenue Agency.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>
                    </div>
                </div>
            </div>


            <!-- CTA -->
            <div class="mx-auto pb-6 mt-16 max-w-3xl text-center sm:mt-20">
                <h3 class="text-xl font-semibold text-gray-900">
                    Restaurant Table and Dining Room Management: try it now (limited tests) 🚀
                </h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Do you want to see live how the <strong>restaurant graphic dining room and table management</strong> works and how much it can simplify service organization?
                    <strong>Try the suite now</strong>: available trial versions are limited.
                </p>

                <div class="mt-6">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                    class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Request a demo
                    </a>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    More order in the dining room. More control over service. More time to run your restaurant the right way. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

@endsection