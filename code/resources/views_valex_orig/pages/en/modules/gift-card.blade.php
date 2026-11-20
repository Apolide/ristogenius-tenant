@extends('layouts.landing')

@section('title')
Restaurant gift cards: upfront revenue and returning customers | Risto Pilot
@endsection

@section('meta_description')
Activate Gift Cards for your restaurant with Risto Pilot: sell them online or at the register, get paid immediately, and bring new customers to your tables. Simple credit management, smooth checkout use, and more bookings over time.
@endsection

@section('og_title')
Restaurant gift cards: upfront revenue and returning customers | Risto Pilot
@endsection

@section('og_description')
With Risto Pilot Gift Cards, you turn a gift into a guaranteed visit to your restaurant. Sell online or at the register, keep credit always tracked, and attract more customers ready to spend and come back.
@endsection

@section('meta_keywords')
restaurant gift cards, restaurant gift vouchers, digital restaurant gift cards, upfront restaurant revenue, restaurant customer loyalty, restaurant gift card software, digital gift vouchers for restaurants, restaurant gift card management, restaurant marketing, increase restaurant bookings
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
      background-image: url('{{asset('assets/images/media/modules/pagina-gift-card-ristorante.jpg')}}');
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
                  Restaurant Gift Card: advance revenue and more returning customers
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Turn a gift into a guaranteed visit to your restaurant
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                The customer buys the Gift Card online or at the register, gives it as a gift in a few seconds, and the recipient can use it whenever they want. You get paid immediately, keep track of the credit in the management system, and increase future bookings. The result? More cash flow, more occupied tables, and customers already inclined to spend.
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

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Restaurant Gift Card
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Increase sales and attract new customers with the electronic Gift Card for your venue 🎁📲
        </h2>   

        <p class="mt-4 text-lg leading-8 text-gray-700">
          The <strong>restaurant Gift Card</strong> is one of those simple ideas that, when done well, becomes
          a driver of revenue and word of mouth. 
          It is not “abstract marketing”: it is a gift voucher delivered via <strong>WhatsApp</strong>... and it becomes even more effective when connected to <a href="/en/features/customers-management-and-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Management & Marketing">Automatic Customer Marketing</a>.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          With RistoPilot, you create an <strong>electronic gift card</strong> that brings in new guests, provides advance cash flow, and helps you
          fill your venue at the right times, without going crazy between screenshots, scattered codes, and “I’ll forward it when I find it.”
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
          <span class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 ring-1 ring-indigo-600/10">
            ✅ Automatic delivery via WhatsApp
          </span>
          <span class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 ring-1 ring-indigo-600/10">
            ✅ Voucher link always available
          </span>
          <span class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 ring-1 ring-indigo-600/10">
            ✅ Management and tracking from the software
          </span>
        </div>
      </div>

      <!-- WHY IT WORKS -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant Gift Card: why it really works (even when you are not “doing marketing”) 💡
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The <strong>Gift Card for restaurants</strong> has a superpower: it turns an occasion (birthday, anniversary,
          thank-you, corporate gift) into a real visit to your venue. And it does so with a practical advantage:
          <strong>the revenue comes first</strong>, while the visit comes later (and the fiscal side remains organized with the <a href="/registratore-telematico" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Telematic Cash Register">Telematic Cash Register</a>).
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Advance revenue</strong>: the gift card is purchased today (online or at the <a href="/en/features/orders-and-cash-register" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders and Checkout">checkout</a>), the actual consumption happens when the customer visits you.</li>
          <li><strong>New customers</strong>: often the person receiving the gift is a guest who does not know you yet.</li>
          <li><strong>“Automatic” word of mouth</strong>: the person giving the gift card is already recommending your restaurant.</li>
          <li><strong>Less friction</strong>: everything digital, everything tracked, no manual management of codes and messages.</li>
        </ul>
      </div>

      <!-- HOW IT IS CREATED AND SHARED -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant Gift Card: how it is created and how it is shared (link and QR code) 🔗📌
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The <strong>restaurant Gift Card</strong> is designed to be shared in the most natural way possible: through a
          <strong>link</strong> or a <strong>QR code</strong>. Customers find it where they are already looking for you:
          website, social media, printed materials in the venue (placemats, window stickers, menus, cards at the counter).
        </p>

        <div class="mt-10 rounded-2xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant Gift Card: where to place it to sell more 📣
          </h3>
          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li>Instagram bio + featured stories (with “Give a dinner as a gift”).</li>
            <li>Restaurant website (header or footer + dedicated page).</li>
            <li>Google: link in profile and posts (when you publish communications).</li>
            <li>In the dining room: QR code on tables, checkout, menus, and printed materials.</li>
          </ul>
        </div>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Risto Pilot electronic Gift Card</h3>
          <h4 class="font-normal text-sm mb-4">The electronic gift card can be purchased and paid for directly by customers: you will get paid immediately and welcome new customers later.</h4>
          <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/gift-card/gift-card-ristorante-infografica-flow-ristopilot.jpg" alt="Risto Pilot restaurant gift card flow infographic">
          </div>
      </div> 

      <!-- CUSTOMER EXPERIENCE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant Gift Card: what happens after purchase (customer experience) 📲✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          After purchase, the <strong>electronic gift card</strong> must be clear and “distraction-proof.”
          For this reason, RistoPilot automatically sends the key communications via WhatsApp:
          <strong>confirmation</strong>, <strong>voucher ready</strong>, <strong>always recoverable link</strong>.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div class="rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant Gift Card: sent to sender and recipient via WhatsApp 💬📩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              The person receiving the gift gets a personalized message with the <strong>digital voucher</strong>
              and a <strong>link</strong> to view all the details: restaurant, value, voucher status, and usage.
              No more “did you send it to me?”: it is already there, ready.
            </p>
          </div>

          <div class="rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant Gift Card: also sent to the sender via WhatsApp (the buyer) 🔁
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              The customer making the purchase also gets the same experience as the recipient: same WhatsApp message, same link,
              same clarity. This way, they know exactly what they gave as a gift and can recover the voucher if needed.
            </p>
          </div>
        </div>
      </div>

      <!-- USE IN THE VENUE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant Gift Card: how it is used in the venue (without chaos at the checkout) 🍽️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          When the recipient arrives at your restaurant, the <strong>Gift Card for restaurants</strong> must be
          easy to verify and close correctly. In the RistoPilot management software, the gift card is tracked,
          with status and details, so you always know whether it is available or already used.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Quick verification</strong>: find the gift card by code or by contact (name/phone number).</li>
          <li><strong>Clear status</strong>: “to be used,” “already used,” or full list for checks.</li>
          <li><strong>Organized management</strong>: at the time of use, you can close/cancel the gift card in a tracked way.</li>
        </ul>
      </div>

      <!-- RESTAURATEUR DASHBOARD -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant Gift Card: what the restaurateur sees in the management software (total control) 🧩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In the management software, you have a dedicated section for <strong>restaurant Gift Cards</strong> with a simple logic:
          find them quickly, understand the status, manage usage without ambiguity. That is the difference between a “nice”
          system and one that is truly operational.
        </p>

        <div class="mt-10 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant Gift Card: practical tools you will use every week 🧰
          </h3>

          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Search</strong> by code, phone number, or name (when you are in service and short on time).</li>
            <li><strong>Filters</strong> to see first those “to be used” or those already redeemed.</li>
            <li><strong>Complete details</strong> with sender, recipient, status, and history.</li>
            <li><strong>Quick actions</strong> to manage redemption/cancellation when the customer arrives.</li>
          </ul>
        </div>
      </div>

      <!-- HOW TO PUT IT TO WORK -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant Gift Card: how to use it to fill “slow” days without stress 📅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The <strong>restaurant Gift Card</strong> is not just a “gift.” It is also a smart way to create return habits: those who receive a voucher often book on specific dates (weekends, anniversaries, holiday periods), increasing future bookings managed with <a href="/en/features/bookings" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Booking Management">Booking Management</a>.
          And you can promote it when you need more demand: before holidays, at the end of the month, or when you want to increase bookings in a less busy time slot (with the help of <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics">Statistics</a> - Reports and charts) to understand which days and times to push.
        </p>

        <div class="mt-8 rounded-2xl border border-indigo-200 bg-indigo-50 p-6">
          <p class="text-base leading-7 text-gray-800">
            💡 Practical tip: promote the gift card with a simple message such as
            <strong>“Give a dinner as a gift here”</strong> and make the link always accessible (social bio + website + QR code at the checkout).
            The easier it is to buy, the more often it will be chosen.
          </p>
        </div>
      </div>

      <!-- SUMMARY -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant Gift Card: in summary, what you get with RistoPilot ✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          If you want a <strong>restaurant Gift Card</strong> that is not just “a voucher,” but a true growth tool,
          the difference here is integration: automatic messages, recoverable links, tracked statuses, and clear management.
          The result: <strong>more sales</strong>, <strong>more new customers</strong>, and <strong>less operational chaos</strong>.
        </p>
      </div>

      <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
          <div>
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
              Related Modules 🔗
            </h2>
            <p class="mt-3 text-base leading-7 text-gray-700">
              The <strong>Gift Card</strong> performs at its best when connected to the modules that turn credit into a real visit:
              revenue, bookings, returning customers, and analytics. In practice: a single flow
              <strong>gift card → credit → visit → bill</strong>, with no manual steps. 🎁✅
            </p>
          </div>

          <!-- 4 separate rows -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/en/features/orders-and-cash-register" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                💳
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Orders and Checkout
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Simple redemption: you apply the Gift Card credit directly to the bill and keep everything tracked in the checkout flow, with no manual “detours.”
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Go to module
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/en/features/bookings" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📅
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Booking Management
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Turn the gift into a guaranteed visit: the customer books in seconds, and you fill useful time slots with confirmations and reminders.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Go to module
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/en/features/customers-management-and-marketing" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🎯
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Customer Management &amp; Marketing
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Increase redemption and returns: campaigns, coupons, and targeted communications to get the Gift Card used and bring the customer back.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Go to module
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/en/features/statistics" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📈
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Statistics (Reports and Charts)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Immediate control: sold vs redeemed, usage, most effective time slots, and impact on bookings and returns.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Go to module
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>
          </div>
        </div>
      </div>

      <!-- CTA -->
      <div class="mx-auto pb-6 mt-10 max-w-3xl text-center sm:mt-20">
        <h3 class="text-xl font-semibold text-gray-900">✅ Try the electronic Gift Card in a demo</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Want to see live how it is created, how it is sent via WhatsApp, and how it is managed at the checkout?
          Try the suite: available trial versions are limited.
        </p>
        <div class="mt-6">
          <a
            href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600"
          >
            Request a demo
          </a>
        </div>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Bring into your restaurant a gift that makes customers happy… and also brings order to your work. 🎁
        </p>
      </div>

    </div>
  </section>


</div>

@endsection