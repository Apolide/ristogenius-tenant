@extends('layouts.landing')

@section('title')
AI assistant for restaurants: analysis and support in 1 click | Risto Pilot
@endsection

@section('meta_description')
An AI assistant designed for the restaurant industry: it helps you organize tasks, reduce errors, and speed up venue management. With Risto Pilot, you turn data and operations into practical actions, without complications.
@endsection

@section('og_title')
AI assistant for restaurants: analysis and support in 1 click | Risto Pilot
@endsection

@section('og_description')
An AI assistant designed for the restaurant industry: it helps you organize tasks, reduce errors, and speed up venue management. With Risto Pilot, you turn data and operations into practical actions, without complications.
@endsection

@section('meta_keywords')
restaurant AI assistant, AI for restaurants, restaurant management AI assistant, artificial intelligence for hospitality, restaurant management software with AI, restaurant virtual assistant, restaurant automation, AI software for hospitality, restaurant management optimization, AI tools for restaurateurs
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
            background-image: url('{{asset('assets/images/media/modules/pagina-assistente-ai-gestione-ristoranti.jpg')}}');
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
                                    AI that assists you in restaurant management
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Restaurant AI Assistant: analysis and reporting in seconds
                            </p>
                            <div class="fs-16 mb-1 text-fixed-white op-7">
                                Management system data becomes clear, ready-to-use reports. Ask a question (even by voice) and Risto Pilot analyzes customers, bookings, staff, orders, and inventory.
                            </div>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                <strong>The result? Less time spent on numbers, more control over the restaurant, and faster decisions.</strong>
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
                        Artificial Intelligence
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">

                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    AI Assistant in the Risto Pilot app
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Discover how to get support, reporting, and data analysis with the help of artificial intelligence in the Risto Pilot app 🤖📊
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    If your management system already includes <a href="/en/features/bookings" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Reservation Management">reservation management</a>, customers, orders, tickets, inventory, and shifts... then you already have a treasure.
                </p>
                <p class="mt-4 text-lg leading-8 text-gray-700">
                    The problem is always the same: <strong>there is no time</strong> to extract the data, read it properly, and turn it into useful decisions.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    <strong>AI Risto Pilot</strong> was created for this: ask a question (written or spoken) and the AI assistant queries your restaurant’s data,
                    creating dynamic <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="statistics and reports">statistics and reports</a> quickly and in a readable way. The result? Less time spent “working with sheets,” more control.
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Reports and analysis on customers, reservations, staff, tickets, orders, and inventory</li>
                    <li>✅ Natural language questions (including voice): no formulas, no queries</li>
                    <li>✅ Clear output: trends, period comparisons, anomalies, operational summaries</li>
                    <li>✅ Real data from your management system: “live,” updated reports ready to share</li>
                </ul>
            </div>


            <!-- PERCHÉ L’AI SERVE DAVVERO -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    AI in restaurant management: why it pays off when data grows 📈
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Every day, a restaurant produces data: accepted and rejected reservations, no-shows, tickets, preparation times,
                    receipts, customer preferences, staff clock-ins, stock, and supplier orders.
                    Over time, these numbers become many... and “too many” to read manually.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    That’s where AI comes in: not to replace the restaurateur’s experience, but to do the heavy lifting in seconds:
                    <strong>searching, aggregating, comparing, explaining</strong>. And leaving you only the part that matters: deciding what to do tomorrow.
                </p>
            </div>


            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Artificial Intelligence assistants in the Risto Pilot management system</h3>
                <h4 class="font-normal text-sm mb-4">Get reporting, analysis, and suggestions for your restaurant simply through a voice request or a message.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/assistente-ai/assistente-ai-gestione-ristoranti-infografica-reportistica-ai.jpg" alt="AI reporting infographic for restaurant management">
                </div>
            </div>

            <!-- COME FUNZIONA -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    How AI Risto Pilot works (without technical jargon) 🎙️🧠
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    The process is simple, like talking to a super-precise collaborator:
                    you make a request in <strong>written</strong> or <strong>spoken</strong> form, the AI assistant interprets the question,
                    queries the databases based on the available data, and returns a readable output.
                </p>

                <div class="mt-8 p-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        With the help of AI: dynamic reports based on real choices ✅
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        We are not talking about “static reports” to download and forget.
                        AI can generate <strong>dynamic reports</strong> based on your filters and questions:
                        period, department, channel, customer type, dining room, time slot, events, and much more (depending on the data in your management system).
                    </p>
                </div>

                <div class="mt-8 p-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Restaurant management AI assistant: fast answers, well explained (not just numbers) 🧾
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        In addition to values, the assistant can provide useful interpretations: comparisons between weeks or months, percentage changes,
                        top and bottom performers, unusual signals, and summaries ready to share with partners or managers.
                        In practice: less “data hunting,” more operational clarity.
                    </p>
                </div>
            </div>

            <!-- COSA PUOI ANALIZZARE -->
            <div class="mx-auto mt-10 sm:mt-16">
                <h2 class="mx-auto max-w-4xl text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    What AI Risto Pilot can analyze for your restaurant 📊🍽️
                </h2>

                <p class="mx-auto mt-6 max-w-4xl text-base leading-7 text-gray-700">
                    Below you will find the main areas the AI assistant can work on.
                    The point is not “having one more chart,” but getting answers that change how you organize service, kitchen, and cashier operations.
                </p>

                <!-- Sezione lunga ben strutturata (invece di tanti box brevi) -->
                <div class="mx-auto mt-10 max-w-4xl space-y-10">

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Artificial intelligence for restaurant management: reservation analysis 📅
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            AI can help you read reservation trends by day, time slot, and period,
                            highlighting peaks, drops, and trends. If you use online forms and in-app reservation management,
                            you can request useful summaries on accepted/rejected requests, changes, cancellations, and attendance quality.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Practical goal: understand where you are losing covers, where you have room to grow, and what is really happening on the “odd days.”
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Data analysis with the help of AI Risto Pilot: customers and behavior (master data, visits, no-shows, orders) 👥
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            If your management system has customer records with reservation history, visits, no-shows, and orders (including QR orders),
                            the AI assistant can create reports on frequency, return visits, inactivity periods, anniversaries, and useful segments.
                            Not to “do theory,” but to turn data into operational actions (targeted marketing, no-show policy, dining room management).
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant management AI assistant: staff (clock-ins, shifts, roles, departments) 👩‍🍳🕒
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            AI can help you read clock-ins, shifts, and the distribution of duties by department,
                            highlighting coverage, workloads, and recurring patterns. It is useful when you want to answer practical questions like:
                            “where is the real workload concentrated?”, “when is more support needed?”, “how are workloads changing over time?”.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Practical goal: less organizational stress, more balance between service and costs, without losing quality.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant app with AI: tickets and customer orders (from waiters and from QR) 🧾📲
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            If tickets are entered in the app by waiters and orders also arrive from QR codes on tables,
                            AI can create reports on quantities, categories, most requested products, time slots, and service dynamics.
                            It is a simple way to understand what is really selling, how the mix changes, and where to intervene on menus and processes.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Artificial intelligence to manage the restaurant: KDS and preparation times (logged steps) 🍕🔥
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            When tickets and orders are managed through <a href="/en/features/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a> (ticket monitors for the kitchen and other production departments) with tracked preparation steps,
                            AI can help you read average times, bottlenecks, and differences between departments (kitchen, pizzeria, etc.).
                            Everything is “logged” and, if the data is available, you can ask for analyses to understand where service slows down and why.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Practical goal: improve pace, coordination, and perceived quality without disrupting the organization.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant software with artificial intelligence: analyze cashier operations, payments, and documents (receipts and invoices) 💳🧾
                        </h3>
                            If you use <a href="/en/features/orders-and-cash-register" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders and Cash Register">Orders and Cash Register</a> to manage payments (single, split evenly, or divided), receipts, and invoices, AI can create useful summaries on volumes, trends, receipt composition, and recurring requests.
                            And if you also manage invoicing (receipts and invoices with archives and PDFs), you can request organized reports by period or type.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant management AI assistant: inventory, ingredients, and supplier orders 🧂📦
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            When you manage ingredients, supplier catalogs, and (where available) inventory with <a href="/en/features/supplier-orders-and-shopping-list" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Smart Shopping List">Smart Shopping List</a>, the data becomes a goldmine:
                            consumption, turnover, most “sensitive” items, changes over time, and operational checks.
                            AI helps you extract this information without having to open a thousand screens.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Practical goal: less waste and fewer “gut-feeling orders,” with readable numbers in just a few seconds.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant management software with artificial intelligence: operations and logged activities (customers and operators) 🧠🧩
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            If the management system records operations (activities performed by customers and operators, with times, activity type, and involved parties),
                            AI can help you reconstruct “what is really happening” in the operational flow: workload peaks, repeated steps,
                            time-consuming activities, and automation opportunities.
                        </p>
                    </div>

                </div>
            </div>


            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Risto Pilot AI assistants in the app</h3>
                <h4 class="font-normal text-sm mb-4">Query the AI about your management system data to obtain information, reports, and immediate analyses useful for making decisions right away.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/assistente-ai/assistente-ai-reportistica-analisi-gestione-ristoranti-infografica.jpg" alt="AI infographic for reporting and analysis in restaurant management">
                </div>
            </div>

            <!-- ESEMPI DI DOMANDE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant management AI assistant: examples of useful requests (copy & paste) ✍️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Below you will find examples of “restaurateur-style” questions. They are designed to get you an immediate, readable answer.
                    You can ask them exactly as they are, or customize them with period, department, dining room, channel, or time slot.
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>“Give me a report of reservations by day and time slot in the last month, compared with the previous month.”</li>
                    <li>“What is the no-show rate and how does it vary by day of the week?”</li>
                    <li>“Show me the customers who haven’t returned in more than 90 days and how many they are, divided by source.”</li>
                    <li>“Which dishes are ordered the most, and how does the mix change between lunch and dinner?”</li>
                    <li>“Summary of average preparation times by department (kitchen/pizzeria) over the last 2 weeks.”</li>
                    <li>“Shift and clock-in analysis: where is the workload concentrated and on which days is more coverage needed?”</li>
                    <li>“Inventory/supplier report: which ingredients move the most and which generate the most waste?”</li>
                </ul>

            </div>

            <!-- MODULI CORRELATI -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
                    <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Related Modules 🔗
                    </h2>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        The <strong>AI Assistant</strong> performs at its best when it pulls real data from operational modules: it analyzes, summarizes,
                        finds patterns, and helps you turn numbers and everyday activities into fast (and more profitable) decisions.
                    </p>
                    </div>

                    <!-- 5 righe separate -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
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
                            Reports and charts: AI helps you read trends, anomalies, and opportunities without getting lost between screens and filters.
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
                            Customer Management &amp; Marketing
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Segments, campaigns, and return visits: ask AI which customers to reactivate and with what message, based on the data.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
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
                            Feedback and reputation: AI can summarize sentiment, highlight recurring issues, and identify intervention priorities.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/en/features/shift-schedule"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🗓️
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Shift Schedule
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Planning and coverage: ask AI to highlight shortages, peaks, and shifts to optimize.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Go to module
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
                            Purchasing and suppliers: AI can help you identify waste, price changes, and smarter reorders.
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
                    Restaurant app with AI: try it now (limited test versions) 🚀
                </h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Want to see live how AI can read your restaurant’s data and generate truly useful reports?
                    <strong>Test the suite now</strong>: available trial versions are limited.
                </p>

                <div class="mt-6">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Request a demo
                    </a>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Less time searching for numbers. More time making your venue perform at its best. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

@endsection