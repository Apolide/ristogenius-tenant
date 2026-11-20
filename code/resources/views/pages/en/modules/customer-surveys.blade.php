@extends('layouts.landing')

@section('title')
Restaurant customer surveys: improve service and reviews | Risto Pilot
@endsection

@section('meta_description')
Collect real feedback from your customers with digital surveys. With Risto Pilot, you understand what to improve, increase satisfaction and loyalty, and improve your online reviews.
@endsection

@section('og_title')
Restaurant customer surveys: improve service and reviews | Risto Pilot
@endsection

@section('og_description')
Collect real feedback from your customers with digital surveys. With Risto Pilot, you understand what to improve, increase satisfaction and loyalty, and improve your online reviews.
@endsection

@section('meta_keywords')
restaurant surveys, surveys for restaurants, restaurant customer feedback, restaurant questionnaire, restaurant customer satisfaction, restaurant survey software, restaurant digital questionnaires, collect restaurant customer feedback, improve restaurant service, avoid negative restaurant reviews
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
      background-image: url('{{asset('assets/images/media/modules/pagina-sondaggio-cliente.jpg')}}');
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
                  Restaurant customer surveys: more feedback, fewer “surprise” reviews
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Every visit becomes measurable feedback, archived and immediately easy to read
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                You automatically send the survey via WhatsApp and email after the service, thank customers with a coupon, and immediately distinguish who is satisfied and who needs to be won back. Result? You reduce negative online reviews, increase positive ones, and bring back more customers.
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
                  Surveys
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">

        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Restaurant Customer Survey
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Collect feedback, reduce negative online reviews, and improve your reputation with Risto Pilot ⭐️🛡️
        </h2>        

        <p class="mt-4 text-lg leading-8 text-gray-700">
          “Heat-of-the-moment” reviews will come anyway. The difference is whether they come to you first (privately, through a survey)
          or directly to the web (when the damage is already done).
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          With Risto Pilot’s <strong>post-service surveys</strong>, you automatically send a short questionnaire after the visit,
          measure sentiment, thank the customer with a <strong>complimentary coupon</strong> for completing it, and when the customer is satisfied,
          invite them to leave a review on the channels that matter. Result? <strong>more control, more quality, more reputation</strong>. 😄
        </p>

        <ul class="mt-8 space-y-3 text-base leading-7 text-gray-700">
          <li class="flex gap-3">
            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-900"></span>
            <span><strong>Restaurant service survey</strong>: understand what works (and what doesn’t) with customizable questions.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-900"></span>
            <span><strong>Survey against negative online reviews</strong>: you catch dissatisfaction early and can act immediately, with the customer’s data already on file.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-900"></span>
            <span><strong>Survey to improve reviews</strong>: when the score is high, you ask for public feedback with a “human” and targeted message.</span>
          </li>
        </ul>
      </div>

      <!-- SEZIONE: PERCHÉ I SONDAGGI CAMBIANO DAVVERO LE COSE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant survey: why it pays off (even if you already have lots of reviews) 🧠📈
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Reviews are not just “stars”: they are a thermometer for the dining room, the kitchen, and the organization.
          The problem is that they often arrive when you are already in the middle of the next service. A well-designed <strong>restaurant survey</strong>
          brings you answers <strong>immediately</strong>, in a more manageable channel, with clear context: when the customer visited,
          what kind of experience they had, what they rated positively, and where something “broke” instead.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          And it is not just about “preventing”: it is a practical way to improve over time. If you measure consistently, you stop relying on gut feeling (use <a href="/en/features/statistics" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistics">Statistics</a>, by viewing reports and charts).
          And when you make a change (menu, staff, shifts, organization), you get real feedback.
        </p>
      </div>

      <!-- SEZIONE: COME FUNZIONA L’INVIO AUTOMATICO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant service survey: automatic sending after the visit (without chasing anyone) ⏱️📩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The flow is simple: the customer visits your restaurant, has the experience, and after a number of hours chosen by you
          receives a message inviting them to complete the survey. You choose the right timing: close enough
          to the experience to keep it fresh in their mind, but far enough away not to be intrusive.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          The message can be sent via <strong>WhatsApp</strong> and <strong>email</strong> (and, if needed, also as an SMS).
          The important thing is that the text should not feel cold: it should feel <strong>personal</strong>.
          That is why you can use <strong>dynamic variables</strong> (customer name, venue name, date, time, covers), drawing on real visits from <a href="/en/features/bookings" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Reservation Management">Reservation Management</a>, to make it feel as if it was truly written for that person,
          not “blasted out” to a list.
        </p>
      </div>

      <!-- SEZIONE: DOMANDE, PUNTEGGIO E SENTIMENT -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant customer survey: tailored questions and readable scoring (clear sentiment) 🎛️⭐️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          A good <strong>restaurant customer survey</strong> should not be long: it should be useful.
          In Risto Pilot, you can create custom questions (ratings, quick choices, text responses) to measure
          different aspects: food quality, speed, welcome, cleanliness, service organization, and any element
          that is decisive for you.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Each completed survey produces a clear result: you do not have to “interpret” it, because you can set a threshold (for example 4 out of 5)
          that automatically distinguishes a positive experience from one that needs deeper attention. This way, you immediately know where to intervene, without wasting time.
        </p>
      </div>

      <!-- SEZIONE: COUPON + RINGRAZIAMENTO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant survey with coupon: you truly thank the customer (and invite them back) 🎁🍽️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Completing a survey is a favor. That is why you can pair a <strong>complimentary coupon</strong> with completion:
          a simple gesture that increases responses and, above all, creates a real bridge to the next visit (great together with <a href="/en/features/loyalty-card" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Risto Pilot digital Loyalty Card">Loyalty Card</a>).
          The coupon is not “loud marketing”: it is a clean, useful, measurable thank-you.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Important note: the coupon can be used to reward survey completion and encourage a return visit,
          but it should not be tied to publishing a review. Review platforms may prohibit incentives in exchange for reviews:
          the right approach is to <strong>first</strong> ask for private feedback, and <strong>then</strong> invite satisfied customers to share their experience publicly. ✅
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Restaurant Customer Survey</h3>
          <h4 class="font-normal text-sm mb-4">Send a post-service survey to customers for feedback and to improve reviews on social platforms.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/sondaggio-cliente/sondaggio-cliente-post-visita-infografica-ristopilot.jpg" alt="Risto Pilot post-visit customer survey infographic">
          </div>
      </div>

      <!-- SEZIONE: POSITIVO → RECENSIONE, NEGATIVO → RECUPERO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Survey against negative online reviews: the “reputation protection” logic 🛡️💬
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          This is where the magic happens (the useful kind, not the smoke-and-mirrors kind): when the survey exceeds the threshold you set,
          the system can send a follow-up message asking for a review on Google or on the channels you prefer.
          If, on the other hand, the score is low, you find out immediately and can <strong>contact the customer directly</strong>, understand what happened, and recover the situation.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          This is a huge advantage because an unhappy customer often does not want to “punish” you: they want to feel heard.
          Catching that moment allows you to mitigate collateral damage (impulsive negative reviews) and turn a problem into real improvement.
          And when the customer is satisfied, asking for a review becomes natural: you do not force it, you guide it.
        </p>
      </div>

      <!-- SEZIONE: NOTIFICHE E ARCHIVIO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant survey: instant notifications and a history you can always review 🗂️🔔
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Every response is archived, so you can review the history whenever you want (also useful for evaluating periods, staff changes, events, busy weekends).
          In addition, you receive a notification when a customer completes it: you do not need to check manually, chase files or screenshots,
          or “ask around” how it went. The data arrives where you work.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          And since everything is linked to customer management, you are not dealing with “a number”: you are dealing with an identified person,
          with contacts and history, and with consent handled clearly. Communications only to those who have authorized them: more professionalism, less confusion... and consent remains clear (see <a href="/en/features/customers-management-and-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Management & Marketing">Customer Management & Marketing</a>). ✅
        </p>
      </div>

      <!-- SEZIONE: INTEGRAZIONE CON MARKETING -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Survey to improve reviews: when feedback becomes growth (not just “data”) 🚀📊
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          A well-designed <strong>restaurant survey</strong> does not stay locked in a folder. It drives decisions:
          which dishes are truly working, which days are more critical, where the service “gets stuck”, which departments need reinforcement (you can also surface recurring themes and actions with <a href="/en/features/ai-assistant" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="AI Assistant">AI Assistant</a>).

          And when you want to fill quieter periods, the collected contacts and consents become the perfect base for targeted campaigns (Email or Telegram),
          without improvising and without “shooting in the dark”.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In practice, surveys help you build a virtuous cycle: <strong>you improve the experience</strong> → <strong>satisfaction increases</strong> →
          <strong>positive reviews grow</strong> → <strong>more customers arrive</strong> → and you have more control because you measure everything.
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
              <strong>Customer Surveys</strong> become even more powerful when connected to the modules that “generate contacts”,
              “reward return visits”, and “measure impact”. This way, you turn feedback into concrete actions:
              operational improvements, stronger reputation, and customers who really come back. 📝⭐
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/en/features/customers-management-and-marketing"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600" title="Customer Management & Marketing">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                💌
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Customer Management &amp; Marketing
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Use the collected contacts and consents to run targeted follow-ups, send coupons, and reactivate customers during quieter periods.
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
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600" title="Loyalty Card">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🎁
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Loyalty Card
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Turn “thanks for the feedback” into concrete return visits: points, rewards, and real reasons to book again.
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
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600" title="Statistics (Reports and charts)">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📈
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Statistics (Reports and charts)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Instantly read trends and signals: perceived quality, return visits, coupon impact, and improvements over time.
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
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600" title="AI Assistant">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🤖
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  AI Assistant
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Turn feedback and data into decisions: request quick reports on customer satisfaction, recurring issues, and recommended actions.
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
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600" title="Reservation Management">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📅
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Reservation Management
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Surveys are triggered from real visits: reservations and customer history become the perfect base for follow-ups and targeted improvements.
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Want to see Surveys in action?</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Request a demo and we will show you how to set up an effective <strong>restaurant survey</strong> (messages, threshold, coupon, and follow-up),
          based on your service style and your goals.
        </p>
        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Request a demo
          </a>
        </div>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Available trial versions are limited: if you want to try it in your venue, now is the right time. 💡
        </p>
      </div>

    </div>
  </section>

</div>

@endsection