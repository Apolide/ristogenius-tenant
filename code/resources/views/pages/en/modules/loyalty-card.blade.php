@extends('layouts.landing')

@section('title')
Restaurant loyalty card: automatic points and rewards for customers | Ristora.app
@endsection

@section('meta_description')
Create your restaurant’s digital loyalty card and reward customers with points and prizes. With Ristora.app, you build customer loyalty without complications, increase repeat visits, and strengthen your relationship with your customers.
@endsection

@section('og_title')
Restaurant loyalty card: automatic points and rewards for customers | Ristora.app
@endsection

@section('og_description')
Create your restaurant’s digital loyalty card and reward customers with points and prizes. With Ristora.app, you build customer loyalty without complications, increase repeat visits, and strengthen your relationship with your customers.
@endsection

@section('meta_keywords')
restaurant loyalty card, restaurant digital loyalty card, restaurant points card, restaurant loyalty program, restaurant customer loyalty, digital points collection hospitality, restaurant loyalty card software, restaurant loyalty app, increase repeat customers restaurant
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
      background-image: url('{{asset('assets/images/media/modules/pagina-fidelity-card-ristorante.jpg')}}');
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
                  Restaurant Loyalty Card: more returning customers, fewer “one-time” guests
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Every purchase becomes points, rewards, and an organized contact in your management system
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                The customer signs up through a link or QR code, receives notifications via WhatsApp and email, and can view points and reward thresholds on their phone. You assign points at the cash register and manage rewards clearly. The result? More bookings over time, more word of mouth, and fewer empty tables.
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
                  Loyalty card
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">

        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Restaurant Loyalty Card
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Discover how easy it is to bring customers back with a digital points-based loyalty card (in-app) 🎟️✨
        </h2>        

        <p class="mt-4 text-lg leading-8 text-gray-700">
          A <strong>restaurant loyalty card</strong> works when it is simple for the customer and convenient for you:
          sign-up through a <strong>link or QR code</strong>, points credited at the cash register, clear rewards to redeem, and
          customer contacts neatly organized and archived for future communications.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          With Ristora.app, the <strong>restaurant loyalty card</strong> is not “just one more card”: it is an integrated flow.
          The customer has everything on their phone, while you have <strong>points, thresholds, messages, and tracking</strong> in a single suite.
          The result? More returns, more continuity, less improvisation 😄
        </p>

        <ul class="mt-8 space-y-3 text-base leading-7 text-gray-700">
          <li class="flex gap-3">
            <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">✅</span>
            <span><strong>In-app loyalty card</strong> activated via link/QR code: from the website, social media, ads, or materials displayed in the venue.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">✅</span>
            <span><strong>Restaurant loyalty card</strong> with points: automatic crediting based on spending and customer notifications to keep them engaged.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">✅</span>
            <span><strong>Restaurant loyalty card</strong> + marketing: you get organized contacts and clear consent to send targeted promotional campaigns.</span>
          </li>
        </ul>
      </div>

      <!-- SEZIONE: PERCHÉ FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant loyalty card: why a digital loyalty card beats a paper one 🧩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          A <strong>restaurant loyalty card</strong> works when it is “always in your pocket” and frictionless:
          no lost cards, no stamps to chase, no “mental math” at checkout.
          The customer checks points and benefits on their device, while you manage everything in an organized and measurable way (which you can then see in <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics">Statistics</a> and Reports).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In practice: the easier it is to understand <strong>how much is left until the next reward</strong>, the more the program becomes a habit.
          And when the habit is positive... the venue stops depending only on walk-in traffic 😉
        </p>
      </div>

      <!-- SEZIONE: COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant loyalty card: how it works in practice (without complications) ⚙️
        </h2>

        <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>You promote sign-up</strong> with a link or QR code: on the website, social media, on a poster by the register, on the table, or on printed material.
          </li>
          <li>
            <strong>The customer fills out the form</strong> with their details and (if they want) gives permission to receive promotional communications.
            Everything is tracked and clear.
          </li>
          <li>
            <strong>The customer receives a sign-up notification</strong> and a link to their “customer home” via WhatsApp and email,
            where they can see active loyalty cards, points balance, and benefits.
          </li>
          <li>
            <strong>Every purchase generates points</strong> (managed within <a href="/en/features/orders-and-cash-register" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders and Cash Register">Orders and Cash Register</a>): at checkout, you credit points based on spending.
            The customer receives an update notification and can review their history.
          </li>
          <li>
            <strong>Once thresholds are reached</strong>, the customer can redeem the reward: discount, free item, or benefit set by you.
            No “manual calculations”, no confusion.
          </li>
        </ol>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The strong point of the <strong>in-app loyalty card</strong> is that the customer always sees where they stand:
          accumulated points, spent points, available thresholds, and what they get at the next step.
          This makes the program immediate, and therefore actually used.
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Ristora.app restaurant loyalty card</h3>
          <h4 class="font-normal text-sm mb-4">The loyalty card managed through your application to bring back old customers and win over new ones.</h4>
          <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/fidelity-card/fidelity-card-infografica-funzionamento-ristopilot.jpg" alt="Infographic showing how the Ristora.app restaurant loyalty card works">
          </div>
      </div>      

      <!-- SEZIONE: CONFIGURAZIONE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant loyalty card: what you can configure (and how to choose well) 🎛️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          An effective <strong>restaurant loyalty card</strong> is clear: few parameters, but chosen well.
          In Ristora.app you can set the rules according to your venue style and real margins.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Restaurant loyalty card: starting points</strong> (a “welcome” incentive that encourages immediate participation).
          </li>
          <li>
            <strong>In-app loyalty card: points per euro</strong> (how much each purchase is worth in terms of point accumulation).
          </li>
          <li>
            <strong>Restaurant loyalty card: reward thresholds</strong> (e.g. X points = Y euros discount, or a free gift).
          </li>
          <li>
            <strong>Restaurant loyalty card: messages and notifications</strong> (custom texts for sign-up and points updates).
          </li>
          <li>
            <strong>Restaurant loyalty card: history and transparency</strong> (balance, delta, reasons for credits: everything tracked).
          </li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Practical tip: if you want it to really “take off,” make the first goal achievable.
          A starting threshold that is too high kills enthusiasm; one that is too low risks becoming a cost.
          The right balance is what the customer perceives as a <strong>real reward</strong> and you perceive as a <strong>sustainable return</strong>.
        </p>
      </div>

      <!-- SEZIONE: INTEGRAZIONE CON MARKETING -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant customer management and marketing: why the loyalty card works better when integrated 💌🎯
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The difference is not made by “having a card”, but by having a single system where
          <strong>customers, consent, points, and communications</strong> interact with each other (see <a href="/en/features/customers-management-and-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Management & Marketing">Customer Management & Marketing</a>).
          When the customer is already registered (e.g. from <a href="/en/features/bookings" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Booking Management">Booking Management</a>, campaigns, coupons, or loyalty), it becomes easier to create targeted and consistent actions.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          A concrete example: the <strong>restaurant loyalty card</strong> drives “natural” returns (the customer wants to reach the reward),
          while campaigns help fill slower periods with relevant communications (only to those who have given consent).
          Together, they are much stronger than separate tools.
        </p>
      </div>

      <!-- SEZIONE: CONSENSI E BUONE PRATICHE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant loyalty card: customer data and marketing consent, handled clearly ✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The <strong>in-app loyalty card</strong> is powerful because it connects points and customer identity; the same contact may also come from <a href="/en/features/customer-orders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders from Customers">Orders from Customers</a>.
          For this very reason, it is important to manage consent transparently:
          promotional communications only to those who have authorized them, and messages that remain useful (not invasive).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In other words: trust first. A customer who trusts you signs up more willingly,
          comes back more willingly, and speaks better about your venue. And this, in the long run, is worth more than any “aggressive promotion”.
        </p>
      </div>

      <!-- SEZIONE: IN SINTESI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant loyalty card: in short, what you really get 🏁
        </h2>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>More returns</strong>: points encourage the customer to come back and “complete the journey”.</li>
          <li><strong>More order</strong>: customers, contacts, and history become a clean and usable base.</li>
          <li><strong>More control</strong>: clear rules, configurable thresholds, tracking, and notifications.</li>
          <li><strong>More consistency</strong>: the loyalty card works together with bookings and marketing, without scattered data.</li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          If you want a <strong>restaurant loyalty card</strong> that does not remain “just a nice idea,” but becomes a practical tool
          to bring customers back, Ristora.app is designed for exactly this: simple for the customer, sustainable for the restaurateur.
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
              The <strong>Loyalty Card</strong> performs at its best when it is connected to your real flows: contacts coming in
              from bookings and orders, feedback turning into reputation, and data showing you what is truly working.
              This way, loyalty is not “a nice idea”, but a simple and measurable habit. ⭐🎁
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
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
                  Segment customers, send targeted campaigns, and combine coupons and loyalty programs to bring back the right people at the right time.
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
                📝
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Customer Survey
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Collect post-service feedback, reward it with a coupon, and turn satisfied customers into positive reviews.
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
                  Every table order becomes a real contact: perfect for activating points, rewards, and follow-up communications.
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
                  Bookings bring new contacts into the system: from there, you can activate loyalty, coupons, and follow-up in a clean and automatic way.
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
                  Statistics
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Measure what works: customer returns, reward impact, visit frequency, and results from marketing activities.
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Try the in-app restaurant loyalty card</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Test the suite and discover how it can work for you: loyalty, organized data, and real automations.
          <strong>Available trial versions are limited</strong>: if you want to secure yours, act now 😉
        </p>
        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Request a demo
          </a>
        </div>
      </div>

    </div>
  </section>

</div>

@endsection