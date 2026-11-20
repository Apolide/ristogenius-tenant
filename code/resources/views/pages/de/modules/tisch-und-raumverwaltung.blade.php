@extends('layouts.landing')

@section('title')
Tisch- und Raumverwaltung im Restaurant: interaktiver Tischplan | Ristora.app
@endsection

@section('meta_description')
Verwalten Sie die Tische und Räume Ihres Restaurants mit einem klaren digitalen Tischplan: Reservierungen, Belegungszeiten und Gedecke immer unter Kontrolle. Mit Ristora.app organisieren Sie den Gastraum reibungslos, reduzieren Fehler und verbessern das Kundenerlebnis.
@endsection

@section('og_title')
Tisch- und Raumverwaltung im Restaurant: interaktiver Tischplan | Ristora.app
@endsection

@section('og_description')
Verwalten Sie die Tische und Räume Ihres Restaurants mit einem klaren digitalen Tischplan: Reservierungen, Belegungszeiten und Gedecke immer unter Kontrolle. Mit Ristora.app organisieren Sie den Gastraum reibungslos, reduzieren Fehler und verbessern das Kundenerlebnis.
@endsection

@section('meta_keywords')
tischverwaltung restaurant, raumverwaltung restaurant, tischplan restaurant, digitaler tischplan restaurant, software tischverwaltung restaurant, organisation gastraum restaurant, tischrotation restaurant, gedeckverwaltung restaurant, restaurant grundriss, software für tisch- und raumverwaltung restaurant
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
            background-image: url('{{asset('assets/images/media/modules/pagine-gestione-sale-tavoli-ristorante.jpg')}}');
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
                                Jeder Raum wird zu einem übersichtlichen, aktuellen und einfach zu nutzenden Grundriss
                            </p>
                            <div class="fs-16 mb-1 text-fixed-white op-7">
                                Du konfigurierst Räume und Tische, platzierst sie per Drag & Drop (Ausrichtung, Größenänderung und Drehung) und organisierst die Sitzplätze effizienter.
                            </div>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                <strong>Das Ergebnis? Weniger Chaos im Gastraum, weniger Zuordnungsfehler und ein reibungsloserer Service.</strong>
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
                    Tische und Räume
                </li>
            </ol>
        </div>
        <!-- HERO -->
        <div class="mx-auto max-w-3xl">

            <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                Restaurant Tisch- und Raumverwaltung
            </h1>

            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                Entdecke, wie du Räume und Tische intuitiv konfigurierst und den Service mit Ristora.app organisierst (von jedem Gerät aus) 🗺️🍽️
            </h2>

            <p class="mt-4 text-lg leading-8 text-gray-700">
                Der Gastraum ist dein „Motor“: Wenn Tische und Räume klar strukturiert sind, läuft der Service. Wenn nicht,
                muss selbst das beste Team improvisieren – mit Tischen, die verschoben werden, Kapazitäten, die man sich merken muss,
                und Anordnungen, die immer wieder neu gemacht werden müssen.
            </p>

            <p class="mt-4 text-lg leading-8 text-gray-700">
                Mit der <strong>Restaurant Tisch- und Raumverwaltung</strong> von Ristora.app erstellst du eine präzise,
                aktuelle und leicht nutzbare Karte: Jeder Tisch hat seinen Raum, seine Kapazität und seine Position.
                Das Ergebnis ist leicht zu erkennen: mehr Ordnung, mehr Geschwindigkeit, weniger Fehler. ✅
                Wenn der Tischplan klar ist, laufen auch Bestellung und Rechnung besser mit <a href="/de/funktionen/bestellungen-und-kassensystem" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Bestellungen und Kasse">Bestellungen und Kasse</a>.
            </p>

            <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                <li>✅ Du konfigurierst Räume und Kapazitäten in wenigen Minuten</li>
                <li>✅ Du erstellst Tische mit min./max. Sitzplätzen und Form (quadratisch, rechteckig, rund)</li>
                <li>✅ Du platzierst sie auf einer grafischen Karte mit Drag & Drop, Ausrichtung, Größenänderung und Rotation</li>
                <li>✅ Die Karte kann scrollen (Overflow), damit auch „tischreiche“ Räume ohne Stress verwaltet werden können</li>
            </ul>
        </div>

        
        <!-- PERCHÉ CONVIENE -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
            Restaurant Tisch- und Raumverwaltung: Warum ein guter Tischplan den Service sofort verbessert ⚡
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
            Eine effektive Tischverwaltung ist nicht „ästhetisch“, sondern operativ. Wenn der Raum gut geplant ist,
            erkennt das Personal sofort, wo ein 2er-, 4er-, Gruppen- oder erweiterbarer Tisch platziert werden kann.
            Und vor allem arbeitet es nach einer Logik: weniger „Wo setzen wir sie hin?“, mehr „Wie sorgen wir dafür,
            dass sie sich wohlfühlen?“.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
            Praktisch hilft dir eine gute <strong>App zur Verwaltung von Räumen und Tischen im Restaurant</strong> dabei,
            Zuordnungsfehler zu reduzieren, ungünstige Platzierungen zu vermeiden, die Raumorganisation zu beschleunigen
            und die reale Kapazität mit dem Service in Einklang zu halten (das siehst du später auch in den <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken">Statistiken</a>: Auslastung, Tischumschlag, Stoßzeiten).
            Es ist eines dieser Dinge, bei denen du dich, sobald sie aktiv sind, fragst, wie du es vorher gemacht hast. 😄
        </p>
        </div>

        <div class="container mt-4 text-center">
            <h3 class="font-semibold mb-4">Intuitive Raumverwaltung</h3>
            <h4 class="font-normal text-sm mb-4">Sieh in Echtzeit und für jedes Zeitfenster die Verfügbarkeit der Tische oder den Status der <a href="/de/funktionen/reservierungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Restaurant-Reservierungsübersicht">Tischreservierungen</a></h4>
            <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                <img src="/assets/images/media/modules/gestione-sale-tavoli/gestione-sala-ristorante-vista-sala-con-tavoli-prenotati-app-ristopilot.jpg" alt="Restaurant-Raumverwaltung, Ansicht des Gastraums mit reservierten Tischen in der Risto-Pilot-App">
            </div>
        </div>
        
        <!-- SALE -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
            App zur Verwaltung von Räumen und Tischen im Restaurant: Einfache und übersichtliche Konfiguration der Räume (Rooms) 🏷️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
            Die <strong>Restaurant Tisch- und Raumverwaltung</strong> beginnt immer mit den Räumen. Ristora.app ermöglicht es dir,
            Räume mit den wesentlichen Feldern zu definieren: <strong>Name</strong> und <strong>Kapazität</strong>.
            Kein unnötiger Schnickschnack: nur die Informationen, die du wirklich brauchst, um gut zu arbeiten.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
            Restaurant Tisch- und Raumverwaltung: Was du durch eine gute Raumkonfiguration gewinnst ✅
            </h3>
            <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li>Eine klare Struktur: Innenraum, Terrasse, Veranda, Séparée ... jeder mit seiner eigenen Logik.</li>
            <li>Eine Referenzkapazität, um den Service zu organisieren, ohne „nach Gefühl“ zu arbeiten.</li>
            <li>Eine stabile Grundlage, auf der du die Tische platzierst und den Plan auf den ersten Blick lesbar machst.</li>
            </ul>
        </div>
        </div>

        
        <!-- TAVOLI -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
            Restaurant Tisch- und Raumverwaltung: Konfiguration der Tische (Tables) mit Kapazitäten, Formen und Positionen 🪑
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
            Jeder Tisch ist nicht nur „eine Nummer“: Er ist ein operatives Element. In Ristora.app kannst du in der <strong>grafischen Raum- und Tischverwaltung für Restaurants</strong>
            für jeden Tisch die wichtigsten Felder definieren: <strong>zugehöriger Raum</strong> (room), <strong>Name</strong>, <strong>min. Pax</strong>, <strong>max. Pax</strong>,
            <strong>Position</strong> (Koordinaten) und <strong>Form</strong> (quadratisch, rechteckig, rund).
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
            App zur Verwaltung von Räumen und Tischen im Restaurant: Warum min./max. Sitzplätze dir den Tag retten 👌
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
            Die Einstellung von <strong>min. Pax</strong> und <strong>max. Pax</strong> macht den Gastraum planbarer: Sie verhindert,
            dass ein kleiner Tisch zufällig einer Gruppe zugewiesen wird oder ein großer Tisch für ein Paar verschwendet wird,
            wenn du dir das nicht leisten kannst. Eine einfache Entscheidung, die Ordnung in die Abläufe bringt.
            </p>
        </div>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
            Restaurant Tisch- und Raumverwaltung: Tischformen (quadratisch, rechteckig, rund) für einen realistischeren Plan 🧩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
            Die Form ist kein Detail: Sie hilft dabei, Räume besser zu visualisieren und einen Plan zu erstellen,
            der deinem tatsächlichen Gastraum wirklich ähnelt.
            Das macht das Lesen schneller und reduziert Missverständnisse während des Service (besonders in Stoßzeiten).
            </p>
        </div>
        </div>

        
        <!-- EDITOR GRAFICO -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                Grafische Verwaltung von Räumen und Tischen im Restaurant: Editor mit Drag & Drop, Ausrichtung, Größenänderung und Rotation 🧲
            </h2>

            <p class="mt-4 text-base leading-7 text-gray-700">
                Das Herzstück der <strong>Restaurant Tisch- und Raumverwaltung</strong> ist der grafische Editor: Er dient dazu,
                Tische präzise zu platzieren – mit einem „Karten“-Erlebnis und nicht mit einer „Listen“-Logik.
                Das Ziel ist einfach: Es den Kellnern und denjenigen, die den Service leiten, leicht machen, ohne raten zu müssen.
            </p>


            <div class="mt-8 space-y-8">
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Grafische Verwaltung von Räumen und Tischen im Restaurant: Präzise Platzierung per Ziehen (Drag & Drop) 🎯
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Die Tische werden per Ziehen im Raum platziert. Das ist der schnellste Weg, den realen Raum abzubilden
                        und Änderungen vorzunehmen, wenn sich die Anordnung ändert (Saison, Veranstaltungen, neue Platzanforderungen).
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Grafische Verwaltung von Räumen und Tischen im Restaurant: Vertikale und horizontale Ausrichtung „auf einen Blick“ 📐
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Bevor ein Tisch neben einen anderen „gesetzt“ wird, muss klar sein, ob sie ausgerichtet sind.
                        Deshalb verfügt der Editor über ein Verhalten, das die Ausrichtung (vertikal und horizontal) sichtbar macht,
                        sodass du ordentliche Reihen erstellen und einen sauberen, gut lesbaren Plan beibehalten kannst.
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Grafische Verwaltung von Räumen und Tischen im Restaurant: Tische können in Größe geändert und gedreht werden, um sich an Räume anzupassen 🔄
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Nicht alle Räume sind „perfekt“: Säulen, Ecken, Durchgänge, Wände, enge Außenbereiche.
                        Deshalb können Tische <strong>in der Größe verändert</strong> und <strong>gedreht</strong> werden.
                        So wird der Plan wirklich realitätsgetreu und nicht nur eine ungefähre Darstellung.
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Grafische Verwaltung von Räumen und Tischen im Restaurant: Große Räume? Die Karte scrollt (Overflow) ohne Grenzen 🧭
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Manche Lokale haben viele Sitzplätze, mehrere Räume oder „dichte“ Konfigurationen.
                        Der Editor ist dafür ausgelegt, <strong>vertikalen und horizontalen Overflow</strong> zu handhaben: Der Raum kann gescrollt werden,
                        um viele Tische aufzunehmen, ohne dass die Karte „kaputtgeht“ oder unüberschaubar wird,
                        wenn die Anordnung den sichtbaren Bereich überschreitet.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- CONSIGLI PRATICI -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                Restaurant Tisch- und Raumverwaltung: Praktische Tipps zur Optimierung von Raum und Servicefluss 🧠
            </h2>

            <p class="mt-4 text-base leading-7 text-gray-700">
                Ein guter Tischplan dient nicht nur dazu, „die Tische ordentlich aufzustellen“: Er sorgt dafür, dass sich Menschen gut bewegen,
                Reibungen reduziert werden und der Service auch dann stabil bleibt, wenn viel los ist ... und die Weitergabe der Bestellungen in die Küche mit <a href="/de/funktionen/kitchen-display-system" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a> reibungsloser wird.
                Hier sind einige praktische Entscheidungen, die fast immer funktionieren:
            </p>

            <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                <li><strong>Zeichne zuerst die Wege ein</strong>: Lasse bequeme Gänge für Kellner und Gäste frei und platziere dann die Tische.</li>
                <li><strong>Gruppiere logisch</strong>: Erstelle „Zonen“ (auch nur visuell), um die Organisation des Personals zu verbessern (noch besser, wenn du es mit <a href="/de/funktionen/dienstplan" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Personal-Schichtplan">Schichtplan</a> abstimmst).</li>
                <li><strong>Respektiere die reale Kapazität</strong>: Raumkapazität und min./max. Tischplätze müssen widerspiegeln, wie du wirklich arbeitest, nicht „wie es schön wäre“.</li>
                <li><strong>Bereite den Raum für Gruppen vor</strong>: Sieh Tische mit flexiblen Kapazitäten und stimmiger Anordnung vor.</li>
                <li><strong>Aktualisiere bei Layout-Änderungen</strong>: Ein präziser Plan ist Gold wert, ein veralteter Plan schafft nur Verwirrung.</li>
            </ul>
        </div>

        <div class="container mt-4 text-center">
            <h3 class="font-semibold mb-4">Restaurant Raum- und Tischverwaltung</h3>
            <h4 class="font-normal text-sm mb-4">Ändere schnell die Tischanordnung im Gastraum und stelle die Änderungen sofort dem gesamten Personal zur Verfügung.</h4>
            <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                <img src="/assets/images/media/modules/gestione-sale-tavoli/gestione-sala-tavoli-ristorante-app-ristopilo-infografica.jpg" alt="Restaurant Raum- und Tischverwaltung, Infografik der Risto-Pilot-App">
            </div>
        </div>
        
        <!-- WORKFLOW -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                App zur Verwaltung von Räumen und Tischen im Restaurant: Schnelle Einrichtung in 6 Schritten ⚙️
            </h2>

            <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                <li>Erstelle die <strong>Räume</strong> mit Name und Kapazität.</li>
                <li>Füge die <strong>Tische</strong> hinzu und wähle Raumzugehörigkeit und Namen.</li>
                <li>Lege <strong>min. Pax</strong> und <strong>max. Pax</strong> für jeden Tisch fest.</li>
                <li>Wähle die <strong>Form</strong> (quadratisch, rechteckig, rund).</li>
                <li>Platziere sie auf der Karte mit <strong>Drag & Drop</strong>, Ausrichtung, <strong>Größenänderung</strong> und <strong>Rotation</strong>.</li>
                <li>Speichere: Die Karte ist bereit, als operative Referenz genutzt zu werden.</li>
            </ol>

            <p class="mt-4 text-base leading-7 text-gray-700">
                Das ist eine Arbeit, die man einmal richtig macht ... und die sich dann jeden Tag in Ordnung, Geschwindigkeit und Kontrolle auszahlt. ✅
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
                    Die <strong>Restaurant Tisch- und Raumverwaltung</strong> ist die „Brücke“ zwischen Reservierungen, Service und Abrechnung:
                    Wenn die Module miteinander sprechen, weist du Sitzplätze besser zu, servierst schneller und schließt Rechnungen ohne Probleme ab.
                </p>
                </div>

                <!-- 4 righe separate -->
                <div class="mt-8 grid grid-cols-1 gap-4">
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
                        Ablauf Reservieren → Zuweisen: Anfragen kommen in die Agenda, und du verwandelst sie in verwaltete Tische – ohne Overbooking.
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
                        Tisch → Bestellung → Rechnung: Vom Gastraum bis zum Abschluss bleibt jeder Verbrauch nachvollziehbar und abrechnungsbereit.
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
                        Weitergabe der Bestellungen an die Küche: Die Gänge kommen in Echtzeit in den Produktionsbereichen an und der Status wird im Gastraum sichtbar.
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
                    💳
                    </span>
                    <span>
                    <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                        Telemetrische Registrierkasse
                    </span>
                    <span class="mt-1 block text-sm leading-6 text-gray-700">
                        Rechnung bezahlen → elektronische Quittung: Kassenbon oder Rechnung sind nachvollziehbar – für den Kunden und für die Steuerbehörde.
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
                Restaurant Tisch- und Raumverwaltung: Probiere sie jetzt aus (limitierte Testversionen) 🚀
            </h3>

            <p class="mt-4 text-base leading-7 text-gray-700">
                Möchtest du live sehen, wie die <strong>grafische Raum- und Tischverwaltung für Restaurants</strong> funktioniert
                und wie sehr sie die Organisation des Service vereinfachen kann?
                <strong>Teste die Suite jetzt</strong>: Die verfügbaren Testversionen sind begrenzt.
            </p>

            <div class="mt-6">
                <a href="/{{app()->getLocale()}}/request-demo#contact"
                class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    Demo anfordern
                </a>
            </div>

            <p class="mt-4 text-base leading-7 text-gray-700">
                Mehr Ordnung im Gastraum. Mehr Kontrolle im Service. Mehr Zeit, um Gastronomie richtig zu machen. 🍽️
            </p>
        </div>

    </div>
</section>

</div>

@endsection