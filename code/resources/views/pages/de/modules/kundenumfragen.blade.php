@extends('layouts.landing')

@section('title')
Kundenumfragen im Restaurant: Service und Bewertungen verbessern | Risto Pilot
@endsection

@section('meta_description')
Sammeln Sie echtes Feedback von Ihren Gästen mit digitalen Umfragen. Mit Risto Pilot erkennen Sie, was verbessert werden muss, steigern Zufriedenheit und Kundenbindung und verbessern Ihre Online-Bewertungen.
@endsection

@section('og_title')
Kundenumfragen im Restaurant: Service und Bewertungen verbessern | Risto Pilot
@endsection

@section('og_description')
Sammeln Sie echtes Feedback von Ihren Gästen mit digitalen Umfragen. Mit Risto Pilot erkennen Sie, was verbessert werden muss, steigern Zufriedenheit und Kundenbindung und verbessern Ihre Online-Bewertungen.
@endsection

@section('meta_keywords')
restaurant umfragen, umfragen für restaurants, kundenfeedback restaurant, fragebogen restaurant, kundenzufriedenheit restaurant, umfrage software restaurant, digitale fragebögen restaurant, kundenfeedback im restaurant sammeln, restaurant service verbessern, negative restaurant bewertungen vermeiden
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
                  Kundenumfragen für Restaurants: mehr Feedback, weniger „Überraschungsbewertungen“
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Jeder Besuch wird zu messbarem Feedback, das archiviert und sofort leicht lesbar ist
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Du versendest die Umfrage nach dem Service automatisch per WhatsApp und E-Mail, bedankst dich mit einem Gutschein und erkennst sofort, wer zufrieden ist und wer zurückgewonnen werden sollte. Das Ergebnis? Du reduzierst negative Online-Bewertungen, steigerst positive Bewertungen und gewinnst mehr Gäste zurück.
              </div>
              <div class="py-14 pb-4 text-center">
                <a href="/{{app()->getLocale()}}/request-demo#contact" class="ti-btn-primary border-2 border-white p-6 rounded-md !text-white py-6 text-2xl">
                  Demo anfordern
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
                  <a class="flex items-center text-primary hover:text-primary dark:text-primary" href="/de/funktionen">
                      Funktionen
                      <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-gray-300 dark:text-white/10 rtl:rotate-180"></i>
                  </a>
              </li>
              <li class="text-sm text-gray-500 dark:text-white/70 hover:text-primary truncate" aria-current="page">
                  Umfragen
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">

        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Kundenumfrage für Restaurants
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Sammle Feedback, reduziere negative Online-Bewertungen und steigere deine Reputation mit Risto Pilot ⭐️🛡️
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          „Sofort-Rezensionen“ kommen so oder so. Der Unterschied ist, ob sie zuerst bei dir ankommen (privat, über eine Umfrage)
          oder direkt im Web landen (wenn der Schaden bereits entstanden ist).
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Mit den <strong>Post-Service-Umfragen</strong> von Risto Pilot versendest du automatisch einen kurzen Fragebogen nach dem Besuch,
          misst die Stimmung, bedankst dich mit einem <strong>Gratis-Gutschein</strong> für die Teilnahme und bittest zufriedene Gäste,
          eine Bewertung auf den wichtigen Kanälen zu hinterlassen. Ergebnis? <strong>mehr Kontrolle, mehr Qualität, mehr Reputation</strong>. 😄
        </p>

        <ul class="mt-8 space-y-3 text-base leading-7 text-gray-700">
          <li class="flex gap-3">
            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-900"></span>
            <span><strong>Serviceumfrage für Restaurants</strong>: Du verstehst, was funktioniert (und was nicht), mit individuell anpassbaren Fragen.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-900"></span>
            <span><strong>Umfrage gegen negative Online-Bewertungen</strong>: Du erkennst Unzufriedenheit früh und kannst sofort eingreifen, mit bereits erfassten Kundendaten.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-900"></span>
            <span><strong>Umfrage zur Verbesserung von Bewertungen</strong>: Wenn die Bewertung hoch ausfällt, bittest du mit einer menschlichen und gezielten Nachricht um öffentliches Feedback.</span>
          </li>
        </ul>
      </div>

      <!-- SEZIONE: PERCHÉ I SONDAGGI CAMBIANO DAVVERO LE COSE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurantumfrage: warum sie sich lohnt (auch wenn du schon viele Bewertungen hast) 🧠📈
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Bewertungen sind nicht nur „Sterne“: Sie sind ein Thermometer für Service, Küche und Organisation.
          Das Problem ist, dass sie oft dann eintreffen, wenn du schon mitten im nächsten Service steckst. Eine gut eingerichtete <strong>Restaurantumfrage</strong>
          liefert dir Antworten <strong>sofort</strong>, in einem besser kontrollierbaren Kanal, mit klarem Kontext: wann der Gast da war,
          welche Erfahrung er hatte, was er gut bewertet hat und wo stattdessen „etwas schiefgelaufen“ ist.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Und es geht nicht nur ums „Vorbeugen“: Es ist eine praktische Methode, um sich langfristig zu verbessern. Wenn du konstant misst, hörst du auf, nur nach Gefühl zu handeln (hilf dir mit <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken">Statistiken</a>, indem du Berichte und Diagramme ansiehst).
          Und wenn du etwas änderst (Menü, Personal, Schichten, Organisation), bekommst du echtes Feedback.
        </p>
      </div>

      <!-- SEZIONE: COME FUNZIONA L’INVIO AUTOMATICO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Serviceumfrage für Restaurants: automatischer Versand nach dem Besuch (ohne jemandem hinterherzulaufen) ⏱️📩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Der Ablauf ist einfach: Der Gast besucht dich, erlebt seinen Aufenthalt und erhält nach einer von dir festgelegten Anzahl von Stunden
          eine Nachricht mit der Einladung, die Umfrage auszufüllen. Du wählst das richtige Timing: nah genug an der Erfahrung,
          damit die Erinnerung noch frisch ist, aber weit genug entfernt, um nicht zu stören.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Die Nachricht kann per <strong>WhatsApp</strong> und <strong>E-Mail</strong> verschickt werden (und falls nötig auch per SMS).
          Wichtig ist, dass der Text nicht kalt wirkt: Er muss <strong>persönlich</strong> sein.
          Deshalb kannst du <strong>dynamische Variablen</strong> verwenden (Kundenname, Name des Lokals, Datum, Uhrzeit, Anzahl der Gäste), basierend auf echten Besuchen aus der <a href="/de/funktionen/reservierungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Reservierungsverwaltung">Reservierungsverwaltung</a>, damit es wirklich wie für diese Person geschrieben wirkt
          und nicht „an eine Liste verschickt“ aussieht.
        </p>
      </div>

      <!-- SEZIONE: DOMANDE, PUNTEGGIO E SENTIMENT -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Umfrage für Restaurantkunden: maßgeschneiderte Fragen und gut lesbare Bewertung (klare Stimmung) 🎛️⭐️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Eine gute <strong>Umfrage für Restaurantkunden</strong> muss nicht lang sein: Sie muss nützlich sein.
          In Risto Pilot kannst du individuelle Fragen erstellen (Bewertungen, Schnellantworten, Freitext), um
          verschiedene Aspekte zu messen: Qualität des Essens, Schnelligkeit, Empfang, Sauberkeit, Serviceorganisation und jedes andere Element,
          das für dich entscheidend ist.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Jede ausgefüllte Umfrage liefert ein klares Ergebnis: Du musst nichts „interpretieren“, denn du kannst einen Schwellenwert festlegen (zum Beispiel 4 von 5),
          der automatisch zwischen einer positiven Erfahrung und einer Erfahrung, die weiter untersucht werden sollte, unterscheidet. So weißt du sofort, wo du eingreifen musst, ohne Zeit zu verlieren.
        </p>
      </div>

      <!-- SEZIONE: COUPON + RINGRAZIAMENTO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurantumfrage mit Gutschein: Du bedankst dich wirklich beim Gast (und lädst ihn zur Rückkehr ein) 🎁🍽️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Das Ausfüllen einer Umfrage ist ein Entgegenkommen. Deshalb kannst du einen <strong>Gratis-Gutschein</strong> an die Teilnahme koppeln:
          eine einfache Geste, die die Rücklaufquote erhöht und vor allem eine konkrete Brücke zum nächsten Besuch schafft (ideal mit der <a href="/de/funktionen/treuekarte" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Elektronische Fidelity Card von Risto Pilot">Fidelity Card</a>).
          Der Gutschein ist kein „lautes Marketing“: Er ist ein sauberer, nützlicher und messbarer Dank.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wichtiger Hinweis: Der Gutschein kann verwendet werden, um die Teilnahme an der Umfrage zu belohnen und eine Rückkehr zu fördern,
          darf aber nicht an die Veröffentlichung einer Bewertung gekoppelt sein. Bewertungsplattformen können Anreize im Austausch für Bewertungen verbieten:
          Der richtige Weg ist, <strong>zuerst</strong> um privates Feedback zu bitten und <strong>dann</strong> zufriedene Gäste einzuladen, ihre Erfahrung öffentlich zu teilen. ✅
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Kundenumfrage für Restaurants</h3>
          <h4 class="font-normal text-sm mb-4">Sende nach dem Service eine Umfrage an deine Gäste, um Feedback zu sammeln und Bewertungen in sozialen Medien zu verbessern.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/sondaggio-cliente/sondaggio-cliente-post-visita-infografica-ristopilot.jpg" alt="Infografik zur Kundenumfrage nach dem Besuch mit Risto Pilot">
          </div>
      </div>

      <!-- SEZIONE: POSITIVO → RECENSIONE, NEGATIVO → RECUPERO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Umfrage gegen negative Online-Bewertungen: die Logik des „Rufschutzes“ 🛡️💬
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Hier passiert die Magie (die nützliche, nicht die fürs Blendwerk): Wenn die Umfrage den von dir festgelegten Schwellenwert überschreitet,
          kann das System eine Follow-up-Nachricht senden, um eine Bewertung auf Google oder auf den von dir bevorzugten Kanälen anzufordern.
          Wenn die Bewertung dagegen niedrig ist, erfährst du das sofort und kannst den Gast <strong>direkt kontaktieren</strong>, herausfinden, was passiert ist, und die Situation retten.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Das ist ein enormer Vorteil, denn ein unzufriedener Gast will dich oft nicht „bestrafen“: Er möchte sich gehört fühlen.
          Diesen Moment abzufangen, ermöglicht es dir, Kollateralschäden zu begrenzen (impulsive negative Bewertungen) und ein Problem in eine echte Verbesserung zu verwandeln.
          Und wenn der Gast zufrieden ist, wird die Bitte um eine Bewertung ganz natürlich: Du drängst nicht, du begleitest.
        </p>
      </div>

      <!-- SEZIONE: NOTIFICHE E ARCHIVIO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurantumfrage: sofortige Benachrichtigungen und jederzeit einsehbare Historie 🗂️🔔
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Jede Antwort wird archiviert, sodass du die Historie jederzeit wieder einsehen kannst (auch nützlich, um Zeiträume, Personalwechsel, Events oder intensive Wochenenden zu bewerten).
          Außerdem erhältst du eine Benachrichtigung, wenn ein Gast die Umfrage ausfüllt: Du musst nichts manuell prüfen, keine Dateien oder Screenshots zusammensuchen,
          und niemanden fragen, wie es gelaufen ist. Die Daten kommen direkt dorthin, wo du arbeitest.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Und da alles mit der Kundenverwaltung verbunden ist, sprichst du nicht mit „einer Nummer“: Du sprichst mit einer erfassten Person,
          mit Kontaktdaten und Historie sowie klar verwalteten Einwilligungen. Kommunikation nur mit Personen, die zugestimmt haben: mehr Professionalität, weniger Chaos ... und die Einwilligungen bleiben eindeutig (siehe <a href="/de/funktionen/kunden-und-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kundenverwaltung & Marketing">Kundenverwaltung & Marketing</a>). ✅
        </p>
      </div>

      <!-- SEZIONE: INTEGRAZIONE CON MARKETING -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Umfrage zur Verbesserung von Bewertungen: wenn Feedback zu Wachstum wird (und nicht nur zu „Daten“) 🚀📊
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Eine gut gemachte <strong>Restaurantumfrage</strong> bleibt nicht in einem Ordner liegen. Sie beeinflusst Entscheidungen:
          welche Gerichte wirklich funktionieren, an welchen Tagen es die meisten Probleme gibt, wo der Service „hakt“, welche Bereiche verstärkt werden sollten (du kannst auch wiederkehrende Themen und Maßnahmen mit dem <a href="/de/funktionen/ki-assistent" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KI-Assistent">KI-Assistenten</a> sichtbar machen).
          Und wenn du in ruhigeren Zeiten mehr Gäste gewinnen möchtest, bilden die gesammelten Kontakte und Einwilligungen die perfekte Grundlage für gezielte Kampagnen (E-Mail oder Telegram),
          ohne improvisieren oder „mit der Gießkanne“ kommunizieren zu müssen.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In der Praxis helfen dir Umfragen, einen positiven Kreislauf aufzubauen: <strong>du verbesserst das Erlebnis</strong> → <strong>du steigerst die Zufriedenheit</strong> →
          <strong>positive Bewertungen nehmen zu</strong> → <strong>mehr Gäste kommen</strong> → und du hast mehr Kontrolle, weil du alles misst.
        </p>
      </div>

      <!-- MODULI CORRELATI -->
      <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
          <div>
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
              Verwandte Module 🔗
            </h2>
            <p class="mt-3 text-base leading-7 text-gray-700">
              <strong>Kundenumfragen</strong> sind noch wirkungsvoller, wenn du sie mit den Modulen verbindest, die „Kontakte generieren“,
              „Rückkehr belohnen“ und „Wirkung messen“. So verwandelst du Feedback in konkrete Maßnahmen:
              operative Verbesserungen, eine stärkere Reputation und Gäste, die tatsächlich wiederkommen. 📝⭐
            </p>
          </div>

          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/de/funktionen/kunden-und-marketing"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                💌
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Kundenverwaltung &amp; Marketing
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Nutze die gesammelten Kontakte und Einwilligungen für gezielte Follow-ups, den Versand von Gutscheinen und die Reaktivierung von Gästen in ruhigeren Zeiten.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/treuekarte"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🎁
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Fidelity Card
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Verwandle ein „Danke für dein Feedback“ in konkrete Rückkehrer: Punkte, Prämien und echte Gründe, erneut zu reservieren.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/statistiken"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📈
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Statistiken (Berichte und Diagramme)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Erkenne sofort Trends und Signale: wahrgenommene Qualität, Rückkehrer, Wirkung von Gutscheinen und Verbesserungen im Laufe der Zeit.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/ki-assistent"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🤖
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  KI-Assistent
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Verwandle Feedback und Daten in Entscheidungen: Fordere schnelle Berichte zu Kundenzufriedenheit, wiederkehrenden Problemen und empfohlenen Maßnahmen an.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/reservierungen"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📅
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Reservierungsverwaltung
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Umfragen werden auf reale Besuche aktiviert: Reservierungen und Kundenhistorie werden zur perfekten Grundlage für Follow-ups und gezielte Verbesserungen.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Möchtest du die Umfragen in Aktion sehen?</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Fordere eine Demo an, und wir zeigen dir, wie du eine wirksame <strong>Restaurantumfrage</strong> einrichtest (Nachrichten, Schwellenwert, Gutschein und Follow-up),
          abgestimmt auf deinen Servicestil und deine Ziele.
        </p>
        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Demo anfordern
          </a>
        </div>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Die verfügbaren Testversionen sind begrenzt: Wenn du es in deinem Lokal ausprobieren möchtest, ist jetzt der richtige Moment. 💡
        </p>
      </div>

    </div>
  </section>

</div>

@endsection