@extends('layouts.landing')

@section('title')
Restaurant-Bestellungen und Kassensystem: Bestellungen, Zahlungen und Belege | Risto Pilot
@endsection

@section('meta_description')
Verwalten Sie Bestellungen und Kassensystem schnell und übersichtlich: Senden Sie Bestellungen in die Küche und kassieren Sie ohne Fehler. Mit Risto Pilot verbessern Sie den Service, reduzieren Wartezeiten und behalten alles unter Kontrolle.
@endsection

@section('og_title')
Restaurant-Bestellungen und Kassensystem: Bestellungen, Zahlungen und Belege | Risto Pilot
@endsection

@section('og_description')
Verwalten Sie Bestellungen und Kassensystem schnell und übersichtlich: Senden Sie Bestellungen in die Küche und kassieren Sie ohne Fehler. Mit Risto Pilot verbessern Sie den Service, reduzieren Wartezeiten und behalten alles unter Kontrolle.
@endsection

@section('meta_keywords')
restaurant bestellungen und kassensystem, bestellsoftware restaurant, bestell app restaurant, digitale bestellungen restaurant, kassensoftware restaurant, restaurant management software bestellungen und kassensystem, bestellungen service küche restaurant, rechnungsverwaltung restaurant, pos restaurant, tischverwaltung restaurant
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
      background-image: url('{{asset('assets/images/media/modules/pagina-comande-e-cassa-ristorante.jpg')}}');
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
                  Bestellungen und Kasse im Restaurant: reibungsloserer Service, stressfreie Abrechnung
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Jede Bestellung wird zu einem klaren Ablauf zwischen Gastraum, Abteilungen und Kasse
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Der Gastraum sendet die Bestellungen, Küche/Bar/Pizzeria arbeiten mit KDS oder WLAN-Druckern, und an der Kasse kannst du eine Gesamtrechnung, eine geteilte Rechnung oder eine Teilzahlung mit Vorab-Rechnungsausdruck abschließen. Das Ergebnis? Weniger Fehler, besserer Rhythmus und schnellere Zahlungen.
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
                  <a class="flex items-center text-primary hover:text-primary dark:text-primary" href="/de/funktionen" title="Funktionen">
                      Funktionen
                      <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-gray-300 dark:text-white/10 rtl:rotate-180"></i>
                  </a>
              </li>
              <li class="text-sm text-gray-500 dark:text-white/70 hover:text-primary truncate" aria-current="page">
                  Bestellungen und Kasse
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Restaurant-Bestellungen und Kasse
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Entdecke, wie einfach es ist, einen reibungsloseren Service mit weniger Fehlern und stressfrei abgeschlossenen Rechnungen in nur wenigen Klicks zu haben 🍽️💳
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          In einem Restaurant ist das Problem nicht, viel zu arbeiten. Es ist, „ruckartig“ zu arbeiten:
          wiederholte Bestellungen, Gerichte, die verloren gehen, Tische, die nach der Rechnung fragen (vor allem, wenn die <a href="/de/funktionen/tisch-und-raumverwaltung" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Tisch- und Saalverwaltung">Tisch- und Saalverwaltung</a> nicht auf den Service abgestimmt ist), während die Küche noch Details hinterherläuft.
          Und am Ende verlierst du die Zeit nicht in der Küche oder im Gastraum: du verlierst sie beim <strong>Informationsfluss</strong>.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Mit Risto Pilot werden <strong>Bestellungen und Kasse</strong> zu einem einzigen Ablauf:
          Was der Gastraum eingibt, kommt sofort dort an, wo es ankommen soll, die Gänge folgen einer logischen Reihenfolge,
          und an der Kasse hast du immer eine klare Situation, um schnell und sauber abzuschließen.
          Das Ergebnis? <strong>Weniger Verwirrung</strong>, <strong>weniger Fehler</strong>, <strong>mehr Rhythmus</strong>. ✅
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Klarere Bestellungen und schnelle Änderungen während des Service</li>
          <li>✅ Gastraum und Abteilungen synchronisiert: weniger „doppelte Bestellungen“ und weniger Nacharbeiten</li>
          <li>✅ Gangsteuerung: Du organisierst Gerichte nach Timing, nicht nach Stress</li>
          <li>✅ Flexible Zahlungen: Gesamtrechnung, getrennte Rechnung oder Teilzahlungen ohne Wahnsinn</li>
          <li>✅ Kassenbons und Rechnungen geordnet und auffindbar, wenn sie gebraucht werden</li>
        </ul>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Möchtest du den steuerlichen Teil vertiefen? Sieh dir 
          <a href="/registratore-telematico"
            class="font-semibold underline text-indigo-600 hover:text-indigo-700"
            title="Telematische Registrierkasse und elektronische Rechnungsstellung für Restaurants">
            Telematische Registrierkasse</a> und elektronische Rechnungsstellung für Restaurants (2026) an, wo du mit praktischen Beispielen und dem vollständigen Kassenablauf sehen wirst, wie die Telematische Registrierkasse direkt in der Risto-Pilot-Software funktioniert.
        </p>
      </div>


      <!-- PERCHÉ INTEGRATO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Verwaltung von Bestellungen und Kasse: Warum der wirkliche Gewinn darin besteht, Reibung zwischen Gastraum, Küche und Zahlungen zu beseitigen 🔁
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Jedes Mal, wenn der Gastraum eine Bestellung „noch einmal erklären“ muss, jedes Mal, wenn die Küche um Bestätigung bitten muss,
          jedes Mal, wenn du an der Kasse rekonstruieren musst, was konsumiert wurde ... zahlst du einen unsichtbaren Preis:
          <strong>verlorene Zeit</strong> und <strong>verschwendete Energie</strong>.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Ein integriertes System zur <strong>Verwaltung von Bestellungen und Kasse</strong> soll die einfachste Sache der Welt möglich machen:
          Die Bestellung wird einmal erstellt, von den richtigen Abteilungen bearbeitet und wird dann ohne Überraschungen zur Rechnung.
          So wird der Service berechenbarer und du triffst Entscheidungen ruhiger. 🙂
        </p>
      </div>


      <!-- COMANDE: DAL TAVOLO AI REPARTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Bestellungen: von der Bestellung zum Teller, mit besser steuerbarem Timing und weniger Fehlern ✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Die Bestellaufnahme ist für den Moment gemacht, in dem das Lokal auf Hochtouren läuft: wenige Berührungen, wenige Ablenkungen.
          Gerichte und Änderungen werden einfach eingegeben, Mengen und Notizen werden verwaltet, und du behältst die Kontrolle über die <strong>Gangausgaben</strong>,
          damit die Gerichte in einem geordneteren Rhythmus herauskommen (statt „alles zusammen und dann sehen wir weiter“).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Der praktische Vorteil ist, dass die Bestellung nicht „offen“ bleibt: Sie geht sofort an die richtige Abteilung ... mit Sichtbarkeit im <a href="/de/funktionen/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS, Küchenmonitor mit Bestellungen">KDS</a> (Status, Prioritäten und Reihenfolge der Gangausgaben sind in Echtzeit auf den Monitoren in den Produktionsabteilungen sichtbar).
          Küche, Pizzeria, Bar: Jede erhält das, was sie vorbereiten muss, zum richtigen Zeitpunkt.
          So werden die klassischen Probleme im Service reduziert: Wiederholungen, Missverständnisse, neu zubereitete Gerichte, unnötiges Herumrennen.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Gangsteuerung: der Unterschied zwischen „Service, der fließt“ und „Service, der hinterherläuft“ 🍽️
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Die Gangausgabe zu organisieren bedeutet, dem Abend eine Reihenfolge zu geben: Vorspeisen, erste Gänge, Hauptgänge, Desserts.
            Das ist keine Theorie: Es ist der einfachste Weg, um zu vermeiden, dass ein Tisch versetzte Gänge erhält oder die Küche
            Dringlichkeiten bewältigen muss, die nur durch ungenaue Kommunikation entstehen.
          </p>
        </div>
      </div>

      <!-- REPARTI / KDS -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Bestellungen: synchronisierte Abteilungen (Küche, Pizzeria, Bar) und weniger „Abhängigkeit von Zurufen“ 🔥
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn die Abteilungen die Bestellungen geordnet und aktuell sehen, verändert sich die Atmosphäre im Service:
          weniger Bestätigungsanfragen, weniger Korrekturen in letzter Minute, mehr Konzentration auf Qualität und Timing.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Es geht nicht darum, aus Modegründen zu „digitalisieren“. Es geht darum, <strong>menschliche Fehler</strong> bei wiederholten Übergaben zu reduzieren,
          besonders wenn das Lokal voll ist. Und das führt zu etwas, das der Gastronom sofort spürt:
          weniger Stress und mehr Kontinuität.
        </p>

        <!-- NUOVO: MINI SPIEGA KDS -->
        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant-KDS: was es ist und warum es Küche und Gastraum besser arbeiten lässt 👨‍🍳📺
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Das <strong>KDS (Kitchen Display System)</strong> ist ein System, das den Produktionsabteilungen Bestellungen klar und aktuell über digitale Bildschirme anzeigt (z. B. Monitore, Tablets oder Handhelds):
            Anstatt Zettel, die verloren gehen, oder wiederholter Bestellungen sieht jede Abteilung <strong>nur das, was sie vorbereiten muss</strong>,
            mit Notizen, Mengen und Reihenfolge der Gangausgaben.
          </p>
          <p class="mt-4 text-base leading-7 text-gray-700">
            In der Praxis passiert etwas Einfaches: Der Gastraum sendet den Gang, die Abteilung übernimmt ihn und kann den Status aktualisieren
            (in Arbeit, fertig, abgeschlossen). Das Ergebnis? <strong>Weniger Fehler</strong>, <strong>weniger Nacharbeiten</strong>,
            <strong>besser kontrollierbares Timing</strong> und sauberere Kommunikation zwischen Gastraum und Küche.
          </p>
        </div>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Ablauf von Bestellungen und Kasse in der Risto-Pilot-App für Restaurantverwaltung</h3>
          <h4 class="font-normal text-sm mb-4">Vom Gastraum mit Bestellungen oder Kundenbestellungen über die Küche mit KDS oder Druckern bis hin zur Ausgabe von Kassenbons und elektronischen Rechnungen an der Kasse.</h4>
          <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/comande-e-cassa/comande-e-cassa-ristorante-infografica-flow-ristopilot.jpg" alt="Infografik des Ablaufs von Bestellungen und Kasse in der Risto-Pilot-App für Restaurantverwaltung">
          </div>
      </div>

      <!-- NUOVO: STAMPANTI WIFI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-WLAN-Drucker: gedruckte Bestellungen und Rechnungen dort, wo sie gebraucht werden, genau dann, wenn sie gebraucht werden 🖨️📶
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Jedes Restaurant hat seine eigene Arbeitsweise: Es gibt solche, die Küche/Bar/Pizzeria mit KDS (Bestellmonitoren) arbeiten lassen wollen, solche, die in der Abteilung noch Papier bevorzugen,
          und solche, die sich für einen intelligenten Mix entscheiden. Deshalb unterstützt Risto Pilot <strong>WLAN-Drucker, die mit dem Verwaltungssystem verbunden sind</strong>:
          Je nach Konfiguration kannst du entscheiden, <strong>was gedruckt wird</strong>, <strong>wo</strong> und <strong>wann</strong>.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant-Kassendrucker: Kassenbons, Vorab-Rechnungen und Take-away-Bestellungen (falls aktiviert) 🧾
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Die <strong>Kasse</strong> hat ihren Hauptdrucker: Dieser wird verwendet, um Rechnungen zu verwalten,
              den <strong>Kassenbon</strong>, den <strong>Vorab-Rechnungsausdruck</strong> und – wenn du <a href="/de/funktionen/takeaway-bestellungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Takeaway, Abhol- oder Lieferbestellungen">Takeaway</a> aktiviert hast –
              auch Bons für <strong>Abhol-/Lieferbestellungen</strong> zu drucken.
              In der Praxis: weniger manuelle Schritte und mehr Geschwindigkeit in den „heißen“ Momenten.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Drucker in den Produktionsabteilungen: Küche, Bar, Pizzeria (oder nur KDS) 🍕🍸
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Produktionsabteilungen können ihren eigenen Drucker haben (zum Beispiel <strong>Küche</strong>, <strong>Pizzeria</strong>, <strong>Bar</strong>).
              Wenn der Kellner einen Gang sendet, kann das System die Bestellung <strong>nur für diese Abteilung</strong> automatisch drucken,
              mit Notizen und Mengen, sodass jede Abteilung ohne „Lärm“ genau das erhält, was sie tun muss.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              Bevorzugst du einen 100% digitalen Service? Kein Problem: Du kannst wählen, in den Abteilungen <strong>nur das KDS</strong> zu verwenden,
              ohne etwas auszudrucken. Das Ziel bleibt dasselbe: Fehler reduzieren und den Service fließen lassen.
            </p>
          </div>
        </div>
      </div>


      <!-- CASSA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Kasse: die Rechnung abschließen, ohne etwas rekonstruieren zu müssen (und jede Zahlungsart verwalten) 🧾💳
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn es Zeit zum Bezahlen ist, gibt es nur ein Ziel: schnell und fehlerfrei abschließen.
          Mit der <strong>Restaurant-Kasse</strong> von Risto Pilot musst du dich nicht „erinnern“, was konsumiert wurde:
          Die Rechnung entsteht direkt aus dem, was bestellt und serviert wurde.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Und weil die Realität vielfältig ist, ist die Kasse flexibel: Du kannst eine <strong>Gesamtrechnung</strong>,
          eine <strong>geteilte Rechnung</strong> oder <strong>Teilzahlungen</strong> (nur einige Produkte) verwalten.
          Danach entscheidest du, ob ein <strong>Kassenbon</strong> oder eine <strong>Rechnung</strong> ausgestellt wird, und behältst eine geordnete Historie der Dokumente.
        </p>

        <!-- NUOVO: STAMPA PRE-CONTO -->
        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant-Vorab-Rechnung: sofortiger Ausdruck am Tisch (mit einem Knopf) 🧾🖨️
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            In der Rechnungsverwaltung gibt es auch die Schaltfläche <strong>Vorab-Rechnung drucken</strong>:
            Du drückst sie, und der Kassendrucker druckt sofort die Rechnung des Tisches.
            Es ist eine kleine Funktion, aber im Gastraum Gold wert: Sie reduziert Wartezeiten, beschleunigt die Tischrotation und macht das Bezahlen „sauberer“.
          </p>
        </div>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Kassenbons und Rechnungen: weniger Nachfragen danach, mehr Ordnung von Anfang an 📩
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Dokumente gut organisiert zu halten bedeutet auch, die „Nach-Service“-Arbeit zu reduzieren:
            weniger Kunden, die wegen einer Kopie zurückrufen, weniger Suchen, weniger verschwendete Zeit.
            Und wenn es nötig ist, weißt du genau, wo du ansetzen musst.
          </p>

        </div>
      </div>

      <div class="mt-10 rounded-xl border border-gray-200 bg-gray-50 p-6">
        <h3 class="text-lg font-semibold text-gray-900">
          Telematische Registrierkasse &amp; elektronische Rechnungsstellung für Restaurants (2026) 🧾💳
        </h3>
        <p class="mt-2 text-base leading-7 text-gray-700">
          Wenn du verstehen möchtest, wie der vollständige Ablauf von <strong>elektronischem Kassenbon</strong>,
          <strong>Umsatzmeldungen</strong> und <strong>Rechnungen</strong> mit <strong>POS–RT-Verbindung</strong> funktioniert,
          findest du hier den Leitfaden zur 
          <a href="/registratore-telematico"
            class="font-semibold underline text-indigo-600 hover:text-indigo-700"
            title="Telematische Registrierkasse und elektronische Rechnungsstellung für Restaurants 2026">
            Telematischen Registrierkasse</a>.
        </p>
      </div>

      <!-- ORDINI DA QR (OPZIONALE) -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Bestellungen: Kundenbestellungen per QR-Code (optional), ohne einen „Parallelkanal“ zu schaffen 📲
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn du möchtest, kannst du auch <a href="/de/funktionen/kundenbestellungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Bestellungen von Kunden">Kundenbestellungen per QR-Code</a> am Tisch aktivieren.
          Der Vorteil ist, dass diese Bestellungen nicht „woanders“ landen:
          Sie gehen in denselben Bestell- und Kassenablauf ein, ohne die Betriebsabläufe des Lokals zu unterbrechen.
        </p>
      </div>


      <!-- BENEFICI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Verwaltung von Bestellungen und Kasse: konkrete Vorteile, die du schon in der ersten Woche spürst 🏆
        </h2>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Reibungsloserer Service</strong>: weniger Herumlaufen „zum Klären“, mehr Rhythmus.</li>
          <li><strong>Weniger Fehler</strong>: klarere Bestellungen und synchronisierte Abteilungen (KDS oder Abteilungsdruck).</li>
          <li><strong>Mehr Kontrolle</strong>: Du weißt, was passiert, ohne alle fragen zu müssen (und misst es in den <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken">Statistiken</a>).</li>
          <li><strong>Einfachere Zahlungen</strong>: geteilte Rechnungen ohne Stress und ohne Rekonstruktionen.</li>
          <li><strong>Geordnete Dokumente</strong>: Kassenbons und <a href="/registratore-telematico" class="font-semibold underline text-indigo-600 hover:text-indigo-700" title="Elektronische Rechnungsstellung in der telematischen Registrierkasse für Restaurants">elektronische Rechnungsstellung</a>, mit Dokumenten, die immer leicht wiederzufinden sind.</li>
        </ul>
      </div>

      <!-- MODULI CORRELATI -->
      <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
          <div>
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
              Verwandte Module 🔗
            </h2>
            <p class="mt-3 text-base leading-7 text-gray-700">
              <strong>Bestellungen und Kasse</strong> funktionieren am besten, wenn sie mit Produktionsabteilungen, Tischverwaltung,
              digitalen Bestellungen und dem steuerlichen Teil verbunden sind: So gelangt jeder Gang an den richtigen Ort und die Rechnung wird ohne Reibung abgeschlossen.
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/de/funktionen/kitchen-display-system"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🍳
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  KDS - Bestellmonitore für Abteilungen
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Die Gänge kommen in Echtzeit in den Abteilungen an: klare Bearbeitungsstatus, weniger Verwirrung und besser kontrollierbares Timing.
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
                🪑
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Tisch- und Saalverwaltung
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Vom Tisch zur Bestellung: geordnetere Zuweisungen, flüssigere Saalverwaltung und besser planbarer Service.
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
                  Der Kunde bestellt per QR-Code: Die Bestellung geht in den Bestellfluss ein, geht in die Produktion und erreicht die Kasse ohne manuelle Zwischenschritte.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/registratore-telematico"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🧾
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Telematische Registrierkasse
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Von der Rechnung zum Kassenbon/zur Rechnung: Steuerdokumente geordnet und bereit für die Übermittlung gemäß telematischer Verwaltung.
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
                  Statistiken (Berichte und Grafiken)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Lies Verkäufe, durchschnittlichen Bon und Engpässe: So verbesserst du den Service mit Daten und nicht „nach Gefühl“.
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
          Restaurant-Bestellungen und Kasse: live ausprobieren (begrenzte Testversionen) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Möchtest du in einer Demo sehen, wie du den Service flüssiger machst, Abteilungen synchronisierst (KDS oder Drucker) und Rechnungen stressfrei abschließt?
          <strong>Teste die Suite jetzt</strong>: Die verfügbaren Testversionen sind begrenzt.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Demo anfordern
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Weniger Verwirrung im Gastraum, mehr Rhythmus in der Küche, klare Rechnungen an der Kasse. Guter Service. 😄
        </p>
      </div>

    </div>
  </section>

</div>

@endsection