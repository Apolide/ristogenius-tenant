@extends('layouts.landing')

@section('title')
Restaurant orders and register: orders, payments, and receipts | Risto Pilot
@endsection

@section('meta_description')
Manage orders and POS quickly and efficiently: send orders to the kitchen and process payments without errors. With Risto Pilot, you improve service, reduce waiting times, and keep everything under control.
@endsection

@section('og_title')
Restaurant orders and POS: orders, payments, and receipts | Risto Pilot
@endsection

@section('og_description')
Manage orders and POS quickly and efficiently: send orders to the kitchen and process payments without errors. With Risto Pilot, you improve service, reduce waiting times, and keep everything under control.
@endsection

@section('meta_keywords')
restaurant orders and POS, restaurant order software, restaurant order app, restaurant digital orders, restaurant POS software, restaurant management software orders and POS, restaurant dining room kitchen orders, restaurant bill management, restaurant POS, restaurant table management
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
      background-image: url('{{asset('assets/images/media/modules/pagina-comande-e-cassa-ristorante.jpg')}}');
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
                  Restaurant Orders and Cash Register: smoother service, bills closed without stress
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Every order becomes a clear flow between dining room, departments, and cash register
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                The dining room sends orders, kitchen/bar/pizzeria work with KDS or WiFi printers, and at the cash register you can close a single bill, split the bill evenly, or process a partial payment with pre-bill printing. The result? Fewer errors, better pace, and faster payments.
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
                  Orders and cash register
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Restaurant orders and cash register
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Discover how easy it is to have smoother service, fewer mistakes, and stress-free bill closing in just a few taps 🍽️💳
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          In a restaurant, the problem is not working hard. It is working in bursts:
          repeated orders, dishes that get lost, tables asking for the bill (especially if <a href="/en/features/tables-and-rooms-management" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Table and Dining Room Management">table and dining room management</a> is not aligned with service) while the kitchen is still chasing details.
          And in the end, you do not lose time in the kitchen or in the dining room: you lose it in the <strong>flow of information</strong>.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          With Risto Pilot, <strong>Orders and Cash Register</strong> become a single flow:
          what the dining room enters immediately reaches the right destination, courses follow a logical order,
          and at the cash register you always have a clear situation to close out quickly and cleanly.
          The result? <strong>Less confusion</strong>, <strong>fewer mistakes</strong>, <strong>better pace</strong>. ✅
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Clearer orders and quick changes during service</li>
          <li>✅ Dining room and departments synchronized: fewer “duplicate orders” and fewer remakes</li>
          <li>✅ Course management: you organize dishes by timing, not by stress</li>
          <li>✅ Flexible payments: single bill, split evenly, or partial payments without going crazy</li>
          <li>✅ Receipts and invoices organized and easy to find when needed</li>
        </ul>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Want to explore the tax side in more detail? See 
          <a href="/registratore-telematico"
            class="font-semibold underline text-indigo-600 hover:text-indigo-700"
            title="Telematic Cash Register and Electronic Invoicing for Restaurants">
            Telematic Cash Register</a> and Electronic Invoicing for restaurants (2026), where you will see, with practical examples and the complete cash desk workflow, how the Telematic Cash Register works directly within the Risto Pilot software.
        </p>
      </div>


      <!-- PERCHÉ INTEGRATO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Order and Cash Register Management: why the real gain is removing friction between dining room, kitchen, and payments 🔁
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Every time the dining room has to “explain an order again,” every time the kitchen has to ask for confirmation,
          every time at the cash register you have to reconstruct what was consumed... you are paying an invisible cost:
          <strong>lost time</strong> and <strong>wasted energy</strong>.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          An integrated <strong>Order and Cash Register Management</strong> system is meant to make the simplest thing in the world happen:
          the order is created once, handled by the right departments, and then turns into a bill without surprises.
          That way service becomes more predictable and you make decisions more calmly. 🙂
        </p>
      </div>


      <!-- COMANDE: DAL TAVOLO AI REPARTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant orders: from order to plate, with more manageable timing and fewer mistakes ✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Order taking is designed for the moment when the venue is in full swing: few taps, few distractions.
          Dishes and changes are entered easily, quantities and notes are managed, and you keep control over <strong>course releases</strong>
          to bring dishes out in a more orderly rhythm (instead of “everything at once and then we will see”).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The practical advantage is that the order does not remain “pending”: it immediately goes to the right department... with visibility on the <a href="/en/features/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS, kitchen monitor with orders">KDS</a> (statuses, priorities, and order of course releases visible in real time on the monitors in the production departments).
          Kitchen, pizzeria, bar: each one receives what it needs to prepare, at the right moment.
          This reduces the classic service problems: repetition, misunderstandings, remade dishes, unnecessary running around.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Course management: the difference between “service that flows” and “service that chases” 🍽️
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Organizing course releases means giving the evening an order: starters, first courses, main courses, desserts.
            This is not theory: it is the simplest way to prevent a table from receiving mismatched courses or the kitchen from ending up
            handling urgency caused only by inaccurate communication.
          </p>
        </div>
      </div>

      <!-- REPARTI / KDS -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant orders: synchronized departments (kitchen, pizzeria, bar) and less “word-of-mouth dependency” 🔥
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          When departments see orders in an organized and updated way, the whole service atmosphere changes:
          fewer requests for confirmation, fewer last-minute corrections, more focus on quality and timing.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The point is not to “digitize” because it is trendy. The point is to <strong>reduce human error</strong> in repeated handoffs,
          especially when the venue is full. And this turns into something the restaurateur feels immediately:
          less stress and more continuity.
        </p>

        <!-- NUOVO: MINI SPIEGA KDS -->
        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant KDS: what it is and why it helps kitchen and dining room work better 👨‍🍳📺
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            The <strong>KDS (Kitchen Display System)</strong> is a system that shows production departments orders clearly and in real time through digital screens (for example: monitors, tablets, or handheld devices):
            instead of paper tickets that get lost or repeated orders, each department sees <strong>only what it has to prepare</strong>,
            with notes, quantities, and course order.
          </p>
          <p class="mt-4 text-base leading-7 text-gray-700">
            In practice, one simple thing happens: the dining room sends the course, the department takes charge of it, and can update the status
            (in progress, ready, completed). The result? <strong>Fewer mistakes</strong>, <strong>fewer remakes</strong>,
            <strong>more controllable timing</strong>, and cleaner communication between dining room and kitchen.
          </p>
        </div>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Orders and cash register workflow in the Risto Pilot restaurant management app</h3>
          <h4 class="font-normal text-sm mb-4">From the dining room with Orders or Customer Orders, through the kitchen with KDS or printers, all the way to issuing receipts and electronic invoices at the cash register.</h4>
          <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/comande-e-cassa/comande-e-cassa-ristorante-infografica-flow-ristopilot.jpg" alt="Infographic of the orders and cash register workflow in the Risto Pilot restaurant management app">
          </div>
      </div>

      <!-- NUOVO: STAMPANTI WIFI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant WiFi printers: printed orders and bills where needed, when needed 🖨️📶
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Every restaurant has its own way of working: some want kitchen/bar/pizzeria to work on KDS (order monitors), some still prefer paper in the department,
          and some choose an intelligent mix. That is why Risto Pilot supports <strong>WiFi printers connected to the management system</strong>:
          depending on your configuration, you can decide <strong>what to print</strong>, <strong>where</strong>, and <strong>when</strong>.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant cash register printer: receipts, pre-bills, and takeaway orders (if enabled) 🧾
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              The <strong>Cash Register</strong> department has its main printer: this is the one you use to manage bills,
              print the <strong>receipt</strong>, the <strong>pre-bill printout</strong>, and, if you have enabled <a href="/en/features/takeaway-orders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Takeaway, Pickup or Delivery Orders">Takeaway</a>,
              also print tickets for <strong>Pickup/Delivery</strong> orders.
              In practice: fewer manual steps and more speed during the busiest moments.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Production department printers: kitchen, bar, pizzeria (or KDS only) 🍕🍸
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Production departments can have their own dedicated printer (for example <strong>kitchen</strong>, <strong>pizzeria</strong>, <strong>bar</strong>).
              When the waiter sends a course, the system can automatically print the order <strong>only for that department</strong>,
              with notes and quantities, so each one receives what it needs to do without “noise”.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              Prefer a 100% digital service? No problem: you can choose to use <strong>KDS only</strong> in the departments,
              without printing anything. The goal is the same: reduce errors and keep service flowing.
            </p>
          </div>
        </div>
      </div>


      <!-- CASSA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant cash register: close the bill without reconstructing anything (and manage every kind of payment) 🧾💳
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          When it is time to pay, there is one goal: close quickly and without errors.
          With the <strong>restaurant cash register</strong> in Risto Pilot, you do not have to “remember” what was consumed:
          the bill comes directly from what was ordered and served.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          And since reality is varied, the cash register is flexible: you can manage a <strong>single bill</strong>,
          a <strong>split bill</strong>, or <strong>partial payments</strong> (only some items).
          Then you choose whether to issue a <strong>receipt</strong> or an <strong>invoice</strong>, and you keep an organized document history.
        </p>

        <!-- NUOVO: STAMPA PRE-CONTO -->
        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant pre-bill: immediate table printout (with one button) 🧾🖨️
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            In the bill management screen, you also have the <strong>Print Pre-Bill</strong> button:
            you press it and the cash register printer immediately prints the table bill.
            It is a small function, but in the dining room it is worth gold: it reduces waiting times, speeds up table turnover, and makes payment cleaner.
          </p>
        </div>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Receipts and invoices: fewer requests afterward, more order right away 📩
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Keeping documents well organized also means reducing the “post-service” workload:
            fewer customers calling back for a copy, fewer searches, less wasted time.
            And when needed, you know exactly where to put your hands.
          </p>

        </div>
      </div>

      <div class="mt-10 rounded-xl border border-gray-200 bg-gray-50 p-6">
        <h3 class="text-lg font-semibold text-gray-900">
          Telematic Cash Register &amp; Electronic Invoicing for Restaurants (2026) 🧾💳
        </h3>
        <p class="mt-2 text-base leading-7 text-gray-700">
          If you want to understand how the complete workflow of <strong>electronic receipt</strong>,
          <strong>sales reporting</strong>, and <strong>invoices</strong> works with <strong>POS–RT connection</strong>,
          here you will find the dedicated guide to the 
          <a href="/registratore-telematico"
            class="font-semibold underline text-indigo-600 hover:text-indigo-700"
            title="Telematic Cash Register and Electronic Invoicing for Restaurants 2026">
            Telematic Cash Register</a>.
        </p>
      </div>

      <!-- ORDINI DA QR (OPZIONALE) -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant orders: customer QR Code orders (optional) without creating a “parallel channel” 📲
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          If you want, you can also enable <a href="/en/features/customer-orders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders from Customers">customer QR Code orders</a> at the table.
          The advantage is that these orders do not end up “somewhere else”:
          they enter the same orders and cash register flow, without breaking the venue’s operations.
        </p>
      </div>


      <!-- BENEFICI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Order and Cash Register Management: concrete benefits you can feel from the very first week 🏆
        </h2>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Smoother service</strong>: less running around “to clarify”, more pace.</li>
          <li><strong>Fewer errors</strong>: clearer orders and synchronized departments (KDS or department printing).</li>
          <li><strong>More control</strong>: you know what is happening without asking everyone (and you measure it in <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics">Statistics</a>).</li>
          <li><strong>Simpler payments</strong>: split bills without stress and without reconstruction.</li>
          <li><strong>Organized documents</strong>: receipts and <a href="/registratore-telematico" class="font-semibold underline text-indigo-600 hover:text-indigo-700" title="Electronic invoicing in the restaurant telematic cash register">electronic invoicing</a>, with documents always easy to find.</li>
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
              <strong>Orders and Cash Register</strong> work best when connected to production departments, table management,
              digital orders, and the tax side: this way every course reaches the right place and the bill closes without friction.
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/en/features/kitchen-display-system"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🍳
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  KDS - order monitors for departments
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Courses reach departments in real time: clear work statuses, less confusion, and more controllable timing.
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
                  Table and Dining Room Management
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  From table to order: more organized assignments, smoother dining room management, and more predictable service.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Go to module
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/en/features/customer-orders"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📲
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Orders from Customers
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  The customer orders from the QR code: the order enters the order flow, goes into production, and reaches the cash register without manual steps.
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
                🧾
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Telematic Cash Register
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  From bill to receipt/invoice: tax documents organized and ready for submission according to telematic management.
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
                  Statistics (Reports and charts)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Read sales, average receipt, and bottlenecks: this way you improve service with data, not by “gut feeling”.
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
          Restaurant orders and cash register: try them live (limited trials) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Do you want to see in a demo how to make service smoother, synchronize departments (KDS or printers), and close bills without stress?
          <strong>Try the suite now</strong>: available trial versions are limited.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Request a demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Less confusion in the dining room, better pace in the kitchen, clear bills at the cash register. Good service. 😄
        </p>
      </div>

    </div>
  </section>

</div>

@endsection