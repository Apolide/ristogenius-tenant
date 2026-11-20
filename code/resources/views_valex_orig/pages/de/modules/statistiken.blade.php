@extends('layouts.landing')

@section('title')
Restaurant-Statistiken: Reservierungen, Kunden, Umsätze, Marketing | Risto Pilot
@endsection

@section('meta_description')
Überwachen Sie die Entwicklung Ihres Restaurants mit klaren Statistiken: Reservierungen, Kunden, Performance, Marketing und Trends nach Tag und Zeitfenster. Mit Risto Pilot verwandeln Sie Daten in bessere Entscheidungen und ein profitableres Management.
@endsection

@section('og_title')
Restaurant-Statistiken: Reservierungen, Kunden, Umsätze, Marketing | Risto Pilot
@endsection

@section('og_description')
Überwachen Sie die Entwicklung Ihres Restaurants mit klaren Statistiken: Reservierungen, Kunden, Performance, Marketing und Trends nach Tag und Zeitfenster. Mit Risto Pilot verwandeln Sie Daten in bessere Entscheidungen und ein profitableres Management.
@endsection

@section('meta_keywords')
restaurant statistiken, restaurant berichte, verkaufsanalyse restaurant, restaurant dashboard, statistik restaurant software, restaurant umsätze, meistverkaufte gerichte restaurant, verkaufstrends restaurant, performance kontrolle restaurant, restaurant margen optimieren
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
            background-image: url('{{asset('assets/images/media/modules/pagina-statistiche.jpg')}}');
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
                                    Verwalte Räume und Tische schnell und intuitiv von jedem Gerät aus
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Restaurant-Statistiken: mehr Kontrolle, weniger Entscheidungen „nach Gefühl“
                            </p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                Reservierungen, Kunden, Performance und Marketing laufen in einem einzigen Dashboard in der App zusammen: Wähle den Zeitraum und lies die Entwicklung in wenigen Sekunden. Das Ergebnis? Du verbesserst dich Schicht für Schicht, füllst leere Zeitfenster besser und triffst sicherere Entscheidungen.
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
                        Statistiken
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Restaurant-Statistiken
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Analysiere Berichte, Kennzahlen und Grafiken in einem einzigen Dashboard mit Risto Pilot 📊
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Wenn du ein Restaurant führst, weißt du bereits, dass „nach Gefühl zu handeln“ teuer ist: eine unterbesetzte Schicht, ein
                    voller Gastraum zum falschen Zeitpunkt, ein schwacher Tag, den man mit einer gezielten Kampagne füllen könnte (siehe <a href="/de/funktionen/kunden-und-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kundenverwaltung & Marketing">Kundenverwaltung & Marketing</a>).
                    Mit der <strong>Restaurant-Analytik</strong> von Risto Pilot hast du klare <strong>Statistiken und Berichte</strong>,
                    die du mit wenigen Klicks direkt in der App einsehen kannst.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Die Logik ist einfach: Du wählst die <strong>Kennzahl</strong> (Reservierungen, Kunden, Performance, Marketing),
                    wählst die <strong>Unterkategorie</strong> und legst den <strong>Zeitraum</strong> fest.
                    Im Gegenzug erhältst du Grafiken und Zahlen, die sofort lesbar sind und dir helfen zu entscheiden, <em>was du heute tun</em>
                    und <em>was du morgen verbessern</em> solltest. ✅
                </p>

                <div class="mt-10 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Praktisches Ziel:</strong> verstreute Daten (z. B. <a href="/de/funktionen/reservierungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Reservierungen">Reservierungen</a>, Kunden, Kasse und Marketing)
                        in eine messbare <strong>Restaurantentwicklung</strong> zu verwandeln: zu verstehen, was funktioniert, was angepasst werden muss und wo
                        du eingreifen solltest, um Sitzplätze, Effizienz und Marge zu steigern (ohne dir das Leben zu verkomplizieren). 🙂
                        Wenn das Ziel eine höhere Marge ist, verbinde auch Einkauf und Verschwendung mit der <a href="/de/funktionen/lieferantenbestellungen-und-einkaufsliste" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Einkaufsliste">Intelligenten Einkaufsliste</a>.
                    </p>
                </div>
            </div>

            <!-- INTRO: PERCHÉ CONTANO LE STATISTICHE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Statistiken: Warum dir der Blick auf die Zahlen hilft, besser zu arbeiten (und mit weniger Stress) 🧠
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant-Statistiken</strong> dienen nicht dazu, „Buchhaltung zu machen“.
                    Sie helfen dabei, operative Fragen zu beantworten – die, die wirklich zählen:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>Wann lohnt es sich, eine Promo zu pushen?</strong> (schwächere Tage und Zeitfenster)</li>
                    <li><strong>Wo verliere ich Sitzplätze?</strong> (No-Shows, Stornierungen, Overbooking, nicht optimierte Slots)</li>
                    <li><strong>Welche Kunden kommen zurück?</strong> (echte Kundenbindung, nicht nur „Gefühl“)</li>
                    <li><strong>Läuft der Service reibungslos?</strong> (Durchschnittszeiten, Tischumschlag, Stoßzeiten)</li>
                    <li><strong>Funktionieren die Kampagnen?</strong> (Versand, Öffnungen, Ergebnisse, Gutscheine und Rückkehrer)</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    In Risto Pilot ist die <strong>Analyse der Restaurant-Statistiken</strong> darauf ausgelegt, schnell gelesen zu werden:
                    weniger „Berater-Grafiken“, mehr Kennzahlen, die für praktische Entscheidungen bei <a href="/de/funktionen/tisch-und-raumverwaltung" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Tisch- und Raumverwaltung im Restaurant">Tischen und Räumen</a>, in der Küche und an der Kasse nützlich sind (und die Umsätze und Einnahmen zu verknüpfen, die aus <a href="/de/funktionen/bestellungen-und-kassensystem" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Bestellungen und Kasse">Bestellungen und Kasse</a> stammen).
                </p>
            </div>

            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Restaurant-Statistiken</h3>
                <h4 class="font-normal text-sm mb-4">Sieh klar, was im Laufe der Zeit passiert ist, um bewusste und produktive Entscheidungen zu treffen.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/statistiche/statistiche-ristorante-app-ristopilot-infografica.jpg" alt="Restaurant-Statistiken in der Risto Pilot App Infografik">
                </div>
            </div>

            <!-- PRENOTAZIONI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Statistiken zu Reservierungen: Trends, No-Shows, Zeitfenster und Quellen 📅
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Der Bereich <a href="/de/funktionen/reservierungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Digitale Reservierungsagenda in der Risto Pilot App">Reservierungen</a> hilft dir, den Ablauf klar zu lesen. Nicht nur „wie viele Reservierungen“,
                    sondern <strong>wie</strong> sie hereinkommen, <strong>wann</strong> sie hereinkommen und <strong>welche Qualität</strong> sie haben.
                    So kannst du intelligentere Regeln festlegen und Lücken sowie unbeherrschbare Spitzen reduzieren.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Was du dir ansiehst (praktisch):</strong> Reservierungstrends, Reservierungen nach Status, No-Shows im letzten Monat,
                        Reservierungen nach Zeitfenster und Wochentag, durchschnittliche Gästezahl, Stornierungsrate, Reservierungsquellen.
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Der Vorteil ist, dass du anfängst, in <strong>Slots</strong> und <strong>Kanälen</strong> zu denken:
                    Wenn ein Zeitfenster immer „tot“ ist, ist das kein Pech ... sondern ein Hinweis.
                    Wenn eine Quelle zuverlässigere Reservierungen bringt, kannst du sie stärker fördern.
                    Und wenn die No-Shows steigen, kannst du eingreifen, bevor es zur Gewohnheit wird.
                </p>
            </div>

            <!-- CLIENTI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurantentwicklung bei den Kunden: Rückkehr, Häufigkeit, Retention und Wert im Zeitverlauf 👥
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Kunden sind nicht „alle gleich“. Einige kommen zurück, andere verschwinden, andere werden zu Botschaftern des Lokals.
                    Hier zeigt dir die <strong>Restaurant-Analytik</strong> den Unterschied mit einfachen Zahlen:
                    wer neu ist, wer wiederkommt, wer häufig kommt und wer reaktiviert werden sollte.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Was du findest:</strong> neue vs. wiederkehrende Kunden, Top-Kunden, Besuchshäufigkeit, Kunden nach Region,
                        Retention, angemeldete Treuekunden und Kundenwert im Zeitverlauf.
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Das ist Gold wert für das Marketing, aber auch für den Service: Wenn du verstehst, wer deine besten Kunden sind,
                    kannst du ein stimmigeres Erlebnis aufbauen (und deutlich relevantere Kampagnen erstellen).
                    Und wenn die Retention sinkt, siehst du es sofort – nicht erst, wenn die „leere“ Woche kommt. 📉
                </p>
            </div>

            <!-- PERFORMANCE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Analyse der Restaurant-Statistiken zur Performance: Auslastung, Verweildauer, Tischumschlag und Stoßzeiten ⚡️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Hier geht es ins operative Herz: Wie stark nutzt du den Raum aus, wie lange ist ein Tisch im Durchschnitt besetzt,
                    wo entstehen Engpässe und welche Momente erzeugen wirklich Volumen.
                    Wenn das Restaurant ein Organismus ist, dann ist das seine Diagnostik.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Was du dir ansiehst:</strong> Tagesumsatz, Auslastungsrate, durchschnittliche Aufenthaltsdauer,
                        Stoßzeiten, Tischumschlag, Serviceeffizienz.
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Ein konkretes Beispiel: <strong>durchschnittliche Aufenthaltsdauer</strong> und <strong>Tischumschlag</strong> dienen nicht dazu,
                    den Gast „unter Druck zu setzen“. Sie helfen dir, Zeiten besser vorherzusagen, realistische Wartezeiten zu nennen,
                    Reservierungen und Service stressfrei zu steuern.
                    Und die <strong>Auslastung</strong> zeigt dir, ob du Sitzplätze verschenkst (oder ob du zu nah am Limit arbeitest). 🍽️
                </p>
            </div>

            <!-- MARKETING -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Statistiken und Berichte zum Marketing: Du misst Kampagnen, Öffnungen und Ergebnisse (ohne nach Gefühl zu gehen) 💌
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Kampagnen „ins Blaue hinein“ zu machen ist wie die Speisekarte zu ändern, ohne zu probieren: Früher oder später zahlt man den Preis.
                    Mit den <strong>Restaurant-Statistiken</strong> zum Marketing kannst du sehen, was wirklich passiert:
                    wie viele Menschen du erreichst, wie viele öffnen, wie viele reagieren und welche Botschaften mehr Rückkehrer bringen.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Ganz praktisch:</strong> Du vergleichst Kampagnen, erkennst, welche Kommunikation besser performt,
                        und verbesserst dich im Laufe der Zeit mit kleinen Anpassungen (Zielgruppe, Text, Timing, Gutschein).
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Und das Beste daran: Alles bleibt <strong>nachverfolgbar</strong>. Du musst keine Informationen mehr
                    zwischen Excel-Dateien, Chats und verschiedenen Apps zusammensuchen. Die <strong>Restaurantentwicklung</strong> wird zu einer lesbaren Geschichte,
                    nicht zu einem Puzzle. 🧩
                </p>
            </div>

            <!-- WORKFLOW -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Analytik: Wie du die Statistiken in 10 Minuten pro Woche nutzt (wirklich) ⏱️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>
                        <strong>Öffne „Restaurant-Statistiken“</strong> und wähle die Kennzahl (Reservierungen / Kunden / Performance / Marketing).
                    </li>
                    <li>
                        <strong>Lege den Zeitraum fest</strong> (letzte Woche oder letzte 30 Tage) und schaue dir Trend + Spitzen an.
                    </li>
                    <li>
                        <strong>Identifiziere 1 Problem</strong> (z. B. schwaches Zeitfenster, steigende No-Shows, sinkende Retention).
                    </li>
                    <li>
                        <strong>Führe 1 Maßnahme aus</strong> (Slot-Regeln, gezielte Kampagne, Schichtoptimierung, Promo für einen schwachen Tag).
                    </li>
                    <li>
                        <strong>Prüfe</strong> in der Woche darauf erneut: Wenn es besser wird, siehst du es. Wenn nicht, änderst du es, ohne Monate zu verlieren.
                    </li>
                </ol>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Genau das ist der Punkt: <strong>Statistiken und Berichte</strong> sind nicht „eine zusätzliche Aufgabe“.
                    Sie werden zu einer leichten Gewohnheit, die dir Zeit, Kontrolle und Gelassenheit verschafft. 😄
                </p>
            </div>

            <!-- MODULI CORRELATI -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
                    <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Zugehörige Module 🔗
                    </h2>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Die <strong>Statistiken</strong> werden dann wirklich nützlich, wenn du sie mit den Modulen verbindest, die die Daten erzeugen:
                        Verkäufe, Reservierungen, Marketing, Einkauf und Steuerprozesse. So wechselst du von „Zahlen anschauen“ zu
                        <strong>verstehen, was du morgen tun solltest</strong> (und was du heute lieber lassen solltest). 📈
                    </p>
                    </div>

                    <!-- 5 righe separate -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
                    <a href="/de/funktionen/bestellungen-und-kassensystem"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        💳
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Bestellungen und Kasse
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Verbinde die Berichte mit den realen Verkaufsdaten: durchschnittlicher Beleg, Servicespitzen, meistbestellte Gerichte und Entwicklung der Einnahmen.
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
                                Sieh Auslastung, No-Shows und Kanäle, die Kunden bringen: So verbesserst du Schichten und reduzierst leere Tische.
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
                        🎯
                        </span>
                        <span>
                            <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                                Kundenverwaltung &amp; Marketing
                            </span>
                            <span class="mt-1 block text-sm leading-6 text-gray-700">
                                Miss, was wirklich funktioniert: Kampagnenleistung, Kundenrückkehr, eingelöste Gutscheine und die profitabelsten Segmente.
                            </span>
                            <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                                Zum Modul
                                <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                        </span>
                    </a>

                    <a href="/de/funktionen/lieferantenbestellungen-und-einkaufsliste"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🛒
                        </span>
                        <span>
                            <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                                Intelligente Einkaufsliste
                            </span>
                            <span class="mt-1 block text-sm leading-6 text-gray-700">
                                Verbinde Einkäufe mit der Performance: Du kontrollierst Verschwendung, vergleichst Lieferanten und erkennst, wo du Marge verlierst.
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
                                Telematisches Kassensystem
                            </span>
                            <span class="mt-1 block text-sm leading-6 text-gray-700">
                                Einnahmen und Steuerprozesse in Ordnung: Dokumente, Tagesabschlüsse und POS–RT-Integration, damit du bei Tagesabschluss dank des telematischen Kassensystems nachvollziehbare und stimmige Zahlen hast.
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
                <h3 class="text-xl font-semibold text-gray-900">✅ Möchtest du die Statistiken deines Restaurants in Aktion sehen?</h3>
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Probiere Risto Pilot mit einer geführten Demo: Wir zeigen dir, wie du Trends, Performance und Marketing
                    in einem einzigen Dashboard liest und Zahlen in praktische Entscheidungen verwandelst.
                </p>

                <div class="mt-6">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Demo anfordern
                    </a>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Ein Rat von Gastronom zu Gastronom:</strong> Wenn du die Suite testen möchtest, dann mach es jetzt.
                    Die verfügbaren Testversionen sind <strong>begrenzt</strong> und werden in der Reihenfolge der Anfragen vergeben.
                </p>
            </div>

        </div>
    </section>

</div>

@endsection