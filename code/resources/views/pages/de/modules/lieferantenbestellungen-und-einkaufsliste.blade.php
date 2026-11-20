@extends('layouts.landing')

@section('title')
Einkaufsliste für Restaurants: Einkäufe organisieren und Verschwendung reduzieren | Risto Pilot
@endsection

@section('meta_description')
Erstellen und verwalten Sie die Einkaufsliste Ihres Restaurants übersichtlich und gemeinsam. Mit Risto Pilot vermeiden Sie Vergesslichkeit, reduzieren Verschwendung und behalten Einkäufe unter Kontrolle, wodurch Organisation und Küchenabläufe verbessert werden.
@endsection

@section('og_title')
Einkaufsliste für Restaurants: Einkäufe organisieren und Verschwendung reduzieren | Risto Pilot
@endsection

@section('og_description')
Erstellen und verwalten Sie die Einkaufsliste Ihres Restaurants übersichtlich und gemeinsam. Mit Risto Pilot vermeiden Sie Vergesslichkeit, reduzieren Verschwendung und behalten Einkäufe unter Kontrolle, wodurch Organisation und Küchenabläufe verbessert werden.
@endsection

@section('meta_keywords')
einkaufsliste restaurant, digitale einkaufsliste restaurant, verwaltung einkaufsliste restaurant, software einkaufsliste restaurant, app einkaufsliste restaurant, einkaufsmanagement restaurant, organisation einkäufe restaurant, verschwendung reduzieren restaurant, einkaufskontrolle küche restaurant, beschaffung restaurant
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
      background-image: url('{{asset('assets/images/media/modules/pagina-lista-spesa.jpg')}}');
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
                  Einkaufsliste für Restaurants: schnellere Lieferantenbestellungen, nichts wird vergessen
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Jedes Produkt landet im Warenkorb und wird zu einer klaren, nachvollziehbaren Bestellung
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
              Suchen, hinzufügen und senden: Die Bestellung wird automatisch nach Lieferant aufgeteilt und per WhatsApp und E-Mail mit Link und PDF versendet.
              Ergebnis? <strong>Weniger Chaos beim Einkauf, weniger Verschwendung und das Lager besser unter Kontrolle.</strong>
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
                  Einkaufsliste
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Automatische Einkaufsliste für Restaurants
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Entdecke, wie du Lieferantenbestellungen aufgibst, Preise vergleichst und mit Risto Pilot intelligent einkaufst 🛒📦
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Der Einkauf für ein Restaurant bedeutet nicht „nur einkaufen“: Es geht darum, Lieferengpässe zu vermeiden, Verschwendung zu begrenzen, nichts zu vergessen und keine Stunden zwischen Anrufen,
          Nachrichten und verstreuten Preislisten zu verlieren.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Mit der <strong>Verwaltung der Restaurant-Einkaufsliste</strong> von Risto Pilot arbeitest du im Marketplace-Stil: Du suchst Produkte, legst sie in den Warenkorb,
          änderst Mengen im Handumdrehen und <strong>erstellst dann automatisch nach Lieferant aufgeteilte Bestellungen</strong>.
          Jeder Lieferant erhält seine Bestellung klar und nachvollziehbar, und du behältst den Verlauf immer im Blick (auch nützlich in <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken">Statistiken und Berichten</a>).
          Das Ergebnis? Mehr Kontrolle, weniger Vergessenes, weniger Fehler. ✅
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Innovative Restaurant-Einkaufsliste: Produkte von mehreren Lieferanten in einer einzigen Oberfläche</li>
          <li>✅ Innovative Verwaltung von Restaurant-Lieferantenbestellungen: ein Warenkorb → automatisch getrennte Bestellungen pro Lieferant</li>
          <li>✅ Automatische Restaurant-Einkaufsliste: schneller und nachverfolgbarer Bestellversand (mit Status und Updates)</li>
          <li>✅ Lieferantenbestellungen für Restaurants: Preise, MwSt., Maßeinheiten und Mindestbestellmengen immer sichtbar</li>
        </ul>
      </div>

      <!-- PERCHÉ È UTILE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Innovative Restaurant-Einkaufsliste: Warum sie die Art des Einkaufs wirklich verändert 🍽️➡️📦
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn der Einkauf „stückweise“ verwaltet wird (Zettel, WhatsApp, Anrufe, Sprachnachrichten und unterschiedliche Preislisten), passieren immer dieselben Dinge:
          Etwas wird vergessen, von anderem wird zu viel gekauft, Zeit geht verloren und es wird schwierig nachzuvollziehen, was wann bestellt wurde.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Eine <strong>automatische Restaurant-Einkaufsliste</strong> soll keine Magie bewirken: Sie soll den Prozess wiederholbar und kontrollierbar machen.
          Du siehst die Produkte, legst sie in den Warenkorb, bestätigst und erhältst saubere, nachvollziehbare Bestellungen.
          Der Vorteil ist konkret: weniger operativer Stress und mehr Entscheidungen auf Basis von Daten (nicht aus dem Gedächtnis). 😄
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Verwaltung von Restaurant-Lieferantenbestellungen: weniger Verschwendung und weniger Lieferengpässe ✅
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            In der Gastronomie ist „eine Zutat fehlt“ ein enormer versteckter Kostenfaktor. Und „zu viel kaufen“ bedeutet oft Verschwendung.
            Ein digitaler Einkaufs- und Kontrollfluss hilft, Überbestände und Engpässe zu vermeiden, weil klar wird, was du bestellst (und du kannst Muster mit dem <a href="/de/funktionen/ki-assistent" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KI-Assistent">KI-Assistenten</a> erkennen),
            in welcher Menge und bei wem, und weil vor dem Versand alles leichter überprüft und korrigiert werden kann. 📉
          </p>
        </div>
      </div>

      
      <!-- QUALI PRODOTTI PUOI ORDINARE (NUOVO BLOCCO UNITO) -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Innovative Restaurant-Einkaufsliste: Welche Produkte du bestellen kannst (abhängig von deinen Lieferanten) 🧾🚚
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Eine naheliegende Frage ist: „Okay, aber <strong>welche Produkte werde ich</strong> in der Einkaufsliste sehen?“.
          Die Antwort ist ganz konkret: Du siehst die Produkte der <strong>Lieferanten, die du konfiguriert hast</strong> und die <strong>in deine Region liefern können</strong>,
          an den <strong>Liefertagen</strong>, die du mit ihnen festgelegt hast.
          Mit anderen Worten: Die Liste ist kein allgemeiner Katalog, sondern dein <strong>realer Einkauf</strong>, aufgebaut auf deinen Vereinbarungen und deinen Lieferungen.
        </p>

        <div class="mt-8 p-6">

          <div class="mx-auto mt-10 max-w-4xl sm:mt-16">

                    <div class="flex flex-col md:flex-row md:items-center md:gap-8">


                        <!-- Testo -->
                        <div class="md:w-6/12">

                        <h3 class="text-lg font-semibold text-gray-900">
                          Verwaltung von Restaurant-Lieferantenbestellungen: Du konfigurierst Liefergebiete und Liefertage (für sichere Lieferzeiten) 📅✅
                        </h3>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                              Du kannst im System die Konfigurationen deiner Lieferanten eintragen: <strong>belieferten Gebiete</strong> (Region/Provinz oder Zonen)
                              und <strong>Liefertage</strong>. So weißt du beim Einkauf bereits, „wer wohin und wann liefert“, und vor allem kannst du deine Abläufe
                              so organisieren, dass du die Ware zu vorhersehbaren Zeiten erhältst.
                            </p>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                              Außerdem kannst du auch eine grundlegende Regel definieren, um gut zu arbeiten: <strong>bis wann die Bestellung gesendet werden muss</strong>, damit die Lieferung
                              rechtzeitig erfolgt (du kannst dafür auch eine <a href="/de/funktionen/kalender-mit-erinnerungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kalender">Erinnerung im Kalender</a> für dich oder deine Mitarbeitenden anlegen). Genau dieses Detail verhindert Notfälle, Anrufe und „ich brauche es sofort“ in letzter Minute.
                            </p>
                        </div>

                        <!-- Immagine -->
                        <div class="md:w-6/12 flex-none flex flex-col items-center">
                            <!-- Didascalia -->
                            <p class="mb-3 text-sm text-gray-500 text-center">
                                WhatsApp-Nachricht an den Kunden nach dem Service zur Bitte um Teilnahme an einer Umfrage
                            </p>

                            <!-- Immagine -->
                            <img
                                src="/assets/images/media/modules/lista-spesa/ristopilot-calendario-tempi-ordini-consegne-fornitori-lista-spesa.jpg"
                                alt="Automatische WhatsApp-Anfrage zur Kundenumfrage von Risto Pilot"
                                class="w-80 max-w-sm h-auto object-contain"
                            />

                        </div>

                    </div>
                </div>

        </div>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Automatische Restaurant-Einkaufsliste: Du importierst die Preisliste des Lieferanten (CSV oder Excel) und aktualisierst sie einfach 📥📊
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Die bestellbaren Produkte stammen aus den <strong>digitalen Preislisten</strong> deiner Lieferanten.
            Wenn der Lieferant dir eine Preisliste im Format <strong>CSV oder Excel</strong> zur Verfügung stellt, kannst du sie in das System laden und sofort
            Artikel, Maßeinheiten, Mindestmengen und Preise verfügbar machen.
          </p>
          <p class="mt-4 text-base leading-7 text-gray-700">
            Der Vorteil für den Gastronom ist enorm: <strong>kein Abschreiben</strong> und keine „verstreuten“ Preislisten.
            Wenn sich eine Preisliste ändert, aktualisierst du sie schnell und deine Einkaufsliste bleibt an die Realität angepasst.
            Das Ergebnis? Mehr Präzision beim Einkauf und weniger Preis- oder Mengenfehler. ✅
          </p>
        </div>





        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Verwaltung der Restaurant-Einkaufsliste: Warum diese Konfiguration auch für dich sinnvoll ist 🍽️
          </h3>
          <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Du bestellst nur das, was wirklich lieferbar ist</strong> in deiner Region, an den richtigen Tagen.</li>
            <li><strong>Du hast sichere Zeiten</strong>, weil du weißt, bis wann die Bestellung gesendet werden muss, um die Lieferung zu erhalten.</li>
            <li><strong>Du siehst Preise und Bedingungen übersichtlich</strong>, ohne unzählige Dateien oder Chats öffnen zu müssen.</li>
            <li><strong>Du reduzierst Fehler und Vergessenes</strong>: Der Einkauf wird zu einem wiederholbaren Prozess und nicht zu einer Hetzjagd.</li>
          </ul>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Kurz gesagt: Die <strong>innovative Einkaufsliste für Restaurant und Lieferant</strong> funktioniert gut, weil sie auf deinen realen Lieferanten,
          deren Lieferregeln und deren aktualisierbaren Preislisten basiert. Das ist der einfachste Weg, einen „Marketplace-artigen“ Einkauf zu haben,
          aber mit der Logik und Kontrolle eines Gastronomiebetriebs.
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Verwaltung von Lieferantenbestellungen mit der Einkaufsliste von Risto Pilot</h3>
          <h4 class="font-normal text-sm mb-4">Ermögliche deinem Personal Einkäufe, um fehlende Produkte schnell zu beschaffen, informiere Lieferanten automatisch, damit dir nie ein Produkt für dein Restaurant fehlt</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/lista-spesa/lista-della-spesa-ristorante-ristopilot-infografica.jpg">
          </div>
      </div>
      
      <!-- COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Verwaltung der Restaurant-Einkaufsliste: Wie es in der Praxis funktioniert (Warenkorb und Bestellversand) 🛒⚙️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Der Bereich <strong>Lager &gt; Einkauf</strong> ist dafür gedacht, eine einfache Sache zu tun: die Einkaufsliste zu erstellen und in versandfähige Bestellungen umzuwandeln,
          ohne Zeit damit zu verlieren, Produkte abzuschreiben oder Einkäufe manuell für jeden Lieferanten „aufzuteilen“.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Automatische Restaurant-Einkaufsliste: Suche Produkte nach Name oder Lieferant 🔎
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Du siehst eine paginierte Produktliste aus den Preislisten der Lieferanten und kannst nach <strong>Produktname</strong> oder <strong>Lieferant</strong> filtern.
              Du siehst nur Produkte, die <strong>in deine Region geliefert werden können</strong>, sodass du keine Zeit mit Artikeln verlierst, die für dein Gebiet nicht verfügbar sind.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Innovative Einkaufsliste für Restaurant und Lieferant: alle nützlichen Informationen „klar sichtbar“ 🧾
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Für jedes Produkt findest du die Daten, die beim Bestellen wirklich wichtig sind: <strong>Produktname</strong>, <strong>Lieferantenname</strong>,
              <strong>Preis</strong>, <strong>MwSt.</strong>, <strong>Mindestbestellmenge</strong> und <strong>Maßeinheit</strong>.
              Dadurch kannst du Entscheidungen leicht vergleichen und sofort verstehen, ob ein Artikel für deinen Einkauf „Sinn macht“.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Verwaltung der Restaurant-Einkaufsliste: Mit einem Klick in den Warenkorb legen 🛒
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Neben jedem Produkt findest du das Warenkorb-Symbol: Ein Klick und das Produkt landet in der Einkaufsliste.
              Der Warenkorb ist immer zugänglich (Symbol oben rechts), sodass du schnell kontrollieren kannst, was du bereits hinzugefügt hast.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Verwaltung von Restaurant-Lieferantenbestellungen: Mengen ändern oder Produkte in wenigen Sekunden entfernen ✍️
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Im Warenkorb kannst du <strong>Mengen bearbeiten</strong> oder Produkte <strong>entfernen</strong>, ohne Umstände.
              Das ist der Teil, der wirklich Zeit spart: Vor dem Versand kannst du alles in Ruhe anpassen und eine saubere Bestellung senden.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Automatische Lieferantenbestellungen für Restaurants: Bestellversand und automatische Aufteilung nach Lieferant 🚚✅
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Wenn du auf <strong>Bestellung senden</strong> klickst, wird die Einkaufsliste in <strong>separate Bestellungen pro Lieferant</strong> umgewandelt.
              Du arbeitest mit einem einzigen Warenkorb, aber jeder Großhändler erhält die für ihn bestimmte Bestellung: mehr Klarheit für alle, weniger Fehler und weniger Hin und Her.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              Außerdem erhält jeder Lieferant automatisch:
              <strong>eine WhatsApp-Nachricht</strong> an die für Bestellungen vorgesehene Nummer und <strong>eine E-Mail</strong> an die konfigurierte Adresse für eingehende Bestellungen,
              mit dem <strong>direkten Link</strong> zur Bestellseite auf Risto Pilot.
            </p>
          </div>
          

          <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Innovative Verwaltung von Restaurant-Lieferantenbestellungen: klare Bestellseite und als PDF herunterladbar 📄
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Die Bestellseite aus Sicht des Lieferanten enthält: <strong>Datum und Uhrzeit</strong>, <strong>Produktliste</strong> und einen Link zum
              <strong>Herunterladen oder Drucken der Bestellung als PDF</strong>. Das macht alles sauberer: weniger Anrufe, weniger „schickst du sie mir nochmal?“, mehr Effizienz.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Verwaltung von Restaurant-Lieferantenbestellungen: interaktiver Bestellstatus (in Vorbereitung, versendet) 🔄📩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Der Lieferant kann über Schaltflächen mit dem Restaurant interagieren, um den Bestellstatus zu aktualisieren
              (z. B. <strong>In Vorbereitung</strong>, <strong>Versendet</strong>). Jede Statusänderung sendet automatisch eine Mitteilung an den Gastronom,
              sodass du jederzeit weißt, wie weit die Lieferung ist, ohne jemandem hinterherzulaufen.
            </p>
          </div>
        </div>
      </div>

      
      <!-- SCARICO MERCE E PROBLEMI CONSEGNA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Verwaltung der Restaurant-Einkaufsliste: Wareneingang und Meldung von Problemen (fehlend oder beschädigt) 🧾🛡️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Wenn die Ware ankommt, geht es nicht nur darum, sie „anzunehmen“: Es geht darum, sie <strong>korrekt zu erfassen</strong> und eventuelle Probleme
          zu dokumentieren, ohne Zeit zu verlieren und ohne Diskussionen „aus dem Gedächtnis“.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Innovative Verwaltung von Restaurant-Lieferantenbestellungen: Erfassung mit sofortiger Meldung an den Lieferanten ✅
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Beim Wareneingang kann der Gastronom Produkte als <strong>fehlend</strong> oder <strong>beschädigt</strong> markieren (und allgemein Unregelmäßigkeiten melden).
            Dadurch wird der Status des Wareneingangs automatisch aktualisiert und dem Lieferanten mitgeteilt, was nicht in Ordnung war.
          </p>
          <p class="mt-4 text-base leading-7 text-gray-700">
            Auch hier bleibt der Ablauf „nachvollziehbar“: Der Lieferant erhält das Update per <strong>WhatsApp</strong> und <strong>E-Mail</strong> und kann die Details
            sofort sehen, wodurch Leerlaufzeiten und Missverständnisse reduziert werden.
          </p>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In der Praxis bedeutet das: Du kontrollierst wirklich die eingehende Ware, der Lieferant hat sofortige Sichtbarkeit auf mögliche Probleme,
          und alles bleibt dokumentiert. Das ist ein kleiner, aber wichtiger Unterschied – besonders dann, wenn der Service nicht warten kann.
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
              Die <strong>Intelligente Einkaufsliste</strong> wird erst dann wirklich „automatisch“, wenn sie mit den Kennzahlen des Betriebs,
              dem Verkaufsfluss und operativen Erinnerungen verknüpft ist: So bestellst du besser nach, verschwendest weniger und vergisst nichts.
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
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
                  Analysiere Verbräuche und Trends: Verstehe, was wirklich läuft und wann sich eine Nachbestellung lohnt, ohne nach Gefühl zu handeln.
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
                  Von den tatsächlichen Verkäufen zu den Einkäufen: Die Bestellungen „erzählen“, was du verbrauchst, und helfen dir, präziser nachzubestellen.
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
                  Frage „Was soll ich nachbestellen?“ und „Was steigt im Verbrauch?“: Die KI fasst Daten zusammen und schlägt schnelle, verständliche und nützliche Maßnahmen vor.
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
                🗓️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Kalender mit Erinnerungen (Nachbestellfristen / operative Aufgaben)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Du legst Fristen und wiederkehrende Aufgaben fest: Bestelle zum richtigen Zeitpunkt nach und verpasse nie wieder eine wichtige operative Aufgabe.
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
          Innovative Verwaltung von Restaurant-Lieferantenbestellungen: Jetzt testen (begrenzte Testversionen) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Möchtest du live sehen, wie die <strong>automatische Restaurant-Einkaufsliste</strong> mit Preislistenimport (CSV/Excel), nach Lieferant geteilten Bestellungen,
          WhatsApp-/E-Mail-Benachrichtigungen, Bestellstatus und Wareneingang mit Problemhinweisen funktioniert?
          <strong>Teste die Suite jetzt</strong>: Die verfügbaren Testversionen sind begrenzt.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
             class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Demo anfordern
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Weniger Zeit, um Lieferanten hinterherzulaufen. Mehr Kontrolle über den Einkauf. Mehr Ruhe in der Küche. 🍽️
        </p>
      </div>

    </div>
  </section>

</div>

@endsection