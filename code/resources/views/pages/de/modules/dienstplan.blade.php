@extends('layouts.landing')

@section('title')
Dienstplan-Software für Restaurants: planen und versenden über ein Dashboard | Ristora.app
@endsection

@section('meta_description')
Planen Sie die Dienstpläne Ihres Personals einfach und flexibel: Einsätze, Vertretungen und Abdeckungen jederzeit unter Kontrolle – in einem einzigen Dashboard. Mit dem Ristora.app Schichtplaner reduzieren Sie Fehler, Stress und Zeitverlust.
@endsection

@section('og_title')
Dienstplan-Software für Restaurants: planen und versenden über ein Dashboard | Ristora.app
@endsection

@section('og_description')
Planen Sie die Dienstpläne Ihres Personals einfach und flexibel: Einsätze, Vertretungen und Abdeckungen jederzeit unter Kontrolle – in einem einzigen Dashboard. Mit dem Ristora.app Schichtplaner reduzieren Sie Fehler, Stress und Zeitverlust.
@endsection

@section('meta_keywords')
restaurant dienstplan, dienstplan software restaurant, personaldienstplan restaurant, schichtplanung restaurant, app für mitarbeiterschichten im restaurant, schichtvertretungen restaurant, restaurant team organisation, personalmanagement gastronomie, kellner schichten, küchen schichten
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
                  Dienstplan für Restaurantpersonal: klarere Schichtplanung, weniger Chaos in Chats
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Jede Schicht wird zu einem Wochenplan mit festgelegten Rollen und Arbeitszeiten
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Du planst nach Abteilung, weist Arbeitszeiten und Rollen zu, sendest Schichtbenachrichtigungen an das Team und aktualisierst alles im Dashboard. Das Ergebnis? Weniger „Kannst du bestätigen?“, mehr Organisation und ein stabilerer Service.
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
                      Caratteristiche
                      <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-gray-300 dark:text-white/10 rtl:rotate-180"></i>
                  </a>
              </li>
              <li class="text-sm text-gray-500 dark:text-white/70 hover:text-primary truncate" aria-current="page">
                  Agenda turni
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">

        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Dienstplan Restaurant
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Entdecke, wie du die Woche planst, Rollen verwaltest und die Schichten mit einem Klick an das Personal sendest 🗓️✅
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Schichten sind nicht „nur eine Tabelle“: Sie bedeuten Organisation, mehr Ruhe im Team und einen Service, der ohne Reibungen startet.
          Das Problem beginnt, wenn die Schichten auf Tabellen, Chats und Last-Minute-Änderungen verteilt sind: Man verliert Zeit und es entsteht Verwirrung.
          Mit Ristora.app kannst du die Schichten mit den tatsächlichen Stunden aus <a href="/de/funktionen/mitarbeiter-zeiterfassung" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Zeiterfassung Mitarbeiter">Zeiterfassung Mitarbeiter</a> vergleichen.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Mit der <strong>Schichtverwaltung für Restaurantpersonal</strong> von Ristora.app erstellst du die Woche flexibel,
          filterst nach Abteilung, weist Zeiten und Rollen zu und kannst anschließend <strong>eine Schichtbenachrichtigung senden</strong> an diejenigen, die sie erhalten sollen.
          Das Ergebnis? Klare Dienstplanung, weniger „Nachrichten-Salven“ und mehr Kontrolle in einem einzigen Dashboard. 🙂
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Wochennavigation + schnelle Auswahl (Wocheneingabe)</li>
          <li>✅ Filter nach Abteilung: Sieh nur Personen und Schichten des ausgewählten Teams</li>
          <li>✅ Anfangs-/Endzeiten und Rolle für jede Schicht (auch unterschiedlich je Tag)</li>
          <li>✅ Schichtbenachrichtigungen senden: Kommuniziere die Woche geordnet an das Personal</li>
        </ul>
        </div>


        <!-- PERCHÉ SERVE -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Schichtverwaltung für Restaurantpersonal: warum der Dienstplan die Arbeit aller wirklich verändert 👥
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn die <strong>Personaleinsatzplanung im Restaurant</strong> klar und aktuell ist, passieren drei wichtige Dinge:
          Das Team weiß, was zu tun ist, du musst niemandem mehr hinterherlaufen und der Service startet mit weniger Reibung.
          Der Dienstplan dient genau dazu: eine einzige Ansicht zu geben, die sich teilen und leicht ändern lässt.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <ul class="list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Weniger Fehler</strong>: keine „vergessenen“ oder sich überschneidenden Schichten in Chats.</li>
            <li><strong>Klare Rollen</strong>: Es reicht nicht, da zu sein, man muss wissen, „in welcher Rolle“ man arbeitet.</li>
            <li><strong>Mehr Flexibilität</strong>: Eine Änderung erfolgt im Dashboard, nicht in 20 Nachrichten.</li>
            <li><strong>Weniger Stress</strong>: Das Personal erhält geordnete und konsistente Mitteilungen.</li>
          </ul>
        </div>
        </div>

        <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Personaleinsatzplanung</h3>
          <h4 class="font-normal text-sm mb-4">Konfiguriere die Schichten der Woche schnell und intuitiv; sende sie automatisch an jede Person; alles aus einer einzigen App</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/agenda-turni-personale/gestione-turnazione-personale-ristorante-infografica-ristopilot.jpg" alt="Infografik zur Personaleinsatzplanung im Restaurant mit Ristora.app">
          </div>
        </div>

        <!-- COME FUNZIONA -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Personalschichten im Restaurant: So planst du die Woche im Dashboard 📋
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Der Dienstplan ist dafür gedacht, „im Vorbeigehen“ genutzt zu werden, auch wenn es im Lokal hektisch ist.
          Oben navigierst du zwischen den Wochen, in der Mitte wählst du die Woche direkt über das Eingabefeld,
          und wenn du die Planung abgeschlossen hast, kannst du die Schichtbenachrichtigung an das Personal senden.
          Alles in einer einzigen Ansicht, ohne tausend Seiten zu öffnen.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Dienstplan Restaurant: Wochennavigation und schnelle Planung ⏩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Du kannst mit den entsprechenden Schaltflächen zur vorherigen oder nächsten Woche wechseln oder die Woche direkt über das Eingabefeld auswählen.
              So lässt sich die Einsatzplanung einfach blockweise aufbauen: Woche für Woche, mit einer wiederholbaren Methode.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Personaleinsatzplanung im Restaurant: Filter nach Abteilung (Service, Küche, Bar, Pizzeria...) 🧩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Der Abteilungsfilter (nützlich, um die Personalplanung an den Ablauf in <a href="/de/funktionen/tisch-und-raumverwaltung" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Tisch- und Saalverwaltung">Tisch- und Saalverwaltung</a> anzupassen) lässt dich sauberer arbeiten: Du wählst „Küche“ oder „Service“ und siehst nur
              die Personen dieser Abteilung und ihre Schichten. Das ist besonders nützlich, wenn du viele Mitarbeitende hast und Verwirrung vermeiden willst.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Schichten deines Restaurantpersonals: Du weist für jeden Tag Zeiten und Rollen zu ✅
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Jede Zeile ist ein Mitarbeitender, jede Spalte ein Wochentag. In jeder Zelle kannst du
              <strong>Schichtbeginn</strong>, <strong>Schichtende</strong> und <strong>Rolle</strong> konfigurieren.
              Genau das macht es so nützlich: Dieselbe Person kann an verschiedenen Tagen unterschiedliche Rollen haben,
              und der Dienstplan bleibt trotzdem übersichtlich.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Schichtverwaltung für Restaurantpersonal: „Bis zum Ende des Service“, wenn es wirklich nötig ist 🍽️
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Nicht alle Schichten enden zu einer genauen Uhrzeit: Es gibt Tage, an denen der Service läuft und endet „wenn er endet“.
              Deshalb kannst du das Schichtende auch als <strong>bis zum Ende des Service</strong> festlegen und trotzdem eine klare Planung beibehalten.
            </p>
          </div>
        </div>
        </div>


        <!-- INVIO TURNI -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Dienstplan Restaurant: Schichten per Benachrichtigung an das Personal senden (ohne jemandem hinterherzulaufen) 📩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Sobald die Woche fertig ist, kannst du die Schaltfläche <strong>Schichtbenachrichtigung via WhatsApp und E-Mail senden</strong> verwenden.
          Für Urlaub, Fristen und operative Aktivitäten kannst du dich auch auf den <a href="/de/funktionen/kalender-mit-erinnerungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kalender">Kalender mit Erinnerungen</a> stützen.
          Es ist ein einfacher Schritt, aber er macht den Unterschied: Statt Zeiten und Änderungen im Chat neu zu schreiben,
          kommunizierst du die Schichten geordnet und konsistent nur an diejenigen, die sie erhalten sollen.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Personalschichten im Restaurant: mehr Klarheit für das Team, weniger Pings für dich 🔕
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Wenn das Personal die Schichten klar erhält, nehmen Fragen wie „Kannst du bestätigen?“, „Wann fange ich an?“ oder „Welche Rolle habe ich?“ ab.
            Das ist jeden Tag ein kleiner Vorteil, aber über den Monat hinweg enorm: weniger Unterbrechungen und mehr Zeit für Service und Management.
          </p>
        </div>
        </div>


        <!-- LEGAME CON TIMESHEET -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Dienstplan Restaurant + Timesheet: Planung und Ist-Stunden arbeiten zusammen 📊
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Der Dienstplan ist der Teil „Planung“. Das <strong>Timesheet</strong> (Stundenregister) ist der Teil „Ist-Stunden“ (<a href="/de/funktionen/mitarbeiter-zeiterfassung" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Zeiterfassung Mitarbeiter">Timesheet - Stundenregister</a>).
          Wenn du beides nutzt, erhältst du einen praktischen Vorteil: Du planst die Arbeit sauberer und kontrollierst dann
          die tatsächlich geleisteten Stunden, ohne am Monatsende etwas rekonstruieren zu müssen.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Es ist eine einfache Art, Organisation und Kontrolle zusammenzuhalten: weniger Improvisation und mehr nützliche Daten für Entscheidungen (die du dann klar in <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken">Statistiken</a> lesen kannst).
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
              Der <strong>Dienstplan für Restaurantpersonal</strong> macht die Organisation des Teams wirklich einfach, wenn er mit
              den tatsächlichen Anwesenheiten, dem Ablauf im Gastraum, Erinnerungen und Berichten verbunden ist. Das Ergebnis: Schichten, die besser zu den Tischbelegungen passen, weniger Chaos und mehr Kontrolle.
              Wenn du schnelle Vorschläge zu Kosten und Staffing willst, kannst du jederzeit den <a href="/de/funktionen/ki-assistent" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KI-Assistent">KI-Assistenten</a> fragen
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/de/funktionen/mitarbeiter-zeiterfassung"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                ⏱️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Zeiterfassung &amp; Mitarbeiter
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Du vergleichst geplante Schichten und tatsächliche Stunden: Anwesenheiten, Überstunden, Abwesenheiten und Kosten werden sofort lesbar und nachvollziehbar.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/tisch-und-raumverwaltung"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🍽️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Tisch- und Saalverwaltung (Staffing vs. Gastraumfluss)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Du stimmst Personal und Service aufeinander ab: Du verstehst, welche Säle geöffnet werden sollen, wie das Team verteilt wird und wo zu Stoßzeiten Verstärkung nötig ist.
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
                📊
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Statistiken (Berichte und Diagramme)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Lies die Auswirkungen der Schichten: Produktivität, Spitzenzeiten, Zeiten und nützliche Signale, um dich Woche für Woche zu verbessern.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/kalender-mit-erinnerungen"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🔔
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Kalender mit Erinnerungen
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Fristen, Aufgaben und Warnhinweise: Urlaub, Schulungen, Dokumente und operative Tätigkeiten werden zu nützlichen automatischen Erinnerungen.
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
                  Bitte um Optimierungen bei Kosten und Staffing: Die KI fasst die Daten zusammen und schlägt praktische Entscheidungen für Schichten und Arbeitsbelastungen vor. 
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
        <div class="mx-auto pb-6 mt-16 max-w-3xl text-center sm:mt-20">
        <h3 class="text-xl font-semibold text-gray-900">
          Schichtverwaltung für Restaurantpersonal: Jetzt testen (begrenzte Testversionen) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Möchtest du den <strong>Dienstplan Restaurant</strong> live sehen – mit Abteilungsfiltern, Rollen pro Schicht,
          Wochennavigation und dem Versenden von Benachrichtigungen an das Personal?
          <strong>Teste die Suite jetzt</strong>: Die verfügbaren Testversionen sind begrenzt.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Demo anfordern
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Klarere Schichten, ein entspannteres Team, stabilerer Service. 🍽️
        </p>
        </div>

    </div>
  </section>

</div>

@endsection