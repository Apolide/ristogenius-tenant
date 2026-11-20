@extends('layouts.landing')

@section('title')
Restaurant-Geschenkkarten: Vorauszahlungen und wiederkehrende Kunden | Risto Pilot
@endsection

@section('meta_description')
Aktivieren Sie Geschenkkarten für Ihr Restaurant mit Risto Pilot: Verkaufen Sie sie online oder an der Kasse, erhalten Sie sofort Zahlungen und bringen Sie neue Gäste an Ihre Tische. Einfache Guthabenverwaltung, reibungslose Nutzung an der Kasse und mehr Reservierungen im Laufe der Zeit.
@endsection

@section('og_title')
Restaurant-Geschenkkarten: Vorauszahlungen und wiederkehrende Kunden | Risto Pilot
@endsection

@section('og_description')
Mit den Risto Pilot Geschenkkarten verwandeln Sie ein Geschenk in einen sicheren Besuch in Ihrem Restaurant. Verkauf online oder an der Kasse, Guthaben stets nachvollziehbar und mehr Gäste, die bereit sind auszugeben und wiederzukommen.
@endsection

@section('meta_keywords')
restaurant geschenkkarten, restaurant geschenkgutscheine, digitale restaurant geschenkkarten, vorauszahlungen restaurant, kundenbindung restaurant, geschenkkarten software restaurant, digitale geschenkgutscheine restaurants, geschenkkarten verwaltung restaurant, restaurant marketing, restaurant reservierungen steigern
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
      background-image: url('{{asset('assets/images/media/modules/pagina-gift-card-ristorante.jpg')}}');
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
                  Restaurant-Gift-Card: Vorauszahlungen und mehr wiederkehrende Gäste
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Verwandeln Sie ein Geschenk in einen sicheren Besuch in Ihrem Restaurant
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Der Kunde kauft die Gift Card online oder an der Kasse, verschenkt sie in wenigen Sekunden, und der Empfänger kann sie verwenden, wann immer er möchte. Sie erhalten das Geld sofort, behalten das Guthaben im Verwaltungssystem im Blick und steigern zukünftige Reservierungen. Das Ergebnis? Mehr Cashflow, mehr besetzte Tische und Gäste, die bereits bereit sind, Geld auszugeben.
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

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
         Geschenkgutschein
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Steigere den Umsatz und gewinne neue Kunden mit der elektronischen Gift Card für dein Lokal 🎁📲
        </h2>   

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Die <strong>geschenkgutschein</strong> ist eine dieser einfachen Ideen, die, wenn sie gut umgesetzt werden, zu
          einem Motor für Einnahmen und Mundpropaganda werden. 
          Sie ist kein „abstraktes Marketing“: Sie ist ein Geschenkgutschein, der über <strong>WhatsApp</strong> verschickt wird ... und noch wirksamer wird, wenn du ihn mit <a href="/de/funktionen/kunden-und-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kundenverwaltung & Marketing">automatischem Kundenmarketing</a> verbindest.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Mit RistoPilot erstellst du eine <strong>elektronische Gift Card</strong>, die neue Gäste bringt, frühzeitig Liquidität schafft und dir hilft,
          dein Lokal zu den richtigen Zeiten zu füllen, ohne zwischen Screenshots, verstreuten Codes und „ich leite es dir weiter, wenn ich es finde“ verrückt zu werden.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
          <span class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 ring-1 ring-indigo-600/10">
            ✅ Automatischer Versand per WhatsApp
          </span>
          <span class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 ring-1 ring-indigo-600/10">
            ✅ Gutschein-Link immer verfügbar
          </span>
          <span class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 ring-1 ring-indigo-600/10">
            ✅ Verwaltung und Nachverfolgung im System
          </span>
        </div>
      </div>

      <!-- PERCHÉ FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Gift-Card: Warum sie wirklich funktioniert (auch wenn du gerade kein „Marketing machst“) 💡
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Die <strong>Gift Card für Restaurants</strong> hat eine Superkraft: Sie verwandelt einen Anlass (Geburtstag, Jahrestag,
          Dankeschön, Firmengeschenk) in einen echten Besuch in deinem Lokal. Und das mit einem praktischen Vorteil:
          <strong>die Einnahme kommt zuerst</strong>, während der Besuch später erfolgt (und der steuerliche Teil mit dem <a href="/registratore-telematico" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Telematische Registrierkasse">Telematischen Kassensystem</a> ordentlich bleibt).
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Frühzeitige Einnahmen</strong>: Die Gift Card wird heute gekauft (online oder an der <a href="/de/funktionen/bestellungen-und-kassensystem" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Bestellungen und Kasse">Kasse</a>), der Konsum erfolgt, wenn der Kunde zu dir kommt.</li>
          <li><strong>Neue Kunden</strong>: Oft ist die beschenkte Person ein Gast, der dich noch nicht kennt.</li>
          <li><strong>„Automatische“ Mundpropaganda</strong>: Wer die Gift Card verschenkt, empfiehlt dein Restaurant bereits weiter.</li>
          <li><strong>Weniger Reibung</strong>: Alles digital, alles nachvollziehbar, keine manuelle Verwaltung von Codes und Nachrichten.</li>
        </ul>
      </div>

      <!-- COME SI CREA E SI DIFFONDE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Gift-Card: Wie sie erstellt wird und wie sie verbreitet wird (Link und QR-Code) 🔗📌
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Die <strong>Restaurant-Gift-Card</strong> ist dafür gemacht, auf die natürlichste Weise geteilt zu werden: über einen
          <strong>Link</strong> oder einen <strong>QR-Code</strong>. Der Kunde findet sie dort, wo er dich ohnehin schon sucht:
          Website, Social Media, gedruckte Materialien im Lokal (Platzsets, Fensteraufkleber, Speisekarten, Karten an der Theke).
        </p>

        <div class="mt-10 rounded-2xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant-Gift-Card: Wo du sie platzieren solltest, um mehr zu verkaufen 📣
          </h3>
          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li>Instagram-Bio + Story-Highlights (mit „Verschenke ein Abendessen“).</li>
            <li>Restaurant-Website (Header oder Footer + eigene Seite).</li>
            <li>Google: Link im Profil und in Beiträgen (wenn du Mitteilungen veröffentlichst).</li>
            <li>Im Gastraum: QR-Code auf Tischen, an der Kasse, auf Speisekarten und Druckmaterialien.</li>
          </ul>
        </div>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Elektronische Gift Card von Risto Pilot</h3>
          <h4 class="font-normal text-sm mb-4">Die elektronische Gift Card kann direkt von Kunden gekauft und bezahlt werden: Du kassierst sofort und gewinnst später neue Kunden.</h4>
          <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/gift-card/gift-card-ristorante-infografica-flow-ristopilot.jpg" alt="Ablauf-Infografik der Restaurant-Gift-Card von Risto Pilot">
          </div>
      </div> 

      <!-- ESPERIENZA CLIENTE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Gift-Card: Was nach dem Kauf passiert (Kundenerlebnis) 📲✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Nach dem Kauf muss die <strong>elektronische Gift Card</strong> klar und „ablenkungssicher“ sein.
          Deshalb sendet RistoPilot automatisch die wichtigsten Mitteilungen per WhatsApp:
          <strong>Bestätigung</strong>, <strong>Gutschein bereit</strong>, <strong>jederzeit wieder abrufbarer Link</strong>.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div class="rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant-Gift-Card: Versand an Absender und Empfänger per WhatsApp 💬📩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Die Person, die das Geschenk erhält, bekommt eine personalisierte Nachricht mit dem <strong>digitalen Gutschein</strong>
              und einem <strong>Link</strong>, um alle Details zu sehen: Restaurant, Wert, Gutscheinstatus und Verwendung.
              Kein „Hast du es mir geschickt?“ mehr: Es ist schon da, sofort bereit.
            </p>
          </div>

          <div class="rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant-Gift-Card: Versand auch an den Absender per WhatsApp (den Käufer) 🔁
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Auch der Kunde, der kauft, erhält dasselbe Erlebnis wie der Empfänger: dieselbe WhatsApp-Nachricht, derselbe Link,
              dieselbe Klarheit. So weiß er genau, was er verschenkt hat, und kann den Gutschein bei Bedarf wieder aufrufen.
            </p>
          </div>
        </div>
      </div>

      <!-- UTILIZZO IN LOCALE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Gift-Card: Wie sie im Lokal verwendet wird (ohne Chaos an der Kasse) 🍽️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn der Empfänger in dein Restaurant kommt, muss die <strong>Gift Card für Restaurants</strong>
          leicht zu überprüfen und korrekt abzuschließen sein. In der RistoPilot-Verwaltung wird die Gift Card nachverfolgt,
          mit Status und Details, sodass du immer weißt, ob sie verfügbar oder bereits verwendet ist.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Schnelle Überprüfung</strong>: Du findest die Gift Card per Code oder Kontakt (Name/Telefon).</li>
          <li><strong>Klarer Status</strong>: „einzulösen“, „bereits verwendet“ oder vollständige Liste zur Kontrolle.</li>
          <li><strong>Geordnete Verwaltung</strong>: Bei der Verwendung kannst du die Gift Card nachvollziehbar abschließen/stornieren.</li>
        </ul>
      </div>

      <!-- PANNELLO RISTORATORE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Gift-Card: Was der Gastronom in der Verwaltung sieht (volle Kontrolle) 🧩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In der Verwaltung hast du einen eigenen Bereich für <strong>Restaurant-Gift-Cards</strong> mit einer einfachen Logik:
          schnell finden, Status verstehen, Verwendung ohne Mehrdeutigkeit verwalten. Das ist der Unterschied zwischen einem „netten“
          System und einem, das wirklich einsatzfähig ist.
        </p>

        <div class="mt-10 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurant-Gift-Card: Praktische Werkzeuge, die du jede Woche nutzen wirst 🧰
          </h3>

          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Suche</strong> nach Code, Telefonnummer oder Name (wenn du im Service bist und wenig Zeit hast).</li>
            <li><strong>Filter</strong>, um zuerst die „einzulösenden“ oder bereits eingelösten Karten zu sehen.</li>
            <li><strong>Vollständige Details</strong> mit Absender, Empfänger, Status und Verlauf.</li>
            <li><strong>Schnellaktionen</strong> zur Verwaltung von Einlösung/Stornierung, wenn der Kunde erscheint.</li>
          </ul>
        </div>
      </div>

      <!-- COME METTERLA A TERRA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Gift-Card: Wie du sie einsetzt, um „schwache“ Tage stressfrei zu füllen 📅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Die <strong>Restaurant-Gift-Card</strong> ist nicht nur ein „Geschenk“. Sie ist auch eine smarte Möglichkeit, Rückkehrgewohnheiten zu schaffen: Wer einen Gutschein erhält, reserviert oft zu bestimmten Terminen (Wochenenden, Jahrestage, Feiertage), wodurch zukünftige Reservierungen steigen, die mit der <a href="/de/funktionen/reservierungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Reservierungsverwaltung">Reservierungsverwaltung</a> verwaltet werden.
          Und du kannst sie dann bewerben, wenn du mehr Nachfrage brauchst: vor Feiertagen, am Monatsende oder wenn du Reservierungen in einer weniger ausgelasteten Zeit steigern willst (mit Hilfe von <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken">Statistiken</a> – Berichte und Diagramme), um zu verstehen, welche Tage und Uhrzeiten du pushen solltest.
        </p>

        <div class="mt-8 rounded-2xl border border-indigo-200 bg-indigo-50 p-6">
          <p class="text-base leading-7 text-gray-800">
            💡 Praktischer Tipp: Bewirb die Gift Card mit einer einfachen Botschaft wie
            <strong>„Verschenke hier ein Abendessen“</strong> und mache den Link immer zugänglich (Social-Bio + Website + QR-Code an der Kasse).
            Je leichter sie zu kaufen ist, desto häufiger wird sie ausgewählt.
          </p>
        </div>
      </div>

      <!-- IN SINTESI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurant-Gift-Card: Zusammengefasst – was du mit RistoPilot bekommst ✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn du eine <strong>Restaurant-Gift-Card</strong> willst, die nicht nur „ein Gutschein“ ist, sondern ein echtes Wachstumsinstrument,
          dann macht hier die Integration den Unterschied: automatische Nachrichten, abrufbare Links, verfolgte Status und klare Verwaltung.
          Das Ergebnis: <strong>mehr Verkäufe</strong>, <strong>mehr neue Kunden</strong> und <strong>weniger operatives Chaos</strong>.
        </p>
      </div>

      <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
          <div>
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
              Verwandte Module 🔗
            </h2>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Die <strong>Gift Card</strong> entfaltet ihr volles Potenzial, wenn sie mit den Modulen verbunden ist, die Guthaben in einen echten Besuch verwandeln:
              Einnahmen, Reservierungen, wiederkehrende Kunden und Analysen. Praktisch bedeutet das: ein einziger Ablauf
              <strong>Gift Card → Guthaben → Besuch → Rechnung</strong>, ohne manuelle Zwischenschritte. 🎁✅
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/de/funktionen/bestellungen-und-kassensystem" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                💳
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Bestellungen und Kasse
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Einfache Einlösung: Du wendest das Gift-Card-Guthaben direkt auf die Rechnung an und behältst alles im Kassenfluss nachvollziehbar, ohne manuelle „Umwege“.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/reservierungen" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📅
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Reservierungsverwaltung
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Verwandle das Geschenk in einen garantierten Besuch: Der Kunde reserviert in wenigen Sekunden, und du füllst nützliche Zeitfenster mit Bestätigungen und Erinnerungen.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/kunden-und-marketing" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🎯
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Kundenverwaltung &amp; Marketing
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Du erhöhst Einlösungen und Rückkehrer: Kampagnen, Gutscheine und gezielte Kommunikation sorgen dafür, dass die Gift Card genutzt wird und der Kunde zurückkommt.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/statistiken" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📈
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Statistiken (Berichte und Diagramme)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Sofortige Kontrolle: verkauft vs. eingelöst, Nutzung, effektivste Zeitfenster und Auswirkungen auf Reservierungen und Rückkehrer.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>
          </div>
        </div>
      </div>

      <!-- CTA -->
      <div class="mx-auto pb-6 mt-10 max-w-3xl text-center sm:mt-20">
        <h3 class="text-xl font-semibold text-gray-900">✅ Probiere die elektronische Gift Card in einer Demo aus</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Möchtest du live sehen, wie sie erstellt, über WhatsApp versendet und an der Kasse verwaltet wird?
          Teste die Suite: Die verfügbaren Testversionen sind begrenzt.
        </p>
        <div class="mt-6">
          <a
            href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600"
          >
            Demo anfordern
          </a>
        </div>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Bringe in dein Restaurant ein Geschenk, das die Kunden glücklich macht … und auch Ordnung in deine Arbeit bringt. 🎁
        </p>
      </div>

    </div>
  </section>


</div>

@endsection