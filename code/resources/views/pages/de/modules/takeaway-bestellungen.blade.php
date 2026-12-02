@extends('layouts.landing')

@section('title')
Restaurant-Takeaway: Abholung und Lieferung präzise verwalten | Ristora.app
@endsection

@section('meta_description')
Verwalten Sie Takeaway und Abholung strukturiert: Nehmen Sie Bestellungen entgegen, koordinieren Sie Zeiten und Zubereitung und reduzieren Sie Fehler. Mit Ristora.app steuern Sie den Bestellfluss stressfrei und verbessern den Service auch in Stoßzeiten.
@endsection

@section('og_title')
Restaurant-Takeaway: Abholung und Lieferung präzise verwalten | Ristora.app
@endsection

@section('og_description')
Verwalten Sie Takeaway und Abholung strukturiert: Nehmen Sie Bestellungen entgegen, koordinieren Sie Zeiten und Zubereitung und reduzieren Sie Fehler. Mit Ristora.app steuern Sie den Bestellfluss stressfrei und verbessern den Service auch in Stoßzeiten.
@endsection

@section('meta_keywords')
restaurant takeaway, takeaway verwaltung restaurant, abholung restaurant verwaltung, abholbestellungen restaurant, takeaway software restaurant, takeaway app restaurant, abholbestellsystem restaurant, software abholverwaltung, lieferdienst restaurant, organisation takeaway bestellungen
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
      background-image: url('{{asset('assets/images/media/modules/pagina-takeaway-ristorante.jpg')}}');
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
                  Restaurant-Takeaway: besser organisierte Bestellungen, pünktlichere Lieferungen
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Jede Bestellung wird zu einem nachverfolgbaren Ablauf bis zur Abholung oder Lieferung
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Du legst Zeiten, Vorlaufzeiten und Regeln fest, verwaltest Online-Zahlungen oder Zahlung bei Lieferung und lässt die Bestellungen ohne Chaos zwischen Produktion und Kasse durchlaufen. Das Ergebnis? Weniger Fehler, weniger dringende Probleme und ein Takeaway-Service, der dir nicht den ganzen Abend raubt.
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
                  Takeaway
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
            Takeaway Bestellungen
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Entdecke, wie einfach du Online-Bestellungen, Abholung und Lieferungen mit Ristora.app selbst verwalten kannst 🛵📦
        </h2>
        <p class="mt-4 text-lg leading-8 text-gray-700">
          Wenn das <strong>Restaurant-Takeaway</strong> heute zu einem zweiten Gastraum geworden ist, brauchst du ein System, das nicht noch mehr Chaos schafft.
          Mit Ristora.app kannst du <strong>Restaurant-Abholung</strong>, <strong>Restaurant-Lieferungen nach Hause</strong> und
          <strong>Takeaway-Bestellungen</strong> mit klaren Regeln, kontrollierten Zeiten und einem integrierten Ablauf mit <a href="/de/funktionen/bestellungen-und-kassensystem" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders and Cash Register">Bestellungen und Kasse</a> verwalten.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Das Ziel ist einfach: <strong>weniger Fehler, weniger Telefonate, weniger „Wo ist meine Bestellung?“</strong>.
          Und mehr Ordnung (die richtige 😄) in deinem täglichen Betrieb.
        </p>
      </div>

      <!-- SEZIONE: Perché serve un sistema integrato -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Takeaway: Warum dich eine „stückweise“ Verwaltung Zeit und Gelassenheit kostet 🧩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          <strong>Takeaway</strong> und Delivery funktionieren nur dann wirklich gut, wenn der Ablauf linear ist: Die Bestellung kommt rein, wird vorbereitet,
          geliefert oder abgeholt und anschließend kassiert. Ohne endlose manuelle Zwischenschritte, ohne lose Notizen, ohne „Kannst du das noch mal wiederholen?“.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Mit einem integrierten System hört die <strong>Restaurant-Abholung</strong> auf, eine parallele Tätigkeit zu sein, und wird zu einem steuerbaren Prozess:
          klare Prioritäten, stimmige Zeiten, automatische Kommunikation und ein entlastetes Team.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Du reduzierst Fehler</strong>: weniger manuelle Eingaben, weniger Missverständnisse, weniger falsche Bestellungen.</li>
          <li><strong>Du beschleunigst die Produktion</strong>: Die Bestellung kommt sauber und bereit zur Bearbeitung an.</li>
          <li><strong>Du stimmst Service und Küche ab</strong>: Takeaway, Tische und Produktion sprechen dieselbe operative Sprache.</li>
        </ul>
      </div>

      <!-- NUOVO: ORDINI ONLINE + LINK DA DISTRIBUIRE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Takeaway: Online-Bestellungen mit Link zum Teilen auf Social Media, Website und im Lokal 🔗📲
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Einer der praktischsten Vorteile von <strong>Takeaway</strong> ist, dass du es verkaufen kannst, ohne von externen Plattformen abhängig zu sein:

          Du hast einen <strong>Bestelllink</strong>, den du auf deiner Website und in sozialen Netzwerken oder in Werbekampagnen verteilen kannst (passend zu <a href="/de/funktionen/kunden-und-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Customer Management & Marketing">Kundenmanagement & Marketing</a>), 
          oder per QR-Code (gedruckt und im Lokal ausgehängt) sowie auf Werbematerialien.

          Den du auf Website und Social Media oder in Werbekampagnen verteilen kannst (passend zu Kundenmanagement & Marketing).

          Du hast einen Bestelllink, den du überall verteilen kannst ... oder per gedrucktem QR-Code ... (dieselbe Logik wie bei <a href="/de/funktionen/kundenbestellungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Orders from Customers">Bestellungen von Kunden</a>).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn der Service aktiv ist, öffnet der Kunde den Link auf seinem Gerät und kann <strong>die digitale Speisekarte ansehen</strong>,
          bequem von zu Hause aus Produkte auswählen und die Bestellung in wenigen Schritten abschließen.
          In der Praxis bedeutet das: weniger Reibung, mehr Bestellungen und weniger Zeit am Telefon.
        </p>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Restaurant-Abholung und -Lieferung von Bestellungen</h3>
          <h4 class="font-normal text-sm mb-4">Der Kunde bestellt und bezahlt, und du erhältst Benachrichtigungen direkt in der App und auf WhatsApp. Die Bereiche erhalten die Bestellungen zum richtigen Zeitpunkt auf dem <a href="/de/funktionen/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a> (mit Touch-Monitoren für Bestellungen in der Küche) oder auf einem Wi‑Fi-Drucker, und der Kunde erhält die Bestellung zum gewünschten Zeitpunkt.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/takeaway/takeaway-ristorante-ristopilot-infografica-funzionamento.jpg" alt="Infographic showing how restaurant takeaway works in Ristora.app">
          </div>
      </div>

      <!-- NUOVO: FLUSSO CLIENTE (RITIRO / CONSEGNA, PAGAMENTO) -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway-Bestellungen: Der Kunde bestellt von zu Hause, zahlt wie er möchte und wählt Abholung oder Lieferung 🏠💳
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Der Ablauf ist darauf ausgelegt, für den Kunden einfach und für das Restaurant nachhaltig zu sein:
          Der Kunde wählt aus der digitalen Speisekarte, sendet die Bestellung ab und entscheidet <strong>wie er bezahlt</strong> und <strong>wie er das Essen erhält</strong>.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Sofort mit Karte bezahlen</strong> (perfekt, um Zeiten zu verkürzen und die Bestellung zu bestätigen).</li>
          <li><strong>Bei Lieferung bar bezahlen</strong>, wenn du diese Option beibehalten möchtest.</li>
          <li><strong>Abholung vor Ort</strong>: Der Kunde holt die Bestellung in deinem Restaurant ab.</li>
          <li><strong>Lieferung nach Hause</strong>: Der Kunde erhält die Bestellung durch den Fahrer des Restaurants.</li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          So hört das <strong>Restaurant-Takeaway</strong> auf, improvisiert zu sein, und wird zu einem geordneten Kanal,
          in dem Kunde und Team immer wissen, was passiert und wann.
        </p>
      </div>

      <!-- NUOVO: NOTIFICHE WHATSAPP + EMAIL -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Takeaway: Automatische Benachrichtigungen per WhatsApp und E‑Mail für Kunde und Betreiber 📩✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Jede Bestellung muss sofort sichtbar sein, ohne Informationen hinterherlaufen zu müssen.
          Deshalb werden bei Eingang einer Takeaway-Bestellung <strong>automatische Benachrichtigungen per WhatsApp und E‑Mail</strong>
          sowohl an den bestellenden Kunden als auch an den Restaurantbetreiber verschickt.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Das Ergebnis ist sehr praktisch: Der Kunde erhält eine Bestätigung und fühlt sich betreut, während du und dein Team sofort wissen,
          dass eine neue Bestellung eingegangen ist – ganz ohne ständige manuelle Kontrollen.
        </p>
      </div>

      <!-- SEZIONE: Come funziona -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Abholung und Hauslieferung: So funktioniert es in der Praxis (ohne Fachchinesisch) 🛵✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Es geht nicht darum, „Takeaway zu haben“. Es geht darum, es <strong>gut zu verwalten</strong>.
          Mit Ristora.app legst du die Serviceregeln fest und arbeitest dann mit einer einfachen Routine:
          Die Bestellungen kommen herein, das Team bereitet sie vor, die Kasse verwaltet sie und du hast alles im Blick.
        </p>

        <ol class="mt-6 list-decimal space-y-2 pl-6 text-base leading-7 text-gray-700">
          <li>Du aktivierst <strong>Abholbestellungen</strong> und/oder <strong>Restaurant-Hauslieferungen</strong>.</li>
          <li>Du entscheidest über <strong>Zeiten, Zubereitungszeiten, Vorlaufzeiten</strong> und die Verfügbarkeitsverwaltung.</li>
          <li>Du konfigurierst die Zahlungen: <strong>online per Karte</strong> oder <strong>bei Lieferung</strong>.</li>
          <li>Die Bestellungen gelangen in deinen Arbeitsablauf, bereit zur Bearbeitung und Abrechnung.</li>
        </ol>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Ergebnis: ein zuverlässigerer Service für den Kunden und ein stabilerer Ablauf für alle, die im Lokal arbeiten.
        </p>
      </div>

      <!-- NUOVO: KDS + STAMPA CASSA / COPIE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway-Bestellungen: Sie kommen direkt in die App und in den Kassendruck (damit alle sofort sehen, dass sie da sind) 🖨️📺
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Eine Takeaway-Bestellung funktioniert nur dann wirklich gut, wenn sie nicht irgendwo „versteckt“ bleibt:
          Sie muss sofort dort ankommen, wo sie gebraucht wird. Deshalb werden Bestellungen in der App und per WhatsApp gemeldet, erscheinen direkt in der Bestellliste und werden zusätzlich <strong>auf dem Kassendrucker ausgedruckt</strong>.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          So ist im Restaurant für alle klar, dass eine neue Bestellung eingegangen ist.
          Und der Ausdruck kann die für den Ablauf notwendigen Kopien enthalten: <strong>eine für die Produktionsbereiche</strong>,
          <strong>eine für den Kunden</strong> und <strong>eine für den Fahrer</strong>.
          Das Ergebnis? Weniger Versäumnisse, weniger Verwirrung und pünktlichere Zubereitung. ✅
        </p>
      </div>

      <!-- SEZIONE: Impostazioni intelligenti -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Takeaway: Intelligente Einstellungen, um Stress und Verzögerungen zu vermeiden ⏱️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Der Unterschied zwischen „Takeaway, das funktioniert“ und „Takeaway, das dich auffrisst“ liegt in den Regeln.
          Mit Ristora.app kannst du die Einstellungen praxisnah konfigurieren, damit dein Tag planbar bleibt.
        </p>

        <div class="mt-8 rounded-2xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Abholung und Lieferbestellungen: Zeiten, Uhrzeiten und Verfügbarkeit
          </h3>
          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Zubereitungszeiten</strong>: Du legst eine durchschnittliche Zeit fest und reduzierst Überraschungen.</li>
            <li><strong>Minimale Vorlaufzeit</strong>: Du schützt die Küche vor plötzlichen Spitzen.</li>
            <li><strong>Wochenzeiten</strong>: Du definierst, wann du Bestellungen annimmst und wann nicht (ohne zu improvisieren).</li>
            <li><strong>Außergewöhnliche Schließungen</strong>: Du kannst Abholung, Delivery oder beides vorübergehend deaktivieren – mit klarer Begründung.</li>
          </ul>
        </div>

        <div class="mt-10 rounded-2xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant-Hauslieferungen: Regeln für Kosten und Schwellenwerte (ohne Komplikationen)
          </h3>
          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Mindestbestellwert</strong>: Du filterst wirtschaftlich wenig sinnvolle Bestellungen heraus.</li>
            <li><strong>Verwaltung der Lieferkosten</strong>: Du legst die Delivery-Regeln stimmig fest.</li>
            <li><strong>Schwelle für vergünstigte Lieferung</strong>: Du förderst attraktivere Warenkörbe und optimierst die Touren.</li>
          </ul>
        </div>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Takeaway-Bestelloptimierung</h3>
          <h4 class="font-normal text-sm mb-4">Mit Ristora.app für Abholung kannst du Bestellungen aus verschiedenen Quellen einfach verwalten und den Status der Bestellung korrekt an Team und Kunde kommunizieren.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/takeaway/takeaway-ristorante-ottimizzazione-ordini-ristopilot-infografica.jpg" alt="Infographic about restaurant takeaway order optimization in Ristora.app">
          </div>
      </div>

      <!-- SEZIONE: Pagamenti -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Takeaway: Online oder bei Lieferung bezahlen, ohne Verwirrung 💳🤝
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Einige Kunden möchten sofort bezahlen. Andere bevorzugen die Zahlung bei Lieferung oder Abholung.
          Mit Ristora.app kannst du beide Varianten verwalten: <strong>Online-Zahlung per Karte</strong> oder <strong>Barzahlung</strong>, und wenn du die Bestellung abschließt, kannst du bei Bedarf auch das korrekte Steuerdokument mit dem <a href="/registratore-telematico" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Telematic Cash Register">Telematischen Registrierkasse</a> erzeugen.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In der Praxis: Du entscheidest die Regel, das System passt sich an. ✅
        </p>
      </div>

      <!-- SEZIONE: Operatività con produzione e cassa -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Abholbestellungen: Vom Klick bis zur Küche (und zur Kasse) in einem einzigen Ablauf 🔁
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn eine Bestellung eingeht, muss sie in wenigen Sekunden operativ werden.
          Ristora.app hält den Ablauf geordnet: Das <strong>Restaurant-Takeaway</strong> lebt nicht „außerhalb“ der Verwaltungssoftware,
          sondern innerhalb derselben Logik, mit der du Service, Bereiche und Abrechnung verwaltest.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Flüssigere Produktion</strong>: Die Bestellungen sind ohne zusätzliche Schritte sofort bearbeitbar.</li>
          <li><strong>Besser abgestimmtes Team</strong>: weniger interne Anrufe, weniger „Wer muss was machen?“.</li>
          <li><strong>Echte Kontrolle</strong>: Du weißt immer, was in Bearbeitung ist und was fertig ist.</li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Das ist der Vorteil eines Systems, das für die Gastronomie entwickelt wurde: Es verlangt nicht, dass du deine Gewohnheiten änderst,
          sondern hilft dir, sie schneller und zuverlässiger zu machen.
        </p>
      </div>

      <!-- SEZIONE: Benefici concreti -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Takeaway: Konkrete Vorteile für dich und deine Kunden 🎯
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Ein gut verwalteter <strong>Abhol- und Lieferbestellservice</strong> verbessert das Kundenerlebnis und entlastet die interne Arbeit.
          Wenn die Abläufe klar sind, werden auch Stoßzeiten besser beherrschbar.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant-Abholung: weniger Fehler, mehr Geschwindigkeit
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Weniger manuelle Schritte bedeuten weniger Tippfehler, weniger neu zubereitete Gerichte, weniger Rückerstattungen und weniger Nervosität.
              Die Küche arbeitet mit saubereren Informationen und der Service läuft besser.
            </p>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Takeaway-Bestellungen: mehr Kontrolle über die Zeiten
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Zeiten, Vorlauf und Zubereitungsdauer setzen klare Erwartungen.
              Der Kunde versteht, was ihn erwartet, und du reduzierst unnötige Dringlichkeiten.
            </p>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant-Hauslieferungen: klare Regeln, nachhaltiger Service
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Mindestbestellwert, Lieferkosten und Schwellenwerte sind einfache, aber starke Werkzeuge:
              Sie helfen, den Service im Gleichgewicht zu halten, ohne Zeit und Marge zu „verschenken“.
            </p>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant-Takeaway: ein Kanal, der dir nicht den Tag raubt
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Wenn Takeaway in deine Routine integriert ist, wird es nicht zu einer zusätzlichen Arbeit.
              Es wird zu einem stabilen Service, mit weniger Unterbrechungen und mehr Kontinuität.
            </p>
          </div>
        </div>
      </div>

      <!-- SEZIONE: In sintesi -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Takeaway mit Ristora.app: kurz zusammengefasst
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn du nach einer <strong>Restaurant-Takeaway-Verwaltung</strong> suchst, die wirklich praktikabel ist, lautet das Schlüsselwort Integration:
          ein teilbarer Bestelllink, eine von zu Hause einsehbare digitale Speisekarte, flexible Zahlungen und ein einheitlicher Ablauf mit Produktion und Kasse.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>Du verteilst den <strong>Takeaway-Link</strong> über Website, Social Media, QR-Codes und Kampagnen.</li>
          <li>Der Kunde bestellt von zu Hause, zahlt mit Karte oder bei Lieferung und wählt <strong>Abholung</strong> oder <strong>Delivery</strong>.</li>
          <li>Automatische Benachrichtigungen per <strong>WhatsApp</strong> und <strong>E‑Mail</strong> an Kunde und Restaurant.</li>
          <li>Bestellungen im <strong>KDS</strong> und im <strong>Kassendruck</strong>, damit die Bestellung für das gesamte Team sichtbar ist.</li>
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
              <strong>Takeaway</strong> funktioniert nur dann wirklich gut, wenn es integriert ist: Die Bestellung gelangt in den Ablauf, geht in die Produktion,
              kommt abreitbereit an der Kasse an und erzeugt bei Bedarf auch das korrekte Steuerdokument. Außerdem können diese Kontakte
              zu <strong>wiederkehrenden Kunden</strong> werden (nicht nur „eine Bestellung und weg“). 🛍️⚡
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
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
                  Dieselbe Logik wie beim Takeaway: Die Bestellung gelangt von selbst ins System, ohne Anrufe und ohne Abschreiben.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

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
                  Produktion in Echtzeit: Die Ausgaben kommen im richtigen Bereich an, mit stets sichtbaren Prioritäten und Status.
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
                  Takeaway, Gastraum und Produktion im selben Ablauf: schnellere Einnahmen, weniger Fehler, sofortiger Druck, wenn nötig.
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
                🏛️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Telematische Registrierkasse
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Schließe die Takeaway-Bestellung mit dem korrekten Steuerdokument ab: Bon/Rechnung, nachverfolgbar und bereit für die Einnahmenerfassung.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/kunden-und-marketing"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                💌
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Kundenmanagement &amp; Marketing
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Verwandle Menschen, die von zu Hause bestellen, in reaktivierbare Kontakte: gezielte Kampagnen, Coupons und Kundenbindung (mit klaren Einwilligungen).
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Möchtest du Takeaway in Aktion sehen?</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Fordere eine Demo an und entdecke, wie du <strong>Takeaway</strong>, <strong>Abholung</strong> und <strong>Hauslieferungen</strong>
          mit intelligenten Regeln und einem einfacheren Betriebsablauf einrichtest.
          Die verfügbaren Testversionen sind begrenzt: Wenn du es ausprobieren möchtest, ist jetzt der richtige Moment.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Demo anfordern
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Weniger Chaos, mehr Kontrolle, höhere wahrgenommene Qualität. Und ein Takeaway, das mit dir arbeitet, nicht gegen dich. 😄
        </p>
      </div>

    </div>
  </section>

</div>

@endsection