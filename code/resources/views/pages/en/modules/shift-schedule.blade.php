@extends('layouts.landing')

@section('title')
Restaurant shift scheduling software: plan and send from one dashboard | Ristora.app
@endsection

@section('meta_description')
Plan staff shifts simply and flexibly: assignments, replacements, and coverage always under control in a single dashboard. With Ristora.app Shift Planner, you reduce errors, stress, and wasted time.
@endsection

@section('og_title')
Restaurant shift scheduling software: plan and send from one dashboard | Ristora.app
@endsection

@section('og_description')
Plan staff shifts simply and flexibly: assignments, replacements, and coverage always under control in a single dashboard. With Ristora.app Shift Planner, you reduce errors, stress, and wasted time.
@endsection

@section('meta_keywords')
restaurant shift planner, restaurant shift scheduling software, restaurant staff shift management, restaurant shift planning, restaurant employee shift app, restaurant shift replacements, restaurant staff organization, restaurant workforce management, waiter shifts, kitchen shifts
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
      background-image: url('{{asset('assets/images/media/modules/pagina-agenda-turni-personale-ristorante.jpg')}}');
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
                  Restaurant staff shift schedule: clearer scheduling, less chaos in chats
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Every shift becomes a weekly plan with defined roles and working hours
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                You plan by department, assign working hours and roles, send shift notifications to the team, and update everything in the dashboard. The result? Less “can you confirm?”, more organization, and more stable service.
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
                Shift Schedule
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">

      <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
        Restaurant shift schedule
      </h1>

      <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Discover how to plan the week, manage roles, and send shifts to staff in one click 🗓️✅
      </h2>

      <p class="mt-4 text-lg leading-8 text-gray-700">
        Shifts are not “just a table”: they are organization, team peace of mind, and service that starts without friction.
        The problem begins when shifts are scattered across spreadsheets, chats, and last-minute changes: time is wasted and confusion is created.
        With Ristora.app you will be able to compare shifts with the actual hours in <a href="/en/features/staff-time-tracking" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Employee Time Tracking">Employee Time Tracking</a>.
      </p>

      <p class="mt-4 text-lg leading-8 text-gray-700">
        With <strong>Restaurant staff shift management</strong> by Ristora.app, you build the week flexibly,
        filtering by department, assigning times and roles, and then you can <strong>send a shift notification</strong> to those who need to receive it.
        The result? Clear scheduling, fewer “rapid-fire” messages, and more control in a single dashboard. 🙂
      </p>

      <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
        <li>✅ Week navigation + quick selection (week input)</li>
        <li>✅ Department filter: see only people and shifts for the selected team</li>
        <li>✅ Start/end times and role for each shift (also different by day)</li>
        <li>✅ Send shift notifications: communicate the week to staff in an orderly way</li>
      </ul>
      </div>


      <!-- PERCHÉ SERVE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
      <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
        Restaurant staff shift management: why the Shift Schedule really changes everyone’s work 👥
      </h2>

      <p class="mt-4 text-base leading-7 text-gray-700">
        When the <strong>Restaurant Staff Scheduling</strong> is clear and up to date, three important things happen:
        the team knows what to do, you stop chasing people, and service starts with less friction.
        The Shift Schedule is made for exactly this: giving you a single view that is shareable and easy to edit.
      </p>

      <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
        <ul class="list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Fewer mistakes</strong>: no forgotten or overlapping shifts in chats.</li>
          <li><strong>Clear roles</strong>: it is not enough to be there, you need to know “in what role” you are working.</li>
          <li><strong>More flexibility</strong>: a change is made in the dashboard, not in 20 messages.</li>
          <li><strong>Less stress</strong>: staff receive orderly and consistent communications.</li>
        </ul>
      </div>
      </div>

      <div class="container mt-4 text-center">
        <h3 class="font-semibold mb-4">Staff Shift Management</h3>
        <h4 class="font-normal text-sm mb-4">Configure the week’s shifts quickly and intuitively; send them automatically to each person; all from a single app</h4>
        <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
            <img src="/assets/images/media/modules/agenda-turni-personale/gestione-turnazione-personale-ristorante-infografica-ristopilot.jpg">
        </div>
      </div>

      <!-- COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
      <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
        Restaurant Staff Shifts: how to plan the week in the dashboard 📋
      </h2>

      <p class="mt-4 text-base leading-7 text-gray-700">
        The Shift Schedule is designed to be used “on the fly,” even when the venue is busy.
        At the top you navigate between weeks, in the center you directly choose the week from the input,
        and when you have completed the planning you can send the shift notification to staff.
        Everything in a single view, without opening a thousand pages.
      </p>

      <div class="mt-8 space-y-8">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant shift schedule: week navigation and quick planning ⏩
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            You can move to the previous or next week with the dedicated buttons, or directly select the week from the input.
            This makes it easy to build scheduling in blocks: week by week, with a repeatable method.
          </p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant Staff Scheduling: filter by department (dining room, kitchen, bar, pizzeria...) 🧩
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            The department filter (useful for aligning staffing with the dining room flow in <a href="/en/features/tables-and-rooms-management" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Table and Dining Room Management">Table and Dining Room Management</a>) lets you work more cleanly: you select “Kitchen” or “Dining Room” and see only
            the people in that department and their shifts. It is useful when you have many employees and want to avoid confusion.
          </p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Your restaurant staff shifts: assign times and roles for each day ✅
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Each row is an employee, each column is a day of the week. Inside each cell you can configure
            <strong>shift start</strong>, <strong>shift end</strong> and <strong>role</strong>.
            This is exactly what makes it useful: the same employee can have different roles on different days,
            and the schedule remains readable.
          </p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant staff shift management: “Until end of service” when it really matters 🍽️
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Not all shifts end at a precise time: there are days when service flows and ends “when it ends.”
            For this reason, you can also set the shift end as <strong>until end of service</strong>, while still keeping planning clear.
          </p>
        </div>
      </div>
      </div>


      <!-- INVIO TURNI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
      <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
        Restaurant shift schedule: send shifts to staff with a notification (without chasing anyone) 📩
      </h2>

      <p class="mt-4 text-base leading-7 text-gray-700">
        Once the week is complete, you can use the <strong>Send shift notification via WhatsApp and Email</strong> button.
        For holidays, deadlines, and operational activities, you can also rely on the <a href="/en/features/calendar-with-reminders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Calendar">Calendar with reminders</a>.
        It is a simple step, but it makes the difference: instead of rewriting times and changes in chat,
        you communicate shifts in an orderly and consistent way only to those who need to receive them.
      </p>

      <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h3 class="text-lg font-semibold text-gray-900">
          Restaurant Staff Shifts: more clarity for the team, fewer pings for you 🔕
        </h3>
        <p class="mt-3 text-base leading-7 text-gray-700">
          When staff receive shifts clearly, the “can you confirm?”, “what time do I start?”, “what role am I doing?” messages decrease.
          It is a small benefit every day, but huge over the month: fewer interruptions and more time for service and management.
        </p>
      </div>
      </div>


      <!-- LEGAME CON TIMESHEET -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
      <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
        Restaurant shift schedule + timesheet: planning and actual hours work together 📊
      </h2>

      <p class="mt-4 text-base leading-7 text-gray-700">
        The Shift Schedule is the “planning” part. The <strong>timesheet</strong> (hours register) is the “actual hours” part (<a href="/en/features/staff-time-tracking" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Employee Time Tracking">timesheet - hours register</a>).
        When you use both, you get a practical advantage: you plan work more cleanly and then check
        the actual hours worked without having to reconstruct anything at the end of the month.
      </p>

      <p class="mt-4 text-base leading-7 text-gray-700">
        It is a simple way to keep organization and control together: less improvisation and more useful data for making decisions (which you can then read clearly in <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics">Statistics</a>).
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
            The <strong>restaurant staff Shift Schedule</strong> makes team organization really simple when it is connected to
            actual attendance, the dining room flow, reminders, and reports. The result: shifts more consistent with covers, less chaos, and more control.
            If you want quick suggestions on costs and staffing, you can always ask the <a href="/en/features/ai-assistant" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="AI Assistant">AI Assistant</a>
          </p>
        </div>

        <!-- 5 righe separate -->
        <div class="mt-8 grid grid-cols-1 gap-4">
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
                You compare planned shifts and actual hours: attendance, overtime, absences, and costs immediately become readable and traceable.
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
              🍽️
            </span>
            <span>
              <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                Table and Dining Room Management (staffing vs dining room flow)
              </span>
              <span class="mt-1 block text-sm leading-6 text-gray-700">
                You align people and service: you understand which dining rooms to open, how to distribute the team, and where reinforcement is needed during busy times.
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
              📊
            </span>
            <span>
              <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                Statistics (Reports and charts)
              </span>
              <span class="mt-1 block text-sm leading-6 text-gray-700">
                Read the impact of shifts: productivity, peaks, times, and useful signals to improve week after week.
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
              🔔
            </span>
            <span>
              <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                Calendar with reminders
              </span>
              <span class="mt-1 block text-sm leading-6 text-gray-700">
                Deadlines, tasks, and alerts: vacations, training, documents, and operational activities become useful automatic reminders.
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
                Ask for optimizations on costs and staffing: the AI summarizes the data and suggests practical choices for shifts and workloads. 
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
        Restaurant staff shift management: try it now (limited tests) 🚀
      </h3>

      <p class="mt-4 text-base leading-7 text-gray-700">
        Do you want to see the <strong>restaurant Shift Schedule</strong> live with department filters, roles per shift,
        weekly navigation, and sending notifications to staff?
        <strong>Test the suite now</strong>: available trial versions are limited.
      </p>

      <div class="mt-6">
        <a href="/{{app()->getLocale()}}/request-demo#contact"
          class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
          Request a demo
        </a>
      </div>

      <p class="mt-4 text-base leading-7 text-gray-700">
        Clearer shifts, a more serene team, more stable service. 🍽️
      </p>
      </div>

    </div>
  </section>

</div>

@endsection