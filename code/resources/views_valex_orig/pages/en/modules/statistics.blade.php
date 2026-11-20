@extends('layouts.landing')

@section('title')
Restaurant statistics: bookings, customers, revenue, marketing | Risto Pilot
@endsection

@section('meta_description')
Monitor your restaurant’s performance with clear statistics: bookings, customers, performance, marketing, and trends by day and time slot. With Risto Pilot, you turn data into better decisions and more profitable management.
@endsection

@section('og_title')
Restaurant statistics: bookings, customers, revenue, marketing | Risto Pilot
@endsection

@section('og_description')
Monitor your restaurant’s performance with clear statistics: bookings, customers, performance, marketing, and trends by day and time slot. With Risto Pilot, you turn data into better decisions and more profitable management.
@endsection

@section('meta_keywords')
restaurant statistics, restaurant reports, restaurant sales analysis, restaurant dashboard, restaurant management statistics, restaurant revenue, best-selling dishes restaurant, restaurant sales trends, restaurant performance monitoring, optimize restaurant margins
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
            background-image: url('{{asset('assets/images/media/modules/pagina-statistiche.jpg')}}');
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
                                Restaurant statistics: more control, fewer “gut-feeling” decisions
                            </p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                Reservations, customers, performance, and marketing all come together in a single in-app dashboard: choose the time period and read the trends in just a few seconds. The result? You improve shift after shift, fill empty time slots more effectively, and make more confident decisions.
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
                        Statistics
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Restaurant statistics
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Analyze reports, metrics, and charts in a single dashboard with Risto Pilot 📊
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    If you run a restaurant, you already know that “going by gut feeling” is expensive: an understaffed shift, a dining room
                    full at the wrong time, or a slow day you could fill empty time slots with a targeted campaign (see <a href="/en/features/customers-management-and-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Management &amp; Marketing">Customer Management &amp; Marketing</a>).
                    With Risto Pilot’s <strong>restaurant analytics</strong>, you have clear <strong>statistics and reports</strong>
                    that can be consulted in just a few clicks, directly from the app.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    The logic is simple: choose the <strong>metric</strong> (Reservations, Customers, Performance, Marketing),
                    select the <strong>subcategory</strong>, and set the <strong>time period</strong>.
                    In return, you get charts and figures that are immediately easy to read, useful for deciding <em>what to do today</em>
                    and <em>what to improve tomorrow</em>. ✅
                </p>

                <div class="mt-10 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Practical goal:</strong> turn “scattered” data (for example <a href="/en/features/bookings" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Reservations">Reservations</a>, customers, cash register, and marketing)
                        into a measurable <strong>restaurant performance trend</strong>: understand what works, what needs fixing, and where
                        to intervene to increase covers, efficiency, and margin (without complicating your life). 🙂
                        If the goal is to increase margin, also connect purchases and waste with <a href="/en/features/supplier-orders-and-shopping-list" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Shopping List">Smart</a> Shopping List.
                    </p>
                </div>
            </div>

            <!-- INTRO: WHY STATISTICS MATTER -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant statistics: why looking at the numbers helps you work better (and with less stress) 🧠
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant statistics</strong> are not there to “do accounting.”
                    They are there to answer operational questions, the ones that really matter:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>When is it worth pushing a promo?</strong> (slower days and time slots)</li>
                    <li><strong>Where am I losing covers?</strong> (no-shows, cancellations, overbooking, non-optimized slots)</li>
                    <li><strong>Which customers are coming back?</strong> (real loyalty, not just “impressions”)</li>
                    <li><strong>Is the service running smoothly?</strong> (average times, table turnover, peak hours)</li>
                    <li><strong>Are campaigns working?</strong> (sending, reads, results, coupons, and returns)</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    In Risto Pilot, <strong>restaurant statistics analysis</strong> is designed to be read quickly:
                    fewer “consultant-style” charts, more indicators that are useful for making practical decisions for <a href="/en/features/tables-and-rooms-management" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Restaurant Table &amp; Room Management">tables and dining rooms</a>, in the kitchen and at the cash register (and to connect sales and revenue coming from <a href="/en/features/orders-and-cash-register" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders and Cash Register">Orders and Cash Register</a>).
                </p>
            </div>

            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Restaurant statistics</h3>
                <h4 class="font-normal text-sm mb-4">Clearly see what has happened over time so you can make informed and productive decisions.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/statistiche/statistiche-ristorante-app-ristopilot-infografica.jpg" alt="Restaurant statistics infographic in the Risto Pilot app">
                </div>
            </div>

            <!-- RESERVATIONS -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant statistics on Reservations: trends, no-shows, time slots, and sources 📅
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The <a href="/en/features/bookings" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Digital Reservations Agenda in the Risto Pilot app">reservations</a> section helps you read the flow clearly. Not just “how many reservations,”
                    but <strong>how</strong> they arrive, <strong>when</strong> they arrive, and <strong>what quality</strong> they have.
                    This way you can set smarter rules and reduce gaps and unmanageable peaks.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>What you look at (in practice):</strong> reservation trends, reservations by status, last month’s no-shows,
                        reservations by time slot and weekday, average pax, cancellation rate, booking sources.
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The advantage is that you start reasoning by <strong>slots</strong> and <strong>channels</strong>:
                    if a time slot is always “dead,” it is not bad luck... it is a signal.
                    If one source brings more reliable reservations, you can push it more.
                    And if no-shows increase, you can intervene before it becomes a habit.
                </p>
            </div>

            <!-- CUSTOMERS -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant performance trend for Customers: return visits, frequency, retention, and lifetime value 👥
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Customers are not “all the same.” Some come back, some disappear, and some become promoters of your venue.
                    Here, <strong>restaurant analytics</strong> shows you the difference with simple numbers:
                    who is new, who is returning, who comes often, and who needs to be reactivated.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>What you find:</strong> new vs returning, top customers, visit frequency, customers by area,
                        retention, loyalty program members, and customer lifetime value.
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    This is gold for marketing, but also for service: if you understand who your best customers are,
                    you can build a more consistent experience (and far more relevant campaigns).
                    And when retention drops, you see it immediately: not when the “empty” week arrives. 📉
                </p>
            </div>

            <!-- PERFORMANCE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant statistics analysis on Performance: occupancy, dwell time, turnover, and peak hours ⚡️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Here you get into the operational core: how well you are using the space, how long a table stays occupied on average,
                    where bottlenecks occur, and which moments really generate volume.
                    If the restaurant is an organism, this is its diagnostics.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>What you look at:</strong> daily revenue, occupancy rate, average dwell time,
                        peak hours, table turnover, service efficiency.
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    A concrete example: <strong>average dwell time</strong> and <strong>table turnover</strong> are not there
                    to “rush” the customer. They are there to better predict timings, give realistic waiting times, and manage reservations and service without stress.
                    And <strong>occupancy</strong> helps you understand whether you are leaving covers on the table (or if you are running too close to the limit). 🍽️
                </p>
            </div>

            <!-- MARKETING -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Statistics and Reports on Marketing: measure campaigns, reads, and results (without relying on intuition) 💌
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Running campaigns “at random” is like changing the menu without tasting it: sooner or later, you pay for it.
                    With <strong>restaurant statistics</strong> on marketing, you can read what is really happening:
                    how many people you reach, how many open, how many respond, and which messages bring more return visits.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>In practice:</strong> you compare campaigns, understand which communications perform better,
                        and improve over time with small adjustments (audience, copy, timing, coupon).
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    And the best part is that everything remains <strong>tracked</strong>: you do not have to reconstruct information
                    across Excel sheets, chats, and different apps. Your <strong>restaurant performance trend</strong> becomes a readable story,
                    not a puzzle. 🧩
                </p>
            </div>

            <!-- WORKFLOW -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant analytics: how to use statistics in 10 minutes a week (really) ⏱️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>
                        <strong>Open “Restaurant Statistics”</strong> and select the metric (Reservations / Customers / Performance / Marketing).
                    </li>
                    <li>
                        <strong>Set the time period</strong> (last week or last 30 days) and look at trends + peaks.
                    </li>
                    <li>
                        <strong>Identify 1 problem</strong> (for example, a weak time slot, rising no-shows, falling retention).
                    </li>
                    <li>
                        <strong>Take 1 action</strong> (slot rules, targeted campaign, shift optimization, promo on a weak day).
                    </li>
                    <li>
                        <strong>Check again</strong> the following week: if it improves, you see it. If it does not, you change course without wasting months.
                    </li>
                </ol>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    This is the point: <strong>statistics and reports</strong> are not “one more thing.”
                    They become a lightweight habit that gives you more time, control, and peace of mind. 😄
                </p>
            </div>

            <!-- RELATED MODULES -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
                    <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Related Modules 🔗
                    </h2>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        <strong>Statistics</strong> become truly useful when you connect them to the modules that generate the data:
                        sales, reservations, marketing, purchases, and tax management. This way you move from “looking at numbers” to
                        <strong>understanding what to do tomorrow</strong> (and what to stop doing today). 📈
                    </p>
                    </div>

                    <!-- 5 separate rows -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
                    <a href="/en/features/orders-and-cash-register"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        💳
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Orders and Cash Register
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Connect reports to real sales data: average receipt, service peaks, most requested dishes, and revenue trends.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to the module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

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
                                Read occupancy, no-shows, and the channels that bring customers: this way you improve shifts and reduce empty tables.
                            </span>
                            <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                                Go to the module
                                <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                        </span>
                    </a>

                    <a href="/en/features/customers-management-and-marketing"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🎯
                        </span>
                        <span>
                            <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                                Customer Management &amp; Marketing
                            </span>
                            <span class="mt-1 block text-sm leading-6 text-gray-700">
                                Measure what really works: campaign performance, customer returns, redeemed coupons, and the most profitable segments.
                            </span>
                            <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                                Go to the module
                                <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                        </span>
                    </a>

                    <a href="/en/features/supplier-orders-and-shopping-list"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🛒
                        </span>
                        <span>
                            <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                                Smart Shopping List
                            </span>
                            <span class="mt-1 block text-sm leading-6 text-gray-700">
                                Connect purchases to performance: monitor waste, compare suppliers, and understand where you are losing margin.
                            </span>
                            <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                                Go to the module
                                <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                        </span>
                    </a>

                    <a href="/registratore-telematico"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🧾
                        </span>
                        <span>
                            <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                                Telematic Cash Register
                            </span>
                            <span class="mt-1 block text-sm leading-6 text-gray-700">
                                Revenue and tax management in order: documents, receipts, and POS–RT integration to have tracked and consistent figures when you close the day thanks to the Telematic Cash Register.
                            </span>
                            <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                                Go to the module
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
            <div class="mx-auto pb-6 mt-10 max-w-3xl text-center sm:mt-20">
                <h3 class="text-xl font-semibold text-gray-900">✅ Want to see your restaurant’s Statistics in action?</h3>
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Try Risto Pilot with a guided demo: we will show you how to read trends, performance, and marketing
                    in a single dashboard and how to turn numbers into practical choices.
                </p>

                <div class="mt-6">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                    class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Request a demo
                    </a>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>A tip from one restaurateur to another:</strong> if you want to test the suite, do it now.
                    The available trial versions are <strong>limited</strong> and are assigned on a first-come, first-served basis.
                </p>
            </div>

        </div>
    </section>

</div>

@endsection