@extends('layouts.landing')

@section('title')
Restaurant marketing: manage customers and increase bookings | Ristora.app
@endsection

@section('meta_description')
Collect customer data and create targeted marketing campaigns to bring them back more often. With Ristora.app, you can manage CRM, customer loyalty, and promotions in an easy and measurable way.
@endsection

@section('og_title')
Restaurant marketing: manage customers and increase bookings | Ristora.app
@endsection

@section('og_description')
Collect customer data and create targeted marketing campaigns to bring them back more often. With Ristora.app, you can manage CRM, customer loyalty, and promotions in an easy and measurable way.
@endsection

@section('meta_keywords')
restaurant customer management, restaurant marketing, restaurant marketing software, restaurant CRM, restaurant CRM software, restaurant customer loyalty, repeat customers restaurant, targeted restaurant promotions, restaurant marketing automation, increase restaurant bookings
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
            background-image: url('{{asset('assets/images/media/modules/pagina-gestione-clienti-e-marketing.jpg')}}');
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
                                    Customers who return with targeted campaigns, coupons, surveys, and electronic loyalty cards (all in-app)
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Customers choose quickly: to bring them back, you need effective marketing.</p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                Send surveys, offer loyalty cards, or filter contacts and send campaigns that reward customers with coupons: fewer empty tables, more repeat visits, less wasted time.</div>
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
                        Customers and Marketing
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Restaurant customer management and marketing
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Discover how to bring customers back with targeted campaigns, coupons, surveys, and electronic loyalty cards (all in-app) 💌🎯
                </h2>

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Today, customers choose quickly, change their minds even faster, and remember your venue... only if you make it easy for them.
                    The difference is not “doing marketing,” but <strong>doing relevant marketing</strong>: the right messages, at the right time, to the right people.
                </p>

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    With Ristora.app, <strong>restaurant customer management</strong> and <strong>in-app restaurant marketing</strong> work together:
                    contacts enter in an organized way, consent is clear, and you can create campaigns via <strong>Email or Telegram</strong>, add <strong>coupons</strong>, use <a href="/en/features/customer-surveys" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Survey">post-service surveys</a> to improve reputation and loyalty, activate the <strong>electronic loyalty card</strong>, and measure what really works.
                    The result? <strong>Fewer empty tables</strong>, more returning customers, less wasted time. 😄
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Restaurant marketing management: targeted campaigns via Email or Telegram (also scheduled)</li>
                    <li>✅ Customer management and marketing app: advanced segmentation (birthdays, last visit, geographic area, loyalty...)</li>
                    <li>✅ In-app restaurant marketing: integrated coupons and promotions</li>
                    <li>✅ In-app restaurant marketing: post-service surveys with free coupons and review requests</li>
                    <li>✅ Restaurant customer management and marketing: electronic loyalty card with points and rewards</li>
                    <li>✅ Restaurant customer management: tracked data and consent (communications only to those who authorize them)</li>
                    <li>✅ Restaurant customer management and marketing: analysis and results to improve over time 📈</li>
                </ul>
            </div>


            <!-- PERCHÉ INTEGRATO -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant customer management and marketing: why integration beats scattered tools 🧩
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    A restaurant does not need ten different tools, each with its own data. It needs one thing only:
                    <strong>a single flow</strong> in which customers, communications, coupons, surveys, and electronic loyalty cards talk to each other.
                    When everything is integrated, two valuable things happen: <strong>you do not lose information</strong> and <strong>you do not lose time</strong>.
                </p>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    In practice, <strong>restaurant customer management</strong> becomes an organized base on which to build <strong>in-app restaurant marketing</strong>.
                    And marketing stops being “one more thing” to do: it becomes a simple, practical, measurable habit.
                </p>
            </div>

            <div class="container mt-4 text-center">

                <h3 class="font-semibold mb-4">Infographic showing how Customer Management and Marketing works in the Ristora.app app</h3>
                <h4 class="font-normal text-sm mb-4">Set up and leverage customer responses to the automatic sending of Surveys, Coupons, Loyalty Cards, and welcome customers back when they return.</h4>
                <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/gestione-clienti-marketing/gestione-clienti--e-marketing-ristoranti-con-ristopilot.jpg" alt="How customer management and restaurant marketing work with Ristora.app">
                </div>

            </div>

            <!-- CAMPAGNE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant marketing management: campaigns via Email or Telegram, with immediate or scheduled sending ⏱️📩
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Creating a campaign is a straightforward process: choose the audience, choose the channel (Email or Telegram), write the message, and send it.
                    But the real difference is that you are not forced to do it “on the fly”: you can also <strong>schedule the sending</strong>
                    (perfect for birthdays, holidays, timed promotions, or periods of low attendance).
                </p>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    The beauty is that you are not blasting everyone: with Ristora.app’s <strong>restaurant marketing management</strong>, you can build communications
                    that feel handwritten thanks to <strong>dynamic variables</strong>.
                    The result: a more human tone, a more credible message, and a higher chance that the customer will actually book. 🙂
                </p>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        In-app restaurant marketing: coupons and special offers inside campaigns 🎁
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        When you want to turn communication into “immediate action,” you can combine the campaign with a coupon or offer.
                        It is the simplest way to turn a message into a booking: clear promotion, clear deadline, clear benefit.
                        And above all: you can send coupons via Email or Telegram without having to manage codes manually or endless message chains.
                    </p>
                </div>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Restaurant marketing management: you know who receives, who reads, and what works 📈
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Running campaigns without measuring is like changing the menu without listening to customers.
                        Ristora.app includes an analytics section that helps you understand campaign status: how many messages were sent, how many were read, and which communications
                        are delivering the best results, so you can <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics and reports">measure what really works</a> over time without having to guess.
                    </p>
                </div>
            </div>


            <!-- SONDAGGI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    In-app restaurant marketing: post-service surveys to build loyalty, get reviews, and protect your reputation ⭐️🛡️
                </h2>

                <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                    <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                        <!-- Testo -->
                        <div class="md:w-7/12">
                            <p class="mt-6 text-base leading-7 text-gray-700">
                                <strong>Surveys</strong> are a very powerful <strong>restaurant customer management and marketing</strong> tool because they do three things at once:
                                they improve the experience, increase repeat visits, and help you manage your online reputation intelligently.
                                After the customer has visited your venue, you can automatically send a survey to evaluate their latest experience.
                            </p>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                                You can decide <strong>how many hours later</strong> to send the survey and you can attach a <strong>free coupon</strong>
                                that is automatically sent to the customer <strong>after completion</strong>.
                            </p>
                            <p class="mt-6 text-base leading-7 text-gray-700">

                                You can also set an <strong>average satisfaction threshold</strong>: if the customer is happy and the <strong>feedback is positive</strong>, you can request a review
                                with a direct link to Google or the channels you prefer.
                            </p>
                            <p class="mt-6 text-base leading-7 text-gray-700">
                                If instead the <strong>feedback is negative</strong>, you can intervene before it becomes a public review,
                                by contacting the registered customer directly and resolving the dissatisfaction.
                            </p>
                        </div>

                        <!-- Immagine -->
                        <div class="md:w-5/12 flex-none flex flex-col items-center">

                            <!-- Didascalia -->
                            <p class="mb-3 text-sm text-gray-500 text-center">
                                WhatsApp message to the customer after the service requesting a survey
                            </p>

                            <!-- Immagine -->
                            <img
                                src="/assets/images/media/modules/gestione-clienti-marketing/sondaggio-ristopilot-invito-cliente-a-compilare-sondaggio-per-clienti-e-marketing-ristorante.jpg"
                                alt="Automatic WhatsApp survey request to the customer from Ristora.app"
                                class="w-80 max-w-sm h-auto object-contain"
                            />

                        </div>

                    </div>
                </div>


                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Restaurant customer management and marketing: more responses thanks to personalized messages (also with dynamic variables) ✍️
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        You can configure the text and subject of the survey invitation message and make it <strong>more “human”</strong> by using <strong>dynamic variables to address each individual customer directly</strong>.
                        The customer feels genuinely cared for, responds more willingly, and you collect useful feedback to improve.
                    </p>
                </div>
            </div>


            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant customer management and marketing: electronic loyalty card with points, rewards, and discount thresholds 🎁📲
                </h2>

                <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                    <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                        <!-- Testo -->
                        <div class="md:w-7/12">
                            <p class="mt-6 text-base leading-7 text-gray-700">
                                The electronic <a href="/en/features/loyalty-card" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Ristora.app electronic loyalty card">Loyalty Card</a> is the most direct tool for turning a
                                “satisfied” customer into a “regular” customer. We are not talking about random discounts, but about a clear and
                                motivating mechanism: the customer accumulates points and sees that coming back is worthwhile. You, on the other hand, have an organized
                                and automated system that <strong>rewards frequency</strong> without making your life complicated.
                            </p>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                                The loyalty card is activated and promoted in a simple way: you can share it through a <strong>link</strong>
                                or <strong>QR code</strong> in the venue, on the website, and on social media. You can configure a dedicated
                                registration form, define <strong>welcome points</strong>, assign <strong>points for every euro spent</strong>,
                                and create <strong>discount thresholds</strong> (e.g., how many points are needed to get a euro discount on the
                                total receipt).
                            </p>
                        </div>

                        <!-- Immagine -->
                        <div class="md:w-5/12 flex-none flex flex-col items-center">

                            <!-- Didascalia -->
                            <p class="mb-3 text-sm text-gray-500 text-center">
                                WhatsApp message for a customer who requested a Loyalty Card
                            </p>

                            <!-- Immagine -->
                            <img
                                src="/assets/images/media/modules/gestione-clienti-marketing/carta-fedelta-ristopilot-per-gestione-clienti-e-marketing-ristorante.jpg"
                                alt="Electronic restaurant loyalty card"
                                class="w-full max-w-sm h-auto object-contain"
                            />

                        </div>

                    </div>
                </div>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Customer management and marketing app: updatable points and customer history always visible ✅
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        After payment, you can also manage point assignment from the customer profile.
                        And the most useful thing is transparency: in the customer profile, you see useful information and history to understand who is in front of you,
                        and you can use that data for targeted campaigns, coupons, and event invitations (also manageable from the <a href="/en/features/calendar-with-reminders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Calendar">Calendar</a>).
                    </p>
                </div>

                <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        In-app restaurant marketing: loyalty becomes fuel for more effective campaigns 🎯
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        The loyalty card is not just for “giving points”: it helps you segment customers based on loyalty and frequency.
                        This way, you can truly reward those who return often, reactivate those who have been absent for a long time, and build more relevant communications.
                        In practice: less waste, more results.
                    </p>
                </div>
            </div>


            <!-- SEGMENTAZIONE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Customer management and marketing app: customer segmentation to send truly relevant messages 🎯
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    A useful message is not the “nice” one: it is the one that reaches the right person.
                    That is why segmentation is the heart of <strong>in-app restaurant marketing</strong>.
                    You can create targeted audiences using practical criteria such as <strong>customers who have not returned for a while</strong>, <strong>loyal customers</strong>,
                    <strong>special occasions</strong> (birthdays), and other operational information.
                </p>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Do you want to reactivate customers who have not returned for months? Select “inactive” customers and send a campaign with a clear invitation.
                    Do you want to boost a slow time slot? Communicate only with those who are most compatible and offer a timed promotion.
                    Do you want to take care of birthdays? You can schedule dedicated sends with personalized messages. 🎂
                </p>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Restaurant customer management and marketing: communications only with consent (no spam) ✅
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Communication works when it is respectful. That is why contacts are managed with explicit consent:
                        you send marketing messages only to those who have authorized them. It is a double advantage: the customer trusts you more and campaigns perform better,
                        because they speak to people who are genuinely interested.
                    </p>
                </div>
            </div>


            <!-- GESTIONE CLIENTI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant customer management: how data comes in, how you organize it, and why it simplifies your work 🧠
                </h2>

                <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                    <!-- Testo -->
                    <div class="md:w-7/12">
                        <p class="mt-6 text-base leading-7 text-gray-700">
                            <strong>Restaurant customer management</strong> works when data comes in effortlessly.
                            Contacts can be collected automatically from <a href="/en/features/bookings" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Digital booking agenda in the Ristora.app app">Booking Management</a>, loyalty programs, coupons, surveys, and online forms.
                            This way, the customer database grows naturally, while you simply do your job: welcome guests and serve them well.
                        </p>

                        <p class="mt-6 text-base leading-7 text-gray-700">
                            And if you already have a customer list? You can import it (for example from CSV or Excel) and integrate the main fields such as name, email, and phone number.
                            This way, you do not start from scratch: you can begin communicating in an organized way right away.
                        </p>
                    </div>

                    <!-- Immagine -->
                    <div class="md:w-5/12 flex-none flex flex-col items-center">

                        <!-- Didascalia -->
                        <p class="mb-3 text-sm text-gray-500 text-center">
                            Booked customers of the day with booking list and pax table by visible time slot
                        </p>

                        <!-- Immagine -->
                        <img
                            src="/assets/images/media/modules/gestione-clienti-marketing/dettaglio-lista-prenotazioni-ristorante-accettate-e-pax-per-slot-orario-del-giorno-ristopilot.jpg"
                            alt="Ristora.app restaurant booking app detail, accepted booking list and pax by time slot"
                            class="w-auto max-w-sm h-auto object-contain"
                        />

                    </div>

                </div>


                <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Customer management and marketing app: manage everything from smartphone or tablet too 📱
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        You do not need to be in front of a PC: the panel is designed to be used from mobile too.
                        You can create campaigns, edit texts, check results, and manage the customer base wherever you are.
                        It is marketing “for restaurateurs,” not “for the office.”
                    </p>
                </div>
            </div>


            <!-- WALKTHROUGH -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    In-app restaurant marketing: how it works in practice (in 8 steps) ⚙️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>Customers enter your database from bookings, coupons, forms, surveys, and electronic loyalty cards.</li>
                    <li>You check consent and available channels (Email and/or Telegram, and SMS if needed).</li>
                    <li>You create a campaign and choose the audience with filters and segmentation.</li>
                    <li>You write a clear message, with dynamic variables to make it personal.</li>
                    <li>If you want, you attach a coupon to increase conversion and repeat visits.</li>
                    <li>You activate post-service surveys with automatic sending after X hours and a free coupon upon completion.</li>
                    <li>You set a positive threshold to request reviews and manage negative feedback by contacting the customer.</li>
                    <li>You analyze the results and improve over time. 📈</li>
                </ol>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    This way, restaurant marketing management becomes a lightweight, repeatable, and finally useful process.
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
                        <strong>Restaurant Customer Management and Marketing</strong> works best when it is connected to the modules that
                        collect contacts, measure satisfaction, and turn a visit into a return.
                    </p>
                    </div>

                    <!-- 4 righe separate -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
                    <a href="/en/features/loyalty-card"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🎟️
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Loyalty Card
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Points and rewards to bring customers back: the customer database becomes a simple, tracked, and motivating loyalty program.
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
                            Post-service feedback: reward completion with a coupon and manage your reputation before it ends up online.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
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
                            Booking Management
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Contacts come in already “clean” and organized: more tracked bookings, more customer base on which to do targeted marketing.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/en/features/statistics"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        📊
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Statistics
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Reports and charts: you measure campaigns, repeat visits, and customer behavior, so you improve over time without relying on “gut feeling.”
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>
                    </div>
                </div>
            </div>


            <!-- CTA -->
            <div class="mx-auto mt-16 max-w-3xl text-center sm:mt-20">
                <h3 class="text-xl font-semibold text-gray-900">
                    Restaurant customer management and marketing: try it now (limited trials) 🚀
                </h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Want to see live how simple it can be to bring customers back with targeted campaigns, coupons, surveys, and electronic loyalty cards?
                    <strong>Try the suite now</strong>: available trial versions are limited.
                </p>

                <div class="mt-6">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                    class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Request a demo
                    </a>
                </div>

                <p class="mt-6 pb-6 text-base leading-7 text-gray-700">
                    Fewer empty tables, more returning customers, more control. And more time to do hospitality properly. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

@endsection