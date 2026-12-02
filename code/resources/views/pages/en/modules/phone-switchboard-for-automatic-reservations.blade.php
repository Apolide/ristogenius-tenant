@extends('layouts.landing')

@section('title')
Restaurant reservations call center: stop missing calls | Ristora.app
@endsection

@section('meta_description')
Manage calls and reservations without chaos: Ristora.app Call Center helps your restaurant avoid missing requests, record customer details, and coordinate tables and availability quickly and professionally.
@endsection

@section('og_title')
Restaurant reservations call center: stop missing calls | Ristora.app
@endsection

@section('og_description')
Manage calls and reservations without chaos: Ristora.app Call Center helps your restaurant avoid missing requests, record customer details, and coordinate tables and availability quickly and professionally.
@endsection

@section('meta_keywords')
restaurant reservations call center, restaurant phone system, restaurant call management, restaurant reservation software phone, phone reservations restaurant, virtual call center restaurant, restaurant reservation system, restaurant booking request management, stop missing restaurant calls, restaurant table management
@endsection


@section('contact-btn-href')
/{{app()->getLocale()}}/request-demo#contact
@endsection

@section('content')

@include('layouts.sidebar.landing')

<div class="main-content ristora-public-feature !p-0 landing-main dark:text-defaulttextcolor/70">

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
            background-image: url('{{asset('assets/images/media/modules/pagina-ivr-centralino-telefonico-prenotazioni.jpg')}}');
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
                                    Telephone Switchboard: more bookings, fewer calls to the restaurant       
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Every call becomes a managed and tracked booking
                            </p>
                            <div class="fs-16 mb-1 text-fixed-white op-7">
                                Every call is intercepted, guided, and turned into a booking that is immediately added to the schedule.
                            </div>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                <strong>The result? Less time on the phone, fewer no-shows, and more customers in the venue.</strong>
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
                        <a class="flex items-center text-primary hover:text-primary dark:text-primary" href="/en/features" title="Features">
                            Features
                            <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-gray-300 dark:text-white/10 rtl:rotate-180"></i>
                        </a>
                    </li>
                    <li class="text-sm text-gray-500 dark:text-white/70 hover:text-primary truncate" aria-current="page">
                        Telephone switchboard
                    </li>
                </ol>
            </div> 

            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Restaurant Booking Telephone Switchboard
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Discover how to intercept more customers and save time with Ristora.app’s innovative restaurant booking system ☎️📲
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    If you run a restaurant, you already know: <strong>phone bookings do not arrive “when you have time”</strong>. They come when you are in the middle of service, when you are handling an issue in the dining room, when
                    the line drops, or when the venue is closed. And every missed call is not just a phone call: it is often a table that goes elsewhere.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    With <strong>Ristora.app</strong> you can turn the classic phone call into a modern and automatic process: <strong>Telephone Switchboard (IVR) + WhatsApp + electronic booking calendar</strong>. The result? 📌 More
                    requests intercepted, less time on the phone, fewer lost requests, and <a href="/en/features/bookings" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Booking Calendar">bookings</a> organized inside the app, plus useful contacts to bring customers back with <a href="/en/features/customers-management-and-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Management & Marketing">targeted campaigns</a>.
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ The customer chooses: book independently or speak with an operator</li>
                    <li>✅ Bookings, changes, and cancellations managed via WhatsApp</li>
                    <li>✅ Notifications to the restaurant on the Ristora.app app, WhatsApp, and/or Telegram</li>
                    <li>✅ Electronic booking calendar always updated and accessible to the team</li>
                    <li>✅ Fewer no-shows and more control over covers and time slots thanks to <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics">statistics and reports</a></li>
                </ul>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant telephone switchboard: why “not answering” means losing bookings ☎️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Phone calls do not respect staff shifts. And during busy hours, answering means interrupting work: whoever is at the register stops, whoever is in the dining room loses focus, whoever is in the kitchen... understandably
                    cannot leave the stove.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The point is not “making more calls.” The point is <strong>turning every call into an organized booking channel</strong>, without making everything depend on immediate availability. This is exactly
                    where the <strong>restaurant telephone switchboard</strong> by Ristora.app comes in.
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Booking Telephone Switchboard: how Ristora.app’s IVR works 📞➡️📲
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    When a customer calls, the <strong>Restaurant Booking Telephone Switchboard</strong> answers automatically with a clear and very fast voice message. The customer chooses using the phone keypad:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>1</strong> = receives a WhatsApp message with the link to book</li>
                    <li><strong>2</strong> = is redirected to an operator (to the number chosen by the restaurant)</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    In practice: <strong>the phone stops being a bottleneck</strong> and becomes a guided system. The customer is not left hanging, the restaurant does not have to rush, and the booking ends up where
                    it is supposed to: inside the electronic booking calendar.
                </p>

                <div class="container mt-4 text-center">
                    <h3 class="font-semibold mb-4">Infographic showing how the Restaurant Booking Telephone Switchboard works</h3>
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                        <img src="/assets/images/media/modules/centralino-telefonico-prenotazioni/ristopilot-infografica-centralino-telefonico-prenotazioni.jpg" alt="Infographic of how the Ristora.app restaurant booking telephone switchboard works">
                    </div>
                </div>

                <blockquote class="mt-8 rounded-lg border-l-4 border-indigo-600 bg-gray-50 p-6">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>This is an example of what the telephone switchboard voice will say:</strong><br>
                        “Thank you for calling the Restaurant. To book a table, press 1. To speak with an operator, press 2.”
                    </p>
                </blockquote>

            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Phone bookings with switchboard: from the customer’s WhatsApp to the booking form 🟢
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    When the customer chooses the “book” option, they immediately receive a WhatsApp message with a link. The link leads to a simple, guided, and fast form. The customer enters the essential data (covers, date, time,
                    notes) and sends the request.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Clear benefit for the restaurateur:</strong> the customer completes the booking without occupying the phone, and <strong>the request arrives already organized</strong> in the system. 🕒
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Clear benefit for the customer:</strong> they book in a few taps, even if the restaurant is busy or outside opening hours. 📲
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Bookings from the Switchboard: everything ends up in the electronic booking calendar (and nothing gets lost anymore) 🗓️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The difference between “a booking taken on the fly” and a well-managed booking is one thing: <strong>traceability</strong>.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    With <strong>Restaurant Bookings from the Switchboard</strong> by Ristora.app, every request ends up in the electronic booking calendar: the staff’s working tool. And the team receives notifications on the <strong>Ristora.app app</strong>, <strong>WhatsApp</strong>, and/or <strong>Telegram</strong>, so there is no need to “stay by the phone” to understand what is happening.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    In addition, the system recognizes the phone number: if it is a customer already in the database, the form asks only for the necessary data. ✅ Less friction, more conversions.
                </p>

                <div class="container mt-4 text-center">
                    <h3 class="font-semibold mb-4">Watch the video on using the switchboard for restaurant bookings</h3>
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                        <iframe
                                src="https://www.youtube.com/embed/Ng6npCmn3wE"
                                title="How to manage bookings with Ristora.app"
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
                    Restaurant Booking Switchboards: accept, change, or reject with one click (without endless back-and-forth) ✅
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Booking communications become fast and clean. Messages sent to the restaurant and the customer can include interaction buttons (e.g. “View booking”).
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win for the restaurateur:</strong> you can see the customer’s history and quickly decide whether to accept, modify, or reject. No ping-pong of calls. 🔁
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win for the customer:</strong> they always receive the updated status of the booking and know what to expect. 👍
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Phone bookings with switchboard: the customer changes or cancels independently (and you save hours) ⏱️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    One of the most “expensive” things for a restaurant is micro-changes: “let’s move it by half an hour”, “we’re 7 not 6”, “I’m adding a note”.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    With <strong>phone bookings with switchboard</strong> and WhatsApp management, the customer can <strong>change time, covers, notes</strong> and even <strong>cancel</strong> independently.
                    When this happens, you receive the notification and can handle it like a new request.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win for the restaurateur:</strong> fewer phone calls, fewer interruptions, booking calendar always up to date. 🧠
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win for the customer:</strong> freedom and speed: no waiting, no “call back later”. 📲
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                    <div class="md:w-2/3">
                        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                            Phone bookings with switchboard: the customer changes or cancels independently (and you save hours) ⏱️
                        </h2>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            One of the most “expensive” things for a restaurant is micro-changes: “let’s move it by half an hour”, “we’re 7 not 6”, “I’m adding a note”.
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            With <strong>phone bookings with switchboard</strong> and WhatsApp management, the customer can
                            <strong>change time, covers, notes</strong> and even <strong>cancel</strong> independently.
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            The customer can make changes <strong>directly from WhatsApp through dedicated buttons</strong>. 
                            When this happens, you receive the notification and can handle it like a new request.
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            <strong>All win for the restaurateur:</strong> fewer phone calls, fewer interruptions, booking calendar always up to date. 🧠
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            <strong>All win for the customer:</strong> freedom and speed: no waiting, no “call back later”. 📲
                        </p>
                    </div>

                    <div class="mt-6 md:mt-0 md:w-1/3 flex justify-center">
                        <img
                            src="/assets/images/media/modules/centralino-telefonico-prenotazioni/ristopilot-whatsapp-user-prenotazione-accettata-modificabile-in-autonomia.jpg"
                            alt="Customer-managed booking handling through Ristora.app WhatsApp interactive messaging"
                            class="max-w-full h-auto"
                        />
                    </div>

                </div>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Booking Telephone Switchboard: fewer no-shows, more control over covers and time slots 🚫
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    A no-show is not “bad luck.” It is often a process problem: confirmations, communications, unrecorded cancellations, unintentional overbooking.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    With <strong>Restaurant Booking Telephone Switchboard</strong> you can:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Record cancellations and changes automatically and in a traceable way</li>
                    <li>✅ Easily configure the number of bookable seats for each weekly time slot</li>
                    <li>✅ Avoid unmanageable peaks and overbooking by distributing covers better</li>
                    <li>✅ (If included in your setup) activate confirmations and guarantee options to reduce no-shows</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Practical result:</strong> fewer “surprise” empty tables and a more manageable service even on difficult days. 🍽️
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant telephone switchboard: local numbering and redirection to the operator 🔁
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The <strong>restaurant telephone switchboard</strong> can, if desired, have a <strong>local phone number</strong>. If the customer wants to speak with a person, they just press 2 and the call
                    is <strong>redirected to the number chosen by the restaurant</strong>.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    This is important because the system remains flexible: <strong>automation when needed</strong>, but with the possibility of handing over to an operator when the request is specific or when you
                    want to personally manage the relationship. 🤝
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                    <div class="md:w-2/3">
                        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                            Restaurant Bookings from the Switchboard: more useful contacts today, more returning customers tomorrow 💌
                        </h2>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Every booking is not just a table: it is a real contact, a preference, an occasion, a relationship.
                            And here is where the “useful” magic happens (not the smoke-and-mirrors kind):
                            <strong>the contacts entered into the booking calendar become the basis for targeted marketing</strong>.
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            With Ristora.app, when the customer has given
                            <strong>authorization for marketing communications</strong>,
                            you can use that data for smart campaigns inside the app:
                        </p>

                        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                            <li>🎂 Birthdays and special occasions (targeted messages, not spam)</li>
                            <li>📉 Slower days and times (smart promotions to fill seats)</li>
                            <li>🎉 Special events and themed evenings (invitations to the right customers)</li>
                        </ul>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            <strong>Total all win:</strong> the restaurant fills better, the customer receives relevant offers,
                            and communication becomes more respectful (because it is based on consent and interest). ✅
                        </p>
                    </div>

                    <div class="mt-6 md:mt-0 md:w-1/3 flex justify-center">
                        <img
                            src="/assets/images/media/modules/centralino-telefonico-prenotazioni/ristopilot-centralino-telefonico-invio-messaggio-whatsapp-al-cliente-per-prenotare.jpg"
                            alt="Restaurant Booking Telephone Switchboard by Ristora.app sending a WhatsApp message to the customer to book"
                            class="max-w-full h-auto"
                        />
                    </div>

                </div>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Booking Switchboards: when it really makes a difference (practical cases) 🕒
                </h2>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>📞 Busy line or staff occupied: the customer still books</li>
                    <li>🌙 Outside opening hours: the call is not lost, it gets converted</li>
                    <li>⚡ Technical issues or moments of chaos: the IVR keeps order</li>
                    <li>🍽️ During service: fewer interruptions, more focus on the customer in the dining room</li>
                </ul>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Phone bookings with switchboard: how to activate it in just a few steps ⚙️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>Choose the numbering</strong> (local) and configure the IVR menu (key 1 / key 2)</li>
                    <li><strong>Set up redirection</strong> to the operator (number chosen by the restaurant)</li>
                    <li><strong>Customize the WhatsApp message</strong> and the link to the booking form</li>
                    <li><strong>Configure covers and time slots</strong> to avoid overbooking with <a href="/en/features/tables-and-rooms-management" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Table and Dining Room Management">table and dining room management</a></li>
                    <li><strong>Activate notifications</strong> on the Ristora.app app, WhatsApp, and/or Telegram for the team</li>
                    <li><strong>Connect the forms</strong> also to your channels (Google, social, website) for multichannel bookings</li>
                </ol>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The result is a flow where every channel leads to the same point: an <strong>organized electronic booking calendar</strong>. 🗓️
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant Booking Telephone Switchboard: frequently asked questions (FAQ) 🙋
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant Booking Telephone Switchboard: does the customer need WhatsApp?</strong><br>
                    Recommended, because it makes everything faster. In any case, the system can always provide the option “speak with an operator”.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant telephone switchboard: what if the customer wants to speak with a person?</strong><br>
                    By pressing 2, the call is redirected to the number chosen by the restaurant. So automation does not “cut off” the relationship: it organizes it.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant Bookings from the Switchboard: do customer changes create chaos?</strong><br>
                    No: every change arrives as a tracked and notified request. And the booking calendar remains updated in real time.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Phone bookings with switchboard: how is customer data used?</strong><br>
                    Data is used to manage bookings and, only with authorization, to send targeted and relevant marketing communications. No “blanket” communication.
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
                        The <strong>Restaurant Telephone Switchboard</strong> works best when it is connected to the flow:
                        booking → table availability → follow-up. Here you will find the modules that complete the process.
                        </p>
                    </div>
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-4">
                    <a href="/en/features/bookings"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        📅
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Booking Management
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Core use case: all requests (phone and online) enter the booking calendar, with notifications and quick handling.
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
                            Table Management
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Availability and assignments: you control capacity and dining room setup, avoid overbooking, and organize service neatly.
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
                            Automatic marketing
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Customer reactivation and follow-up: you use the contacts collected from the switchboard to send targeted campaigns,
                            coupons, and reminders (only to those who authorize it), filling slower periods.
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
                    Restaurant Booking Telephone Switchboard: try the suite now (limited tests) 🚀
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    If you want to see live how much time a well-built <strong>Restaurant Booking Telephone Switchboard</strong> can free up, the best way is simple: <strong>try it</strong>.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>👉 Try Ristora.app now:</strong> available trial versions are limited.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    If you want to secure trial access, do it now and bring order to bookings (before the next “battle” service). 😄
                </p>    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Request a demo</strong> and discover how to turn calls into organized bookings inside the electronic booking calendar, with fewer phone calls and more control.
                </p>

                <div class="mt-8">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Request a demo
                    </a>
                </div>

                <p class="mt-4 pb-6 text-base leading-7 text-gray-700">
                    Trial versions are limited: if you want to try it, now is the right time.
                </p>
            </div>

        </div>
    </section>
    
</div>

@endsection
