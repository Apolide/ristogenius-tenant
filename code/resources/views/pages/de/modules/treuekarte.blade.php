@extends('layouts.landing')

@section('title')
Treuekarte für Restaurants: automatische Punkte und Prämien für Kunden | Risto Pilot
@endsection

@section('meta_description')
Erstellen Sie die digitale Treuekarte für Ihr Restaurant und belohnen Sie Ihre Kunden mit Punkten und Prämien. Mit Risto Pilot stärken Sie die Kundenbindung ohne Komplikationen, erhöhen die Zahl der Wiederbesuche und bauen eine stärkere Beziehung zu Ihren Kunden auf.
@endsection

@section('og_title')
Treuekarte für Restaurants: automatische Punkte und Prämien für Kunden | Risto Pilot
@endsection

@section('og_description')
Erstellen Sie die digitale Treuekarte für Ihr Restaurant und belohnen Sie Ihre Kunden mit Punkten und Prämien. Mit Risto Pilot stärken Sie die Kundenbindung ohne Komplikationen, erhöhen die Zahl der Wiederbesuche und bauen eine stärkere Beziehung zu Ihren Kunden auf.
@endsection

@section('meta_keywords')
treuekarte restaurant, digitale treuekarte restaurant, punktekarte restaurant, kundenkarte restaurant, treueprogramm restaurant, kundenbindung restaurant, digitale punkte sammeln gastronomie, treuekarten software restaurant, kundenbindungs app restaurant, mehr stammbesucher restaurant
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
                  Restaurant-Treuekarte: mehr wiederkehrende Gäste, weniger „Laufkundschaft“
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Jeder Einkauf wird zu Punkten, Prämien und einem geordneten Kontakt in deinem Verwaltungssystem
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Der Kunde meldet sich über einen Link oder QR-Code an, erhält Benachrichtigungen über WhatsApp und E-Mail und sieht Punkte sowie Prämienstufen auf dem Smartphone. Du schreibst die Punkte an der Kasse gut und verwaltest die Prämien übersichtlich. Das Ergebnis? Mehr Reservierungen im Laufe der Zeit, mehr Weiterempfehlungen und weniger leere Tische.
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
                  Treuekarte
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">

        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Restaurant-Treuekarte
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Entdecke, wie einfach es ist, Kunden mit einer digitalen Punkte-Treuekarte (in der App) zurückzubringen 🎟️✨
        </h2>        

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Eine <strong>Restaurant-Treuekarte</strong> funktioniert, wenn sie für den Kunden einfach und für dich bequem ist:
          Anmeldung über <strong>Link oder QR-Code</strong>, Punktegutschrift an der Kasse, klare Prämien zum Einlösen und
          ordentlich organisierte und archivierte Kundenkontakte für zukünftige Kommunikation.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Mit Risto Pilot ist die <strong>Restaurant-Treuekarte</strong> nicht „nur eine weitere Karte“: Sie ist ein integrierter Ablauf.
          Der Kunde hat alles auf seinem Smartphone, während du <strong>Punkte, Schwellenwerte, Nachrichten und Nachverfolgung</strong> in einer einzigen Suite hast.
          Das Ergebnis? Mehr Wiederkehrer, mehr Kontinuität, weniger Improvisation 😄
        </p>

        <ul class="mt-8 space-y-3 text-base leading-7 text-gray-700">
          <li class="flex gap-3">
            <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">✅</span>
            <span><strong>Treuekarte in der App</strong>, aktivierbar per Link/QR-Code: von der Website, sozialen Medien, Werbung oder im Lokal ausgelegten Materialien.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">✅</span>
            <span><strong>Restaurant-Treuekarte</strong> mit Punkten: automatische Gutschrift basierend auf dem Umsatz und Benachrichtigungen an den Kunden, damit er aktiv bleibt.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">✅</span>
            <span><strong>Restaurant-Treuekarte</strong> + Marketing: Du erhältst geordnete Kontakte und klare Einwilligungen, um gezielte Werbekampagnen zu versenden.</span>
          </li>
        </ul>
      </div>

      <!-- SEZIONE: PERCHÉ FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Treuekarte: Warum eine digitale Treuekarte besser ist als eine Papierkarte 🧩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Eine <strong>Restaurant-Treuekarte</strong> funktioniert, wenn sie „immer in der Tasche“ ist und ohne Reibung funktioniert:
          keine verlorenen Karten, keine Stempel, denen man hinterherlaufen muss, keine „Kopfrechnungen“ beim Bezahlen.
          Der Kunde prüft Punkte und Vorteile auf seinem Gerät, während du alles organisiert und messbar verwaltest (und das später in <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken">Statistiken</a> und Berichten sehen kannst).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In der Praxis gilt: Je leichter zu verstehen ist, <strong>wie viel bis zur nächsten Prämie fehlt</strong>, desto mehr wird das Programm zur Gewohnheit.
          Und wenn die Gewohnheit positiv ist ... ist das Lokal nicht mehr nur von Laufkundschaft abhängig 😉
        </p>
      </div>

      <!-- SEZIONE: COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Treuekarte: So funktioniert sie in der Praxis (ohne Komplikationen) ⚙️
        </h2>

        <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Du bewirbst die Anmeldung</strong> mit einem Link oder QR-Code: auf der Website, in sozialen Medien, auf einem Poster an der Kasse, auf dem Tisch oder auf gedrucktem Material.
          </li>
          <li>
            <strong>Der Kunde füllt das Formular aus</strong> mit seinen Daten und erteilt (wenn er möchte) die Zustimmung, Werbemitteilungen zu erhalten.
            Alles ist nachvollziehbar und klar.
          </li>
          <li>
            <strong>Der Kunde erhält eine Anmeldebenachrichtigung</strong> und den Link zu seiner „Kunden-Startseite“ per WhatsApp und E-Mail,
            um aktive Treuekarten, Punktestand und Vorteile einzusehen.
          </li>
          <li>
            <strong>Jeder Einkauf erzeugt Punkte</strong> (verwaltet innerhalb von <a href="/de/funktionen/bestellungen-und-kassensystem" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Bestellungen und Kasse">Bestellungen und Kasse</a>): Beim Bezahlen an der Kasse schreibst du Punkte basierend auf dem Umsatz gut.
            Der Kunde erhält eine Benachrichtigung über die Aktualisierung und kann seine Historie prüfen.
          </li>
          <li>
            <strong>Beim Erreichen der Schwellenwerte</strong> kann der Kunde die Prämie einlösen: Rabatt, Gratisartikel oder ein von dir festgelegter Vorteil.
            Keine „manuellen Rechnungen“, keine Verwirrung.
          </li>
        </ol>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Die Stärke der <strong>Treuekarte in der App</strong> ist, dass der Kunde immer sieht, wo er steht:
          gesammelte Punkte, eingelöste Punkte, verfügbare Schwellenwerte und was er beim nächsten Schritt erhält.
          Das macht das Programm unmittelbar verständlich und deshalb wird es auch wirklich genutzt.
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Restaurant-Treuekarte von Risto Pilot</h3>
          <h4 class="font-normal text-sm mb-4">Die Treuekarte, die über deine Anwendung verwaltet wird, um alte Kunden zurückzugewinnen und neue zu überzeugen.</h4>
          <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/fidelity-card/fidelity-card-infografica-funzionamento-ristopilot.jpg" alt="Infografik zur Funktionsweise der Restaurant-Treuekarte von Risto Pilot">
          </div>
      </div>      

      <!-- SEZIONE: CONFIGURAZIONE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Treuekarte: Was du konfigurieren kannst (und wie du richtig wählst) 🎛️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Eine wirksame <strong>Restaurant-Treuekarte</strong> ist klar: wenige Parameter, aber gut gewählt.
          In Risto Pilot kannst du die Regeln an den Stil deines Lokals und die tatsächlichen Margen anpassen.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Restaurant-Treuekarte: Startpunkte</strong> (ein „Willkommensbonus“, der zum sofortigen Einstieg motiviert).
          </li>
          <li>
            <strong>Treuekarte in der App: Punkte pro Euro</strong> (wie viel jeder Einkauf in Bezug auf die Punkteakkumulation wert ist).
          </li>
          <li>
            <strong>Restaurant-Treuekarte: Prämienschwellen</strong> (z. B. X Punkte = Y Euro Rabatt oder ein Geschenk).
          </li>
          <li>
            <strong>Restaurant-Treuekarte: Nachrichten und Benachrichtigungen</strong> (individuelle Texte für Anmeldung und Punkteaktualisierungen).
          </li>
          <li>
            <strong>Restaurant-Treuekarte: Historie und Transparenz</strong> (Saldo, Delta, Gründe für Gutschriften: alles ist nachvollziehbar).
          </li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Praktischer Tipp: Wenn du willst, dass sie wirklich „startet“, mache das erste Ziel erreichbar.
          Ein zu hoher Anfangsschwellenwert tötet die Begeisterung; ein zu niedriger riskiert, zu einem Kostenfaktor zu werden.
          Das richtige Gleichgewicht ist das, was der Kunde als <strong>konkrete Prämie</strong> wahrnimmt und du als <strong>nachhaltige Rendite</strong>.
        </p>
      </div>

      <!-- SEZIONE: INTEGRAZIONE CON MARKETING -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Kundenverwaltung und Marketing: Warum die Treuekarte besser funktioniert, wenn sie integriert ist 💌🎯
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Den Unterschied macht nicht „eine Karte zu haben“, sondern ein einziges System zu haben, in dem
          <strong>Kunden, Einwilligungen, Punkte und Kommunikation</strong> miteinander verbunden sind (siehe <a href="/de/funktionen/kunden-und-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kundenverwaltung & Marketing">Kundenverwaltung & Marketing</a>).
          Wenn der Kunde bereits erfasst ist (z. B. aus <a href="/de/funktionen/reservierungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Reservierungsverwaltung">Reservierungsverwaltung</a>, Kampagnen, Gutscheinen oder Treueprogrammen), wird es einfacher, gezielte und konsistente Aktionen zu erstellen.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Ein konkretes Beispiel: Die <strong>Restaurant-Treuekarte</strong> sorgt für „natürliche“ Rückkehrer (der Kunde will die Prämie erreichen),
          während Kampagnen helfen, ruhigere Zeiten mit relevanter Kommunikation zu füllen (nur an diejenigen, die zugestimmt haben).
          Zusammen sind sie viel stärker als getrennte Werkzeuge.
        </p>
      </div>

      <!-- SEZIONE: CONSENSI E BUONE PRATICHE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Treuekarte: Kundendaten und Marketingeinwilligung klar verwaltet ✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Die <strong>Treuekarte in der App</strong> ist wirkungsvoll, weil sie Punkte und Kundenidentität verbindet; derselbe Kontakt kann auch über <a href="/de/funktionen/kundenbestellungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Bestellungen von Kunden">Bestellungen von Kunden</a> entstehen.
          Gerade deshalb ist es wichtig, Einwilligungen transparent zu verwalten:
          Werbemitteilungen nur an diejenigen, die sie autorisiert haben, und Nachrichten, die nützlich bleiben (nicht aufdringlich).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Anders gesagt: Vertrauen zuerst. Ein Kunde, der dir vertraut, meldet sich bereitwilliger an,
          kommt lieber wieder und spricht besser über dein Lokal. Und das ist langfristig mehr wert als jede „aggressive Promotion“.
        </p>
      </div>

      <!-- SEZIONE: IN SINTESI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Treuekarte: kurz gesagt, was du wirklich bekommst 🏁
        </h2>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Mehr Rückkehrer</strong>: Punkte motivieren den Kunden, wiederzukommen und „den Weg zu vollenden“.</li>
          <li><strong>Mehr Ordnung</strong>: Kunden, Kontakte und Historie werden zu einer sauberen und nutzbaren Basis.</li>
          <li><strong>Mehr Kontrolle</strong>: klare Regeln, konfigurierbare Schwellenwerte, Nachverfolgung und Benachrichtigungen.</li>
          <li><strong>Mehr Konsistenz</strong>: Die Treuekarte arbeitet zusammen mit Reservierungen und Marketing, ohne verstreute Daten.</li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn du eine <strong>Restaurant-Treuekarte</strong> möchtest, die nicht nur „eine nette Idee“ bleibt, sondern zu einem praktischen Werkzeug wird,
          um Kunden zurückzubringen, dann ist Risto Pilot genau dafür entwickelt: einfach für den Kunden, nachhaltig für den Gastronomen.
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
              Die <strong>Treuekarte</strong> entfaltet ihr volles Potenzial, wenn sie mit deinen realen Abläufen verbunden ist: Kontakte, die aus
              Reservierungen und Bestellungen entstehen, Feedback, das zu Reputation wird, und Daten, die dir zeigen, was wirklich funktioniert.
              So ist Kundenbindung nicht „eine nette Idee“, sondern eine einfache und messbare Gewohnheit. ⭐🎁
            </p>
          </div>

          <!-- 5 righe separate -->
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
                  Segmentiere Kunden, sende gezielte Kampagnen und kombiniere Gutscheine und Treueprogramme, um die richtigen Menschen zur richtigen Zeit zurückzubringen.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/kundenumfragen"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📝
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Kundenumfrage
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Sammle Feedback nach dem Service, belohne es mit einem Gutschein und verwandle zufriedene Kunden in positive Bewertungen.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/kundenbestellungen"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📲
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Bestellungen von Kunden
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Jede Tischbestellung wird zu einem echten Kontakt: perfekt, um Punkte, Prämien und Folgekommunikation zu aktivieren.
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
                  Reservierungen bringen neue Kontakte ins System: Von dort aus kannst du Treueprogramme, Gutscheine und Follow-up sauber und automatisch aktivieren.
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
                  Statistiken
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Messe, was funktioniert: Rückkehrer, Einfluss der Prämien, Besuchshäufigkeit und Ergebnisse von Marketingaktivitäten.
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Probiere die Restaurant-Treuekarte in der App aus</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Teste die Suite und entdecke, wie sie für dich arbeiten kann: Kundenbindung, geordnete Daten und echte Automatisierungen.
          <strong>Die verfügbaren Testversionen sind begrenzt</strong>: Wenn du dir deine sichern möchtest, handle jetzt 😉
        </p>
        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Demo anfordern
          </a>
        </div>
      </div>

    </div>
  </section>

</div>

@endsection