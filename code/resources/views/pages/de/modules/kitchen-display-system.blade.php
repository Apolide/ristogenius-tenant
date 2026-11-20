@extends('layouts.landing')

@section('title')
Restaurant-KDS: Küchenbestellungen auf dem Bildschirm, unter Kontrolle | Ristora.app
@endsection

@section('meta_description')
Digitalisieren Sie Ihre Küche mit dem Ristora.app KDS: Bestellungen erscheinen live auf dem Bildschirm, mit klaren Prioritäten und weniger Fehlern. Besserer Service und eine reibungslosere Kommunikation zwischen Service und Küche bei kürzeren Wartezeiten.
@endsection

@section('og_title')
Restaurant-KDS: Küchenbestellungen auf dem Bildschirm, unter Kontrolle | Ristora.app
@endsection

@section('og_description')
Digitalisieren Sie Ihre Küche mit dem Ristora.app KDS: Bestellungen erscheinen live auf dem Bildschirm, mit klaren Prioritäten und weniger Fehlern. Besserer Service und eine reibungslosere Kommunikation zwischen Service und Küche bei kürzeren Wartezeiten.
@endsection

@section('meta_keywords')
restaurant kds, kds für restaurants, kitchen display system restaurant, küchenmonitor restaurant, küchenbestellungen bildschirm, küchen bestellanzeige, kds software restaurant, digitale küchenbestellungen, küchenbestellmanagement restaurant, kommunikation zwischen service und küche verbessern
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
      background-image: url('{{asset('assets/images/media/modules/pagina-kds-ristoranti.jpg')}}');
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
                  KDS für Restaurants: Bestellungen in Echtzeit, besser koordinierte Bereiche
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Jeder Gang wird zu einem nachverfolgbaren Arbeitsablauf in Küche, Pizzeria und Bar
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Die Bestellungen der Kellner (und die Bestellungen der Kunden) erscheinen sofort im KDS, durchlaufen Status bis zu „bereit“ und bleiben mit Service und Kasse synchronisiert. Das Ergebnis? Weniger Fehler, weniger Zurufe am Pass und schnellerer Service.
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
                kitchen display system
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          KDS für Restaurants
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          So senden Sie Bestellungen in Echtzeit an die Bereiche Ihres Restaurants (Küche, Pizzeria, Bar) mit Ristora.app 🍽️⚡
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Wenn sich Bestellungen heute zwischen Papier, Zurufen am Pass und ständigem Hin- und Herlaufen „verlieren“, gibt es einen einfacheren Weg:
          ein <strong>KDS-Display für Restaurants</strong> (Kitchen Display System), das die Gänge in Echtzeit empfängt und sie
          nach Bearbeitungsstatus organisiert.
        </p>
        <p class="mt-4 text-lg leading-8 text-gray-700">
          Mit dem <strong>KDS für Restaurantbereiche</strong> von Ristora.app kommunizieren Küche und Service besser: Die Bereiche sehen,
          was zu tun ist, wann es zu tun ist und was bereits fertig ist. Und Sie haben mehr Kontrolle, weniger Verwirrung und einen reibungsloseren Service. ✅
        </p>
      </div>

      <!-- SEZIONE: COS'È UN KDS -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS für Restaurants: Was ist ein Kitchen Display System (einfach erklärt) 👨‍🍳🖥️
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Ein KDS ist ein <strong>Bildschirm im jeweiligen Bereich</strong>, der Bestellungen aus dem Verwaltungssystem empfängt (Bestellungen der Kellner und, falls aktiviert, auch <a href="/de/funktionen/kundenbestellungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Bestellungen von Kunden">Bestellungen von Kunden</a>) und sie klar, aktuell und „einsatzbereit“ anzeigt.
        </p>
        <p class="mt-4 text-base leading-7 text-gray-700">
          In der Praxis ersetzt es (oder ergänzt) Papierbons: keine schwer lesbare Handschrift, keine verlorenen Zettel,
          weniger Vergessenes. Der Bereich sieht die Anforderungen, übernimmt sie und führt sie bis zu „fertig“ weiter.
        </p>
        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Ordnung und Priorität</strong>: Die Gänge überschneiden sich nicht „mündlich“.</li>
          <li><strong>Weniger Fehler</strong>: Zutaten, Notizen und Änderungen bleiben nachvollziehbar.</li>
          <li><strong>Besser kontrollierbare Zeiten</strong>: Sie sehen, wo sich Staus bilden und was den Service verlangsamt (und messen es in den <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken und Berichte">Statistiken und Berichten</a>).</li>
        </ul>
      </div>

      <!-- SEZIONE: COME FUNZIONA IN RISTOPILOT -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS für Restaurantbereiche: So funktioniert der Bestellfluss → Produktion (in Ristora.app) 🔁
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Der Ablauf ist linear und vor allem wiederholbar (und genau das macht einen Service auch an vollen Abenden „stabil“):
          Der Kellner erfasst die Bestellung, entscheidet, wann der Gang an die Produktion gesendet wird, und der Bereich erhält ihn sofort im KDS.
          An Stoßzeiten (oder wenn <a href="/de/funktionen/takeaway-bestellungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Takeaway">Takeaway</a> aktiv ist) hilft Ihnen das KDS, die Produktion geordnet zu halten.
        </p>
        <ol class="mt-6 list-decimal space-y-2 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Sie erfassen die Gerichte in der Bestellung</strong> (auch für verschiedene Gänge: 1., 2. usw.).
          </li>
          <li>
            <strong>Sie senden den Gang an den Bereich</strong>, wenn die Zubereitung starten soll (nicht „irgendwie“, sondern methodisch).
          </li>
          <li>
            <strong>Der Bereich sieht die Anfrage im KDS</strong> und bearbeitet sie mit klaren Bearbeitungsstatus weiter.
          </li>
          <li>
            <strong>Service und Kasse bleiben abgestimmt</strong>, weil der Status der Zubereitung in Echtzeit geteilt wird... der Service sieht den Status und koordiniert sich auch über die <a href="/de/funktionen/tisch-und-raumverwaltung" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Tisch- und Saalverwaltung">Tisch- und Saalverwaltung</a> besser.
          </li>
        </ol>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn Sie auch <strong>Bestellungen der Kunden am Tisch</strong> aktivieren, ändert sich das Prinzip nicht: Die Bestellung geht ins Verwaltungssystem
          und erreicht dieselben Bereiche. Ergebnis: weniger manuelle Schritte und weniger „doppelte Abschriften“. 📲
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Kitchen Display System für Ihr Restaurant</h3>
          <h4 class="font-normal text-sm mb-4">Bestellungen und Kundenbestellungen gelangen direkt in den Produktionsbereich (die Bestellungen der Kellner und die Bestellungen der Kunden kommen aus dem Ablauf von <a href="/de/funktionen/bestellungen-und-kassensystem" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Bestellungen und Kasse">Bestellungen und Kasse</a> und landen sofort im KDS.), wodurch die Abläufe schlanker werden und das Personal weniger Zeit verschwendet</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/kds-ristorante/kds-ristorante-ristopilot-infografica.jpg" alt="Infografik zum Restaurant-KDS von Ristora.app">
          </div>
      </div> 

      <!-- SEZIONE: STATI KDS -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS-Display für Restaurants: Klare Bearbeitungsstatus (von „Zu erledigen“ bis „Serviert“) ✅⏱️
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Das KDS macht auf einen Blick sichtbar, was im Bereich passiert. Keine Interpretation: Jedes Gericht befindet sich in einem
          klaren Status und kann mit einer einfachen Aktion weitergeschaltet werden.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">Zu erledigen</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              Hier kommt an, was gerade in die Produktion gegangen ist. Es ist die saubere „Warteschlange“ des Bereichs: Wer übernimmt, weiß, womit begonnen werden muss.
            </p>
          </div>
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">In Zubereitung</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              Wenn ein Gericht in Bearbeitung ist, macht der Status das sofort sichtbar. Der Service versteht, dass es nicht stillsteht: Es ist „in Arbeit“.
            </p>
          </div>
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">Fertig</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              Wenn es fertig ist, braucht es keine Zurufe: Der Service sieht, dass er es holen kann. Und der Pass wird geordneter.
            </p>
          </div>
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">Serviert</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              Sie schließen den Zyklus: Was ausgeliefert wurde, bleibt nicht „offen hängen“. Weniger Chaos, mehr operative Klarheit.
            </p>
          </div>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Dieser Ansatz ist nicht nur bequem: Er ist ein konkreter Weg, <strong>Fehler zu reduzieren</strong>, die Kommunikation
          zwischen Service und Produktion zu verbessern und den Ablauf des Services flüssiger zu machen. 🎯
        </p>
      </div>
      
      <!-- SEZIONE: REPARTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS für Restaurantbereiche: Ein KDS für Küche, Pizzeria und Bar (jeder sieht, was er tun muss) 🍕🍸
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          In Lokalen mit mehreren Bereichen besteht immer dasselbe Risiko: „Alles kommt bei allen an“ und niemand weiß, was wirklich für ihn bestimmt ist.
          Mit Ristora.app können Sie <strong>separate KDS für Restaurantbereiche</strong> haben: Jeder Bereich erhält seine eigenen Gänge,
          mit Kontext (Tisch/Saal) und Zeiten.
        </p>
        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Küche</strong>: Vorspeisen, Hauptgerichte, Beilagen usw.</li>
          <li><strong>Pizzeria</strong>: Eigener Ablauf, ohne die Prioritäten der Küche zu „vermischen“.</li>
          <li><strong>Bar</strong>: Getränke und schnelle Zubereitungen mit sofortiger Sichtbarkeit.</li>
        </ul>
      </div>

      <!-- SEZIONE: BENEFICI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS für Restaurants: Praktische Vorteile, die man schon in den ersten Wochen spürt 🚀
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Es geht nicht darum, „einen Bildschirm zu haben“. Es geht darum, Service und Produktion mit einem einzigen Ablauf besser arbeiten zu lassen.
          Und die Vorteile sind sehr konkret:
        </p>
        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Weniger Fehler und Wiederholungen</strong>: keine neu geschriebenen Bestellungen, kein „ich dachte, es wäre...“</li>
          <li><strong>Schnellerer Service</strong>: weniger manuelle Schritte und weniger unnötige Wartezeiten.</li>
          <li><strong>Echte Abstimmung</strong>: Der Service sieht den Status und steuert Zeiten und Kommunikation mit dem Gast besser.</li>
          <li><strong>Mehr Kontrolle</strong>: Zeiten und Status helfen zu verstehen, wo Engpässe entstehen.</li>
          <li><strong>Entspanntere Bereiche</strong>: weniger Chaos = mehr Qualität und mehr Konstanz im Service.</li>
        </ul>
      </div>

      <!-- SEZIONE: KDS + STAMPANTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS-Display für Restaurants: KDS oder Drucker? Die kluge Antwort ist „es kommt darauf an“ (und oft „beides“) 🖨️🖥️
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          In einigen Bereichen kann ein Drucker weiterhin sinnvoll sein (zum Beispiel wegen Arbeitsrhythmus, Gewohnheiten oder Layout).
          In anderen ist das KDS ein echter Fortschritt, weil es alles sichtbar macht und das operative Rauschen reduziert.
        </p>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Die Stärke liegt in der Flexibilität: Sie können dort einen stärker „digitalen“ Ablauf einrichten, wo Geschwindigkeit und Nachverfolgbarkeit wichtig sind,
          und Druckunterstützung dort beibehalten, wo sie wirklich nützlich ist. So erzwingen Sie keine radikale Veränderung: Sie steuern sie. ✅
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
              Das <strong>KDS</strong> entfaltet sein volles Potenzial, wenn es mit den Eingabepunkten der Bestellungen verbunden ist:
              Kellnerbestellungen, Kundenbestellungen und Takeaway. So arbeitet die Produktion mit einem einzigen,
              stets aktualisierten Ablauf und ohne „mündliche Übergaben“. 🍳⚡
            </p>
          </div>

          <!-- 3 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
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
                  Die Gänge starten aus den Bestellungen und werden zur Produktion: alles nachverfolgbar, synchronisiert und auch für den Abschluss an der Kasse bereit.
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
                  Bestellungen vom Tisch gehen wie eine reguläre Bestellung in den Ablauf ein: Sie gelangen ohne Zwischenhändler und ohne Übertragungsfehler in den richtigen Bereich.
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
                  Bestellungen von zu Hause → Produktion und Druck/KDS: Sie verwalten Zeiten, Prioritäten und Zubereitung, ohne die Kontrolle über den Ablauf zu verlieren.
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Möchten Sie das KDS in Ihrem realen Ablauf in Aktion sehen?</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Wir zeigen Ihnen, wie Bestellungen in die Bereiche gelangen, wie Status weitergeschaltet werden und wie Service und Produktion synchron bleiben.
        </p>
        <p class="mt-4 text-base leading-7 text-gray-700">
          <strong>Gut gemeinter Tipp:</strong> Testen Sie die Suite jetzt. Die verfügbaren Testversionen sind begrenzt und werden in der Reihenfolge der Anfragen vergeben. ⏳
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