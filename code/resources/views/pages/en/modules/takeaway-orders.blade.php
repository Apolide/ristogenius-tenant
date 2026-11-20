@extends('layouts.landing')

@section('title')
Restaurant takeaway: manage pickup and delivery with precision | Risto Pilot
@endsection

@section('meta_description')
Manage takeaway and pickup in an organized way: receive orders, coordinate timing and preparation, and reduce errors. With Risto Pilot, you manage the order flow without stress and improve service even during peak hours.
@endsection

@section('og_title')
Restaurant takeaway: manage pickup and delivery with precision | Risto Pilot
@endsection

@section('og_description')
Manage takeaway and pickup in an organized way: receive orders, coordinate timing and preparation, and reduce errors. With Risto Pilot, you manage the order flow without stress and improve service even during peak hours.
@endsection

@section('meta_keywords')
restaurant takeaway, restaurant takeaway management, restaurant pickup management, restaurant pickup orders, restaurant takeaway software, restaurant takeaway app, restaurant pickup order system, pickup management software, restaurant delivery, takeaway order organization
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
      background-image: url('{{asset('assets/images/media/modules/pagina-takeaway-ristorante.jpg')}}');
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
                  Restaurant takeaway: more organized orders, more punctual deliveries
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Every order becomes a tracked workflow through pickup or delivery
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                You set schedules, preparation times, and rules, manage online payments or payment on delivery, and keep orders flowing between production and checkout without chaos. The result? Fewer errors, fewer urgent issues, and a takeaway service that doesn’t take over your evening.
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
                  Takeaway
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
            Takeaway orders
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Discover how easy it is to independently manage online orders, takeaway, or home deliveries with Risto Pilot 🛵📦
        </h2>
        <p class="mt-4 text-lg leading-8 text-gray-700">
          If <strong>restaurant takeaway</strong> has now become a second dining room, you need a system that does not add chaos.
          With Risto Pilot you can manage <strong>restaurant takeaway</strong>, <strong>restaurant home delivery</strong>, and
          <strong>takeaway orders</strong> with clear rules, controlled timing, and an integrated flow with <a href="/en/features/orders-and-cash-register" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders and Checkout">Orders and Checkout</a>.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          The goal is simple: <strong>fewer errors, fewer phone calls, fewer “where is my order?” moments</strong>.
          And more order—the right kind 😄—in your daily operations.
        </p>
      </div>

      <!-- SEZIONE: Perché serve un sistema integrato -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant takeaway: why fragmented management costs you time (and peace of mind) 🧩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          <strong>Takeaway</strong> and delivery really work when the flow is linear: the order comes in, gets prepared,
          is delivered or picked up, and is paid for. Without endless manual steps, without loose notes, without “can you repeat that for me?”.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          With an integrated system, <strong>restaurant takeaway</strong> stops being a parallel activity and becomes a manageable process:
          clear priorities, consistent timing, automatic communication, and a lighter workload for staff.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>You reduce errors</strong>: fewer manual entries, fewer misunderstandings, fewer wrong orders.</li>
          <li><strong>You speed up production</strong>: the order arrives “clean” and ready to be processed.</li>
          <li><strong>You align dining room and kitchen</strong>: takeaway, tables, and production speak the same operational language.</li>
        </ul>
      </div>

      <!-- NUOVO: ORDINI ONLINE + LINK DA DISTRIBUIRE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant takeaway: online orders with a link to share on social media, your website, and in-store 🔗📲
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          One of the most practical advantages of <strong>Takeaway</strong> is that you can sell it without depending on external platforms:

          you have an <strong>order link</strong> that you can distribute on your website and social media, or in advertising campaigns (consistent with <a href="/en/features/customers-management-and-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Management & Marketing">Customer Management & Marketing</a>), 
          or with a QR Code (printed and displayed in the venue) and in promotional materials.

          that you can distribute wherever you want on your website and social media, or in advertising campaigns (consistent with Customer Management & Marketing).

          You have an order link to distribute wherever you want... or with a printed QR Code... (same logic as <a href="/en/features/customer-orders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders from Customers">Orders from Customers</a>).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          When the service is active, the customer opens the link on their device and can <strong>browse the digital menu</strong>
          comfortably from home, choose products, and complete the order in just a few steps.
          In practice: less friction, more orders, and less time spent on the phone.
        </p>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Takeaway and restaurant delivery orders</h3>
          <h4 class="font-normal text-sm mb-4">The customer orders and pays, and you receive notifications directly in the app and on WhatsApp, the departments receive tickets at the right time, on the <a href="/en/features/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a> (with touchscreen monitors showing kitchen tickets) or Wi-Fi printer, and the customer receives the order when requested.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/takeaway/takeaway-ristorante-ristopilot-infografica-funzionamento.jpg" alt="Restaurant takeaway and delivery order workflow infographic Risto Pilot">
          </div>
      </div>
      
      <!-- NUOVO: FLUSSO CLIENTE (RITIRO / CONSEGNA, PAGAMENTO) -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway orders: the customer orders from home, pays as they prefer, and chooses pickup or delivery 🏠💳
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The flow is designed to be simple for the customer and sustainable for the restaurant:
          the customer chooses from the digital menu, submits the order, and decides <strong>how to pay</strong> and <strong>how to receive</strong> the food.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Pay immediately by card</strong> (perfect for reducing waiting times and confirming the order).</li>
          <li><strong>Pay cash on delivery</strong>, if you prefer to keep this option as well.</li>
          <li><strong>Pickup on site (Takeaway)</strong>: the customer comes to collect the order at your restaurant.</li>
          <li><strong>Home delivery</strong>: the customer receives the order through the restaurant’s rider.</li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          This way, <strong>restaurant takeaway</strong> stops being an “improvised” process and becomes an organized channel,
          where customers and staff always know what is happening and when.
        </p>
      </div>

      <!-- NUOVO: NOTIFICHE WHATSAPP + EMAIL -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant takeaway: automatic WhatsApp and email notifications for customer and manager 📩✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Every order must be “visible” right away, without chasing information.
          For this reason, when a takeaway order comes in, <strong>automatic WhatsApp and email notifications</strong>
          are sent both to the customer who placed the order and to the restaurant manager.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The result is very practical: the customer receives confirmation and feels looked after, while you and your staff immediately know
          that a new order has come in, without constant manual checks.
        </p>
      </div>

      <!-- SEZIONE: Come funziona -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant takeaway and home delivery: how it works in practice (without technical jargon) 🛵✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The point is not “having takeaway.” The point is <strong>managing it well</strong>.
          With Risto Pilot you set the service rules and then work with a simple routine:
          orders come in, staff prepare them, checkout handles them, and you have everything tracked.
        </p>

        <ol class="mt-6 list-decimal space-y-2 pl-6 text-base leading-7 text-gray-700">
          <li>Activate <strong>Takeaway Orders</strong> and/or <strong>restaurant home deliveries</strong>.</li>
          <li>Set <strong>schedules, preparation times, notice periods</strong>, and availability management.</li>
          <li>Configure payments: <strong>online by card</strong> or <strong>on delivery</strong>.</li>
          <li>Orders enter your workflow, ready to be processed and paid.</li>
        </ol>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The result: a more reliable service for the customer and a more stable flow for those working in the restaurant.
        </p>
      </div>

      <!-- NUOVO: KDS + STAMPA CASSA / COPIE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway orders: they go directly into the app and to the cash printer (so everyone sees immediately that they’ve arrived) 🖨️📺
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          A takeaway order really works when it does not remain “hidden” in a corner:
          it has to arrive immediately where it is needed. For this reason, orders are notified in the app and via WhatsApp, go directly into the order list, and are also sent to <strong>the cash register printer</strong>.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          This way, everyone in the restaurant immediately knows that a new order has come in.
          And the printout can include the copies useful to the workflow: <strong>one for the production departments</strong>,
          <strong>one for the customer</strong>, and <strong>one for the rider</strong>.
          The result? Fewer oversights, less confusion, and more punctual preparation. ✅
        </p>
      </div>

      <!-- SEZIONE: Impostazioni intelligenti -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant takeaway: smart settings to avoid stress and delays ⏱️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The difference between “takeaway that works” and “takeaway that eats you alive” lies in the rules.
          Risto Pilot lets you configure settings in a practical way, so your day remains predictable.
        </p>

        <div class="mt-8 rounded-2xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Takeaway and delivery orders: times, schedules, and availability
          </h3>
          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Preparation times</strong>: you set an average time and reduce surprises.</li>
            <li><strong>Minimum notice period</strong>: protects the kitchen from sudden peaks.</li>
            <li><strong>Weekly schedules</strong>: define when you accept orders and when you do not (without improvising).</li>
            <li><strong>Special closures</strong>: you can temporarily disable takeaway, delivery, or both, with a clear reason.</li>
          </ul>
        </div>

        <div class="mt-10 rounded-2xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant home deliveries: rules for costs and thresholds (without complications)
          </h3>
          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Minimum order amount</strong>: filters out unsustainable orders.</li>
            <li><strong>Delivery cost management</strong>: set delivery rules consistently.</li>
            <li><strong>Threshold for reduced delivery cost</strong>: encourages more worthwhile carts and optimizes routes.</li>
          </ul>
        </div>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Takeaway Order Optimization</h3>
          <h4 class="font-normal text-sm mb-4">With Risto Pilot takeaway you can easily manage orders coming from different sources and correctly communicate the order status to staff and customer.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/takeaway/takeaway-ristorante-ottimizzazione-ordini-ristopilot-infografica.jpg" alt="Restaurant takeaway order optimization infographic Risto Pilot">
          </div>
      </div>

      <!-- SEZIONE: Pagamenti -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant takeaway: online payments or payment on delivery, without confusion 💳🤝
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Some customers want to pay right away. Others prefer to pay on delivery or at pickup.
          With Risto Pilot you can manage both options: <strong>online card payment</strong> or <strong>cash payment</strong>, and when you close the order, if needed, you can also generate the correct fiscal document with the <a href="/registratore-telematico" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Telematic Cash Register">Telematic Cash Register</a>.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In practice: you decide the rule, the system adapts. ✅
        </p>
      </div>

      <!-- SEZIONE: Operatività con produzione e cassa -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway orders: from click to kitchen (and checkout) with a single flow 🔁
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          When the order comes in, it must become operational within seconds.
          Risto Pilot keeps the flow organized: <strong>restaurant takeaway</strong> does not live “outside” the management system,
          but within the same logic you use to manage service, departments, and payments.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Smoother production</strong>: orders are ready to be processed without extra steps.</li>
          <li><strong>Better coordinated staff</strong>: fewer internal calls, fewer “who has to do what?”.</li>
          <li><strong>Real control</strong>: you always know what is in progress and what is ready.</li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          This is the advantage of a system designed for restaurants: it does not ask you to change your habits,
          it helps make them faster and more reliable.
        </p>
      </div>

      <!-- SEZIONE: Benefici concreti -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant takeaway: concrete benefits for you and your customers 🎯
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          A well-managed <strong>takeaway and delivery order</strong> service improves the customer experience and lightens the internal workload.
          When processes are clear, even peak moments become easier to manage.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant takeaway: fewer errors, more speed
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Fewer manual steps mean fewer typos, fewer remade dishes, fewer refunds, and less stress.
              The kitchen works with cleaner information and service runs more smoothly.
            </p>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Takeaway orders: more control over timing
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Schedules, notice periods, and preparation times set clear expectations.
              The customer understands what to expect, and you reduce unnecessary urgent requests.
            </p>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant home delivery: clear rules, sustainable service
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Minimum order amounts, delivery costs, and thresholds are simple but powerful tools:
              they help keep the service balanced without “giving away” time and margin.
            </p>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant takeaway: a channel that does not take over your day
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              When takeaway is integrated into your routine, it does not become extra work.
              It becomes a stable service, with fewer interruptions and more continuity.
            </p>
          </div>
        </div>
      </div>

      <!-- SEZIONE: In sintesi -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant takeaway with Risto Pilot: in summary
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          If you are looking for <strong>restaurant takeaway</strong> management that is truly practical, the key word is integration:
          a shareable order link, a digital menu that can be browsed from home, flexible payments, and a single flow with production and checkout.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>Distribute the <strong>takeaway link</strong> on your website, social media, QR codes, and campaigns.</li>
          <li>The customer orders from home, pays by card or on delivery, and chooses <strong>pickup (takeaway)</strong> or <strong>delivery</strong>.</li>
          <li>Automatic <strong>WhatsApp</strong> and <strong>email</strong> notifications to customer and restaurant.</li>
          <li>Orders in <strong>KDS</strong> and on <strong>cash printer</strong> to make the order visible to all staff.</li>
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
              <strong>Takeaway</strong> really works when it is integrated: the order enters the flow, goes into production,
              arrives at checkout ready to be closed, and, if needed, also generates the correct fiscal document. In addition, those contacts
              can become <strong>returning customers</strong> (not just “one order and gone”). 🛍️⚡
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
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
                  Same logic as takeaway: the order enters the system by itself, without calls and without copying anything manually.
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
                  Real-time production: orders arrive at the right department, with priorities and statuses always visible.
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
                  Takeaway, dining room, and production in the same flow: faster payments, fewer errors, immediate printing when needed.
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
                🏛️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Telematic Cash Register
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Close the takeaway order with the correct fiscal document: receipt/invoice, tracked and ready for reported takings.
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
                  Turn people who order from home into contacts you can reactivate: targeted campaigns, coupons, and loyalty (with clear consent).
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Want to see takeaway in action?</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Request a demo and discover how to set up <strong>takeaway</strong>, <strong>pickup</strong>, and <strong>home delivery</strong>
          with smart rules and a simpler operational flow.
          Available trial versions are limited: if you want to try it, now is the right time.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Request a demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Less chaos, more control, higher perceived quality. And takeaway that works with you, not against you. 😄
        </p>
      </div>

    </div>
  </section>

</div>

@endsection