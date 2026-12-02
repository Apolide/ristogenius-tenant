@extends('layouts.landing')

@section('title')
KI-Assistent für Restaurants: Analyse und Unterstützung mit 1 Klick | Ristora.app
@endsection

@section('meta_description')
Ein KI-Assistent für die Gastronomie: Er hilft Ihnen, Abläufe zu organisieren, Fehler zu reduzieren und das Management Ihres Lokals zu beschleunigen. Mit Ristora.app verwandeln Sie Daten und Prozesse ohne Komplikationen in konkrete Maßnahmen.
@endsection

@section('og_title')
KI-Assistent für Restaurants: Analyse und Unterstützung mit 1 Klick | Ristora.app
@endsection

@section('og_description')
Ein KI-Assistent für die Gastronomie: Er hilft Ihnen, Abläufe zu organisieren, Fehler zu reduzieren und das Management Ihres Lokals zu beschleunigen. Mit Ristora.app verwandeln Sie Daten und Prozesse ohne Komplikationen in konkrete Maßnahmen.
@endsection

@section('meta_keywords')
ki assistent restaurant, ki für restaurants, ki assistent restaurant management, künstliche intelligenz gastronomie, restaurant software mit ki, virtueller assistent restaurant, restaurant automatisierung, ki software gastronomie, optimierung restaurant management, ki tools für gastronomen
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
            background-image: url('{{asset('assets/images/media/modules/pagina-assistente-ai-gestione-ristoranti.jpg')}}');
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
                                    KI, die Sie bei der Restaurantverwaltung unterstützt
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                KI-Assistent für Restaurants: Analysen und Berichte in wenigen Sekunden
                            </p>
                            <div class="fs-16 mb-1 text-fixed-white op-7">
                                Die Daten aus dem Verwaltungssystem werden zu klaren, sofort nutzbaren Berichten. Stellen Sie eine Frage (auch per Sprache) und Ristora.app analysiert Kunden, Reservierungen, Personal, Bestellungen und Lagerbestand.
                            </div>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                <strong>Das Ergebnis? Weniger Zeit für Zahlen, mehr Kontrolle über das Restaurant und schnellere Entscheidungen.</strong>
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
                        Künstliche Intelligenz
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">

                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    KI-Assistent in der Ristora.app App
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Entdecken Sie, wie Sie mit Hilfe künstlicher Intelligenz Unterstützung, Berichte und Datenanalysen in der Ristora.app App erhalten 🤖📊
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Wenn Ihr Verwaltungssystem bereits <a href="/de/funktionen/reservierungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Reservierungsverwaltung">Reservierungsverwaltung</a>, Kunden, Bestellungen, Bons, Lager und Schichten enthält ... dann besitzen Sie bereits einen Schatz.
                </p>
                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Das Problem ist immer dasselbe: <strong>Es fehlt die Zeit</strong>, die Daten zu extrahieren, richtig zu lesen und in nützliche Entscheidungen umzuwandeln.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    <strong>AI Ristora.app</strong> wurde genau dafür entwickelt: Stellen Sie eine Frage (schriftlich oder per Spracheingabe), und der KI-Assistent greift auf die Daten Ihres Restaurants zu
                    und erstellt dynamische <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken und Berichte">Statistiken und Berichte</a> schnell und übersichtlich. Das Ergebnis? Weniger „Tabellenstunden“, mehr Kontrolle.
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Berichte und Analysen zu Kunden, Reservierungen, Personal, Bons, Bestellungen und Lagerbestand</li>
                    <li>✅ Fragen in natürlicher Sprache (auch per Spracheingabe): keine Formeln, keine Abfragen</li>
                    <li>✅ Klare Ausgaben: Trends, Zeitvergleiche, Auffälligkeiten, operative Zusammenfassungen</li>
                    <li>✅ Echte Daten aus Ihrem Verwaltungssystem: „lebendige“, aktuelle und sofort teilbare Berichte</li>
                </ul>
            </div>


            <!-- PERCHÉ L’AI SERVE DAVVERO -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    KI in der Restaurantverwaltung: warum sie sich lohnt, wenn die Daten wachsen 📈
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Jeden Tag produziert ein Restaurant Daten: angenommene und abgelehnte Reservierungen, No-Shows, Bons, Zubereitungszeiten,
                    Kassenbons, Kundenvorlieben, Mitarbeiter-Stempelzeiten, Bestände und Lieferantenbestellungen.
                    Mit der Zeit werden diese Zahlen immer mehr ... und „zu viele“, um sie manuell auszuwerten.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Hier kommt die KI ins Spiel: nicht, um die Erfahrung des Gastronomen zu ersetzen, sondern um die mühsame Arbeit in wenigen Sekunden zu erledigen:
                    <strong>suchen, aggregieren, vergleichen, erklären</strong>. Und Ihnen nur den Teil zu überlassen, der wirklich zählt: zu entscheiden, was morgen zu tun ist.
                </p>
            </div>


            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Assistenten für künstliche Intelligenz im Ristora.app Verwaltungssystem</h3>
                <h4 class="font-normal text-sm mb-4">Erhalten Sie Berichte, Analysen und Empfehlungen für Ihr Restaurant einfach per Sprachbefehl oder Nachricht.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/assistente-ai/assistente-ai-gestione-ristoranti-infografica-reportistica-ai.jpg" alt="KI-Infografik für Berichte in der Restaurantverwaltung">
                </div>
            </div>

            <!-- COME FUNZIONA -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    So funktioniert AI Ristora.app (ohne Fachjargon) 🎙️🧠
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Der Ablauf ist einfach, als würden Sie mit einem äußerst präzisen Mitarbeiter sprechen:
                    Sie stellen eine Anfrage <strong>schriftlich</strong> oder <strong>mündlich</strong>, der KI-Assistent interpretiert die Frage,
                    durchsucht die Datenbanken anhand der verfügbaren Daten und liefert ein lesbares Ergebnis zurück.
                </p>

                <div class="mt-8 p-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Mit Hilfe von KI: dynamische Berichte auf Basis realer Entscheidungen ✅
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Wir sprechen nicht von „statischen Berichten“, die man herunterlädt und dann vergisst.
                        Die KI kann <strong>dynamische Berichte</strong> auf Basis Ihrer Filter und Fragen erstellen:
                        Zeitraum, Bereich, Kanal, Kundentyp, Saal, Zeitfenster, Veranstaltungen und vieles mehr (je nach Daten in Ihrem Verwaltungssystem).
                    </p>
                </div>

                <div class="mt-8 p-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        KI-Assistent für die Restaurantverwaltung: schnelle, gut erklärte Antworten (nicht nur Zahlen) 🧾
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Zusätzlich zu den Werten kann der Assistent nützliche Auswertungen liefern: Vergleiche zwischen Wochen oder Monaten, prozentuale Veränderungen,
                        Top- und Flop-Werte, ungewöhnliche Signale und Zusammenfassungen, die direkt mit Partnern oder Verantwortlichen geteilt werden können.
                        In der Praxis bedeutet das: weniger „Datensuche“, mehr operative Klarheit.
                    </p>
                </div>
            </div>

            <!-- COSA PUOI ANALIZZARE -->
            <div class="mx-auto mt-10 sm:mt-16">
                <h2 class="mx-auto max-w-4xl text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Was AI Ristora.app für Ihr Restaurant analysieren kann 📊🍽️
                </h2>

                <p class="mx-auto mt-6 max-w-4xl text-base leading-7 text-gray-700">
                    Nachfolgend finden Sie die wichtigsten Bereiche, in denen der KI-Assistent unterstützen kann.
                    Es geht nicht darum, „ein Diagramm mehr“ zu haben, sondern Antworten zu bekommen, die verändern, wie Sie Service, Küche und Kasse organisieren.
                </p>

                <!-- Sezione lunga ben strutturata (invece di tanti box brevi) -->
                <div class="mx-auto mt-10 max-w-4xl space-y-10">

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Künstliche Intelligenz für die Restaurantverwaltung: Analyse der Reservierungen 📅
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Die KI kann Ihnen helfen, den Verlauf der Reservierungen nach Tag, Zeitfenster und Zeitraum zu lesen
                            und dabei Spitzen, Rückgänge und Trends hervorzuheben. Wenn Sie Online-Formulare und eine Reservierungsverwaltung in der App nutzen,
                            können Sie nützliche Zusammenfassungen zu angenommenen/abgelehnten Anfragen, Änderungen, Stornierungen und der Qualität der Anwesenheit anfordern.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Praktisches Ziel: verstehen, wo Sie Plätze verlieren, wo Wachstumspotenzial besteht und was an den „ungewöhnlichen Tagen“ wirklich passiert.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Datenanalyse mit Hilfe von AI Ristora.app: Kunden und Verhalten (Stammdaten, Besuche, No-Shows, Bestellungen) 👥
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Wenn Ihr Verwaltungssystem über Kundendaten mit Reservierungshistorie, Besuchen, No-Shows und Bestellungen (auch per QR) verfügt,
                            kann der KI-Assistent Berichte zu Häufigkeit, Wiederkehr, Inaktivitätsphasen, Jahrestagen und nützlichen Segmenten erstellen.
                            Nicht, um „Theorie zu machen“, sondern um Daten in operative Maßnahmen umzuwandeln (gezieltes Marketing, No-Show-Politik, Saalmanagement).
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            KI-Assistent für die Restaurantverwaltung: Personal (Stempelzeiten, Schichten, Aufgaben, Bereiche) 👩‍🍳🕒
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Die KI kann Ihnen helfen, Stempelzeiten, Schichten und die Verteilung der Aufgaben nach Bereichen zu analysieren
                            und dabei Abdeckungen, Arbeitsbelastungen und wiederkehrende Muster hervorzuheben. Das ist nützlich, wenn Sie praktische Fragen beantworten möchten wie:
                            „Wo konzentriert sich die tatsächliche Belastung?“, „Wann wird mehr Unterstützung benötigt?“, „Wie verändern sich die Belastungen im Laufe der Zeit?“.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Praktisches Ziel: weniger organisatorischer Stress, mehr Gleichgewicht zwischen Service und Kosten, ohne Qualitätsverlust.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurant-App mit KI: Bons und Kundenbestellungen (von Kellnern und per QR) 🧾📲
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Wenn Bons von Kellnern in der App erfasst werden und Bestellungen auch über QR-Codes an den Tischen eingehen,
                            kann die KI Berichte zu Mengen, Kategorien, meistbestellten Produkten, Zeitfenstern und Servicedynamiken erstellen.
                            Es ist eine einfache Möglichkeit zu verstehen, was sich wirklich gut verkauft, wie sich der Mix verändert und wo Eingriffe bei Menü und Prozessen sinnvoll sind.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Künstliche Intelligenz zur Restaurantverwaltung: KDS und Zubereitungszeiten (protokollierte Schritte) 🍕🔥
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Wenn Bons und Bestellungen über <a href="/de/funktionen/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a> (Bon-Monitore für Küche und andere Produktionsbereiche) mit protokollierten Zubereitungsschritten verwaltet werden,
                            kann die KI Ihnen helfen, Durchschnittszeiten, Engpässe und Unterschiede zwischen Bereichen (Küche, Pizzeria usw.) zu analysieren.
                            Alles wird „geloggt“, und wenn die Daten vorhanden sind, können Sie Analysen anfordern, um zu verstehen, wo der Service langsamer wird und warum.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Praktisches Ziel: Rhythmus, Koordination und wahrgenommene Qualität verbessern, ohne die Organisation auf den Kopf zu stellen.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurantsoftware mit künstlicher Intelligenz: Analyse von Kasse, Zahlungen und Dokumenten (Belege und Rechnungen) 💳🧾
                        </h3>
                            Wenn Sie <a href="/de/funktionen/bestellungen-und-kassensystem" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Bestellungen und Kasse">Bestellungen und Kasse</a> nutzen, um Zahlungen (gesamt, getrennt oder anteilig), Belege und Rechnungen zu verwalten, kann die KI nützliche Zusammenfassungen zu Volumen, Trends, Bon-Zusammensetzungen und wiederkehrenden Anfragen erstellen.
                            Und wenn Sie auch die Rechnungsstellung verwalten (Belege und Rechnungen mit Archiven und PDFs), können Sie geordnete Berichte nach Zeitraum oder Typ anfordern.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            KI-Assistent für die Restaurantverwaltung: Lager, Zutaten und Lieferantenbestellungen 🧂📦
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Wenn Sie Zutaten, Lieferantenkataloge und (wo vorhanden) den Lagerbestand mit der <a href="/de/funktionen/lieferantenbestellungen-und-einkaufsliste" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Intelligente Einkaufsliste">Intelligenten Einkaufsliste</a> verwalten, werden die Daten zu einer Goldgrube:
                            Verbrauch, Umschlag, besonders „sensible“ Artikel, Veränderungen im Laufe der Zeit und operative Kontrollen.
                            Die KI hilft Ihnen, diese Informationen herauszuziehen, ohne tausend Bildschirme öffnen zu müssen.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Praktisches Ziel: weniger Verschwendung und weniger „Bestellungen nach Gefühl“, mit lesbaren Zahlen in wenigen Sekunden.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Restaurantsoftware mit künstlicher Intelligenz: Abläufe und protokollierte Aktivitäten (Kunden und Mitarbeitende) 🧠🧩
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Wenn das Verwaltungssystem Abläufe aufzeichnet (Aktivitäten von Kunden und Mitarbeitenden mit Uhrzeiten, Aktivitätstyp und beteiligten Personen),
                            kann die KI Ihnen helfen zu rekonstruieren, „was im operativen Ablauf wirklich passiert“: Arbeitsspitzen, wiederholte Schritte,
                            zeitaufwändige Aktivitäten und Automatisierungsmöglichkeiten.
                        </p>
                    </div>

                </div>
            </div>


            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Ristora.app KI-Assistenten in der App</h3>
                <h4 class="font-normal text-sm mb-4">Befragen Sie die KI zu den Daten Ihres Verwaltungssystems, um sofort Informationen, Berichte und Analysen zu erhalten, die Ihnen helfen, direkt Entscheidungen zu treffen.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/assistente-ai/assistente-ai-reportistica-analisi-gestione-ristoranti-infografica.jpg" alt="KI-Infografik für Berichte und Analysen in der Restaurantverwaltung">
                </div>
            </div>

            <!-- ESEMPI DI DOMANDE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    KI-Assistent für die Restaurantverwaltung: Beispiele für nützliche Anfragen (Copy & Paste) ✍️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Unten finden Sie Beispiele für Fragen „aus Sicht des Gastronomen“. Sie sind darauf ausgelegt, sofort eine gut lesbare Antwort zu liefern.
                    Sie können sie genauso stellen oder mit Zeitraum, Bereich, Saal, Kanal oder Zeitfenster anpassen.
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>„Erstelle mir einen Bericht über die Reservierungen nach Tag und Zeitfenster im letzten Monat, mit Vergleich zum Vormonat.“</li>
                    <li>„Wie hoch ist die No-Show-Rate und wie verändert sie sich je nach Wochentag?“</li>
                    <li>„Zeig mir die Kunden, die seit mehr als 90 Tagen nicht zurückgekehrt sind, und wie viele es sind, aufgeteilt nach Herkunft.“</li>
                    <li>„Welche Gerichte werden am häufigsten bestellt und wie verändert sich der Mix zwischen Mittag- und Abendservice?“</li>
                    <li>„Zusammenfassung der durchschnittlichen Zubereitungszeiten nach Bereich (Küche/Pizzeria) in den letzten 2 Wochen.“</li>
                    <li>„Analyse von Schichten und Stempelzeiten: Wo konzentriert sich die Belastung und an welchen Tagen wird mehr Abdeckung benötigt?“</li>
                    <li>„Lager-/Lieferantenbericht: Welche Zutaten drehen sich am schnellsten und welche verursachen am meisten Verschwendung?“</li>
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
                        Der <strong>KI-Assistent</strong> funktioniert am besten, wenn er reale Daten aus den operativen Modulen nutzt: Er analysiert, fasst zusammen,
                        erkennt Muster und hilft Ihnen dabei, Zahlen und tägliche Aktivitäten in schnelle (und profitablere) Entscheidungen umzuwandeln.
                    </p>
                    </div>

                    <!-- 5 righe separate -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
                    <a href="/de/funktionen/statistiken"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        📊
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Statistiken
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Berichte und Diagramme: Die KI hilft Ihnen, Trends, Auffälligkeiten und Chancen zu erkennen, ohne sich zwischen Bildschirmen und Filtern zu verlieren.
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
                            Kundenverwaltung &amp; Marketing
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Segmente, Kampagnen und Rückkehrer: Fragen Sie die KI, welche Kunden reaktiviert werden sollten und mit welcher Botschaft, basierend auf den Daten.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Zum Modul
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/de/funktionen/kundenumfragen"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        ⭐
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Kundenumfrage
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Feedback und Reputation: Die KI kann Stimmungen zusammenfassen, wiederkehrende Probleme hervorheben und Prioritäten für Maßnahmen erkennen.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Zum Modul
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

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
                            Planung und Abdeckung: Lassen Sie sich von der KI Engpässe, Spitzen und optimierbare Schichten aufzeigen.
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
                            Einkauf und Lieferanten: Die KI kann Ihnen helfen, Verschwendung, Preisänderungen und sinnvollere Nachbestellungen zu erkennen.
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
                    Restaurant-App mit KI: Jetzt ausprobieren (begrenzte Testversionen) 🚀
                </h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Möchten Sie live sehen, wie die KI die Daten Ihres Restaurants lesen und wirklich nützliche Berichte erstellen kann?
                    <strong>Testen Sie die Suite jetzt</strong>: Die verfügbaren Testversionen sind begrenzt.
                </p>

                <div class="mt-6">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Demo anfordern
                    </a>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Weniger Zeit bei der Zahlensuche. Mehr Zeit, um Ihr Lokal auf Höchstleistung zu bringen. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

@endsection