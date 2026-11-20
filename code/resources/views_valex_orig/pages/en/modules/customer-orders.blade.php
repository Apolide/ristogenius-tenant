@extends('layouts.landing')

@section('title')
Restaurant customer orders: QR code self-ordering, fewer errors | Risto Pilot
@endsection

@section('meta_description')
Let customers order independently from the table: less waiting, fewer errors, and smoother service. With Risto Pilot, orders are integrated with the kitchen and POS, even when the dining room is busy.
@endsection

@section('og_title')
Restaurant customer orders: QR code self-ordering, fewer errors | Risto Pilot
@endsection

@section('og_description')
Let customers order independently from the table: less waiting, fewer errors, and smoother service. With Risto Pilot, orders are integrated with the kitchen and POS, even when the dining room is busy.
@endsection

@section('meta_keywords')
customer orders, restaurant customer orders, restaurant table ordering, restaurant self-ordering, restaurant self order, restaurant QR code ordering, restaurant table ordering app, restaurant self-order software, restaurant digital QR code menu, orders integrated with kitchen and POS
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
      background-image: url('{{asset('assets/images/media/modules/pagina-ordine-dai-clienti.jpg')}}');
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
                  Customer Orders at the Table: less waiting, more pace in the dining room
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Every QR Code on the tables becomes a real order inside your management system
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                The customer orders independently from the digital menu, confirms via WhatsApp, and the order immediately enters production, on <a href="/en/features/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a> or WiFi Printers, and at the checkout, inside <a href="/en/features/orders-and-cash-register" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Comande e Cassa">Orders and Checkout</a>, without parallel channels. Result? Fewer wasted trips, fewer errors, and smoother service.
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
                  Customer Orders
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Orders from Customers at the Restaurant Table
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Enable autonomous customer ordering via QR Code and send everything to production and checkout 📲🍽️
        </h2>
        
        <p class="mt-4 text-lg leading-8 text-gray-700">
          When the venue is busy, the bottleneck is almost always the same: not the kitchen, but the wait.
          Waiting to order, to add “just one thing,” to call the waiter back, to get the order to the right department.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          With <strong>Customer Orders at the restaurant table</strong> by Risto Pilot, the customer scans a QR Code,
          browses the <strong>digital menu</strong>, orders independently, and the order enters your operational flow
          <strong>like a regular order ticket</strong>: production departments and checkout receive it in an organized way.
          Result? <strong>Less waiting</strong>, <strong>fewer errors</strong>, <strong>more rhythm</strong>. ✅
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Orders from Customers at the restaurant table: the customer orders when ready, without chasing the dining room staff</li>
          <li>✅ Restaurant Customer Orders independently: the order enters the order tickets and follows the same flow</li>
          <li>✅ Customer Orders in app: sent to production departments (<a href="/en/features/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS, kitchen monitor for order receipt">KDS</a> with kitchen monitors and/or WiFi printers, your choice)</li>
          <li>✅ Customer Orders at the restaurant table: order verification via WhatsApp to reduce “fake” orders</li>
        </ul>
      </div>

      
      <!-- PERCHÉ ATTIVARLO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Orders from Customers at the table: why it is worth it (even if you already have an efficient dining room) 🚀
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The goal is not to “replace the waiter.” The goal is to remove friction from repetitive micro-actions:
          bringing the menu, waiting for everyone to decide, returning for additions, transcribing, double-checking, resending.
          With autonomous ordering, the staff can still continue taking orders, but they will have more time to do the part that truly matters: <strong>welcome, advice, service</strong>. 🙂
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <ul class="list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Less downtime</strong>: the customer orders whenever they want, or adds items to the current order, especially during peak times.</li>
            <li><strong>Fewer misunderstandings</strong>: the order is entered by the customer, with clear notes and quantities.</li>
            <li><strong>One single flow</strong>: you do not create a “parallel channel” to manage separately from the order tickets: it is an order ticket.</li>
          </ul>
        </div>
      </div>

      
      <!-- COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant Customer Orders independently: how it works, step by step 📌
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Risto Pilot allows you to enable <strong>Customer Orders at the restaurant table</strong> for a specific dining room.
          This way you can decide where it makes sense to use them (for example an indoor room, a terrace, an event area) and where you prefer to work in the traditional way.
        </p>

        <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>You enable Customer Orders at the table</strong> for the desired dining room.
          </li>
          <li>
            <strong>You place the QR Codes</strong> on the <a href="/en/features/tables-and-rooms-management" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Table and Dining Room Management">tables</a> in the dining room (one per table).
          </li>
          <li>
            The customer <strong>scans the QR Code</strong>, opens the associated <strong>digital menu</strong>, and selects the products.
          </li>
          <li>
            The order works like an order ticket: the customer can add quantities, notes, and confirm when ready.
          </li>
          <li>
            Once the customer confirms the order, the order becomes “real” and traceable.
          </li>
          <li>
            At that point the order enters the restaurant flow and can be sent <strong>to production</strong> and <strong>to checkout</strong>.
          </li>
        </ol>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Customer Orders in app: the important thing is that it does not change the way you work
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            If today you manage order tickets, courses, and table bills, you will continue to do so in the same way:
            simply some orders arrive already “filled out” by the customer, ready to enter the service flow; when you close the bill, you can also manage the fiscal part with the <a href="/registratore-telematico" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Telematic Cash Register">Telematic Cash Register</a>.
          </p>
        </div>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Orders from Restaurant Customers</h3>
          <h4 class="font-normal text-sm mb-4">Enable QR codes on tables to integrate order tickets with orders directly from customers in the dining room.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/ordine-dai-clienti/ordine-dai-clienti-del-ristorante-flow-ristopilot-infografica.jpg" alt="Flow infographic of orders from restaurant customers">
          </div>
      </div>
      
      <!-- VERIFICA ORDINE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Customer Orders at the restaurant table: WhatsApp verification and traceability (to reduce non-authentic orders) ✅📩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          A typical doubt is: “What if someone sends random orders?”
          For this reason, at the confirmation stage, the customer enters a phone number and receives a WhatsApp message.
          It is a simple step, but useful: it helps you connect the order to a real contact and give more reliability to the flow (also useful for <a href="/en/features/customers-management-and-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Management & Marketing">Customer Management & Marketing</a>).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In addition, when an order is traceable, it becomes easier to manage requests and changes without chaos:
          <strong>you know who the customer is, at which table they are sitting, and what the status of the request is</strong>.
        </p>
      </div>

      
      <!-- PRODUZIONE: KDS / STAMPANTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Orders from Customers at the restaurant table: sent to production departments with KDS or WiFi printers (your choice) 🔥🖨️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          When the order arrives, it must “land” in the right place: kitchen, pizzeria, bar.
          Here you have two modes, and you can also combine them: <strong>KDS</strong> (production screen) or <strong>WiFi printers</strong> for each department.
          The choice depends on how you prefer to work and how much you want to digitize.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Customer Orders at the restaurant table: what KDS is and why it really helps 📺👨‍🍳
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              The <strong>KDS (Kitchen Display System)</strong> is a system that shows order tickets to departments in a clear and updated way:
              each department sees <strong>only what it has to prepare</strong> (with notes, quantities, and order of courses),
              without lost slips or “spoken” handovers.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              The practical advantage is immediate: fewer errors, fewer remakes, more control over timing.
              And when the department updates the status (in progress, ready, completed), communication with the dining room becomes cleaner.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Customer Orders in app: WiFi printers for departments and checkout (if you prefer paper) 📶🧾
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              If you want, each production department can have its own <strong>WiFi printer</strong> connected to Risto Pilot:
              when the order is sent, the order ticket can be printed automatically <strong>only in the correct department</strong>
              (kitchen, pizzeria, bar), with notes and quantities. It is convenient when the team is used to paper or you want an extra check.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              The <strong>checkout</strong> can also have its own main printer: useful for receipts, invoices, and <strong>pre-bill printing</strong>.
              This way the orders entering the order ticket flow also arrive “prepared” for the moment you close the bill.
            </p>
          </div>
        </div>
      </div>

      <!-- MODULI CORRELATI -->
      <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
          <div>
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
              Related Modules 🔗
            </h2>
            <p class="mt-3 text-base leading-7 text-gray-700">
              <strong>Orders from Customers</strong> work at their best when connected to production, checkout, and
              “outside the dining room” flows (also for <a href="/en/features/takeaway-orders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Takeaway, Pickup Orders or Home Delivery">Takeaway</a>). And if you want to turn an order into a return visit, loyalty completes the circle. 🙂
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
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
                  The customer’s order goes straight to the right department, with clear statuses and fewer handoff errors.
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
                  Orders enter the venue flow: order tickets, bill, pre-bill, and payments without “re-copying” anything.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Go to module
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/en/features/takeaway-orders"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🛍️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Takeaway
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  If you also manage takeaway and deliveries, you keep the same flow: order → production → checkout → pickup on site / delivery with rider.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Go to module
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/en/features/loyalty-card"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🎁
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Loyalty Card
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  You turn orders and visits into points and rewards: more repeat visits, more word of mouth, without having to “chase” customers.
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
      
      <!-- QUANDO HA SENSO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Customer Orders at the restaurant table: when it makes sense to enable them (and how to make them work well) 🎯
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Autonomous orders work best when you want to speed up repetitive service moments.
          To make them work well, only a few practical rules are needed: clearly visible QR Codes on active <a href="/en/features/tables-and-rooms-management" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Restaurant Table and Dining Room Management">tables and dining rooms</a>, a tidy digital menu,
          and clear management of departments (KDS with kitchen display or order ticket printing).
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Peak traffic times</strong>: reduce the waiting time between “sitting down” and “ordering.”</li>
          <li><strong>Outdoor areas or terraces</strong>: more autonomy at the tables, fewer unnecessary trips.</li>
          <li><strong>Event rooms</strong>: orderly flow and less confusion over requests.</li>
          <li><strong>Small team</strong>: you free up time for welcoming guests and managing the service.</li>
        </ul>
      </div>

      <!-- CTA -->
      <div class="mx-auto pb-6 mt-16 max-w-3xl text-center sm:mt-20">
        <h3 class="text-xl font-semibold text-gray-900">
          Orders from Customers at the restaurant table: try them live (limited tests) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Do you want to see in a demo the activation by dining room, the QR Code at the table, WhatsApp verification, and the sending to departments (KDS or printing)?
          <strong>Test the suite now</strong>: available test versions are limited.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Request demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Less waiting, more control, and a service that flows better. 🍽️😄
        </p>
      </div>

    </div>
  </section>

</div>

@endsection