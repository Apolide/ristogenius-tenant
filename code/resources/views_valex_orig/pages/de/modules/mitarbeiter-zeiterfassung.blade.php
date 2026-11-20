@extends('layouts.landing')

@section('title')
Zeiterfassung für Restaurantpersonal: Anwesenheiten und Arbeitszeiten immer klar | Risto Pilot
@endsection

@section('meta_description')
Verwalten Sie Zeiterfassungen, Anwesenheiten und Arbeitszeiten Ihres Personals einfach und präzise. Mit Risto Pilot kontrollieren Sie Kommen und Gehen, reduzieren Fehler und erhalten nützliche Daten für Schichtplanung und Personalkosten – ganz ohne Papier und Verwirrung.
@endsection

@section('og_title')
Zeiterfassung für Restaurantpersonal: Anwesenheiten und Arbeitszeiten immer klar | Risto Pilot
@endsection

@section('og_description')
Verwalten Sie Zeiterfassungen, Anwesenheiten und Arbeitszeiten Ihres Personals einfach und präzise. Mit Risto Pilot kontrollieren Sie Kommen und Gehen, reduzieren Fehler und erhalten nützliche Daten für Schichtplanung und Personalkosten – ganz ohne Papier und Verwirrung.
@endsection

@section('meta_keywords')
restaurant tischverwaltung, restaurant gastraumverwaltung, restaurant tischplan, digitaler restaurant tischplan, restaurant tischverwaltungssoftware, restaurant gastraumorganisation, restaurant tischrotation, restaurant gedeckverwaltung, restaurant grundriss, software für restaurant tisch- und gastraumverwaltung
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
                  Zeiterfassung und Restaurantpersonal: digitale Anwesenheiten, klarere Schichten
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Jede Zeiterfassung wird zu berechneten Stunden und Kosten – ohne Diskussionen
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Das Team stempelt per QR-Code ein und aus (Schichtbeginn/-ende und Pausen), und alles landet im Timesheet mit Summen und Excel-Export. Das Ergebnis? Weniger Chaos, bessere Kostenkontrolle und ein Stundenzettel, der für den Lohnberater bereit ist.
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
                  Zeiterfassung Personal
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Mitarbeiter Zeiterfassung
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Entdecke, wie du die Anwesenheiten des Restaurantpersonals digital verwalten, Stundenkosten berechnen und einen exportfertigen Stundenzettel erstellen kannst ✅⏱️
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Im Service verliert man nicht nur Zeit „zwischen <a href="/de/funktionen/tisch-und-raumverwaltung" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Verwaltung von Tischen und Räumen im Restaurant">Tischen und Räumen</a>“: Man verliert auch <strong>vorher</strong> und <strong>nachher</strong> Zeit.
          Wer hat angefangen? Wer ist in der Pause? Wie viele Stunden wurden wirklich gearbeitet? Und vor allem: Was hat diese Schicht gekostet? (Hier sind auch <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken">Statistiken und Berichte</a> nützlich).
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Mit <strong>Zeiterfassungs- und Personalverwaltung</strong> von Risto Pilot erfasst du Anwesenheiten digital (QR-Code),
          findest alle geleisteten Stunden im <strong>Stundenregister (Timesheet)</strong>, berechnest Beträge und erstellst klare Berichte,
          bis hin zum <strong>Excel-Export</strong> für den Berater. Das Ergebnis? Weniger Chaos, mehr Kontrolle und weniger Diskussionen „aus dem Gedächtnis“. 🙂
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Zeiterfassung per QR-Code auf einem dedizierten „Kiosk“-Gerät</li>
          <li>✅ Schichtbeginn/-ende + Pausenbeginn/-ende (alles nachvollziehbar)</li>
          <li>✅ Monatliches Timesheet: Tagesstunden und Tagesbetrag</li>
          <li>✅ Monatssummen + Wochenübersicht + Excel-Export</li>
        </ul>
      </div>

      
      <!-- PROBLEMA / PERCHÉ SERVE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Zeiterfassung und geleistete Arbeitszeiten des Restaurantpersonals: Warum die Digitalisierung sich wirklich lohnt 📌
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Eine Anwesenheitsverwaltung „mündlich“, auf losen Zetteln oder in Chats ist fragil: Ein intensiver Tag reicht aus und alles gerät durcheinander.
          Und wenn das passiert, verliert man Zeit beim Rekonstruieren und arbeitet mit Schätzungen statt mit Daten.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <ul class="list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Operative Klarheit</strong>: Du weißt, wer in der Schicht ist und wer Pause hat.</li>
            <li><strong>Kostenkontrolle</strong>: Stunden und Beträge werden Tag für Tag lesbar.</li>
            <li><strong>Fertige Berichte</strong>: Der Stundenzettel ist am Monatsende keine Extra-Arbeit mehr.</li>
            <li><strong>Nachvollziehbarkeit</strong>: Weniger „ich denke“, mehr objektive Daten.</li>
          </ul>
        </div>
      </div>

      
      <!-- COME FUNZIONA: KIOSK + QR -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Zeiterfassung deines Restaurantpersonals: So funktioniert der Kiosk mit QR-Code 🔐📱
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Jedes Restaurant hat einen dedizierten <strong>Kiosk</strong>-Account: Du lässt ihn auf einem Gerät im Lokal eingeloggt.
          Der Bildschirm zeigt <strong>Datum und Uhrzeit</strong> sowie einen <strong>QR-Code, der sich aus Sicherheitsgründen alle 10 Sekunden erneuert</strong>.
          Der Mitarbeiter scannt den QR-Code und startet die Zeiterfassung über sein persönliches Profil.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Zeiterfassung für Restaurantpersonal: Schichtbeginn/-ende stempeln (ohne unnötige Schritte)
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Über das eigene Konto sieht der Mitarbeiter die entsprechenden Schaltflächen und erfasst <strong>Schichtbeginn</strong> und <strong>Schichtende</strong>.
              Auf dem Bildschirm sind Datum/Uhrzeit und die aktualisierte Arbeitszeit immer sichtbar.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Zeiterfassung und geleistete Stunden des Restaurantpersonals: Pausen ohne Verwirrung verwalten ☕
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Pausen werden nicht „abgezogen“: Sie werden erfasst.
              Der Mitarbeiter kann <strong>Pausenbeginn</strong> und <strong>Pausenende</strong> mit den entsprechenden Schaltflächen stempeln,
              damit die Stunden im Timesheet stimmiger und lesbarer werden.
            </p>
          </div>
        </div>

        <div class="mt-10 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Zeiterfassung für Restaurantpersonal: Schichtverwaltung über Mitternacht hinaus 🌙
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Wenn eine Schicht nach Mitternacht im Verhältnis zur Startzeit endet, werden die geleisteten Stunden dem <strong>vorherigen Tag</strong>
            (dem Starttag der Schicht) zugeordnet. Das ist ein praktisches, aber sehr wichtiges Detail für konsistente Berechnungen.
          </p>
        </div>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Personalverwaltung und Zeiterfassung</h3>
          <h4 class="font-normal text-sm mb-4">Erfasse die Arbeitszeiten des Personals auch in deiner Abwesenheit, kontrolliere die geleisteten Stunden und exportiere den Stundenzettel für den Lohnberater.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/timbrature-personale/timbrature-del-personale-e-foglio-ore-infografica.jpg" alt="Infografik zur Zeiterfassung des Personals und zum Stundenzettel">
          </div>
      </div>
      
      <!-- TIMESHEET -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Stundenzettel für Restaurantpersonal: Das monatliche Timesheet, mit dem du Stunden und Kosten auf einen Blick liest 📊
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Der beste Teil kommt danach: Alles, was gestempelt wurde, landet im <strong>Timesheet</strong>.
          Hier kannst du nach Mitarbeiter filtern (oder alle anzeigen), den Monat wählen und Folgendes kontrollieren:
          <strong>Tagesstunden</strong>, <strong>Tagesbetrag</strong>, <strong>Monatssummen</strong> und <strong>Wochenübersicht</strong>.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Zeiterfassung und geleistete Arbeitszeiten des Restaurantpersonals: Mitarbeiterauswahl und Monatsnavigation 🗓️
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Du wählst den Mitarbeiter (oder „alle“), wechselst den Monat über ein dediziertes Eingabefeld und navigierst vor/zurück.
              Das ist für schnelle Kontrollen gedacht: Auch wenn du wenig Zeit hast, findest du sofort die benötigten Daten.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Zeiterfassung und geleistete Stunden des Restaurantpersonals: Tagesübersicht + Summen ✅
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Für jeden Tag des Monats kannst du <strong>Arbeitsstunden</strong> und <strong>Tagesbetrag</strong> anzeigen.
              Darunter findest du die <strong>Monatssummen</strong> (Gesamtstunden und Gesamtbetrag), sodass du nichts manuell rekonstruieren musst.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Stundenzettel für Restaurantpersonal: Wochenübersicht (Stunden und Betrag) 📈
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Zusätzlich zur täglichen Detailansicht gibt es eine Übersicht nach Wochen mit Zeitraum und Summen.
              Das ist praktisch, um Verlauf und Arbeitsverteilung zu analysieren, ohne sich in einzelnen Tagen zu verlieren.
            </p>
          </div>
        </div>
      </div>

      
      <!-- EXPORT / CONSULENTE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Zeiterfassung für Restaurantpersonal: Excel exportieren und den Stundenzettel im Handumdrehen an den Berater senden 📤
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Am Monatsende (oder bei Bedarf) kannst du das <strong>Timesheet nach Excel exportieren</strong>. Wenn du nichts vergessen möchtest, richte auch eine Erinnerung im <a href="/de/funktionen/kalender-mit-erinnerungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kalender">Kalender mit Erinnerungen</a> ein.
          So wird der Stundenzettel zu einem geordneten und teilbaren Output, ohne Copy-Paste, Screenshots oder manuelle Berechnungen.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Zeiterfassung und geleistete Arbeitszeiten des Restaurantpersonals: Klare Berichte, weniger Zeitverlust 🧠
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Es geht nicht darum, „eine Datei zu haben“: Es geht darum, Reibung zu beseitigen.
            Mit einem klaren Export reduzierst du Rückfragen, Klärungswünsche und Rekonstruktionen: Wer die Daten verarbeiten muss, arbeitet besser,
            und du kannst dich auf den Service konzentrieren.
          </p>
        </div>
      </div>

      <!-- MODULI CORRELATI -->
      <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
          <div>
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
              Verwandte Module 🔗
            </h2>
            <p class="mt-3 text-base leading-7 text-gray-700">
              <strong>Zeiterfassung &amp; Mitarbeiter</strong> funktionieren am besten, wenn sie mit Schichtplanung,
              operativen Erinnerungen und Berichten verbunden sind: So kontrollierst du Anwesenheiten, Kosten und Organisation, ohne Zetteln und Chats hinterherzulaufen.
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/de/funktionen/dienstplan"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🗓️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Schichtplan
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Schichten und Anwesenheiten sprechen miteinander: Du planst, erfasst die realen Stunden und verwaltest Änderungen und Abdeckungen geordneter.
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
                  Statistiken (Berichte und Grafiken)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Du kontrollierst Kosten und Performance: Arbeitsstunden, Spitzenzeiten, Produktivität und nützliche Signale, um dich im Laufe der Zeit zu verbessern.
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
                  Fristen, Aufgaben und Kontrollen werden zu nützlichen Erinnerungen: weniger Vergesslichkeit bei operativen Tätigkeiten und im Personalmanagement.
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
                  KI-Assistent (Optimierungen/Kosten)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Frage nach schnellen Analysen zu Stundenkosten, Abweichungen und Optimierungen: Die KI fasst die Daten zusammen und schlägt konkrete Maßnahmen vor.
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
          Zeiterfassung deines Restaurantpersonals: Probiere sie jetzt aus (limitierte Testversionen) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Möchtest du die <strong>Zeiterfassungs- und Personalverwaltung</strong> mit QR-Code (Kiosk), Pausen, monatlichem Timesheet,
          Übersichten und <strong>Excel-Export</strong> live sehen?
          <strong>Teste die Suite jetzt</strong>: Die verfügbaren Testversionen sind begrenzt.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Demo anfordern
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Weniger „Wo bist du?“ und „Wie viel hast du gemacht?“. Mehr Kontrolle, mehr Gelassenheit. 🍽️
        </p>
      </div>

    </div>
  </section>

</div>

@endsection