@extends('layouts.landing')

@section('title')
Restaurant reservation management: online and phone, fewer no-shows | Risto Pilot
@endsection

@section('meta_description')
Manage reservations simply and professionally: tables, time slots, and customer requests always under control. With Risto Pilot, you reduce chaos, avoid mistakes, and cut down on no-shows.
@endsection

@section('og_title')
Restaurant reservation management: online and phone, fewer no-shows | Risto Pilot
@endsection

@section('og_description')
Manage reservations simply and professionally: tables, time slots, and customer requests always under control. With Risto Pilot, you reduce chaos, avoid mistakes, and cut down on no-shows.
@endsection

@section('meta_keywords')
restaurant reservation management, restaurant reservation software, online restaurant reservations, restaurant booking management software, restaurant table management, restaurant table turnover, reduce restaurant no-shows, restaurant waiting list, restaurant booking confirmation, restaurant reservation app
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
            background-image: url('{{asset('assets/images/media/modules/pagina-gestione-prenotazioni.jpg')}}');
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
                                    Restaurant Booking Management: more bookings, less chaos in the dining room
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Every booking is updated and tracked in the schedule
                            </p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                            Customers book from your website, social media, and Google through quick forms, or, if you prefer, via the Telephone Switchboard, and they can modify or cancel via WhatsApp.
                            The result? Less time wasted between calls and messages, fewer no-shows, and a schedule full of customers you can contact again with targeted campaigns.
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
                        Bookings
                    </li>
                </ol>
            </div>

            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Restaurant Booking Management
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Discover how to get bookings from social media, profile customers, and increase your restaurant bookings 🍽️📲
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Bookings are not just “tables to fill”: they are <strong>time saved</strong>, <strong>more organized service</strong>, and
                    <strong>an electronic agenda full of useful contacts</strong>.
                    The point is simple: if customers can book on their own from your website, social media, and Google, you capture more requests and your staff can work better.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    With Risto Pilot, <strong>restaurant booking management</strong> becomes a complete system:
                    <strong>Booking Forms</strong> and the <strong><a href="/en/features/phone-switchboard-for-automatic-reservations" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Telephone Switchboard">telephone switchboard</a></strong> can be shared anywhere, with intelligent customer profiling,
                    operational notifications, and a flow that allows customers to <strong>modify or cancel</strong> without “ping-pong” messaging.
                    The result? Less chaos, fewer no-shows, more control.
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Bookings organized inside the electronic agenda (the team’s working tool)</li>
                    <li>✅ Slim and customizable forms: essential data + useful fields for profiling</li>
                    <li>✅ Bookings from website, social media, Google, telephone switchboard, and direct links</li>
                    <li>✅ Customer autonomy for changes and cancellations via WhatsApp</li>
                    <li>✅ Contacts ready for targeted marketing campaigns (birthdays, slow days, events) 🎯</li>
                </ul>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant booking management: why a truly modern system is needed today 🧠
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    If bookings go through phone calls, messages, paper notes, and WhatsApp groups, the risk is always the same:
                    <strong>errors</strong>, <strong>duplicates</strong>, <strong>changes getting lost</strong>, and staff wasting time when they should be assisting customers.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    A modern <strong>restaurant booking agenda</strong> system does two things well:
                    <strong>it makes booking easy</strong> (for the customer) and <strong>it makes management easy</strong> (for the restaurant).
                    This is where Risto Pilot’s approach comes in: a single control center for bookings, the agenda, and operational communications.
                </p>
            </div>

            <div class="container mt-4 text-center">

                <h3 class="font-semibold mb-4">Automatic restaurant booking management with the Risto Pilot app</h3>
                <h4 class="font-normal text-sm mb-4">Receive more bookings automatically with <strong>80% fewer calls</strong>, thanks to the <a href="/en/features/phone-switchboard-for-automatic-reservations" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Bookings with the Risto Pilot Telephone Switchboard">telephone switchboard</a>, while obtaining customer data that can be consulted at any time.</h4>
                <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/gestione-prenotazioni/infografica-gestione-prenotazioni-ristoranti-app-ristopilot.jpg" alt="Automatic restaurant booking management infographic with the Risto Pilot app">
                </div>

            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Online Restaurant Bookings: capture requests even outside opening hours (without lifting a finger) 🌙
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Online bookings have a huge advantage: <strong>they never close</strong>.
                    Customers book whenever they want, even when the venue is closed or the staff is busy.
                    This means fewer missed opportunities and a more predictable flow, because requests arrive already structured.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    With Risto Pilot, <strong>Online Restaurant Bookings</strong> are not a “separate piece”:
                    they go directly into the restaurant’s electronic agenda, where the team works every day.
                </p>
            </div>

            <div class="mx-auto mt-10 sm:mt-16">
                <h2 class="mx-auto max-w-4xl text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Booking Forms: standard ready-to-use + dedicated forms for events and special occasions 🎉
                </h2>

                <div class="mx-auto mt-8 grid max-w-5xl grid-cols-1 gap-10 sm:grid-cols-2">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Standard Restaurant Booking Form (default)
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            It covers <strong>all timeslots</strong>, all active <a href="/en/features/tables-and-rooms-management" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Table and Room Management">tables and rooms</a>, for <strong>all configured seats</strong>.
                            It is ready to use: you share it and immediately start collecting organized bookings in the agenda.
                        </p>
                        <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
                            <li>Basic booking fields: number of guests, date, time, notes</li>
                            <li>Optional extra fields to profile the customer already during booking</li>
                            <li>Consent managed clearly (including marketing authorization)</li>
                        </ul>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant Booking Forms for events (one or more dedicated links)
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            For occasions where you want total control: <strong>New Year’s Eve Dinner</strong>, <strong>Christmas Lunch</strong>,
                            private parties, themed evenings, tasting menus.
                            You create a specific form for a <strong>day and time</strong> and publish it with a dedicated link.
                        </p>
                        <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
                            <li>Cleaner request management (no “parallel lists”)</li>
                            <li>Clear message for the customer: they are booking that exact event</li>
                            <li>More organized agenda and calmer staff (which never hurts 😄)</li>
                        </ul>
                    </div>
                </div>

                <div class="container mt-4 text-center">

                    <h3 class="font-semibold mb-4">Watch the video on using restaurant booking management</h3>
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                        <iframe
                                src="https://www.youtube.com/embed/Ng6npCmn3wE"
                                title="How to manage bookings with Risto Pilot"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                style="position: absolute; top:0; left:0; width:100%; height:100%;">
                        </iframe>
                    </div>
                    <p class="text-textmuted fs-15 mt-3">
                        <a class="ti-btn bg-success/10 text-success hover:bg-success hover:text-white" href="https://www.youtube.com/playlist?list=PLkdD53R2TKpv4AaUkRQdyZXbbVTxyKkBS">Watch the full playlist</a>
                    </p>
                </div>

            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Bookings from Social Media: from the post to the booking in just a few taps 📣
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    If customers discover you on Instagram, Facebook, or TikTok, they often decide within seconds.
                    The point is to reduce friction: no “send me a DM,” no “call and we’ll see.”
                    With a <strong>Restaurant Booking Form</strong> shareable via link, you bring people directly to action.
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>📌 Link in bio, posts, stories, messages, and sponsored campaigns</li>
                    <li>📌 Dedicated links for specific events (so there is no confusion)</li>
                    <li>📌 Bookings that go straight into the electronic agenda</li>
                </ul>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Bookings from the Internet: when customers search on Google, you need to be bookable ✅
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    When someone searches for “restaurant near me” or reads reviews, they often want to do just one thing:
                    <strong>book</strong>. Making your restaurant bookable at the moment of search means capturing requests that,
                    otherwise, would go to whoever offers a simpler path.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    With Risto Pilot, <strong>Restaurant Bookings from the Internet</strong> become part of the same operational flow:
                    click, form, request in the agenda, notification to the team. No gaps, no “where did we write it down?”.
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Booking App: operational notifications and request management without chaos 🔔
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Every request reaches the staff clearly: <strong>Risto Pilot app</strong>, <strong>WhatsApp</strong>, or <strong>Telegram</strong>.
                    In one click, the booking opens, the customer history is checked, and a decision is made:
                    <strong>accept</strong>, <strong>modify</strong>, or <strong>reject</strong>.
                </p>

                <blockquote class="mt-8 rounded-lg border-l-4 border-indigo-600 bg-gray-50 p-6">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>In practice (real flow):</strong><br>
                        the customer fills out the form, the restaurant receives a notification, the team manages the request, and the customer receives status updates via WhatsApp.
                    </p>
                </blockquote>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Online Restaurant Bookings: autonomous changes and cancellations via WhatsApp (without chasing anyone) 📲
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    After booking, the customer receives a WhatsApp message with practical tools to interact with the system:
                    they can <strong>change the time</strong>, <strong>number of guests</strong>, <strong>notes</strong>, and even <strong>cancel</strong>.
                    Every change arrives as a tracked request, and the restaurant handles it through the same management flow.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The result: <strong>fewer phone calls</strong>, fewer scattered messages, fewer changes “lost in the group.”
                    And yes: less stress too. Because booking anxiety should not be on the menu 😄
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant booking management: reduce no-shows and overbooking by configuring seats and time slots 🚫🗓️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Good management does not mean “taking more bookings and then seeing what happens.”
                    It means distributing covers well, avoiding unmanageable peaks, and protecting the service.
                    With Risto Pilot, you can configure <strong>bookable seats for each weekly time slot</strong>:
                    this way, you avoid overbooking and make the dining room more predictable.
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Bookable seats configurable by time slot</li>
                    <li>✅ Changes and cancellations tracked in the customer profile</li>
                    <li>✅ (Optional) confirmation and guarantee strategies to reduce no-shows</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The point is to achieve more regular service: fewer empty tables “by surprise” and fewer evenings that feel like playing Tetris with covers. 🧩
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Bookings from the Internet: collected data becomes returning customers (with targeted marketing) 💌
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The “hidden” advantage of a well-designed booking system is that it builds an asset:
                    <strong>a real customer address book</strong> (not a random list). If you choose to include useful fields in the form and collect consent clearly,
                    those contacts become the basis for targeted campaigns in the app (<a href="/en/features/customers-management-and-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Automatic Customer Marketing">Automatic Customer Marketing</a>).
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>🎂 Birthdays: personalized messages and invitations</li>
                    <li>📉 Slow days and times: targeted promotions to fill them</li>
                    <li>🎉 Special events: invitations to the right customers, at the right time</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    It is not “random” marketing: it is marketing based on data and consent. And that is appreciated by both restaurateurs and customers. ✅
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Booking Forms: how it works in practice (briefly) ⚙️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>The customer reaches the form from the website, social media, Google, or a direct link.</li>
                    <li>The system recognizes the number: if the customer is already registered, they only fill in the necessary data.</li>
                    <li>The request enters the electronic agenda and the team receives a notification on the app, WhatsApp, and/or Telegram.</li>
                    <li>The restaurant accepts, modifies, or rejects; the customer is updated via WhatsApp.</li>
                    <li>The customer can modify or cancel independently; every change remains tracked.</li>
                </ol>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    This is where the difference is felt: the booking is not a problem to manage, but a process that flows. 🚀
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Booking App: frequently asked questions (FAQ) 🙋
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant booking management: does the customer have to use WhatsApp?</strong><br>
                    WhatsApp makes everything faster and more autonomous for changes and cancellations, but management remains centralized in the agenda and the team can always intervene.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant Bookings from Social Media: can I create different links for different events?</strong><br>
                    Yes: you can create multiple forms, even dedicated to a specific event on a precise day and time, and publish each link wherever you prefer.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Online Restaurant Bookings: how do I avoid peaks and overbooking?</strong><br>
                    By configuring available seats by time slot and distributing covers in the most sustainable way for your service.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant Bookings from the Internet: how is customer data used?</strong><br>
                    It is used to manage bookings and, only with authorization, to send targeted and relevant marketing communications.
                </p>
            </div>

            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
                    <div class="flex items-start justify-between gap-6">
                    <div>
                        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Related Modules 🔗
                        </h2>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                        <strong>Restaurant Booking Management</strong> performs at its best when connected to the other modules:
                        you turn calls into bookings, optimize the dining room, reactivate customers, and measure conversions and no-shows.
                        </p>
                    </div>
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <a href="/en/features/phone-switchboard-for-automatic-reservations"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        ☎️
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Telephone Switchboard
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Calls → bookings: you capture requests even outside opening hours and feed them directly into the agenda.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/en/features/tables-and-rooms-management"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🪑
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Table and Room Management
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Assignment and dining room optimization: clear maps, capacity under control, more organized service.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/en/features/customers-management-and-marketing"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        💌
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Automatic Marketing
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Customer reactivation and follow-up: targeted campaigns, coupons, and scheduled messages to fill the gaps.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/en/features/customer-surveys"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        ⭐
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Customer Survey
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Post-service feedback: reward those who complete surveys with a coupon and manage the customer before negative comments appear on social media.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/en/features/statistics"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        📈
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Statistics and Reports
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Conversions, no-shows, and channels: understand what brings customers and what creates losses, without relying on gut feeling.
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

            <div class="mx-auto mt-16 max-w-3xl text-center sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant booking management: try the suite now (limited trials) ✅
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The best way to understand how much time a well-designed <strong>restaurant booking management</strong> system can free up is simple: try it in the field.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>👉 Try Risto Pilot now:</strong> available trial versions are limited.
                    If you want to secure trial access, do it now and bring order to your bookings before the next “battle service.” 😄
                </p>

                <div class="mt-8">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Request a demo
                    </a>
                </div>

                <p class="mt-4 pb-6 text-base leading-7 text-gray-700">
                    Fewer phone calls, less confusion, more bookings organized in the agenda. And more time for what matters: hospitality. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

@endsection