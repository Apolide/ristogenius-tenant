@extends('layouts.landing')

@section('title')
Restaurant-Marketing: Kunden verwalten und Reservierungen steigern | Ristora.app
@endsection

@section('meta_description')
Sammeln Sie Kundendaten und erstellen Sie gezielte Marketingkampagnen, damit Ihre Gäste häufiger wiederkommen. Mit Ristora.app verwalten Sie CRM, Kundenbindung und Werbeaktionen einfach und messbar.
@endsection

@section('og_title')
Restaurant-Marketing: Kunden verwalten und Reservierungen steigern | Ristora.app
@endsection

@section('og_description')
Sammeln Sie Kundendaten und erstellen Sie gezielte Marketingkampagnen, damit Ihre Gäste häufiger wiederkommen. Mit Ristora.app verwalten Sie CRM, Kundenbindung und Werbeaktionen einfach und messbar.
@endsection

@section('meta_keywords')
kundenverwaltung restaurant, restaurant marketing, restaurant marketing software, crm restaurant, crm software restaurant, kundenbindung restaurant, wiederkehrende gäste restaurant, gezielte restaurant werbeaktionen, marketing automation gastronomie, restaurant reservierungen steigern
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
            background-image: url('{{asset('assets/images/media/modules/pagina-gestione-clienti-e-marketing.jpg')}}');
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
                                    Kunden, die mit gezielten Kampagnen, Gutscheinen, Umfragen und elektronischen Treuekarten zurückkehren (alles in der App)
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Kunden entscheiden schnell: Um sie zu dir zurückzubringen, brauchst du effektives Marketing.</p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                Versende Umfragen, verschenke Treuekarten oder filtere Kontakte und sende Kampagnen, die Kunden mit Gutscheinen belohnen: weniger leere Tische, mehr Rückkehrer, weniger Zeitverlust.</div>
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
                        Kunden und Marketing
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Kundenverwaltung und Marketing für Restaurants
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Entdecke, wie du Kunden mit gezielten Kampagnen, Gutscheinen, Umfragen und elektronischen Treuekarten zurückbringst (alles in der App) 💌🎯
                </h2>

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Heute entscheiden Kunden schnell, ändern ihre Meinung noch schneller und erinnern sich an dein Lokal... nur wenn du es ihnen leicht machst.
                    Der Unterschied liegt nicht darin, „Marketing zu machen“, sondern darin, <strong>relevantes Marketing zu machen</strong>: die richtigen Nachrichten, zur richtigen Zeit, an die richtigen Personen.
                </p>

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Mit Ristora.app arbeiten <strong>Kundenverwaltung für Restaurants</strong> und <strong>Restaurantmarketing in der App</strong> zusammen:
                    Kontakte werden geordnet erfasst, Einwilligungen sind klar, und du kannst Kampagnen über <strong>E-Mail oder Telegram</strong> erstellen, <strong>Gutscheine</strong> hinzufügen, <a href="/de/funktionen/kundenumfragen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kundenumfrage">Umfragen nach dem Service</a> nutzen, um Reputation und Kundenbindung zu verbessern, die <strong>elektronische Treuekarte</strong> aktivieren und messen, was wirklich funktioniert.
                    Das Ergebnis? <strong>Weniger leere Tische</strong>, mehr Wiederkehrer, weniger verlorene Zeit. 😄
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Restaurant-Marketingverwaltung: gezielte Kampagnen per E-Mail oder Telegram (auch geplant)</li>
                    <li>✅ Kundenverwaltungs- und Marketing-App: erweiterte Segmentierung (Geburtstage, letzter Besuch, geografisches Gebiet, Treue...)</li>
                    <li>✅ Restaurantmarketing in der App: integrierte Gutscheine und Aktionen</li>
                    <li>✅ Restaurantmarketing in der App: Umfragen nach dem Service mit Gratis-Gutschein und Bewertungsanfrage</li>
                    <li>✅ Kundenverwaltung und Restaurantmarketing: elektronische Treuekarte mit Punkten und Prämien</li>
                    <li>✅ Kundenverwaltung für Restaurants: nachverfolgbare Daten und Einwilligungen (Kommunikation nur an autorisierte Personen)</li>
                    <li>✅ Kundenverwaltung und Restaurantmarketing: Analysen und Ergebnisse zur kontinuierlichen Verbesserung 📈</li>
                </ul>
            </div>


            <!-- PERCHÉ INTEGRATO -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Kundenverwaltung und Restaurantmarketing: warum Integration besser ist als verstreute Tools 🧩
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Ein Restaurant braucht keine zehn verschiedenen Tools, jedes mit seinen eigenen Daten. Es braucht nur eines:
                    <strong>einen einzigen Ablauf</strong>, in dem Kunden, Kommunikation, Gutscheine, Umfragen und elektronische Treuekarten miteinander verbunden sind.
                    Wenn alles integriert ist, passieren zwei wertvolle Dinge: <strong>du verlierst keine Informationen</strong> und <strong>du verlierst keine Zeit</strong>.
                </p>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    In der Praxis wird die <strong>Kundenverwaltung für Restaurants</strong> zu einer geordneten Basis, auf der du <strong>Restaurantmarketing in der App</strong> aufbauen kannst.
                    Und Marketing hört auf, „noch eine zusätzliche Aufgabe“ zu sein: Es wird zu einer einfachen, konkreten und messbaren Gewohnheit.
                </p>
            </div>

            <div class="container mt-4 text-center">

                <h3 class="font-semibold mb-4">Infografik zur Funktionsweise von Kundenverwaltung und Marketing in der Ristora.app-App</h3>
                <h4 class="font-normal text-sm mb-4">Konfiguriere und nutze die Kundenreaktionen auf den automatischen Versand von Umfragen, Gutscheinen, Treuekarten und begrüße Kunden bei ihrer Rückkehr.</h4>
                <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="/assets/images/media/modules/gestione-clienti-marketing/gestione-clienti--e-marketing-ristoranti-con-ristopilot.jpg" alt="Funktionsweise von Kundenverwaltung und Restaurantmarketing mit Ristora.app">
                </div>

            </div>

            <!-- CAMPAGNE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Marketingverwaltung: Kampagnen per E-Mail oder Telegram, mit sofortigem oder geplantem Versand ⏱️📩
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Eine Kampagne zu erstellen ist ein klarer Prozess: Du wählst die Zielgruppe, den Kanal (E-Mail oder Telegram), schreibst die Nachricht und sendest sie.
                    Aber der echte Unterschied ist, dass du es nicht „auf die Schnelle“ machen musst: Du kannst den <strong>Versand auch planen</strong>
                    (perfekt für Geburtstage, Feiertage, zeitlich begrenzte Aktionen oder ruhige Zeiten).
                </p>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Das Schöne daran ist, dass du nicht wahllos an alle sendest: Mit der <strong>Restaurant-Marketingverwaltung</strong> von Ristora.app kannst du Kommunikation erstellen,
                    die dank <strong>dynamischer Variablen</strong> wie handgeschrieben wirkt.
                    Das Ergebnis: ein menschlicherer Ton, eine glaubwürdigere Nachricht und eine höhere Wahrscheinlichkeit, dass der Kunde tatsächlich reserviert. 🙂
                </p>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Restaurantmarketing in der App: Gutscheine und Sonderangebote innerhalb von Kampagnen 🎁
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Wenn du Kommunikation in „sofortiges Handeln“ verwandeln möchtest, kannst du die Kampagne mit einem Gutschein oder Angebot kombinieren.
                        Das ist der einfachste Weg, eine Nachricht in eine Reservierung zu verwandeln: klare Aktion, klare Frist, klarer Vorteil.
                        Und vor allem: Du kannst Gutscheine per E-Mail oder Telegram versenden, ohne Codes manuell verwalten oder endlose Nachrichtenketten führen zu müssen.
                    </p>
                </div>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Restaurant-Marketingverwaltung: Du weißt, wer empfängt, wer liest und was funktioniert 📈
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Kampagnen ohne Messung zu machen ist wie die Speisekarte zu ändern, ohne auf die Kunden zu hören.
                        Ristora.app enthält einen Analysebereich, der dir hilft, den Status der Kampagnen zu verstehen: wie viele Nachrichten gesendet wurden, wie viele gelesen wurden und welche Kommunikation
                        die besten Ergebnisse erzielt, sodass du <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken und Berichte">messen kannst, was wirklich funktioniert</a>, ohne raten zu müssen.
                    </p>
                </div>
            </div>


            <!-- SONDAGGI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurantmarketing in der App: Umfragen nach dem Service, um Kunden zu binden, Bewertungen zu erhalten und die Reputation zu schützen ⭐️🛡️
                </h2>

                <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                    <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                        <!-- Testo -->
                        <div class="md:w-7/12">
                            <p class="mt-6 text-base leading-7 text-gray-700">
                                <strong>Umfragen</strong> sind ein sehr wirkungsvolles Werkzeug für <strong>Kundenverwaltung und Restaurantmarketing</strong>, weil sie drei Dinge gleichzeitig tun:
                                Sie verbessern das Erlebnis, erhöhen die Wiederkehr und helfen dir, deine Online-Reputation intelligent zu verwalten.
                                Nachdem der Kunde dein Lokal besucht hat, kannst du automatisch eine Umfrage senden, um das letzte Erlebnis zu bewerten.
                            </p>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                                Du kannst entscheiden, <strong>nach wie vielen Stunden</strong> die Umfrage versendet wird und einen <strong>Gratis-Gutschein</strong>
                                anhängen, der dem Kunden <strong>nach dem Ausfüllen</strong> automatisch gesendet wird.
                            </p>
                            <p class="mt-6 text-base leading-7 text-gray-700">

                                Außerdem kannst du einen <strong>durchschnittlichen Zufriedenheitsschwellenwert</strong> festlegen: Ist der Kunde zufrieden und das <strong>Feedback positiv</strong>, kannst du um eine Bewertung
                                mit direktem Link zu Google oder den Kanälen deiner Wahl bitten.
                            </p>
                            <p class="mt-6 text-base leading-7 text-gray-700">
                                Ist das <strong>Feedback dagegen negativ</strong>, kannst du eingreifen, bevor daraus eine öffentliche Bewertung wird,
                                indem du den erfassten Kunden direkt kontaktierst und die Unzufriedenheit auflöst.
                            </p>
                        </div>

                        <!-- Immagine -->
                        <div class="md:w-5/12 flex-none flex flex-col items-center">

                            <!-- Didascalia -->
                            <p class="mb-3 text-sm text-gray-500 text-center">
                                WhatsApp-Nachricht an den Kunden nach dem Service mit Bitte um Teilnahme an einer Umfrage
                            </p>

                            <!-- Immagine -->
                            <img
                                src="/assets/images/media/modules/gestione-clienti-marketing/sondaggio-ristopilot-invito-cliente-a-compilare-sondaggio-per-clienti-e-marketing-ristorante.jpg"
                                alt="Automatische WhatsApp-Nachricht von Ristora.app mit Umfrageanfrage an den Kunden"
                                class="w-80 max-w-sm h-auto object-contain"
                            />

                        </div>

                    </div>
                </div>


                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Kundenverwaltung und Restaurantmarketing: mehr Antworten dank personalisierter Nachrichten (auch mit dynamischen Variablen) ✍️
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Du kannst Text und Betreff der Umfrage-Nachricht konfigurieren und sie <strong>menschlicher</strong> gestalten, indem du <strong>dynamische Variablen verwendest, um jeden einzelnen Kunden direkt anzusprechen</strong>.
                        Der Kunde fühlt sich wirklich beachtet, antwortet eher und du sammelst nützliches Feedback zur Verbesserung.
                    </p>
                </div>
            </div>


            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Kundenverwaltung und Restaurantmarketing: elektronische Treuekarte mit Punkten, Prämien und Rabattstufen 🎁📲
                </h2>

                <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                    <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                        <!-- Testo -->
                        <div class="md:w-7/12">
                            <p class="mt-6 text-base leading-7 text-gray-700">
                                Die elektronische <a href="/de/funktionen/treuekarte" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Elektronische Ristora.app-Treuekarte">Treuekarte</a> ist das direkteste Werkzeug, um einen
                                „zufriedenen“ Kunden in einen „Stammkunden“ zu verwandeln. Es geht nicht um zufällige Rabatte, sondern um einen klaren und
                                motivierenden Mechanismus: Der Kunde sammelt Punkte und sieht, dass sich Wiederkommen lohnt. Du hingegen hast ein geordnetes
                                und automatisiertes System, das <strong>Treue belohnt</strong>, ohne dein Leben komplizierter zu machen.
                            </p>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                                Die Treuekarte wird einfach aktiviert und beworben: Du kannst sie über einen <strong>Link</strong>
                                oder <strong>QR-Code</strong> im Lokal, auf der Website und in sozialen Medien teilen. Du kannst ein eigenes
                                Registrierungsformular konfigurieren, <strong>Willkommenspunkte</strong> festlegen, <strong>Punkte pro ausgegebenem Euro</strong> vergeben
                                und <strong>Rabattstufen</strong> erstellen (z. B. wie viele Punkte nötig sind, um einen Euro-Rabatt auf den
                                Gesamtbon zu erhalten).
                            </p>
                        </div>

                        <!-- Immagine -->
                        <div class="md:w-5/12 flex-none flex flex-col items-center">

                            <!-- Didascalia -->
                            <p class="mb-3 text-sm text-gray-500 text-center">
                                WhatsApp-Nachricht für einen Kunden, der eine Treuekarte angefordert hat
                            </p>

                            <!-- Immagine -->
                            <img
                                src="/assets/images/media/modules/gestione-clienti-marketing/carta-fedelta-ristopilot-per-gestione-clienti-e-marketing-ristorante.jpg"
                                alt="Elektronische Restaurant-Treuekarte"
                                class="w-full max-w-sm h-auto object-contain"
                            />

                        </div>

                    </div>
                </div>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Kundenverwaltungs- und Marketing-App: aktualisierbare Punkte und jederzeit sichtbare Kundenhistorie ✅
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Nach der Bezahlung kannst du die Punktevergabe auch direkt aus dem Kundenprofil verwalten.
                        Und das Nützlichste ist die Transparenz: Im Kundenprofil siehst du hilfreiche Informationen und Historien, um zu verstehen, wen du vor dir hast,
                        und du kannst diese Daten für gezielte Kampagnen, Gutscheine und Veranstaltungseinladungen verwenden (auch über den <a href="/de/funktionen/kalender-mit-erinnerungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kalender">Kalender</a> verwaltbar).
                    </p>
                </div>

                <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Restaurantmarketing in der App: Treue wird zum Treibstoff für wirksamere Kampagnen 🎯
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Die Treuekarte dient nicht nur dazu, „Punkte zu vergeben“: Sie hilft dir, Kunden nach Treue und Häufigkeit zu segmentieren.
                        So kannst du wirklich diejenigen belohnen, die oft zurückkehren, diejenigen reaktivieren, die lange nicht mehr da waren, und relevantere Kommunikation aufbauen.
                        In der Praxis: weniger Verschwendung, mehr Ergebnisse.
                    </p>
                </div>
            </div>


            <!-- SEGMENTAZIONE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Kundenverwaltungs- und Marketing-App: Kundensegmentierung, um wirklich relevante Nachrichten zu senden 🎯
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Eine nützliche Nachricht ist nicht die „schöne“ Nachricht, sondern die, die die richtige Person erreicht.
                    Deshalb ist Segmentierung das Herzstück des <strong>Restaurantmarketings in der App</strong>.
                    Du kannst gezielte Zielgruppen anhand praktischer Kriterien erstellen, wie <strong>Kunden, die lange nicht zurückgekehrt sind</strong>, <strong>treue Kunden</strong>,
                    <strong>besondere Anlässe</strong> (Geburtstage) und andere operative Informationen.
                </p>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Möchtest du Kunden reaktivieren, die seit Monaten nicht mehr gekommen sind? Wähle „inaktive“ Kunden aus und sende eine Kampagne mit einer klaren Einladung.
                    Möchtest du eine schwache Uhrzeit stärken? Kommuniziere nur mit den am besten passenden Personen und biete eine zeitlich begrenzte Aktion an.
                    Möchtest du Geburtstage pflegen? Du kannst spezielle Sendungen mit personalisierten Nachrichten planen. 🎂
                </p>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Kundenverwaltung und Restaurantmarketing: Kommunikation nur mit Einwilligung (kein Spam) ✅
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Kommunikation funktioniert, wenn sie respektvoll ist. Deshalb werden Kontakte mit ausdrücklicher Einwilligung verwaltet:
                        Du sendest Marketingnachrichten nur an diejenigen, die dies autorisiert haben. Das ist ein doppelter Vorteil: Der Kunde vertraut dir mehr und Kampagnen funktionieren besser,
                        weil sie Menschen ansprechen, die wirklich interessiert sind.
                    </p>
                </div>
            </div>


            <!-- GESTIONE CLIENTI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Kundenverwaltung für Restaurants: wie Daten hereinkommen, wie du sie organisierst und warum sie deine Arbeit vereinfachen 🧠
                </h2>

                <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                    <!-- Testo -->
                    <div class="md:w-7/12">
                        <p class="mt-6 text-base leading-7 text-gray-700">
                            <strong>Kundenverwaltung für Restaurants</strong> funktioniert, wenn die Daten mühelos eingehen.
                            Kontakte können automatisch aus der <a href="/de/funktionen/reservierungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Digitale Reservierungsagenda in der Ristora.app-App">Reservierungsverwaltung</a>, Treueprogrammen, Gutscheinen, Umfragen und Online-Formularen gesammelt werden.
                            So wächst die Kundendatenbank auf natürliche Weise, während du einfach deine Arbeit machst: Gäste willkommen heißen und sie gut bedienen.
                        </p>

                        <p class="mt-6 text-base leading-7 text-gray-700">
                            Und wenn du bereits eine Kundenliste hast? Du kannst sie importieren (zum Beispiel aus CSV oder Excel) und die wichtigsten Felder wie Name, E-Mail und Telefonnummer integrieren.
                            So startest du nicht bei null: Du kannst sofort geordnet kommunizieren.
                        </p>
                    </div>

                    <!-- Immagine -->
                    <div class="md:w-5/12 flex-none flex flex-col items-center">

                        <!-- Didascalia -->
                        <p class="mb-3 text-sm text-gray-500 text-center">
                            Reservierte Kunden des Tages mit Reservierungsliste und sichtbarer Pax-Tabelle pro Zeitfenster 
                        </p>

                        <!-- Immagine -->
                        <img
                            src="/assets/images/media/modules/gestione-clienti-marketing/dettaglio-lista-prenotazioni-ristorante-accettate-e-pax-per-slot-orario-del-giorno-ristopilot.jpg"
                            alt="Detailansicht der Ristora.app-App für Restaurantreservierungen, Liste akzeptierter Reservierungen und Pax pro Zeitfenster"
                            class="w-auto max-w-sm h-auto object-contain"
                        />

                    </div>

                </div>


                <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Kundenverwaltungs- und Marketing-App: Verwalte alles auch vom Smartphone oder Tablet aus 📱
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Du musst nicht vor dem PC sitzen: Das Panel ist auch für die Nutzung auf dem Handy konzipiert.
                        Du kannst Kampagnen erstellen, Texte ändern, Ergebnisse prüfen und die Kundenbasis verwalten, wo immer du bist.
                        Das ist Marketing „für Gastronomen“, nicht „fürs Büro“.
                    </p>
                </div>
            </div>


            <!-- WALKTHROUGH -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurantmarketing in der App: wie es in der Praxis funktioniert (in 8 Schritten) ⚙️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>Kunden gelangen durch Reservierungen, Gutscheine, Formulare, Umfragen und elektronische Treuekarten in deine Datenbank.</li>
                    <li>Du prüfst Einwilligungen und verfügbare Kanäle (E-Mail und/oder Telegram, und falls nötig SMS).</li>
                    <li>Du erstellst eine Kampagne und wählst die Zielgruppe mit Filtern und Segmentierung aus.</li>
                    <li>Du schreibst eine klare Nachricht mit dynamischen Variablen, um sie persönlicher zu machen.</li>
                    <li>Wenn du willst, fügst du einen Gutschein hinzu, um Conversion und Wiederkehr zu steigern.</li>
                    <li>Du aktivierst Umfragen nach dem Service mit automatischem Versand nach X Stunden und Gratis-Gutschein nach dem Ausfüllen.</li>
                    <li>Du setzt eine positive Schwelle für Bewertungsanfragen und verwaltest negatives Feedback, indem du den Kunden kontaktierst.</li>
                    <li>Du analysierst die Ergebnisse und verbesserst dich mit der Zeit. 📈</li>
                </ol>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    So wird Restaurant-Marketingverwaltung zu einem leichten, wiederholbaren und endlich nützlichen Prozess.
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
                        <strong>Kundenverwaltung und Restaurantmarketing</strong> funktionieren am besten, wenn sie mit Modulen verbunden sind, die
                        Kontakte sammeln, Zufriedenheit messen und einen Besuch in eine Rückkehr verwandeln.
                    </p>
                    </div>

                    <!-- 4 righe separate -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
                    <a href="/de/funktionen/treuekarte"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🎟️
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Treuekarte
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Punkte und Prämien, um Kunden zurückzubringen: Die Kundendatenbank wird zu einem einfachen, nachvollziehbaren und motivierenden Treueprogramm.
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
                        ⭐
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Kundenumfrage
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Feedback nach dem Service: Belohne das Ausfüllen mit einem Gutschein und verwalte deine Reputation, bevor sie online endet.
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
                            Kontakte kommen bereits „sauber“ und organisiert herein: mehr nachvollziehbare Reservierungen, mehr Kundenbasis für gezieltes Marketing.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Zum Modul
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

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
                            Berichte und Diagramme: Du misst Kampagnen, Wiederkehr und Kundenverhalten, sodass du dich im Laufe der Zeit verbesserst, ohne „nach Gefühl“ zu handeln.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Zum Modul
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>
                    </div>
                </div>
            </div>


            <!-- CTA -->
            <div class="mx-auto mt-16 max-w-3xl text-center sm:mt-20">
                <h3 class="text-xl font-semibold text-gray-900">
                    Kundenverwaltung und Restaurantmarketing: Probiere es jetzt aus (begrenzte Tests) 🚀
                </h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Möchtest du live sehen, wie einfach es sein kann, Kunden mit gezielten Kampagnen, Gutscheinen, Umfragen und elektronischen Treuekarten zurückzubringen?
                    <strong>Teste die Suite jetzt</strong>: Die verfügbaren Testversionen sind begrenzt.
                </p>

                <div class="mt-6">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                    class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Demo anfordern
                    </a>
                </div>

                <p class="mt-6 pb-6 text-base leading-7 text-gray-700">
                    Weniger leere Tische, mehr Wiederkehrer, mehr Kontrolle. Und mehr Zeit, um Gastronomie richtig zu machen. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

@endsection
