@extends('layouts.landing')

@section('title')
Reservierungszentrale für Restaurants: keine verpassten Anrufe mehr | Risto Pilot
@endsection

@section('meta_description')
Verwalten Sie Anrufe und Reservierungen ohne Chaos: Die Risto Pilot Reservierungszentrale hilft dem Restaurant, keine Anfragen zu verlieren, Kundendaten zu erfassen und Tische sowie Verfügbarkeiten schnell und professionell zu koordinieren.
@endsection

@section('og_title')
Reservierungszentrale für Restaurants: keine verpassten Anrufe mehr | Risto Pilot
@endsection

@section('og_description')
Verwalten Sie Anrufe und Reservierungen ohne Chaos: Die Risto Pilot Reservierungszentrale hilft dem Restaurant, keine Anfragen zu verlieren, Kundendaten zu erfassen und Tische sowie Verfügbarkeiten schnell und professionell zu koordinieren.
@endsection

@section('meta_keywords')
reservierungszentrale restaurant, telefonzentrale restaurant, anrufmanagement restaurant, reservierungssoftware restaurant telefon, telefonische restaurantreservierungen, virtuelle telefonzentrale restaurant, reservierungssystem restaurant, verwaltung von reservierungsanfragen restaurant, keine anrufe im restaurant verpassen, tischverwaltung restaurant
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
            background-image: url('{{asset('assets/images/media/modules/pagina-ivr-centralino-telefonico-prenotazioni.jpg')}}');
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
                                    Telefonzentrale: mehr Reservierungen, weniger Anrufe im Restaurant       
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Jeder Anruf wird zu einer verwalteten und nachverfolgbaren Reservierung
                            </p>
                            <div class="fs-16 mb-1 text-fixed-white op-7">
                                Jeder Anruf wird erfasst, gesteuert und in eine Reservierung umgewandelt, die sofort im Kalender eingetragen wird.
                            </div>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                <strong>Das Ergebnis? Weniger Zeit am Telefon, weniger No-Shows und mehr Gäste im Restaurant.</strong>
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
                        Telefonzentrale
                    </li>
                </ol>
            </div> 

            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Restaurant-Reservierungs-Telefonzentrale
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Entdecke, wie du mit dem innovativen Restaurant-Reservierungssystem von Risto Pilot mehr Kunden erreichst und Zeit sparst ☎️📲
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Wenn du ein Restaurant führst, weißt du es bereits: <strong>telefonische Reservierungen kommen nicht „wenn du Zeit hast“</strong>. Sie kommen mitten im Service, wenn du ein Problem im Gastraum löst, wenn
                    die Leitung unterbrochen wird oder wenn das Lokal geschlossen ist. Und jeder verpasste Anruf ist nicht nur ein Telefonat: Oft ist es ein Tisch, der woanders hingeht.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Mit <strong>Risto Pilot</strong> kannst du den klassischen Anruf in einen modernen und automatischen Prozess verwandeln: <strong>Telefonzentrale (IVR) + WhatsApp + elektronischer Reservierungskalender</strong>. Das Ergebnis? 📌 Mehr
                    abgefangene Anfragen, weniger Zeit am Telefon, weniger verlorene Anfragen und <a href="/de/funktionen/reservierungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Reservierungskalender">Reservierungen</a> ordentlich in der App, plus nützliche Kontakte, um Kunden mit <a href="/de/funktionen/kunden-und-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kundenverwaltung & Marketing">gezielten Kampagnen</a> zurückzubringen.
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Der Kunde wählt: selbstständig reservieren oder mit einem Mitarbeiter sprechen</li>
                    <li>✅ Reservierungen, Änderungen und Stornierungen per WhatsApp verwaltbar</li>
                    <li>✅ Benachrichtigungen an das Restaurant über die Risto-Pilot-App, WhatsApp und/oder Telegram</li>
                    <li>✅ Elektronischer Reservierungskalender immer aktuell und für das Team einsehbar</li>
                    <li>✅ Weniger No-Shows und mehr Kontrolle über Sitzplätze und Zeitfenster dank <a href="/de/funktionen/statistiken" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiken">Statistiken und Berichten</a></li>
                </ul>
            </div>


            <!-- SEZIONE 1 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Telefonzentrale: Warum „nicht antworten“ bedeutet, Reservierungen zu verlieren ☎️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Telefonanrufe richten sich nicht nach den Schichten des Personals. Und in Stoßzeiten bedeutet das Antworten, die Arbeit zu unterbrechen: Wer an der Kasse ist, stoppt, wer im Gastraum ist, verliert den Faden, wer in der Küche ist ... kann verständlicherweise
                    den Herd nicht verlassen.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Es geht nicht darum, „mehr Anrufe zu machen“. Es geht darum, <strong>jeden Anruf in einen geordneten Reservierungskanal zu verwandeln</strong>, ohne dass alles von der unmittelbaren Verfügbarkeit abhängt. Genau
                    hier kommt die <strong>Restaurant-Telefonzentrale</strong> von Risto Pilot ins Spiel.
                </p>
            </div>


            <!-- SEZIONE 2 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Reservierungs-Telefonzentrale: So funktioniert das IVR von Risto Pilot 📞➡️📲
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Wenn ein Kunde anruft, antwortet die <strong>Restaurant-Reservierungs-Telefonzentrale</strong> automatisch mit einer klaren und sehr schnellen Sprachnachricht. Der Kunde wählt über die Telefontastatur:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>1</strong> = erhält eine WhatsApp-Nachricht mit dem Link zur Reservierung</li>
                    <li><strong>2</strong> = wird zu einem Mitarbeiter weitergeleitet (an die vom Restaurant gewählte Nummer)</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    In der Praxis: <strong>Das Telefon hört auf, ein Engpass zu sein</strong>, und wird zu einem geführten System. Der Kunde bleibt nicht „in der Warteschleife hängen“, das Restaurant muss nicht hetzen, und die Reservierung landet dort,
                    wo sie hingehört: im elektronischen Reservierungskalender.
                </p>


                <div class="container mt-4 text-center">

                    <h3 class="font-semibold mb-4">Infografik zur Funktionsweise der Restaurant-Reservierungs-Telefonzentrale</h3>
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                        <img src="/assets/images/media/modules/centralino-telefonico-prenotazioni/ristopilot-infografica-centralino-telefonico-prenotazioni.jpg" alt="Infografik zur Funktionsweise der Restaurant-Reservierungs-Telefonzentrale von Risto Pilot">
                    </div>

                </div>

                <blockquote class="mt-8 rounded-lg border-l-4 border-indigo-600 bg-gray-50 p-6">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Dies ist ein Beispiel dafür, was die Stimme der Telefonzentrale sagen wird:</strong><br>
                        „Danke, dass Sie das Restaurant angerufen haben. Um einen Tisch zu reservieren, drücken Sie 1. Um mit einem Mitarbeiter zu sprechen, drücken Sie 2.“
                    </p>
                </blockquote>

            </div>


            <!-- SEZIONE 3 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Telefonische Reservierungen mit Telefonzentrale: vom WhatsApp des Kunden zum Reservierungsformular 🟢
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Wenn der Kunde die Option „reservieren“ wählt, erhält er sofort eine WhatsApp-Nachricht mit einem Link. Der Link führt zu einem einfachen, geführten und schnellen Formular. Der Kunde gibt die wesentlichen Daten ein (Plätze, Datum, Uhrzeit,
                    Notizen) und sendet die Anfrage.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Klarer Vorteil für den Gastronomen:</strong> Der Kunde schließt die Reservierung ab, ohne das Telefon zu blockieren, und <strong>die Anfrage kommt bereits geordnet</strong> im System an. 🕒
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Klarer Vorteil für den Kunden:</strong> Er reserviert mit wenigen Klicks, auch wenn das Restaurant beschäftigt oder außerhalb der Öffnungszeiten ist. 📲
                </p>
            </div>


            <!-- SEZIONE 4 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Reservierungen über die Telefonzentrale: Alles landet im elektronischen Reservierungskalender (und nichts geht mehr verloren) 🗓️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Der Unterschied zwischen „einer schnell aufgenommenen Reservierung“ und einer gut verwalteten Reservierung ist nur eines: <strong>Nachverfolgbarkeit</strong>.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Mit <strong>Restaurant-Reservierungen über die Telefonzentrale</strong> von Risto Pilot landet jede Anfrage im elektronischen Reservierungskalender: dem Arbeitsinstrument des Personals. Und das Team erhält Benachrichtigungen über die <strong>Risto-Pilot-App</strong>, <strong>WhatsApp</strong> und/oder <strong>Telegram</strong>, sodass man nicht „am Telefon sitzen“ muss, um zu verstehen, was passiert.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Außerdem erkennt das System die Telefonnummer: Wenn es sich um einen bereits vorhandenen Kunden handelt, fordert das Formular nur die notwendigen Daten an. ✅ Weniger Reibung, mehr Conversions.
                </p>


                <div class="container mt-4 text-center">

                    <h3 class="font-semibold mb-4">Sieh dir das Video zur Nutzung der Telefonzentrale für Restaurant-Reservierungen an</h3>
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                        <iframe
                                src="https://www.youtube.com/embed/Ng6npCmn3wE"
                                title="Wie man Reservierungen mit Risto Pilot verwaltet"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                style="position: absolute; top:0; left:0; width:100%; height:100%;">
                        </iframe>
                    </div>
                    <p class="text-textmuted fs-15 mt-3">
                        <a class="ti-btn bg-success/10 text-success hover:bg-success hover:text-white" href="https://www.youtube.com/playlist?list=PLkdD53R2TKpv4AaUkRQdyZXbbVTxyKkBS">Sieh dir die vollständige Playlist an</a>
                    </p>
                </div>

            </div>


            <!-- SEZIONE 5 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Reservierungs-Telefonzentralen: annehmen, ändern oder ablehnen mit einem Klick (ohne endlosen Hin-und-her-Austausch) ✅
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Die Kommunikation rund um Reservierungen wird schnell und sauber. Nachrichten, die an das Restaurant und den Kunden gesendet werden, können Interaktionsschaltflächen enthalten (z. B. „Reservierung ansehen“).
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win für den Gastronomen:</strong> Man sieht die Historie des Kunden und entscheidet sofort, ob angenommen, geändert oder abgelehnt wird. Kein Pingpong mit Anrufen. 🔁
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win für den Kunden:</strong> Er erhält immer den aktuellen Status der Reservierung und weiß, was ihn erwartet. 👍
                </p>
            </div>


            <!-- SEZIONE 6 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Telefonische Reservierungen mit Telefonzentrale: Der Kunde ändert oder storniert selbstständig (und du sparst Stunden) ⏱️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Eine der „teuersten“ Dinge für ein Restaurant sind kleine Änderungen: „Verschieben wir es um eine halbe Stunde“, „wir sind 7 statt 6“, „ich füge eine Notiz hinzu“.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Mit <strong>telefonischen Reservierungen mit Telefonzentrale</strong> und WhatsApp-Verwaltung kann der Kunde <strong>Uhrzeit, Plätze, Notizen</strong> und sogar <strong>stornieren</strong> selbstständig ändern.
                    Wenn das passiert, erhältst du eine Benachrichtigung und kannst es wie eine neue Anfrage behandeln.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win für den Gastronomen:</strong> weniger Telefonate, weniger Unterbrechungen, Reservierungskalender immer aktuell. 🧠
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win für den Kunden:</strong> Freiheit und Geschwindigkeit: kein Warten, kein „rufen Sie später noch einmal an“. 📲
                </p>
            </div>

            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <div class="flex flex-col md:flex-row md:items-center md:gap-8">

                    <!-- Testo -->
                    <div class="md:w-2/3">
                        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                            Telefonische Reservierungen mit Telefonzentrale: Der Kunde ändert oder storniert selbstständig (und du sparst Stunden) ⏱️
                        </h2>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Eine der „teuersten“ Dinge für ein Restaurant sind kleine Änderungen: „Verschieben wir es um eine halbe Stunde“, „wir sind 7 statt 6“, „ich füge eine Notiz hinzu“.
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Mit <strong>telefonischen Reservierungen mit Telefonzentrale</strong> und WhatsApp-Verwaltung kann der Kunde
                            <strong>Uhrzeit, Plätze, Notizen</strong> und sogar <strong>stornieren</strong> selbstständig ändern.
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Der Kunde kann die Änderungen <strong>direkt über WhatsApp mithilfe spezieller Schaltflächen</strong> vornehmen. 
                            Wenn das passiert, erhältst du eine Benachrichtigung und kannst es wie eine neue Anfrage behandeln.
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            <strong>All win für den Gastronomen:</strong> weniger Telefonate, weniger Unterbrechungen, Reservierungskalender immer aktuell. 🧠
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            <strong>All win für den Kunden:</strong> Freiheit und Geschwindigkeit: kein Warten, kein „rufen Sie später noch einmal an“. 📲
                        </p>
                    </div>

                    <!-- Immagine -->
                    <div class="mt-6 md:mt-0 md:w-1/3 flex justify-center">
                        <img
                            src="/assets/images/media/modules/centralino-telefonico-prenotazioni/ristopilot-whatsapp-user-prenotazione-accettata-modificabile-in-autonomia.jpg"
                            alt="Eigenständige Verwaltung von Reservierungen durch den Kunden über interaktive WhatsApp-Nachrichten von Risto Pilot"
                            class="max-w-full h-auto"
                        />
                    </div>

                </div>
            </div>



            <!-- SEZIONE 7 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Reservierungs-Telefonzentrale: weniger No-Shows, mehr Kontrolle über Plätze und Zeitfenster 🚫
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Ein No-Show ist kein „Pech“. Es ist oft ein Prozessproblem: Bestätigungen, Kommunikation, nicht registrierte Stornierungen, ungewollte Überbuchung.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Mit der <strong>Restaurant-Reservierungs-Telefonzentrale</strong> kannst du:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Stornierungen und Änderungen automatisch und nachvollziehbar erfassen</li>
                    <li>✅ Die Anzahl der reservierbaren Plätze für jedes wöchentliche Zeitfenster einfach konfigurieren</li>
                    <li>✅ Unbeherrschbare Spitzen und Überbuchungen vermeiden, indem du die Plätze besser verteilst</li>
                    <li>✅ (Falls in deiner Konfiguration vorgesehen) Bestätigungen und Garantieoptionen aktivieren, um No-Shows zu reduzieren</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Praktisches Ergebnis:</strong> weniger „überraschend“ leere Tische und ein besser steuerbarer Service, auch an schwierigen Tagen. 🍽️
                </p>
            </div>


            <!-- SEZIONE 8 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Telefonzentrale: lokale Rufnummer und Weiterleitung zum Mitarbeiter 🔁
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Die <strong>Restaurant-Telefonzentrale</strong> kann auf Wunsch eine <strong>lokale Telefonnummer</strong> haben. Wenn der Kunde mit einer Person sprechen möchte, drückt er einfach 2 und der Anruf
                    wird <strong>an die vom Restaurant gewählte Nummer weitergeleitet</strong>.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Das ist wichtig, weil das System flexibel bleibt: <strong>Automatisierung, wenn sie nötig ist</strong>, aber mit der Möglichkeit, an einen Mitarbeiter zu übergeben, wenn die Anfrage speziell ist oder wenn du
                    die Beziehung selbst steuern möchtest. 🤝
                </p>
            </div>


            <!-- SEZIONE 9 -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <div class="flex flex-col md:flex-row md:items-center md:gap-8">

                <!-- Testo -->
                <div class="md:w-2/3">
                    <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Restaurant-Reservierungen über die Telefonzentrale: heute mehr nützliche Kontakte, morgen mehr wiederkehrende Kunden 💌
                    </h2>

                    <p class="mt-4 text-base leading-7 text-gray-700">
                        Jede Reservierung ist nicht nur ein Tisch: sie ist ein echter Kontakt, eine Vorliebe, ein Anlass, eine Beziehung.
                        Und hier geschieht die „nützliche“ Magie (nicht die Blendwerk-Magie):
                        <strong>die in den Kalender eingetragenen Kontakte werden zur Grundlage für gezieltes Marketing</strong>.
                    </p>

                    <p class="mt-4 text-base leading-7 text-gray-700">
                        Mit Risto Pilot kannst du, wenn der Kunde
                        <strong>die Zustimmung zu Marketingkommunikation</strong> gegeben hat,
                        diese Daten für intelligente Kampagnen innerhalb der App nutzen:
                    </p>

                    <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                        <li>🎂 Geburtstage und besondere Anlässe (gezielte Nachrichten, kein Spam)</li>
                        <li>📉 Schwächere Tage und Uhrzeiten (intelligente Aktionen zum Füllen)</li>
                        <li>🎉 Besondere Veranstaltungen und Themenabende (Einladungen an die richtigen Kunden)</li>
                    </ul>

                    <p class="mt-4 text-base leading-7 text-gray-700">
                        <strong>Total all win:</strong> das Restaurant füllt besser, der Kunde erhält relevante Angebote,
                        und die Kommunikation wird respektvoller (weil sie auf Zustimmung und Interesse basiert). ✅
                    </p>
                </div>

                <!-- Immagine -->
                <div class="mt-6 md:mt-0 md:w-1/3 flex justify-center">
                    <img
                        src="/assets/images/media/modules/centralino-telefonico-prenotazioni/ristopilot-centralino-telefonico-invio-messaggio-whatsapp-al-cliente-per-prenotare.jpg"
                        alt="Restaurant-Reservierungs-Telefonzentrale von Risto Pilot, die dem Kunden eine WhatsApp-Nachricht zum Reservieren sendet"
                        class="max-w-full h-auto"
                    />
                </div>

            </div>
        </div>


            <!-- SEZIONE 10 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Reservierungs-Telefonzentralen: Wann sie wirklich den Unterschied machen (praxisnahe Fälle) 🕒
                </h2>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>📞 Leitung besetzt oder Personal beschäftigt: der Kunde reserviert trotzdem</li>
                    <li>🌙 Außerhalb der Öffnungszeiten: der Anruf geht nicht verloren, sondern wird umgewandelt</li>
                    <li>⚡ Technische Probleme oder chaotische Momente: das IVR sorgt für Ordnung</li>
                    <li>🍽️ Während des Service: weniger Unterbrechungen, mehr Konzentration auf den Gast im Gastraum</li>
                </ul>
            </div>


            <!-- SEZIONE 11 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Telefonische Reservierungen mit Telefonzentrale: wie man sie in wenigen Schritten aktiviert ⚙️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>Wähle die Rufnummer</strong> (lokal) und konfiguriere das IVR-Menü (Taste 1 / Taste 2)</li>
                    <li><strong>Richte die Weiterleitung ein</strong> an den Mitarbeiter (vom Restaurant gewählte Nummer)</li>
                    <li><strong>Personalisiere die WhatsApp-Nachricht</strong> und den Link zum Reservierungsformular</li>
                    <li><strong>Konfiguriere Plätze und Zeitfenster</strong>, um Überbuchungen zu vermeiden, mit der Verwaltung von <a href="/de/funktionen/tisch-und-raumverwaltung" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Tisch- und Saalverwaltung">Tischen und Sälen</a></li>
                    <li><strong>Aktiviere Benachrichtigungen</strong> in der Risto-Pilot-App, auf WhatsApp und/oder Telegram für das Team</li>
                    <li><strong>Verbinde die Formulare</strong> auch mit deinen Kanälen (Google, soziale Medien, Website) für Multichannel-Reservierungen</li>
                </ol>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Das Ergebnis ist ein Ablauf, in dem jeder Kanal zum selben Punkt führt: einem <strong>geordneten elektronischen Reservierungskalender</strong>. 🗓️
                </p>
            </div>


            <!-- SEZIONE 12 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Reservierungs-Telefonzentrale: häufig gestellte Fragen (FAQ) 🙋
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant-Reservierungs-Telefonzentrale: Muss der Kunde WhatsApp haben?</strong><br>
                    Empfehlenswert, weil es alles schneller macht. In jedem Fall kann das System immer die Option „mit einem Mitarbeiter sprechen“ vorsehen.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant-Telefonzentrale: Was ist, wenn der Kunde mit einer Person sprechen möchte?</strong><br>
                    Durch Drücken der 2 wird der Anruf an die vom Restaurant gewählte Nummer weitergeleitet. Die Automatisierung „kappt“ also nicht die Beziehung: sie organisiert sie.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Restaurant-Reservierungen über die Telefonzentrale: Sorgen Kundenänderungen für Chaos?</strong><br>
                    Nein: Jede Änderung kommt als nachverfolgbare und gemeldete Anfrage an. Und der Reservierungskalender bleibt in Echtzeit aktuell.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Telefonische Reservierungen mit Telefonzentrale: Wie werden Kundendaten verwendet?</strong><br>
                    Die Daten dienen zur Verwaltung von Reservierungen und – nur mit Zustimmung – zum Versand gezielter und relevanter Marketingkommunikation. Keine Kommunikation „mit der Gießkanne“.
                </p>
            </div>

            <!-- MODULI CORRELATI -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
                    <div class="flex items-start justify-between gap-6">
                    <div>
                        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Verwandte Module 🔗
                        </h2>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                        Die <strong>Restaurant-Telefonzentrale</strong> funktioniert am besten, wenn sie mit dem Ablauf verbunden ist:
                        Reservierung → Tischverfügbarkeit → Follow-up. Hier findest du die Module, die den Prozess vervollständigen.
                        </p>
                    </div>
                    </div>

                    <!-- 3 righe separate -->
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
                            Kernanwendungsfall: alle Anfragen (telefonisch und online) gelangen in den Reservierungskalender, mit Benachrichtigungen und schneller Bearbeitung.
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
                            Tischverwaltung
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Verfügbarkeit und Zuweisungen: Du kontrollierst Kapazität und Gastraum, vermeidest Überbuchungen und organisierst den Service ordentlich.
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
                            Automatisches Marketing
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Kundenreaktivierung und Follow-up: Du nutzt die über die Telefonzentrale gesammelten Kontakte, um gezielte Kampagnen,
                            Gutscheine und Erinnerungen zu versenden (nur an diejenigen, die zustimmen), und füllst so schwächere Zeiten.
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


            <!-- CTA FINALE -->
            <div class="mx-auto mt-16 max-w-3xl text-center sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Restaurant-Reservierungs-Telefonzentrale: Teste die Suite jetzt (begrenzte Testversionen) 🚀
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Wenn du live sehen möchtest, wie viel Zeit eine gut gemachte <strong>Restaurant-Reservierungs-Telefonzentrale</strong> freisetzen kann, ist der beste Weg einfach: <strong>ausprobieren</strong>.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>👉 Teste Risto Pilot jetzt:</strong> Die verfügbaren Testversionen sind begrenzt.                    
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Wenn du dir einen Testzugang sichern möchtest, dann tu es jetzt und bring Ordnung in deine Reservierungen (noch vor dem nächsten „Kampf“-Service). 😄
                </p>    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Fordere eine Demo an</strong> und entdecke, wie du Anrufe in geordnete Reservierungen im elektronischen Reservierungskalender verwandelst – mit weniger Telefonaten und mehr Kontrolle.
                </p>

                <div class="mt-8">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Demo anfordern
                    </a>
                </div>

                <p class="mt-4 pb-6 text-base leading-7 text-gray-700">
                    Die Testversionen sind begrenzt: Wenn du es ausprobieren möchtest, ist jetzt der richtige Zeitpunkt.
                </p>
            </div>

        </div>
    </section>
    
</div>

@endsection