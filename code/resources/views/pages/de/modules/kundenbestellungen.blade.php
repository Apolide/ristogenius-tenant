@extends('layouts.landing')

@section('title')
Kundenbestellungen im Restaurant: QR-Code-Self-Order, weniger Fehler | Risto Pilot
@endsection

@section('meta_description')
Lassen Sie Ihre Gäste selbstständig direkt am Tisch bestellen: weniger Wartezeiten, weniger Fehler und ein reibungsloserer Service. Mit Risto Pilot sind Bestellungen mit Küche und Kassensystem integriert – auch bei vollem Gastraum.
@endsection

@section('og_title')
Kundenbestellungen im Restaurant: QR-Code-Self-Order, weniger Fehler | Risto Pilot
@endsection

@section('og_description')
Lassen Sie Ihre Gäste selbstständig direkt am Tisch bestellen: weniger Wartezeiten, weniger Fehler und ein reibungsloserer Service. Mit Risto Pilot sind Bestellungen mit Küche und Kassensystem integriert – auch bei vollem Gastraum.
@endsection

@section('meta_keywords')
kundenbestellungen restaurant, bestellungen am tisch restaurant, self ordering restaurant, self order restaurant, qr code bestellungen restaurant, app für bestellungen am tisch restaurant, self order software restaurant, digitales qr code menü restaurant, bestellungen integriert küche und kassensystem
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
      background-image: url('{{asset('assets/images/media/modules/pagina-ordine-dai-clienti.jpg')}}');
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
                  Kundenbestellungen am Tisch: weniger Wartezeiten, mehr Tempo im Gastraum
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Jeder QR-Code auf den Tischen wird zu einer echten Bestellung in deinem Verwaltungssystem
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Der Kunde bestellt selbstständig über die digitale Speisekarte, bestätigt per WhatsApp, und die Bestellung geht sofort in die Produktion, auf <a href="/de/funktionen/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a> oder WiFi-Drucker, und an die Kasse, innerhalb von <a href="/de/funktionen/bestellungen-und-kassensystem" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Comande e Cassa">Bestellungen und Kasse</a>, ohne parallele Kanäle. Das Ergebnis? Weniger unnötige Wege, weniger Fehler und ein reibungsloserer Service.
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
                  Kundenbestellungen
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Bestellungen von Kunden am Restauranttisch
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Aktiviere die autonome Bestellung der Kunden per QR-Code und sende alles an Produktion und Kasse 📲🍽️
        </h2>
        
        <p class="mt-4 text-lg leading-8 text-gray-700">
          Wenn das Lokal auf Hochtouren läuft, ist der Engpass fast immer derselbe: nicht die Küche, sondern die Wartezeit.
          Warten, um zu bestellen, um „nur noch eine Sache“ hinzuzufügen, um den Kellner zurückzurufen, damit die Bestellung in der richtigen Abteilung ankommt.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Mit den <strong>Kundenbestellungen am Restauranttisch</strong> von Risto Pilot scannt der Kunde einen QR-Code,
          blättert durch das <strong>digitale Menü</strong>, bestellt selbstständig und die Bestellung wird Teil deines operativen Ablaufs
          <strong>wie eine Bestellung</strong>: Produktionsabteilungen und Kasse erhalten sie geordnet.
          Das Ergebnis? <strong>Weniger Wartezeiten</strong>, <strong>weniger Fehler</strong>, <strong>mehr Rhythmus</strong>. ✅
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Bestellungen von Kunden am Restauranttisch: Der Kunde bestellt, wenn er bereit ist, ohne dem Service hinterherzulaufen</li>
          <li>✅ Selbstständige Restaurant-Kundenbestellungen: Die Bestellung geht in die Bestellungen ein und folgt demselben Ablauf</li>
          <li>✅ Kundenbestellungen in der App: Versand an die Produktionsabteilungen (<a href="/de/funktionen/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS, Monitor in der Küche für den Empfang von Bestellungen">KDS</a> mit Monitoren in der Küche und/oder WiFi-Druckern, ganz nach deiner Wahl)</li>
          <li>✅ Kundenbestellungen am Restauranttisch: Bestellbestätigung per WhatsApp zur Reduzierung von „Fake“-Bestellungen</li>
        </ul>
      </div>

      
      <!-- PERCHÉ ATTIVARLO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Bestellungen von Kunden am Tisch: Warum es sich lohnt (auch wenn du bereits einen effizienten Service hast) 🚀
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Das Ziel ist nicht, „den Kellner zu ersetzen“. Das Ziel ist, Reibung aus den wiederkehrenden Mikroaktionen zu nehmen:
          die Speisekarte bringen, warten, bis alle entschieden haben, für Ergänzungen zurückkommen, aufschreiben, kontrollieren, erneut senden.
          Mit der selbstständigen Bestellung kann das Personal weiterhin Bestellungen aufnehmen, hat aber mehr Zeit für das, was wirklich zählt: <strong>Empfang, Beratung, Service</strong>. 🙂
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <ul class="list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Weniger Leerlaufzeiten</strong>: Der Kunde bestellt, wann er will, oder fügt laufenden Bestellungen etwas hinzu, besonders in Stoßzeiten.</li>
            <li><strong>Weniger Missverständnisse</strong>: Die Bestellung wird vom Kunden selbst eingegeben, mit klaren Notizen und Mengen.</li>
            <li><strong>Einheitlicher Ablauf</strong>: Es entsteht kein „Parallelkanal“, der getrennt von den Bestellungen verwaltet werden muss: Es ist eine Bestellung.</li>
          </ul>
        </div>
      </div>

      
      <!-- COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Selbstständige Restaurant-Kundenbestellungen: So funktioniert es Schritt für Schritt 📌
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Risto Pilot ermöglicht es dir, <strong>Kundenbestellungen am Restauranttisch</strong> für einen bestimmten Saal zu aktivieren.
          So kannst du entscheiden, wo es sinnvoll ist, sie zu nutzen (zum Beispiel in einem Innenraum, auf der Terrasse, in einem Veranstaltungsbereich) und wo du lieber traditionell arbeitest.
        </p>

        <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Du aktivierst Tischbestellungen</strong> für den gewünschten Saal.
          </li>
          <li>
            <strong>Du platzierst die QR-Codes</strong> auf den <a href="/de/funktionen/tisch-und-raumverwaltung" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Tisch- und Saalverwaltung">Tischen</a> des Saals (einen pro Tisch).
          </li>
          <li>
            Der Kunde <strong>scannt den QR-Code</strong>, öffnet das zugewiesene <strong>digitale Menü</strong> und wählt die Produkte aus.
          </li>
          <li>
            Die Bestellung funktioniert wie eine klassische Bestellung: Der Kunde kann Mengen, Notizen hinzufügen und bestätigen, wenn er bereit ist.
          </li>
          <li>
            Nach der Bestätigung der Bestellung durch den Kunden wird die Bestellung „real“ und nachvollziehbar.
          </li>
          <li>
            An diesem Punkt wird die Bestellung Teil des Restaurantablaufs und kann <strong>in die Produktion</strong> und <strong>an die Kasse</strong> gesendet werden.
          </li>
        </ol>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Kundenbestellungen in der App: Das Wichtigste ist, dass sich deine Arbeitsweise nicht ändert
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Wenn du heute Bestellungen, Gänge und Tischrechnungen verwaltest, wirst du dies weiterhin auf die gleiche Weise tun:
            Manche Bestellungen kommen einfach bereits vom Kunden „ausgefüllt“ an und sind bereit, in den Serviceablauf einzutreten; beim Abschließen der Rechnung kannst du auch den steuerlichen Teil mit der <a href="/registratore-telematico" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Telematische Registrierkasse">Telematischen Registrierkasse</a> verwalten.
          </p>
        </div>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Bestellungen von Restaurantkunden</h3>
          <h4 class="font-normal text-sm mb-4">Aktiviere QR-Codes an den Tischen, um Bestellungen mit direkten Kundenbestellungen im Saal zu integrieren.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/ordine-dai-clienti/ordine-dai-clienti-del-ristorante-flow-ristopilot-infografica.jpg" alt="Bestellablauf von Restaurantkunden Risto Pilot Infografik">
          </div>
      </div>
      
      <!-- VERIFICA ORDINE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Kundenbestellungen am Restauranttisch: WhatsApp-Verifizierung und Nachverfolgbarkeit (zur Reduzierung nicht authentischer Bestellungen) ✅📩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Eine typische Frage ist: „Und wenn jemand einfach wahllos Bestellungen absendet?“.
          Deshalb gibt der Kunde bei der Bestätigung eine Telefonnummer ein und erhält eine WhatsApp-Nachricht.
          Das ist ein einfacher, aber nützlicher Schritt: Er hilft dabei, die Bestellung mit einem echten Kontakt zu verknüpfen und dem Ablauf mehr Zuverlässigkeit zu geben (auch nützlich für <a href="/de/funktionen/kunden-und-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kundenverwaltung & Marketing">Kundenverwaltung & Marketing</a>).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Außerdem ist es bei einer nachvollziehbaren Bestellung einfacher, Anfragen und Änderungen ohne Chaos zu verwalten:
          <strong>du weißt, wer der Kunde ist, an welchem Tisch er sitzt und in welchem Status sich die Anfrage befindet</strong>.
        </p>
      </div>

      
      <!-- PRODUZIONE: KDS / STAMPANTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Bestellungen von Kunden am Restauranttisch: Versand an die Produktionsabteilungen mit KDS oder WiFi-Druckern (nach Wahl) 🔥🖨️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn die Bestellung eingeht, muss sie am richtigen Ort „landen“: Küche, Pizzeria, Bar.
          Hier hast du zwei Möglichkeiten, die du auch kombinieren kannst: <strong>KDS</strong> (Produktionsbildschirm) oder <strong>WiFi-Drucker</strong> für jede Abteilung.
          Die Wahl hängt davon ab, wie du am liebsten arbeitest und wie stark du digitalisieren möchtest.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Kundenbestellungen am Restauranttisch: Was ist KDS und warum hilft es wirklich? 📺👨‍🍳
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Das <strong>KDS (Kitchen Display System)</strong> ist ein System, das den Abteilungen Bestellungen klar und aktuell anzeigt:
              jede Abteilung sieht <strong>nur das, was sie zubereiten muss</strong> (mit Notizen, Mengen und Reihenfolge der Gänge),
              ohne verlorene Zettel oder mündliche Übergaben.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              Der praktische Vorteil ist sofort spürbar: weniger Fehler, weniger Nacharbeit, mehr Kontrolle über die Zeiten.
              Und wenn die Abteilung den Status aktualisiert (in Bearbeitung, fertig, abgeschlossen), wird die Kommunikation mit dem Service deutlich sauberer.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Kundenbestellungen in der App: WiFi-Drucker für Abteilungen und Kasse (wenn du Papier bevorzugst) 📶🧾
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Wenn du möchtest, kann jede Produktionsabteilung ihren eigenen <strong>WiFi-Drucker</strong> haben, der mit Risto Pilot verbunden ist:
              Wenn die Bestellung gesendet wird, kann sie automatisch <strong>nur in der richtigen Abteilung</strong>
              (Küche, Pizzeria, Bar) mit Notizen und Mengen ausgedruckt werden. Das ist praktisch, wenn das Team an Papier gewöhnt ist oder du eine doppelte Kontrolle möchtest.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              Auch die <strong>Kasse</strong> kann ihren Hauptdrucker haben: nützlich für Kassenbons, Rechnungen und <strong>Rechnungsvordrucke</strong>.
              So sind die Bestellungen, die in die Bestellung eingehen, auch beim Abschließen der Rechnung bereits „vorbereitet“.
            </p>
          </div>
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
              <strong>Kundenbestellungen</strong> funktionieren am besten, wenn sie mit Produktion, Kasse und
              Abläufen „außerhalb des Saals“ verbunden sind (auch für <a href="/de/funktionen/takeaway-bestellungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Takeaway, Bestellungen zum Mitnehmen oder Lieferung nach Hause">Takeaway</a>). Und wenn du eine Bestellung in einen Wiederkehrer verwandeln willst, schließt die Kundenbindung den Kreis. 🙂
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/de/funktionen/kitchen-display-system"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🍳
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  KDS
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Die Kundenbestellung kommt sofort in der richtigen Abteilung an, mit klaren Status und weniger Übergabefehlern.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/bestellungen-und-kassensystem"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🧾
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Bestellungen und Kasse
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Bestellungen fließen in den Ablauf des Lokals ein: Bestellungen, Rechnung, Vorrechnung und Zahlungen, ohne etwas neu übertragen zu müssen.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/takeaway-bestellungen"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🛍️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Takeaway
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Wenn du auch Abholung und Lieferung verwaltest, behältst du denselben Ablauf bei: Bestellung → Produktion → Kasse → Abholung vor Ort / Lieferung mit Fahrer.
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
                  Treuekarte
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Du verwandelst Bestellungen und Besuche in Punkte und Prämien: mehr Wiederkehrer, mehr Mundpropaganda, ohne den Kunden „hinterherlaufen“ zu müssen.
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
      
      <!-- QUANDO HA SENSO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Kundenbestellungen am Restauranttisch: Wann es sinnvoll ist, sie zu aktivieren (und wie sie gut funktionieren) 🎯
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Selbstständige Bestellungen entfalten ihren größten Nutzen, wenn du die wiederkehrenden Momente im Service beschleunigen möchtest.
          Damit sie gut funktionieren, genügen wenige praktische Regeln: gut sichtbare QR-Codes in aktiven <a href="/de/funktionen/tisch-und-raumverwaltung" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Tisch- und Saalverwaltung im Restaurant">Tisch- und Saalbereichen</a>, ein ordentliches digitales Menü,
          und eine klare Verwaltung der Abteilungen (KDS mit Küchenbildschirm oder Ausdruck der Bestellungen).
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Stoßzeiten</strong>: Du reduzierst die Wartezeit zwischen „sich setzen“ und „bestellen“.</li>
          <li><strong>Terrassen oder Außenbereiche</strong>: mehr Autonomie an den Tischen, weniger unnötige Laufwege.</li>
          <li><strong>Veranstaltungsräume</strong>: geordneter Ablauf und weniger Verwirrung bei den Anfragen.</li>
          <li><strong>Kleines Team</strong>: Du schaffst mehr Zeit für Empfang und Serviceorganisation.</li>
        </ul>
      </div>

      <!-- CTA -->
      <div class="mx-auto pb-6 mt-16 max-w-3xl text-center sm:mt-20">
        <h3 class="text-xl font-semibold text-gray-900">
          Kundenbestellungen am Restauranttisch: Probiere sie live aus (begrenzte Testversionen) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Möchtest du in einer Demo die Aktivierung pro Saal, den QR-Code am Tisch, die WhatsApp-Verifizierung und den Versand an die Abteilungen (KDS oder Druck) sehen?
          <strong>Teste die Suite jetzt</strong>: Die verfügbaren Testversionen sind begrenzt.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Demo anfordern
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Weniger Wartezeiten, mehr Kontrolle und ein reibungsloserer Service. 🍽️😄
        </p>
      </div>

    </div>
  </section>

</div>

@endsection