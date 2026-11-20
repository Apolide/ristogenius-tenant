@extends('layouts.landing')

@section('title')
Restaurant KDS: kitchen orders on screen, under control | Ristora.app
@endsection

@section('meta_description')
Digitize your kitchen with Ristora.app KDS: orders arrive live on screen, with clear priorities and fewer errors. Better service and smoother front-of-house to kitchen communication with shorter wait times.
@endsection

@section('og_title')
Restaurant KDS: kitchen orders on screen, under control | Ristora.app
@endsection

@section('og_description')
Digitize your kitchen with Ristora.app KDS: orders arrive live on screen, with clear priorities and fewer errors. Better service and smoother front-of-house to kitchen communication with shorter wait times.
@endsection

@section('meta_keywords')
restaurant KDS, KDS for restaurants, restaurant kitchen display system, restaurant kitchen monitor, kitchen order screen, kitchen order display, restaurant KDS software, digital kitchen orders, restaurant kitchen order management, improve front-of-house kitchen communication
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
      background-image: url('{{asset('assets/images/media/modules/pagina-kds-ristoranti.jpg')}}');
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
                  Restaurant KDS: real-time orders, better coordinated stations
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Every course becomes a tracked workflow across kitchen, pizzeria, and bar
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Waiters’ orders (and customer orders) appear instantly on the KDS, move through statuses up to “ready,” and stay synchronized with the dining room and cashier. The result? Fewer mistakes, less shouting at the pass, and faster service.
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
                kitchen display system
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          KDS for restaurants
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          How to send orders in real time to your restaurant departments (kitchen, pizzeria, bar) with Ristora.app 🍽️⚡
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          If orders today get “lost” between paper tickets, shouted calls at the pass, and constant back-and-forth running, there is a simpler way:
          a <strong>KDS display for restaurants</strong> (Kitchen Display System) that receives courses in real time and
          organizes them by preparation status.
        </p>
        <p class="mt-4 text-lg leading-8 text-gray-700">
          With <strong>KDS for restaurant departments</strong> by Ristora.app, kitchen and floor staff communicate better: departments see
          what to do, when to do it, and what is already ready. And you get more control, less confusion, and smoother service. ✅
        </p>
      </div>

      <!-- SEZIONE: COS'È UN KDS -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS for restaurants: what a Kitchen Display System is (explained simply) 👨‍🍳🖥️
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          A KDS is a <strong>screen in each department</strong> that receives orders from the management system (waiters’ orders and, if enabled, also <a href="/en/features/customer-orders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders from customers">Orders from Customers</a>) and shows them clearly, up to date, and in an “operational” way.
        </p>
        <p class="mt-4 text-base leading-7 text-gray-700">
          In practice, it replaces (or supports) paper tickets: no handwriting to decipher, no lost slips,
          and fewer forgotten items. The department sees the requests, takes them in charge, and moves them forward until “ready”.
        </p>
        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Order and priority</strong>: courses do not overlap “by voice”.</li>
          <li><strong>Fewer errors</strong>: ingredients, notes, and changes stay traceable.</li>
          <li><strong>More controllable times</strong>: you can see where queues build up and what slows service down (and measure it in <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics and Reports">Statistics and Reports</a>).</li>
        </ul>
      </div>

      <!-- SEZIONE: COME FUNZIONA IN RISTOPILOT -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS for restaurant departments: how the order → production flow works (in Ristora.app) 🔁
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          The flow is linear, and above all repeatable (which is what makes service “solid” even on busy nights):
          the waiter enters the order, decides when to send the course to production, and the department receives it immediately in the KDS.
          During peak service (or with <a href="/en/features/takeaway-orders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Takeaway">Takeaway</a> active), the KDS helps you keep production organized.
        </p>
        <ol class="mt-6 list-decimal space-y-2 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>You enter the dishes into the order</strong> (also for different courses: 1st, 2nd, etc.).
          </li>
          <li>
            <strong>You send the course to the department</strong> when you want preparation to begin (not “randomly”, but methodically).
          </li>
          <li>
            <strong>The department sees the request on the KDS</strong> and moves it forward with clear preparation statuses.
          </li>
          <li>
            <strong>Floor staff and cashier stay aligned</strong> because the preparation status is shared in real time... the floor sees the status and coordinates better also through <a href="/en/features/tables-and-rooms-management" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Table and Dining Room Management">Table and Dining Room Management</a>.
          </li>
        </ol>
        <p class="mt-4 text-base leading-7 text-gray-700">
          If you also enable <strong>customer orders at the table</strong>, the concept does not change: the order enters the management system
          and reaches the same departments. Result: fewer manual steps and fewer “double transcriptions”. 📲
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Kitchen Display System for your restaurant</h3>
          <h4 class="font-normal text-sm mb-4">Orders and customer orders go directly to the production department (waiters’ orders and customer orders come from the <a href="/en/features/orders-and-cash-register" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders and Cash Register">Orders and Cash Register</a> flow and immediately end up on the KDS), streamlining operations and reducing time wasted by staff</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/kds-ristorante/kds-ristorante-ristopilot-infografica.jpg" alt="Infographic of the Ristora.app restaurant KDS">
          </div>
      </div> 

      <!-- SEZIONE: STATI KDS -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS display for restaurants: clear preparation statuses (from “To Do” to “Served”) ✅⏱️
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          The KDS makes it immediately visible what is happening in the department. No guesswork: every dish is in a
          precise status and can be advanced with a simple action.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">To Do</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              This is where what has just entered production appears. It is the department’s clean “queue”: whoever takes charge knows what to start with.
            </p>
          </div>
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">In Preparation</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              When a dish is being worked on, the status makes it immediately clear. The floor understands that it is not stalled: it is “in progress”.
            </p>
          </div>
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">Ready</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              When it is ready, there is no need for shouting: the floor sees that it can pick it up. And the pass becomes more organized.
            </p>
          </div>
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">Served</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              You close the cycle: what has been delivered does not remain “hanging”. Less chaos, more operational clarity.
            </p>
          </div>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          This approach is not only convenient: it is a concrete way to <strong>reduce errors</strong>, improve communication
          between floor and production, and make service flow more smoothly. 🎯
        </p>
      </div>
      
      <!-- SEZIONE: REPARTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS for restaurant departments: one KDS for kitchen, pizzeria, and bar (each sees what they need to do) 🍕🍸
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          In venues with multiple departments, the risk is always the same: “everything reaches everyone” and no one knows what is really theirs.
          With Ristora.app, you can have <strong>separate KDS systems for restaurant departments</strong>: each department receives its own courses,
          with context (table/dining room) and timing.
        </p>
        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Kitchen</strong>: starters, mains, side dishes, etc.</li>
          <li><strong>Pizzeria</strong>: a dedicated flow, without “mixing” kitchen priorities.</li>
          <li><strong>Bar</strong>: drinks and quick preparations, with immediate visibility.</li>
        </ul>
      </div>

      <!-- SEZIONE: BENEFICI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS for restaurants: practical benefits you can feel within the first few weeks 🚀
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          The point is not “having a screen”. The point is making floor staff and production work better with one single flow.
          And the benefits are very concrete:
        </p>
        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Fewer errors and repetitions</strong>: no rewritten orders, no “I thought it was...”</li>
          <li><strong>Faster service</strong>: fewer manual steps and fewer unnecessary waits.</li>
          <li><strong>Real coordination</strong>: the floor sees the status and manages timing and guest communication better.</li>
          <li><strong>More control</strong>: times and statuses help you understand where bottlenecks are created.</li>
          <li><strong>More relaxed departments</strong>: less chaos = better quality and more consistency in service.</li>
        </ul>
      </div>

      <!-- SEZIONE: KDS + STAMPANTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS display for restaurants: KDS or printers? The smart answer is “it depends” (and often “both”) 🖨️🖥️
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          In some departments, a printer may still be useful (for example because of pace, habits, or layout).
          In others, the KDS is a game changer because it makes everything visible and reduces operational noise.
        </p>
        <p class="mt-4 text-base leading-7 text-gray-700">
          The strong point is flexibility: you can set up a more “digital” flow where speed and traceability matter,
          and keep print support where it is truly useful. This way you do not force a drastic change: you manage it. ✅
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
              The <strong>KDS</strong> works best when it is connected to order entry points:
              waiters’ orders, customer orders, and takeaway. This way production works on a single,
              always updated flow and without “verbal handoffs”. 🍳⚡
            </p>
          </div>

          <!-- 3 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/en/features/orders-and-cash-register"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🧾
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Orders and Cash Register
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Courses start from orders and become production: everything is traceable, synchronized, and ready for checkout at the register too.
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
                  Table orders enter the flow like a regular order: they reach the right department without intermediaries and without transcription errors.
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
                  Orders from home → production and print/KDS: you manage timing, priorities, and preparation without losing control of the flow.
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
      <div class="mx-auto pb-6 mt-10 max-w-3xl text-center sm:mt-20">
        <h3 class="text-xl font-semibold text-gray-900">✅ Want to see the KDS in action in your real workflow?</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          We will show you how orders reach the departments, how statuses move forward, and how floor and production stay synchronized.
        </p>
        <p class="mt-4 text-base leading-7 text-gray-700">
          <strong>A heartfelt tip:</strong> try the suite now. The available trial versions are limited and assigned in the order requests are received. ⏳
        </p>
        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Request demo
          </a>
        </div>
      </div>

    </div>
  </section>


</div>

@endsection