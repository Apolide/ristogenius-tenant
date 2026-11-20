@extends('layouts.landing')

@section('title')
Restaurant staff time tracking: attendance and schedules always clear | Ristora.app
@endsection

@section('meta_description')
Manage staff clock-ins, attendance, and working hours simply and accurately. With Ristora.app, you track check-ins and check-outs, reduce errors, and get useful data for shifts and labor costs, without paperwork and confusion.
@endsection

@section('og_title')
Restaurant staff time tracking: attendance and schedules always clear | Ristora.app
@endsection

@section('og_description')
Manage staff clock-ins, attendance, and working hours simply and accurately. With Ristora.app, you track check-ins and check-outs, reduce errors, and get useful data for shifts and labor costs, without paperwork and confusion.
@endsection

@section('meta_keywords')
restaurant table management, restaurant dining room management, restaurant table layout, digital restaurant table layout, restaurant table management software, restaurant dining room organization, restaurant table turnover, restaurant cover management, restaurant floor plan, restaurant table and dining room management software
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
      background-image: url('{{asset('assets/images/media/modules/pagina-timbrature-personale.jpg')}}');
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
                  Time tracking and restaurant staff: digital attendance, clearer shifts
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Every clock-in becomes calculated hours and costs, without disputes
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                The team clocks in with a QR Code (shift start/end and breaks), and everything flows into the timesheet with totals and Excel export. The result? Less chaos, better cost control, and timesheets ready for your payroll consultant.              </div>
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
                  Staff Time Tracking
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Restaurant Staff Time Tracking
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Discover how you can digitally manage restaurant staff attendance, calculate hourly costs, and generate a timesheet ready to export ✅⏱️
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Time is not only lost "between <a href="/en/features/tables-and-rooms-management" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Restaurant Table and Dining Room Management">tables and dining rooms</a>" during service: it is also lost <strong>before</strong> and <strong>after</strong>.
          Who started? Who is on break? How many hours were actually worked? And above all: how much did that shift cost? (<a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics">statistics and reports</a> are useful here too).
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          With Ristora.app’s <strong>Time Tracking and Staff Management</strong>, you record attendance digitally (QR Code),
          find all worked hours in the <strong>timesheet</strong>, calculate amounts and generate clear reports,
          up to <strong>Excel export</strong> ready to send to your payroll consultant. The result? Less chaos, more control, and fewer “from memory” discussions. 🙂
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ QR Code clock-in on a dedicated “Kiosk” device</li>
          <li>✅ Shift start/end + break start/end (everything tracked)</li>
          <li>✅ Monthly timesheet: daily hours and daily amount</li>
          <li>✅ Monthly totals + weekly summary + Excel export</li>
        </ul>
      </div>

      
      <!-- PROBLEMA / PERCHÉ SERVE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Staff time tracking and worked hours in your restaurant: why going digital is truly worth it 📌
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Managing attendance “verbally,” on loose sheets, or in chat is fragile: one busy day is enough and everything falls apart.
          And when it does, time is wasted reconstructing things and working with estimates instead of real data.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <ul class="list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Operational clarity</strong>: you know who is on shift and who is on break.</li>
            <li><strong>Cost control</strong>: hours and amounts become readable, day by day.</li>
            <li><strong>Ready-made reports</strong>: the timesheet is no longer extra work at the end of the month.</li>
            <li><strong>Traceability</strong>: less “I think so,” more objective data.</li>
          </ul>
        </div>
      </div>

      
      <!-- COME FUNZIONA: KIOSK + QR -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Staff time tracking in your restaurant: how the Kiosk with QR Code works 🔐📱
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Every restaurant has a dedicated <strong>Kiosk</strong> account: you leave it logged in on a device at the venue.
          The screen shows <strong>date and time</strong> and a <strong>QR Code that regenerates every 10 seconds</strong> for security.
          The employee scans the QR code and starts the time entry from their personal profile.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant staff time tracking: clock in/out without unnecessary steps
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              From their own account, the employee sees the dedicated buttons and records <strong>shift start</strong> and <strong>shift end</strong>.
              Date/time and the updated worked time are always visible on screen.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Time tracking and hours worked by restaurant staff: manage breaks without confusion ☕
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Breaks are not “deduced”: they are recorded.
              The employee can clock <strong>break start</strong> and <strong>break end</strong> with dedicated buttons,
              so the hours are more consistent and readable in the timesheet.
            </p>
          </div>
        </div>

        <div class="mt-10 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant staff time tracking: overnight shift management 🌙
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            If a shift ends after midnight compared to its start time, the worked hours are recorded on the <strong>previous day</strong>
            (the day when the shift started). It is a practical detail, but extremely important for consistent totals.
          </p>
        </div>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Staff Management and Time Tracking</h3>
          <h4 class="font-normal text-sm mb-4">Record staff working hours even in your absence, check worked hours, and export the timesheet for the payroll consultant.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/timbrature-personale/timbrature-del-personale-e-foglio-ore-infografica.jpg" alt="Staff time tracking and timesheet infographic">
          </div>
      </div>
      
      <!-- TIMESHEET -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant Staff Timesheet: the monthly timesheet that lets you read hours and costs at a glance 📊
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The best part comes afterward: everything that has been clocked in ends up in the <strong>Timesheet</strong>.
          Here you can filter by employee (or view all), choose the month, and check:
          <strong>daily hours</strong>, <strong>daily amount</strong>, <strong>monthly totals</strong>, and <strong>weekly summary</strong>.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Staff time tracking and worked hours in your restaurant: employee selection and month navigation 🗓️
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              You select the worker (or “all”), change the month with the dedicated input, and navigate forward/backward.
              It is designed for quick checks: even when you have little time, you immediately find the data you need.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Time tracking and hours worked by restaurant staff: daily table + totals ✅
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              For each day of the month you can view <strong>Work Hours</strong> and <strong>Daily Amount</strong>.
              Below you find the <strong>Monthly Totals</strong> (total hours and total amount), so you do not need to reconstruct anything manually.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant Staff Timesheet: weekly summary (hours and amount) 📈
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              In addition to the daily detail, you have a weekly summary with the period and totals.
              It is useful for analyzing work trends and distribution without getting lost in individual days.
            </p>
          </div>
        </div>
      </div>

      
      <!-- EXPORT / CONSULENTE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant staff time tracking: export Excel and send the timesheet to your consultant in a moment 📤
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          At the end of the month (or whenever needed) you can <strong>export the Timesheet to Excel</strong>. If you want to avoid forgetting, also set a reminder in the <a href="/en/features/calendar-with-reminders" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Calendar">Calendar with reminders</a>.
          This way the timesheet becomes an orderly, shareable output, without copy-pasting, screenshots, or manual calculations.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Staff time tracking and worked hours in your restaurant: clean reports, less wasted time 🧠
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            The point is not “having a file”: it is removing friction.
            With a clear export, you reduce back-and-forth, requests for clarification, and reconstructions: those who need to process the data work better,
            and you stay focused on service.
          </p>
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
              <strong>Time Tracking &amp; Employees</strong> works best when connected to shift planning,
              operational reminders, and reports: this way you control attendance, costs, and organization without chasing papers and chats.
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
                  Shifts and attendance work together: you plan, record actual hours, and manage changes and coverage more neatly.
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
                  Statistics (Reports and Charts)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Monitor costs and performance: worked hours, peaks, productivity, and useful signals to improve over time.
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
                  Deadlines, tasks, and checks become useful reminders: fewer forgotten operational tasks and better staff management.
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
                  AI Assistant (optimizations/costs)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Ask for quick analyses on hourly costs, variances, and optimizations: AI summarizes the data and suggests concrete actions.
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
          Staff time tracking in your restaurant: try it now (limited tests) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Want to see <strong>Time Tracking and Staff Management</strong> live with QR Code (Kiosk), breaks, monthly Timesheet,
          summaries, and <strong>Excel export</strong>?
          <strong>Test the suite now</strong>: available trial versions are limited.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Request a demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Less “where are you?” and “how many hours did you do?”. More control, more peace of mind. 🍽️
        </p>
      </div>

    </div>
  </section>

</div>

@endsection