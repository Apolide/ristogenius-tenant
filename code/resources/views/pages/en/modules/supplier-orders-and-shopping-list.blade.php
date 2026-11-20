@extends('layouts.landing')

@section('title')
Restaurant shopping list: organize purchases and reduce waste | Risto Pilot
@endsection

@section('meta_description')
Create and manage your restaurant shopping list in an organized and shared way. With Risto Pilot, you avoid oversights, reduce waste, and keep purchases under control, improving organization and kitchen workflow.
@endsection

@section('og_title')
Restaurant shopping list: organize purchases and reduce waste | Risto Pilot
@endsection

@section('og_description')
Create and manage your restaurant shopping list in an organized and shared way. With Risto Pilot, you avoid oversights, reduce waste, and keep purchases under control, improving organization and kitchen workflow.
@endsection

@section('meta_keywords')
restaurant shopping list, digital restaurant shopping list, restaurant shopping list management, restaurant shopping list software, restaurant shopping list app, restaurant purchasing management, restaurant purchase organization, reduce restaurant waste, restaurant kitchen purchase control, restaurant supplies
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
      background-image: url('{{asset('assets/images/media/modules/pagina-lista-spesa.jpg')}}');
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
                  Restaurant Shopping List: faster supplier orders, zero forgotten items
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Every product goes into the cart and becomes a clear, traceable order
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
              Search, add, and send: the order is automatically split by supplier and delivered via WhatsApp and email with a link and PDF.
              Result? <strong>Less chaos in purchasing, less waste, and inventory under better control.</strong>
              </div>
              <div class="py-14 pb-4 text-center">
                <a href="/{{app()->getLocale()}}/request-demo#contact" class="ti-btn-primary border-2 border-white p-6 rounded-md !text-white py-6 text-2xl">
                  Request demo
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
                  Shopping List
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Automatic restaurant shopping list
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Discover how to place supplier orders, compare prices, and make smarter purchases with Risto Pilot 🛒📦
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Restaurant purchasing is not “just buying”: it means avoiding stock shortages, limiting waste, remembering everything, and not wasting hours between calls,
          messages, and scattered price lists.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          With Risto Pilot’s <strong>Restaurant Shopping List Management</strong>, you work marketplace-style: search for products, add them to the cart,
          change quantities in a moment, and then <strong>automatically generate orders split by supplier</strong>.
          Each supplier receives their order clearly and with full traceability, and you always keep the order history under control (also useful in <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics">statistics and reports</a>).
          The result? More control, fewer forgotten items, fewer mistakes. ✅
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Innovative restaurant shopping list: products from multiple suppliers in one single interface</li>
          <li>✅ Innovative restaurant supplier order management: one cart → automatically separated orders by supplier</li>
          <li>✅ Automatic restaurant shopping list: fast, traceable order sending (with statuses and updates)</li>
          <li>✅ Restaurant supplier orders: prices, VAT, unit of measure, and minimum order quantity always visible</li>
        </ul>
      </div>

      <!-- PERCHÉ È UTILE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Innovative restaurant shopping list: why it really changes the way you buy 🍽️➡️📦
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          When purchasing is managed “in pieces” (papers, WhatsApp, calls, voice notes, and different price lists), the same things always happen:
          something gets forgotten, too much of something else is bought, time is wasted, and it becomes hard to reconstruct what was ordered and when.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          An <strong>automatic restaurant shopping list</strong> is not meant to perform magic: it is meant to make the process repeatable and controlled.
          You see the products, add them to the cart, confirm, and get clean, traceable orders.
          The benefit is concrete: less operational stress and more decisions based on data (not memory). 😄
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant supplier order management: less waste and fewer stock shortages ✅
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            In the restaurant business, “missing an ingredient” is a huge hidden cost. And “buying too much” often means waste.
            A digital purchasing and control flow helps prevent overstock and stockouts because it makes clear what you are ordering (and you can identify patterns with the <a href="/en/features/ai-assistant" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="AI Assistant">AI Assistant</a>),
            in what quantity and from whom, with easier review and correction before sending. 📉
          </p>
        </div>
      </div>


      <!-- QUALI PRODOTTI PUOI ORDINARE (NUOVO BLOCCO UNITO) -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Innovative restaurant shopping list: which products you can order (depends on your suppliers) 🧾🚚
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          A natural question is: “Okay, but <strong>which products will I see</strong> in the shopping list?”.
          The answer is very practical: you will see the products from the <strong>suppliers you have configured</strong> and who <strong>can deliver in your area</strong>,
          on the <strong>delivery days</strong> you have defined with them.
          In practice, the list is not a generic catalog: it is your <strong>real shopping list</strong>, built around your agreements and your deliveries.
        </p>

        <div class="mt-8 p-6">

          <div class="mx-auto mt-10 max-w-4xl sm:mt-16">

                    <div class="flex flex-col md:flex-row md:items-center md:gap-8">


                        <!-- Testo -->
                        <div class="md:w-6/12">

                        <h3 class="text-lg font-semibold text-gray-900">
                          Restaurant supplier order management: configure delivery areas and days (for predictable timing) 📅✅
                        </h3>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                              You can enter your suppliers’ settings into the system: <strong>served areas</strong> (region/province or zones)
                              and <strong>delivery days</strong>. This way, when you shop, you already know “who delivers where and when”, and above all you can organize yourself
                              to receive goods at predictable times.
                            </p>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                              In addition, you can also define a key rule for working well: <strong>by when the order must be sent</strong> to receive delivery
                              within the agreed time. (You can also add a <a href="/en/features/calendar-with-reminders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Calendar">reminder in the Calendar</a> for yourself or your employees.) That is the detail that prevents urgencies, calls, and “I need it right away” situations at the last minute.
                            </p>
                        </div>

                        <!-- Immagine -->
                        <div class="md:w-6/12 flex-none flex flex-col items-center">
                            <!-- Didascalia -->
                            <p class="mb-3 text-sm text-gray-500 text-center">
                                WhatsApp message to the customer after the service requesting a survey
                            </p>

                            <!-- Immagine -->
                            <img
                                src="/assets/images/media/modules/lista-spesa/ristopilot-calendario-tempi-ordini-consegne-fornitori-lista-spesa.jpg"
                                alt="Automatic WhatsApp survey request to the customer by Risto Pilot"
                                class="w-80 max-w-sm h-auto object-contain"
                            />

                        </div>

                    </div>
                </div>

        </div>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Automatic restaurant shopping list: import the supplier price list (CSV or Excel) and update it easily 📥📊
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            The products you can order come from your suppliers’ <strong>digital price lists</strong>.
            If the supplier provides you with a price list in <strong>CSV or Excel</strong> format, you can upload it into the system and immediately make
            articles, units of measure, minimum quantities, and prices available.
          </p>
          <p class="mt-4 text-base leading-7 text-gray-700">
            The advantage for the restaurant owner is huge: <strong>no more copying by hand</strong> and no more “scattered” price lists.
            When a price list changes, you update it quickly and your shopping list stays aligned with reality.
            Result? More accuracy in purchasing and fewer price or quantity errors. ✅
          </p>
        </div>





        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant shopping list management: why this setup benefits you too 🍽️
          </h3>
          <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>You only order what can actually be delivered</strong> in your area, on the right days.</li>
            <li><strong>You have predictable timing</strong> because you know by when the order must be sent to receive delivery.</li>
            <li><strong>You see prices and conditions clearly</strong>, without opening a thousand files or chats.</li>
            <li><strong>You reduce mistakes and forgotten items</strong>: shopping becomes a repeatable flow, not a rush.</li>
          </ul>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In short: the <strong>innovative Shopping List for Restaurant and Supplier</strong> works well because it is based on your real suppliers,
          with their delivery rules and their updatable price lists. It is the simplest way to have a “marketplace-style” shopping experience,
          but with restaurant-owner logic and control.
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Supplier Order Management with the RistoPilot Shopping List</h3>
          <h4 class="font-normal text-sm mb-4">Allow your staff to make purchases to quickly source missing products, automatically inform suppliers so you never run out of products for your restaurant</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/lista-spesa/lista-della-spesa-ristorante-ristopilot-infografica.jpg">
          </div>
      </div>

      <!-- COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant shopping list management: how it works in practice (cart and order sending) 🛒⚙️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The <strong>Warehouse &gt; Shopping</strong> section is designed to do one simple thing: build the shopping list and turn it into sendable orders,
          without wasting time copying products or manually “splitting” purchases for each supplier.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Automatic restaurant shopping list: search products by name or supplier 🔎
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              You view a paginated list of products from supplier price lists and can filter by <strong>product name</strong> or <strong>supplier</strong>.
              You only see products <strong>deliverable in your area</strong>, so you avoid wasting time with items not available in your zone.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Innovative shopping list for restaurant and supplier: all useful information clearly visible 🧾
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              For each product, you find the information that really matters when ordering: <strong>product name</strong>, <strong>supplier name</strong>,
              <strong>price</strong>, <strong>VAT</strong>, <strong>minimum order quantity</strong>, and <strong>unit of measure</strong>.
              This makes it easy to compare options and immediately understand whether an item “makes sense” for your shopping list.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant shopping list management: add to cart with one click 🛒
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Next to each product, you have the cart icon: click it and the product is added to the shopping list.
              The cart is always accessible (icon at the top right), so you can quickly check what you have already added.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant supplier order management: edit quantities or remove products in seconds ✍️
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Inside the cart, you can <strong>edit quantities</strong> or <strong>remove</strong> products without complications.
              This is the part that really saves time: before sending, you can tidy everything up calmly and send a clean order.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Automatic restaurant supplier orders: send the order and automatically split it by supplier 🚚✅
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              When you click <strong>Send Order</strong>, the shopping list is turned into <strong>separate orders for each supplier</strong>.
              You work with a single cart, but each wholesaler receives only their relevant order: more clarity for everyone, fewer mistakes, and less back-and-forth.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              In addition, each supplier automatically receives:
              <strong>a WhatsApp message</strong> to the number dedicated to orders and <strong>an email</strong> to the address configured for received orders,
              with the <strong>direct link</strong> to the order page on Risto Pilot.
            </p>
          </div>


          <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Innovative restaurant supplier order management: clear order page downloadable as PDF 📄
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              The supplier’s order page contains: <strong>date and time</strong>, <strong>product list</strong>, and a link to
              <strong>download or print the order as a PDF</strong>. This makes everything cleaner: fewer calls, fewer “can you resend it?”, and more operational efficiency.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant supplier order management: interactive order status (in preparation, shipped) 🔄📩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              The supplier can interact with the restaurant through buttons that allow them to update the order status
              (e.g. <strong>In preparation</strong>, <strong>Shipped</strong>). Every status change automatically sends a communication to the restaurant owner,
              so you always know what stage the delivery is at without having to chase anyone.
            </p>
          </div>
        </div>
      </div>


      <!-- SCARICO MERCE E PROBLEMI CONSEGNA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant shopping list management: goods receiving and issue reporting (missing or damaged) 🧾🛡️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          When the goods arrive, the important part is not only “receiving them”: it is <strong>checking them in correctly</strong> and recording any problems
          without wasting time and without “memory-based” discussions.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Innovative restaurant supplier order management: receiving with immediate issue reporting to the supplier ✅
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            At the time of receipt, the restaurant owner can mark products as <strong>missing</strong> or <strong>damaged</strong> (and more generally report anomalies).
            This automatically updates the receiving status and communicates to the supplier what did not go well.
          </p>
          <p class="mt-4 text-base leading-7 text-gray-700">
            Here too, the flow remains “traceable”: the supplier receives the update via <strong>WhatsApp</strong> and <strong>email</strong> and can see
            the details immediately, reducing delays and misunderstandings.
          </p>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In practice: you truly control the goods entering your restaurant, the supplier has immediate visibility into any issues,
          and everything remains documented. It is a small but major difference, especially when service cannot wait.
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
              The <strong>Smart Shopping List</strong> becomes truly “automatic” when connected to your restaurant’s numbers,
              sales flow, and operational reminders: this way you reorder better, waste less, and forget nothing.
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/en/features/statistics"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📊
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Statistics (Reports and charts)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Read consumption and trends: understand what is really moving and when it makes sense to reorder, without relying on guesswork.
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
                  Orders and Cash Register
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  From actual sales to purchases: orders “tell” you what you are consuming and help you reorder more accurately.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Go to module
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/en/features/ai-assistant"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🤖
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  AI Assistant
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Ask “what should I reorder” and “what is increasing in consumption”: AI summarizes the data and suggests quick, readable, and useful actions.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Go to module
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/en/features/calendar-with-reminders"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🗓️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Calendar with reminders (reorder deadlines / operational tasks)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Set deadlines and recurring tasks: reorder at the right time and never miss an important operational action.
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
          Innovative restaurant supplier order management: try it now (limited tests) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Want to see live how the <strong>automatic restaurant shopping list</strong> works with price list imports (CSV/Excel), supplier-split orders,
          WhatsApp/email notifications, order statuses, and goods receiving with issue reporting?
          <strong>Try the suite now</strong>: available trial versions are limited.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
             class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Request demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Less time chasing suppliers. More control over purchasing. More peace of mind in the kitchen. 🍽️
        </p>
      </div>

    </div>
  </section>

</div>

@endsection