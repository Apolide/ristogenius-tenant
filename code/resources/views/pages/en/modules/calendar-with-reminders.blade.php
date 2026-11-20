@extends('layouts.landing')

@section('title')
Restaurant calendar: events, deadlines, and automatic reminders | Ristora.app
@endsection

@section('meta_description')
Organize your venue’s events and deadlines in a single calendar and receive automatic reminders on WhatsApp. Stop forgetting things and keep activities and appointments under control.
@endsection

@section('og_title')
Restaurant calendar: events, deadlines, and automatic reminders | Ristora.app
@endsection

@section('og_description')
Organize your venue’s events and deadlines in a single calendar and receive automatic reminders on WhatsApp. Stop forgetting things and keep activities and appointments under control.
@endsection

@section('meta_keywords')
restaurant calendar, restaurant management calendar, online restaurant calendar, restaurant calendar software, restaurant deadline management, restaurant WhatsApp reminders, restaurant event management, digital restaurant calendar, hospitality deadline reminders, restaurant activity organization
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
      background-image: url('{{asset('/assets/images/media/modules/pagina-calendario-ristorante.jpg')}}');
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
                    Restaurant Calendar: deadlines under control, zero forgetfulness
                  </h5>
                </div>
                <p class="landing-banner-heading mb-3 cursor-default">
                  Every activity becomes a clear and traceable reminder
                </p>
                <div class="fs-16 mb-5 text-fixed-white op-7">
                  Create events and deadlines, assign them to yourself or the team, and receive notifications in the app or on WhatsApp on the same day and 1 hour before. Monitor administrative or personal deadlines, invoices, recurring payments, and F24 forms. The result? Less stress, fewer errors, and a more organized restaurant.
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
                    Calendar
                </li>
            </ol>
        </div>

        <!-- HERO -->
        <div class="mx-auto max-w-3xl">
          <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
            Restaurant Calendar
          </h1>

          <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
              Discover how to organize tasks or deadlines and receive reminders on WhatsApp, or in the app, so you never forget anything again 📅✅
          </h2>

          <p class="mt-6 text-lg leading-8 text-gray-700">
            In a restaurant, the things to remember never end: HACCP deadlines, maintenance, checks, payments, inventories, purchases (which can be linked to the <a href="/en/features/supplier-orders-and-shopping-list" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Smart Shopping List">Restaurant Shopping List</a>), briefings,
            seasonal events. The problem is not “knowing what to do”: it is <strong>remembering it at the right time</strong>, without wasting time and without stress.
          </p>

          <p class="mt-6 text-lg leading-8 text-gray-700">
            With the <strong>restaurant Calendar with automatic reminders</strong> from Ristora.app, you create events and deadlines, assign them (also to the team)
            and receive notifications <strong>in the app or via WhatsApp</strong> on the day of the activity and <strong>1 hour before</strong>.
            The result? Fewer forgotten tasks, more operational order, and clearer responsibilities. 😄
          </p>

          <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
            <li>✅ Automatic reminder on the day of the event and 1 hour before (in app or WhatsApp)</li>
            <li>✅ Events and deadlines by department (kitchen, dining room, bar, administration, warehouse)</li>
            <li>✅ Enable employees: each person receives reminders for their own work</li>
            <li>✅ Morning summary of activities (if any) + alert before the activity</li>
          </ul>
        </div>


        <!-- COSA FA -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
          <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
            Restaurant Deadline Calendar: what you can create and how it saves you time ⏱️
          </h2>

          <p class="mt-6 text-base leading-7 text-gray-700">
            The <strong>Restaurant Deadline Calendar</strong> is designed to transform “memory-based” management into a repeatable flow.
            Instead of chasing the team with scattered messages and reminders, you set important events
            once and let the system alert you when it really matters.
          </p>

          <div class="mt-8 space-y-8">
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
              <h3 class="text-lg font-semibold text-gray-900">
                Restaurant Event Calendar: deadlines and events with automatic notifications 🔔
              </h3>
              <p class="mt-3 text-base leading-7 text-gray-700">
                You create an event or a deadline (one-time or recurring), choose who should handle it, and set reminders:
                <strong>on the day of the activity</strong> and <strong>1 hour before</strong>. 
                You always find notifications in the dashboard (in the <strong>app</strong>) and, if you want, also on <strong>WhatsApp</strong> to reduce “forgetfulness” to a minimum.
              </p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
              <h3 class="text-lg font-semibold text-gray-900">
                Restaurant calendar with automatic reminders: fewer chats, clearer responsibilities ✅
              </h3>
              <p class="mt-3 text-base leading-7 text-gray-700">
                A deadline is not useful if it is not clear “who does it.”
                The calendar helps make work visible and traceable over time: assigned activities, timely reminders, no more “I missed it.”
                It is a small change in method that improves operations every week.
              </p>
            </div>
          </div>
        </div>


        <!-- TEAM -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
          <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
            Restaurant Calendar: enable employees and help the team work better 👥
          </h2>

          <p class="mt-6 text-base leading-7 text-gray-700">
            The calendar is not “just for the owner.” If you enable employees, they can use the <strong>Restaurant Calendar</strong> to enter
            their own work activities and deadlines and receive notifications in the dashboard app and via WhatsApp (if enabled to receive WhatsApp messages).
            This way, the restaurant becomes more organized without you having to personally monitor everything.
          </p>

          <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant calendar with automatic reminders: morning summary + alert before the activity ☀️
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Each team member can receive a <strong>morning summary</strong> of the scheduled activities (if any)
              and an <strong>alert before the activity</strong>. It is perfect for <a href="/en/features/shift-schedule" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Staff Shift Management">shifts</a> and departments: anyone starting work knows what needs to be done,
              and service starts more smoothly.
            </p>
          </div>
        </div>


        <div class="container mt-4 text-center">
            <h3 class="font-semibold mb-4">Restaurant deadlines and events calendar</h3>
            <h4 class="font-normal text-sm mb-4">Never miss important deadlines and events for you and your collaborators again.</h4>
            <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                <img src="/assets/images/media/modules/calendario/pagina-calendario-ristorante-infografica.jpg" alt="Infographic of the restaurant calendar page in Ristora.app">
            </div>
        </div>

        <!-- ESEMPI UTILISSIMI -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
          <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
            Restaurant Deadline Calendar: practical examples of activities to enter 🧠
          </h2>

          <p class="mt-6 text-base leading-7 text-gray-700">
            A calendar works if it reminds you of the right things, at the right frequency.
            The restaurant’s production departments, the company administration, or individual collaborators need to remember deadlines, sometimes recurring ones, and act in time to avoid organizational problems or penalties.
            Below you will find some concrete ideas, divided by area, that could be applied to your business.
          </p>

          <div class="mt-10 grid grid-cols-1 gap-10 sm:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
              <h3 class="text-lg font-semibold text-gray-900">
                Restaurant Event Calendar: hygiene and food safety (HACCP) 🧼
              </h3>
              <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
                <li>Temperature logs (fridge/freezer rooms, refrigerated counters) – daily or per shift.</li>
                <li>Scheduled cleaning and sanitization (surfaces, equipment, hoods) – daily/weekly.</li>
                <li>Check expiration dates and FIFO/FEFO rotation – daily or weekly.</li>
                <li>Internal audit, allergens, periodic checks – monthly/quarterly.</li>
              </ul>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
              <h3 class="text-lg font-semibold text-gray-900">
                Restaurant Deadline Calendar: maintenance and technical checks 🔧
              </h3>
              <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
                <li>Hood/duct filter cleaning – monthly/quarterly.</li>
                <li>Fridge/cold room maintenance and gasket checks – monthly/quarterly.</li>
                <li>Fire extinguishers and safety (tests/checks) – scheduled for each deadline.</li>
                <li>Dishwasher, water softener, filters – daily + periodic deep clean.</li>
              </ul>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
              <h3 class="text-lg font-semibold text-gray-900">
                Restaurant Calendar: warehouse, purchasing, and inventories 📦
              </h3>
              <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
                <li>Food/beverage/packaging inventory – weekly or monthly.</li>
                <li>Minimum stock check by department – weekly.</li>
                <li>Delivery and document check (delivery notes/invoices) – daily.</li>
                <li>Returns/non-conformity management – within 24–48h of delivery.</li>
              </ul>
            </div>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
              <h3 class="text-lg font-semibold text-gray-900">
                Restaurant calendar with automatic reminders: dining room, reputation, and administration 💼⭐
              </h3>
              <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
                <li>Pre-service briefing (<a href="/en/features/bookings" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Booking Agenda in the Ristora.app app">bookings</a>, allergens, off-menu items) – every service.</li>
                <li>Review and response monitoring – daily/weekly (or post-service feedback collection with <a href="/en/features/customer-surveys" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Survey">Customer Survey</a>).</li>
                <li>Recurring payments (rent, utilities, supplier shopping list) – monthly.</li>
                <li>Tax deadlines and F24 (accountant, VAT, social security, etc.) – annual calendar with advance reminders.</li>
              </ul>
            </div>
          </div>

          <div class="mt-10 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant Deadline Calendar: seasonal and one-off events (with multi-step reminders) 🎉
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              For special deadlines, or special events or themed evenings (supported by <a href="/en/features/customers-management-and-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Management & Marketing">Customer Management & Marketing</a>) that require long-term planning and organization (Christmas, New Year’s Eve, Valentine’s Day, seasonal menus, catering), a “multi-step” approach works really well:
              reminders <strong>60/30/14 days</strong> before, then on the day of the event + 1 hour before.
              This way you organize in advance and do not find yourself rushing when it is already too late.
            </p>
          </div>
        </div>


        <!-- COME USARLO BENE -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
          <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
            Restaurant Calendar: how to set useful reminders 🎯
          </h2>

          <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Always assign a person responsible</strong>: “who does what” is more important than the reminder itself.</li>
            <li><strong>Use multi-step reminders</strong> only for critical things (maintenance, renewals, tax deadlines).</li>
            <li><strong>Per shift</strong>: activities such as temperature checks or briefings work better if tied to service.</li>
            <li><strong>Morning summary</strong>: useful for those who open and for those who coordinate the day.</li>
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
                The <strong>restaurant calendar with reminders</strong> makes organization truly “operational” when it is connected
                to shifts, attendance, and recurring activities such as reorders and checks. This way deadlines become actions, not stress.
              </p>
            </div>

            <!-- 4 righe separate -->
            <div class="mt-8 grid grid-cols-1 gap-4">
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
                    You plan shifts and find them again in the deadline flow: changes, coverage, and replacements become simpler and traceable.
                  </span>
                  <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                    Go to module
                    <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                    </svg>
                  </span>
                </span>
              </a>

              <a href="/en/features/staff-time-tracking"
                class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                  ⏱️
                </span>
                <span>
                  <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                    Time Tracking &amp; Employees
                  </span>
                  <span class="mt-1 block text-sm leading-6 text-gray-700">
                    Attendance, hours, and costs: with reminders you can remember operational checks (closing, deliveries, inspections) and keep everything organized.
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
                    You set reorder deadlines and recurring tasks: less forgetfulness, fewer last-minute emergencies, more control over purchasing.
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
            Restaurant calendar with automatic reminders: try it now (limited tests) 🚀
          </h3>
          <p class="mt-4 text-base leading-7 text-gray-700">
            Do you want to see live how the <strong>Restaurant Deadline Calendar</strong> works with reminders in the app and on WhatsApp,
            morning summary, and alerts before the activity?
            <strong>Test the suite now</strong>: available trial versions are limited.
          </p>
          <div class="mt-6">
            <a href="/{{app()->getLocale()}}/request-demo#contact"
              class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
              Request a demo
            </a>
          </div>
          <p class="mt-6 text-base leading-7 text-gray-700">
            Fewer forgotten things. More order. More time to do hospitality the right way. 🍽️
          </p>
        </div>

      </div>
    </section>

  </div>

@endsection