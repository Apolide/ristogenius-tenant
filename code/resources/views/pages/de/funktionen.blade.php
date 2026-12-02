@extends('layouts.landing')


@section('title')
Funktionen der Restaurantsoftware: Reservierungen, Kasse, Marketing und Verwaltung | Ristora.app
@endsection

@section('meta_description')
Entdecken Sie die Funktionen von Ristora.app: Reservierungen, Telefonzentrale, Tischverwaltung, Kassensystem, KDS, Take-away, automatisiertes Marketing, Treueprogramme, Geschenkkarten und KI-Tools.
@endsection

@section('og_title')
Funktionen der Restaurantsoftware: Reservierungen, Kasse, Marketing und Verwaltung | Ristora.app
@endsection

@section('og_description')
Entdecken Sie eine Restaurantsoftware mit Reservierungen, Telefonzentrale, Tischverwaltung, Kassensystem, KDS, Take-away, Treueprogrammen, Geschenkkarten, automatisiertem Marketing und KI.
@endsection

@section('meta_keywords')
restaurant management software, restaurant software, restaurant software features, restaurant reservations, restaurant phone system, table management, restaurant POS, restaurant order management, restaurant KDS, restaurant takeaway, restaurant marketing automation, restaurant loyalty program, restaurant gift cards, AI restaurant software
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
            background-image: url('{{asset('assets/images/media/categories-home/suite-completa-gestionale-ristorante-ristopilot.jpg')}}');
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
                                    Die Funktionen von Ristora.app: mehr Kontrolle, weniger Komplexität im Lokal
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Alle Funktionen deines Restaurants in einer einzigen App, immer synchronisiert
                            </p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                Eine vollständige Suite, die Reservierungen, Gastraum, Küche, Lager, Kunden und Buchhaltung in einem einzigen System verbindet. Das Ergebnis? Weniger operatives Chaos, weniger Fehler und mehr Zeit, um dein Restaurant wachsen zu lassen.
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

    <section class="section text-defaulttextcolor dark:text-defaulttextcolor/70 section-bg !pt-2" id="features">
        <div class="container">
            <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
               Was sind die Funktionen von Ristora.app?
            </h1>

            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl mb-2">
                Entdecke die Funktionen der kompletten Suite für das Restaurantmanagement 🚀
            </h2>

            <div class="grid grid-cols-12 gap-x-6">
                <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                    <div class="box overflow-hidden">
                        <div class="box-body !p-0">
                            <div class="swiper mySwiper8">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="rtl:dir-rtl">
                                            <a href="/de/funktionen/statistiken" title="Statistiken im Ristora.app Verwaltungssystem für Restaurants">
                                                <img alt="Statistiken in der Ristora.app Restaurant-Suite" class="block-full"
                                                     src="{{asset('assets/images/media/categories-home/statistiche-ristorante-per-decisioni-consapevoli-in-app-ristorante.jpg')}}"
                                                     title="Statistiche nel gestionale per ristoranti Ristora.app" />
                                                <div class="blog-caption text-start bg-black bg-opacity-50 !px-[0.75rem] !py-[0.75rem]">
                                                    <p class="mb-2 text-xs">
                                                        Die Restaurant-App Ristora.app zeigt Berichte und Diagramme zu Verkäufen, Kosten und Leistung, um zu verstehen, was funktioniert, was verbessert werden sollte und um schnellere, fundiertere Entscheidungen zu treffen.
                                                    </p>
                                                    <h6 class="text-base font-semibold mb-2">Statistiken und grafische Berichte</h6>
                                                </div>
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-6 xl:col-span-6 lg:col-span-6 md:col-span-6 col-span-12">
                            <div class="box">
                                <a href="/de/funktionen/reservierungen" title="Reservierungsverwaltung im Ristora.app Verwaltungssystem für Restaurants">
                                    <img alt="Reservierungsverwaltung in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                         src="{{asset('assets/images/media/categories-home/prenotazioni-ristorante-app-gestione-ristorante.jpg')}}"
                                         title="Gestione Prenotazioni nel gestionale per ristoranti Ristora.app" />
                                </a>
                                <div class="box-body">
                                    <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/reservierungen" title="Reservierungsverwaltung im Ristora.app Verwaltungssystem für Restaurants">Reservierungsverwaltung</a>
                                    <p class="card-text text-textmuted mb-3">
                                        Das Restaurant-Reservierungssystem ermöglicht es Kunden, online zu reservieren, eine automatische Bestätigung zu erhalten, und erlaubt dem Restaurantbetreiber, Tische, Zeiten und Verfügbarkeiten auf einfache Weise zu verwalten.
                                    </p>
                                    <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/reservierungen" title="Reservierungsverwaltung entdecken - Ristora.app">Mehr erfahren</a>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-6 xl:col-span-6 lg:col-span-6 md:col-span-6 col-span-12">
                            <div class="box">
                                <a href="/de/funktionen/telefonanlage-mit-automatische-reservierungen" title="Telefonzentrale im Ristora.app Verwaltungssystem für Restaurants">
                                    <img alt="Telefonzentrale in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                         src="{{asset('assets/images/media/categories-home/centralino-telefonico-prenotazioni-ristorante-ristopilot.jpg')}}"
                                         title="Centralino Telefonico nel gestionale per ristoranti Ristora.app" />
                                </a>
                                <div class="box-body">
                                    <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/telefonanlage-mit-automatische-reservierungen"
                                       title="Telefonzentrale im Ristora.app Verwaltungssystem für Restaurants">Telefonzentrale</a>
                                    <p class="card-text text-textmuted mb-3">
                                        Die Telefonzentrale des Verwaltungssystems beantwortet Anrufe, leitet Kunden zu automatischen Reservierungen oder Informationen weiter und reduziert die telefonische Belastung des Personals. </p>
                                    <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/telefonanlage-mit-automatische-reservierungen" title="Telefonzentrale entdecken - Ristora.app">Mehr erfahren</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 xxl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/tisch-und-raumverwaltung" title="Intuitive Tischverwaltung im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Intuitive Tischverwaltung in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/sala-tavoli-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Gestione Tavoli Intuitiva nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/tisch-und-raumverwaltung"
                                               title="Intuitive Tischverwaltung im Ristora.app Verwaltungssystem für Restaurants">Gastraum- und Tischverwaltung</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Die Ristora.app App ermöglicht es, Gasträume und Tische einfach zu konfigurieren, um den Platz zu optimieren, den Servicefluss zu verbessern und die Wartezeiten der Kunden zu verkürzen.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/tisch-und-raumverwaltung" title="Intuitive Tischverwaltung entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/lieferantenbestellungen-und-einkaufsliste" title="Intelligente Einkaufsliste im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Intelligente Einkaufsliste in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/lista-della-spesa-e-ordini-fornitori-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Lista Spesa Intelligente nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/lieferantenbestellungen-und-einkaufsliste" title="Intelligente Einkaufsliste im Ristora.app Verwaltungssystem für Restaurants">Intelligente Einkaufsliste</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Direkt in der App erstellt sie automatische Einkaufslisten, schlägt Nachbestellungen bei Lieferanten vor, vergleicht Preise und hilft, Verschwendung, Engpässe und Beschaffungskosten zu reduzieren.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/lieferantenbestellungen-und-einkaufsliste" title="Intelligente Einkaufsliste entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/kalender-mit-erinnerungen" title="Kalender im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Kalender in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/calendario-scadenze--ed-eventi-ristorante-app-gestionale-ristorante.jpg')}}"
                                                 title="Calendario nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/kalender-mit-erinnerungen" title="Kalender im Ristora.app Verwaltungssystem für Restaurants">Kalender</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Direkt aus der Anwendung organisierst du Veranstaltungen, Fristen und operative Aktivitäten und sendest automatische Erinnerungen, um Vergesslichkeit, Verzögerungen und organisatorische Probleme im Lokal zu vermeiden.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/kalender-mit-erinnerungen" title="Kalender entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 xxl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/mitarbeiter-zeiterfassung" title="Zeiterfassung &amp; Mitarbeiter im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Zeiterfassung &amp; Mitarbeiter in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/timbrature-ore-lavoro-personale-app-gestione-ristorante.jpg')}}"
                                                 title="Timbrature &amp; Dipendenti nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/mitarbeiter-zeiterfassung"
                                               title="Zeiterfassung &amp; Mitarbeiter im Ristora.app Verwaltungssystem für Restaurants">Zeiterfassung &amp; Mitarbeiter</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Mit der Ristora.app App erfasst du die Anwesenheit des Personals, berechnest die geleisteten Stunden, schätzt die Stundenkosten und erstellst nützliche Berichte für die Personalverwaltung.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/mitarbeiter-zeiterfassung" title="Zeiterfassung &amp; Mitarbeiter entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/dienstplan" title="Dienstplan im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Dienstplan in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/turni-personale-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Agenda Turni nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/dienstplan" title="Dienstplan im Ristora.app Verwaltungssystem für Restaurants">Dienstplan</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Die Restaurantsoftware ermöglicht es dir, Schichten zu planen, Änderungen und Vertretungen zu verwalten und klar mit dem Team zu kommunizieren, um Fehler und Überschneidungen zu vermeiden.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/dienstplan" title="Dienstplan entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/bestellungen-und-kassensystem" title="Bestellungen und Kasse im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Bestellungen und Kasse in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/comande-e-cassa-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Comande e Cassa nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/bestellungen-und-kassensystem" title="Bestellungen und Kasse im Ristora.app Verwaltungssystem für Restaurants">Bestellungen und Kasse</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Die Anwendung Ristora.app ermöglicht es, digitale Bestellungen zu erstellen, den Bestellstatus zu überwachen und Konsum, Zahlungen und Belege in Echtzeit an der Kasse zu prüfen.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/bestellungen-und-kassensystem" title="Bestellungen und Kasse entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 xxl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/kundenbestellungen" title="Kundenbestellungen im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Tischbestellungen von Kunden in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/ordine-clienti-al-tavolo-del-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Ordini al tavolo dai Clienti nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/kundenbestellungen" title="Kundenbestellungen im Ristora.app Verwaltungssystem für Restaurants">Kundenbestellungen</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Kunden bestellen am Tisch über digitale Menüs, senden die Bestellung an die Küche, und das Restaurantverwaltungssystem steuert automatisch den Ablauf zwischen Gastraum, Küche und Kasse.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/kundenbestellungen" title="Kundenbestellungen entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/kitchen-display-system" title="KDS im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="KDS in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/kds-e-stampante-reparti-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="KDS nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/kitchen-display-system" title="KDS im Ristora.app Verwaltungssystem für Restaurants">KDS</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Das Kitchen Display System empfängt Bestellungen in Echtzeit, organisiert die Produktionsprioritäten und hilft der Küche, schneller, geordneter und fehlerfrei zu arbeiten.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/kitchen-display-system" title="KDS entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/takeaway-bestellungen" title="Takeaway im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Takeaway in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/takeaway-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Takeaway nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/takeaway-bestellungen" title="Takeaway im Ristora.app Verwaltungssystem für Restaurants">Takeaway</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Kunden bestellen von zu Hause, zahlen mit Karte oder bar, wählen Lieferung oder Abholung im Restaurant, und das Restaurantverwaltungssystem organisiert jede Bestellung automatisch.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/takeaway-bestellungen" title="Takeaway entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 xxl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/treuekarte" title="Treuekarte im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Treuekarte in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/fidelity-card-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Fidelity Card nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/treuekarte" title="Treuekarte im Ristora.app Verwaltungssystem für Restaurants">Treuekarte</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Das Restaurantverwaltungssystem verwaltet digitale Treuekarten, vergibt bei jedem Besuch Punkte und motiviert Kunden, häufiger wiederzukommen, indem die Kundenbindung erhöht wird.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/treuekarte" title="Treuekarte entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/kundenumfragen" title="Kundenumfrage im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Kundenumfrage in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/sondaggio-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Sondaggio Clienti nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/kundenumfragen" title="Kundenumfrage im Ristora.app Verwaltungssystem für Restaurants">Kundenumfrage</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Das Restaurantverwaltungssystem sendet Umfragen nach dem Service, sammelt Feedback, belohnt das Ausfüllen mit Gutscheinen und verwandelt zufriedene Kunden in positive Bewertungen.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/kundenumfragen" title="Kundenumfrage entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/ki-assistent" title="KI-Assistent im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Restaurant-KI-Assistent in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/assistente-ai-ristorante-in-app-gestione-ristorante.jpg')}}" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/ki-assistent" title="KI-Assistent im Ristora.app Verwaltungssystem für Restaurants">KI-
                                                Assistent</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Der KI-Assistent analysiert Daten, schlägt operative Maßnahmen vor und automatisiert Antworten, um dem Restaurantbetreiber zu helfen, jeden Tag besser, schneller und mit weniger Fehlern zu arbeiten.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/ki-assistent" title="Restaurant-KI-Assistent entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-12 xxl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6">
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/kunden-und-marketing" title="Kundenverwaltung &amp; Marketing im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Kundenverwaltung &amp; Marketing in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/marketing-clienti-ristorante-app-gestione-ristorante.jpg')}}" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/kunden-und-marketing"
                                               title="Kundenverwaltung &amp; Marketing im Ristora.app Verwaltungssystem für Restaurants">Automatisches Kundenmarketing</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Die Restaurant-App ermöglicht es dir, personalisierte Promotionen mit E-Mail-Marketing und gezielten Gutscheinen zu erstellen, um Kunden basierend auf ihren Vorlieben oder Besuchen zu binden.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/kunden-und-marketing" title="Restaurant-Kundenmarketing entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
{{--
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/telematische-kasse" title="Telematische Kasse und elektronischer Beleg im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Kundenverwaltung &amp; Marketing in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/registratore-telematico-scontrino-elettronico-app-gestione-ristorante.jpg')}}" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/telematische-kasse"
                                               title="Verwaltung von elektronischem Beleg und telematischer Kasse im Ristora.app Verwaltungssystem für Restaurants">Kasse mit telematischer Kasse</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Ristora.app umfasst die Kasse mit der telematischen Kasse (gemäß den ab 2026 geltenden Vorschriften), den elektronischen Beleg, elektronische Rechnungen und das an die RT angeschlossene POS.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/telematische-kasse" title="Telematische Kasse und elektronischen Beleg für Restaurants entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>
--}}
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/de/funktionen/geschenkgutschein" title="Gift Card im Ristora.app Verwaltungssystem für Restaurants">
                                            <img alt="Gift Card in der Ristora.app Restaurant-Suite" class="card-img-top !rounded-t"
                                                src="{{asset('assets/images/media/categories-home/gift-card-ristorante-infografica-flow-ristopilot.jpg')}}"
                                                title="Gift Card nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/de/funktionen/geschenkgutschein" title="Gift Card im Ristora.app Verwaltungssystem für Restaurants">Gift Card</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Das Restaurantverwaltungssystem verwaltet digitale und physische Gift Cards, ermöglicht sofortige Einnahmen und verwandelt ein Geschenk in einen sicheren Besuch im Lokal, wodurch Reservierungen und Wiederkehr erhöht werden.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/de/funktionen/geschenkgutschein" title="Gift Card entdecken - Ristora.app">Mehr erfahren</a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>


        </div>
    </section>


    <section class="bg-white pt-5">

        <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">

            <!-- HERO -->
            <div class="mx-auto max-w-3xl">

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Wenn du ein Restaurant führst, weißt du es: Das Problem ist nicht, “alles zu machen”, sondern <strong>alles gut zu machen</strong> – mit wenig Zeit.
                    Eine nützliche <strong>Restaurant-Management-Anwendung</strong> ist die, die den Arbeitsalltag vereinfacht, Informationen miteinander verbindet
                    und dir hilft, schnellere Entscheidungen zu treffen (ohne tausend verstreute Tools).
                </p>

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Ristora.app ist eine <strong>Management-Software für Restaurants</strong>, die dafür entwickelt wurde, Ordnung zu schaffen: Reservierungen, Gastraum, Kasse, Produktion,
                    Marketing, Lieferanten, Personal und Analysen... alles in einem einzigen Fluss. Das Ergebnis? <strong>weniger operatives Chaos</strong>, mehr Kontrolle
                    und ein Management, das endlich „rund läuft“. 😄
                </p>

                <div class="mt-10 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        Die Funktionen einer Restaurant-Anwendung nützen nichts, wenn sie getrennt bleiben.
                        Hier arbeiten sie zusammen: Jede Reservierung wird zu Kundendaten, jede Bestellung wird zu Produktion und Kasse,
                        jedes Feedback wird zu Reputation, jede Zahl wird zu einer Entscheidung. ✅
                    </p>
                </div>
            </div>

            <!-- CONTENUTO: PER CHI È -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Die Restaurant-Anwendung für alle, die besser arbeiten wollen, nicht mehr 🍽️
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Eine wirklich nützliche Anwendung muss drei praktische Anforderungen abdecken:
                    <strong>den Gastraum organisieren</strong>, <strong>die Produktion reibungslos laufen lassen</strong> und <strong>Kunden zurückbringen</strong>.
                    Ristora.app wurde mit genau dieser Logik entwickelt: eine vollständige, klare Suite mit Automatisierungen und integrierten Werkzeugen, die repetitive Aufgaben reduziert.
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>Schlankere Abläufe</strong>: weniger manuelle Schritte zwischen Telefonaten, Chats, Tabellen und verschiedenen Apps.</li>
                    <li><strong>Kontrolle und Nachverfolgung</strong>: Du weißt, was passiert, wann es passiert und wer es bearbeitet.</li>
                    <li><strong>Nachhaltiges Wachstum</strong>: Kunden, Marketing und Reputation arbeiten zusammen (mit klaren Einwilligungen).</li>
                </ul>
            </div>

            <!-- APPROCCIO “SUITE” -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Die Funktionen einer Restaurant-Suite sind noch wertvoller, wenn sie integriert sind 🧠🧩
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Ein Restaurant braucht nicht zehn Tools, die nicht miteinander sprechen: Es braucht einen einzigen durchgängigen Ablauf.
                    Das ändert sich, wenn du eine integrierte Suite nutzt:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>
                        <strong>Reservierungen</strong> → werden zu registrierten Kunden → speisen Marketing, Umfragen und Treueprogramme.
                    </li>
                    <li>
                        <strong>Bestellungen und Bons</strong> → gehen in die Produktion (KDS) → kommen konsistent an der Kasse an.
                    </li>
                    <li>
                        <strong>Lieferanten und Einkauf</strong> → werden zu einem geordneten Ablauf → du reduzierst Verschwendung und Vergesslichkeit.
                    </li>
                    <li>
                        <strong>Restaurant-Statistiken</strong> → verwandeln alles in Trends → du verbesserst dich Schicht für Schicht.
                    </li>
                </ul>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Das ist der Sinn einer modernen Restaurant-Suite: nicht mehr Arbeit hinzuzufügen, sondern sie abzunehmen. 🙂
                </p>
            </div>

            <!-- CTA -->
            <div class="mx-auto mt-16 max-w-3xl text-center sm:mt-20">
                <h3 class="text-xl font-semibold text-gray-900">✅ Möchtest du die komplette Suite in Aktion sehen?</h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Fordere eine Demo an und wir zeigen dir die Funktionen, die für dein Lokal wirklich nützlich sind: Gastraum, Produktion, Kasse, Kunden und Analysen.
                    <strong>Die verfügbaren Testversionen sind begrenzt</strong>: Wenn du dir deine sichern möchtest, tue es jetzt. 😉
                </p>

                <div class="mt-6">
                    <a href="/{{app()->getLocale()}}/request-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Demo anfordern
                    </a>
                </div>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Wenn du nach einer vollständigen, praktischen und integrierten <strong>Restaurant-Management-Software</strong> suchst,
                    bist du hier richtig: Die Suite ist für Gastronomen gedacht, die mehr Ordnung, mehr Kontrolle und mehr Zeit wollen. 🍽️
                </p>
            </div>

        </div>

    </section>

</div>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17709737813"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());

    gtag('config', 'AW-17709737813');
</script>

@endsection