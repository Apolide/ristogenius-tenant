@extends('layouts.landing')


@section('title')
KI-Software für Restaurants: Reservierungen, Marketing & Betrieb | Ristora.app
@endsection

@section('meta_description')
Steuern Sie Ihr Restaurant mit einer KI-gestützten Komplettlösung für telefonische Reservierungen, WhatsApp- und E-Mail-Marketing, Geschenkkarten, Take-away, digitale Speisekarten und Kasse.
@endsection

@section('og_title')
KI Restaurant-Management-Software: Reservierungen, Marketing & Betrieb | Ristora.app
@endsection

@section('og_description')
All-in-One-Software für Restaurants mit automatischen Reservierungen, WhatsApp- und E-Mail-Marketing, KI, Geschenkkarten, Take-away, digitaler Speisekarte und Betrieb.
@endsection

@section('meta_keywords')
Restaurant-Management-Software, Restaurant Software, KI für Restaurants, Gastronomie Software, Restaurant App, Restaurant Reservierungen, telefonische Reservierungen, automatisierte Reservierungen, IVR für Restaurants, Restaurant Marketing, WhatsApp Marketing für Restaurants, E-Mail-Marketing für Restaurants, Geschenkkarten für Restaurants, Kundenbindungsprogramm Restaurant, Take-away Software, digitale Speisekarte, Tischverwaltung, Kassensystem für Restaurants, Bestellmanagement, KDS Restaurant, Bestellung am Tisch, Kundenverwaltung Restaurant, intelligente Einkaufsliste, Dienstplan Gastronomie, Zeiterfassung Mitarbeiter, Restaurant Analysen, Fiskaldrucker
@endsection


@section('content')

@include('layouts.sidebar.landing')

<div class="main-content !p-0 landing-main dark:text-defaulttextcolor/70">

    <style>
        body {
            font-size: 1.1rem;
        }

        h6 {
            font-size: 1.2rem;
        }

        [data-nav-layout=horizontal] .landing-body .landing-banner {
            background-image: url('{{asset('assets/images/media/landing/banner-landing-home.jpg')}}');
        }

        [data-nav-layout=horizontal] .landing-body .featur-icon {
            width: 125px;
            height: 125px;
        }

        div#mission-cards div.box {
            background-color: #c1d8ff;
        }
    </style>

<div class="landing-banner" id="home">
        <section class="section !pt-[6rem]">
            <div class="container !pt-[5rem]">
                <div class="flex justify-center">

                    <div>
                        <div class="py-4 mt-28 pb-4 text-center">
                            <div class="mb-3 flex justify-center">
                                <a href="/de"><img src="/assets/ristora/logos/logo-on-dark.svg" alt="Ristora.app" class="mx-auto w-[min(24rem,80vw)]" /></a>
                            </div>
                        </div>
                        <div class="py-4 pb-4 text-center">
                            <p class="landing-banner-heading mb-3 cursor-default">Die Suite für erfolgreiche Lokale.</p>
                        </div>
                        <div class="py-14 pb-4 text-center">
                           <a href="#features" class="ti-btn-success border-2 border-white p-6 rounded-md !text-white py-6 text-2xl">
                                Mehr erfahren
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>

    <section class="section text-defaulttextcolor dark:text-defaulttextcolor/70  section-bg " id="features">
        <div class="container text-center position-relative">
            <p class="text-[0.75rem] font-semibold text-success mb-1">
                <span class="landing-section-heading">Funktionen</span>
            </p>
            <div class="landing-title"></div>
            <h2 class="font-semibold mb-2">Gastronomie-App: wichtigste Funktionen</h2>
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <p class="text-textmuted fs-15 mb-5 font-normal">
                        Integriert alle Tools, die du brauchst, um die tägliche Arbeit zu vereinfachen, Verschwendung zu reduzieren, Kunden zu binden und Reservierungen zu steigern.
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-12 gap-x-6 justify-center">
                <div class="xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6 justify-evenly">

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/ki-assistent"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">

                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="64" cy="64" r="63.5" fill="#9bf63c"></circle>

                                            <path fill="#8E44AD" d="M20 38h88v36H80l-8 14 3-10H20z"></path>

                                            <path fill="#FFF" d="M35 48h58v16H70l-4 7 1-5H35z"></path>
                                        </svg>
                                    </div>

                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            KI-Assistent
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Nutze künstliche Intelligenz für proaktive Empfehlungen, automatisierte Antworten und optimierte Prozesse.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/kunden-und-marketing"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">

                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" class="inline-flex" height="50" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 128 128" viewBox="0 0 128 128">
                                            <circle cx="64" cy="64" r="63.5" fill="#54C0EB"></circle>
                                            <path fill="#84DBFF" d="M19.2,109c11.5,11.4,27.3,18.5,44.8,18.5c17.5,0,33.3-7.1,44.8-18.5H19.2z">
                                            </path>
                                            <rect width="19.6" height="10.4" x="54.2" y="92.7" fill="#FFF"></rect>
                                            <rect width="19.6" height="2.3" x="54.2" y="92.7" fill="#E6E9EE"></rect>
                                            <path fill="#E6E9EE" d="M82.2,109H45.8l0,0c0-3.3,2.7-6,6-6h24.4C79.5,103.1,82.2,105.7,82.2,109L82.2,109z">
                                            </path>
                                            <path fill="#324A5E" d="M103,92.7H25c-2.4,0-4.4-2-4.4-4.4V34.7c0-2.4,2-4.4,4.4-4.4h78c2.4,0,4.4,2,4.4,4.4v53.7   C107.4,90.7,105.4,92.7,103,92.7z">
                                            </path>
                                            <path fill="#FFF" d="M20.6,84v4.4c0,2.4,1.9,4.3,4.3,4.3H103c2.4,0,4.3-1.9,4.3-4.3V84H20.6z">
                                            </path>
                                            <rect width="80.3" height="46.9" x="23.9" y="33.4" fill="#FFF"></rect>
                                            <circle cx="100.3" cy="88.3" r="2" fill="#FF7058"></circle>
                                            <circle cx="94.7" cy="88.3" r="2" fill="#4CDBC4"></circle>
                                            <circle cx="89.1" cy="88.3" r="2" fill="#54C0EB"></circle>
                                            <rect width="9.7" height="27.7" x="32.3" y="46.7" fill="#ACB3BA"></rect>
                                            <rect width="9.7" height="15.8" x="45.7" y="58.7" fill="#4CDBC4"></rect>
                                            <rect width="9.7" height="23.1" x="59.1" y="51.3" fill="#FFD05B"></rect>
                                            <rect width="9.7" height="35.7" x="72.6" y="38.7" fill="#84DBFF"></rect>
                                            <rect width="9.7" height="8.1" x="86" y="66.3" fill="#FF7058"></rect>
                                        </svg>
                                    </div>

                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Kundenmanagement & Marketing
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Erstelle gezielte Kommunikation, versende Gutscheine und binde Kunden auf Basis ihrer Bewertungen und Vorlieben.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/reservierungen"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" class="inline-flex" height="50" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 128 128" viewBox="0 0 128 128">
                                            <circle cx="64" cy="64" r="63.5" fill="#54C0EB"></circle>
                                            <path fill="#FFF" d="M42.2,96H23.6c-1.6,0-2.8-1.3-2.8-2.8V34.8c0-1.6,1.3-2.8,2.8-2.8h18.6c1.6,0,2.8,1.3,2.8,2.8v58.3   C45.1,94.7,43.8,96,42.2,96z">
                                            </path>
                                            <rect width="18.7" height="36.8" x="23.6" y="35.8" fill="#4CDBC4">
                                            </rect>
                                            <circle cx="32.9" cy="83.9" r="7.2" fill="#E6E9EE"></circle>
                                            <circle cx="32.9" cy="83.9" r="5" fill="#324A5E"></circle>
                                            <path fill="#FFF" d="M68.8,96H50.2c-1.6,0-2.8-1.3-2.8-2.8V34.8c0-1.6,1.3-2.8,2.8-2.8h18.6c1.6,0,2.8,1.3,2.8,2.8v58.3   C71.6,94.7,70.4,96,68.8,96z">
                                            </path>
                                            <rect width="18.7" height="36.8" x="50.1" y="35.8" fill="#FF7058">
                                            </rect>
                                            <circle cx="59.5" cy="83.9" r="7.2" fill="#E6E9EE"></circle>
                                            <circle cx="59.5" cy="83.9" r="5" fill="#324A5E"></circle>
                                            <path fill="#FFF" d="M109,92.7l-18,4.6c-1.5,0.4-3.1-0.5-3.5-2.1L73.2,38.7c-0.4-1.5,0.5-3.1,2.1-3.5l18-4.6   c1.5-0.4,3.1,0.5,3.5,2.1l14.3,56.5C111.5,90.8,110.6,92.4,109,92.7z">
                                            </path>
                                            <rect width="18.7" height="36.8" x="80.4" y="36.1" fill="#FFD05B" transform="rotate(-14.193 89.778 54.551)"></rect>
                                            <circle cx="97" cy="83.2" r="7.2" fill="#E6E9EE"></circle>
                                            <circle cx="97" cy="83.2" r="5" fill="#324A5E"></circle>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Reservierungsmanagement
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Erstelle Reservierungsformulare für deine Kunden, binde sie auf deiner Website und in Anzeigen ein, um mehr Reservierungen zu erhalten.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/telefonanlage-mit-automatische-reservierungen"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" class="inline-flex" height="50" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 128 128" viewBox="0 0 128 128">
                                            <circle cx="64" cy="64" r="63.5" fill="#FFD05B"></circle>
                                            <path fill="#FFF" d="M30,103.8l0-79.7c0-1.8,1.5-3.3,3.3-3.3h50.1l0,11.4c0,1.8,1.5,3.3,3.3,3.3H98l0,68.3   c0,1.8-1.5,3.3-3.3,3.3H33.3C31.5,107.1,30,105.6,30,103.8z">
                                            </path>
                                            <path fill="#E6E9EE" d="M83.3,20.9h11.4c1.8,0,3.3,1.5,3.3,3.3l0,11.4H86.6c-1.8,0-3.3-1.5-3.3-3.3L83.3,20.9z">
                                            </path>
                                            <path fill="#CED5E0" d="M83.3,20.9h11.4c1.8,0,3.3,1.5,3.3,3.3l0,11.4L83.3,20.9z"></path>
                                            <rect width="54.6" height="2.4" x="36.7" y="50.7" fill="#E6E9EE"></rect>
                                            <rect width="54.6" height="2.4" x="36.7" y="58.2" fill="#E6E9EE"></rect>
                                            <rect width="54.6" height="2.4" x="36.7" y="65.8" fill="#E6E9EE"></rect>
                                            <rect width="54.6" height="2.4" x="36.7" y="73.4" fill="#E6E9EE"></rect>
                                            <rect width="23.5" height="2.4" x="67.8" y="80.9" fill="#84DBFF"></rect>
                                            <rect width="23.5" height="2.4" x="67.8" y="88.5" fill="#84DBFF"></rect>
                                            <rect width="54.6" height="2.4" x="36.7" y="43.1" fill="#E6E9EE"></rect>
                                            <rect width="29.6" height="2.4" x="36.7" y="35.6" fill="#84DBFF"></rect>
                                            <path fill="#FF7058"
                                                  d="M41.1,83.3c-4.4,4.4-4.4,11.5,0,15.9s11.5,4.4,15.9,0c4.4-4.4,4.4-11.5,0-15.9   C52.6,78.9,45.5,78.9,41.1,83.3z M41.9,84.1c3.4-3.4,8.7-3.8,12.6-1.3l-1.6,1.6c-3-1.7-6.9-1.3-9.5,1.2c-2.6,2.6-3,6.5-1.2,9.5   l-1.6,1.6C38.1,92.8,38.5,87.5,41.9,84.1z M43.1,94.3c-1.3-2.5-0.9-5.7,1.2-7.7c2.1-2.1,5.2-2.5,7.7-1.2L43.1,94.3z M54.9,88.2   c1.3,2.5,0.9,5.7-1.2,7.7c-2.1,2.1-5.2,2.5-7.7,1.2L54.9,88.2z M56.1,98.3c-3.4,3.4-8.7,3.8-12.6,1.3l1.6-1.6   c3,1.7,6.9,1.3,9.5-1.2c2.6-2.6,3-6.5,1.2-9.5l1.6-1.6C60,89.6,59.5,94.9,56.1,98.3z">
                                            </path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Telefonzentrale
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Mit IVR verpasst du keinen Anruf und leitest Kunden zu Reservierungsformularen oder ans Telefon weiter.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/lieferantenbestellungen-und-einkaufsliste"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" class="inline-flex" height="50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128">
                                            <circle cx="64" cy="64" r="64" fill="#42A3DB"></circle>
                                            <path fill="#347CBE" d="M85.5 26.6 66.1 61 33.3 98.6 62.6 128H64c33.7 0 61.3-26 63.8-59.1L85.5 26.6z">
                                            </path>
                                            <path fill="#CD2F30" d="M73.1 57.7h-16c3.6 18.7 11.1 36.6 22.1 52.5.3-5 1-9.8 1.8-14.5 4.6 1.3 9.2 2.3 13.7 3-9.7-12.2-17-26.1-21.6-41z">
                                            </path>
                                            <path fill="#F04D45" d="M54.9 57.7c-4.6 15-11.9 28.9-21.6 40.9 4.5-.7 9.1-1.7 13.7-3 .9 4.7 1.5 9.5 1.8 14.5 11-15.9 18.4-33.8 22.1-52.5h-16z">
                                            </path>
                                            <path fill="#FFF"
                                                  d="M93.5 52c1.8-1.8 1.8-4.7 0-6.5-1.3-1.3-1.7-3.3-1-5 1-2.4-.1-5-2.5-6-1.7-.7-2.8-2.4-2.8-4.3 0-2.5-2.1-4.6-4.6-4.6-1.9 0-3.5-1.1-4.3-2.8-1-2.4-3.7-3.5-6-2.5-1.7-.7-3.7.3-5-1-1.8-1.8-4.7-1.8-6.5 0-1.3 1.3-3.3 1.7-5 1-2.4-1-5 .1-6 2.5-.7 1.7-2.4 2.8-4.3 2.8-2.5 0-4.6 2.1-4.6 4.6 0 1.9-1.1 3.5-2.8 4.3-2.4 1-3.5 3.7-2.5 6 .7 1.7.3 3.7-1 5-1.8 1.8-1.8 4.7 0 6.5 1.3 1.3 1.7 3.3 1 5-1 2.4.1 5 2.5 6 1.7.7 2.8 2.4 2.8 4.3 0 2.5 2.1 4.6 4.6 4.6 1.9 0 3.5 1.1 4.3 2.8 1 2.4 3.7 3.5 6 2.5 1.7-.7 3.7-.3 5 1 1.8 1.8 4.7 1.8 6.5 0 1.3-1.3 3.3-1.7 5-1 2.4 1 5-.1 6-2.5.7-1.7 2.4-2.8 4.3-2.8 2.5 0 4.6-2.1 4.6-4.6 0-1.9 1.1-3.5 2.8-4.3 2.4-1 3.5-3.7 2.5-6-.7-1.7-.3-3.7 1-5z">
                                            </path>
                                            <path fill="#FFCD0A" d="M64 70.8c-12.2 0-22.1-9.9-22.1-22.1 0-12.2 9.9-22.1 22.1-22.1 12.2 0 22.1 9.9 22.1 22.1 0 12.2-9.9 22.1-22.1 22.1z">
                                            </path>
                                            <path fill="#FFF" d="M59.9 61c-.6 0-1.1-.2-1.5-.7l-8.3-9.2c-.7-.8-.7-2.1.1-2.8.8-.7 2.1-.7 2.8.1l6.7 7.5 15.1-18.8c.7-.9 2-1 2.8-.3.9.7 1 2 .3 2.8L61.4 60.2c-.3.5-.9.8-1.5.8z">
                                            </path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Intelligente Einkaufsliste
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Plane automatische Bestellungen bei Lieferanten, vergleiche Preise und optimiere Einkäufe ohne Verschwendung.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/kalender-mit-erinnerungen"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50 dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="64" cy="64" r="63.5" fill="#4CDBC4"></circle>

                                            <path fill="#3BB39B" d="M30 40h68v38H30z"></path>

                                            <path fill="#FFF" d="M38 46h52v26H38z"></path>

                                            <path fill="#FF7058" d="M48 56h8v2h-8zM48 60h20v2H48zM72 56h8v2h-8z"></path>
                                            <path fill="#54C0EB" d="M52 66l4 4 12-12-2-2-10 10-2-2-2 2z"></path>
                                        </svg>
                                    </div>

                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Kalender mit Erinnerungen   
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Organisiere deine Termine und erhalte Erinnerungen auf WhatsApp: Du verpasst nie wieder ein Ereignis oder eine Frist.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/mitarbeiter-zeiterfassung"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">

                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="64" cy="64" r="63.5" fill="#FF7058"></circle>

                                            <circle cx="64" cy="64" r="35" fill="#FFF"></circle>

                                            <path fill="#FF7058" d="M64 35h4v28h-4z"></path>
                                            <path fill="#FF7058" d="M64 63l14 14-2.8 2.8-14-14z"></path>

                                            <circle cx="64" cy="64" r="3" fill="#324A5E"></circle>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Zeiterfassung & Mitarbeiter
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Erfasse die Anwesenheit des Personals digital, berechne Stundenkosten und erstelle präzise Berichte.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/dienstplan"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="64" cy="64" r="63.5" fill="#9aa9ad"></circle>

                                            <rect x="30" y="40" width="68" height="48" fill="#FFF"></rect>
                                            <rect x="30" y="40" width="68" height="10" fill="#FF7058"></rect>

                                            <rect x="38" y="54" width="10" height="10" fill="#FFD05B"></rect>
                                            <rect x="52" y="54" width="10" height="10" fill="#FFD05B"></rect>
                                            <rect x="66" y="54" width="10" height="10" fill="#FFD05B"></rect>
                                            <rect x="80" y="54" width="10" height="10" fill="#FFD05B"></rect>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Dienstplan
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Plane und versende Schichten flexibel, verwalte Zuweisungen und Vertretungen in einem einzigen Dashboard.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/bestellungen-und-kassensystem"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="64" cy="64" r="63.5" fill="#2b7bd2"></circle>


                                            <rect x="34" y="36" width="60" height="56" rx="4" fill="#FFFFFF"></rect>

                                            <rect x="34" y="36" width="60" height="10" fill="#8CC152"></rect>


                                            <rect x="42" y="54" width="32" height="6" fill="#8CC152"></rect>
                                            <rect x="42" y="68" width="32" height="6" fill="#8CC152"></rect>
                                            <rect x="42" y="82" width="32" height="6" fill="#8CC152"></rect>


                                            <path d="M83 56 l5 5 l10 -10" stroke="#FF7058" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M83 70 l5 5 l10 -10" stroke="#FF7058" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M83 84 l5 5 l10 -10" stroke="#FF7058" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Bestellungen und Kasse
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Erstelle Tischbestellungen, überprüfe den Status einzelner Bestellungen und kontrolliere an der Kasse, was konsumiert wurde.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/kundenbestellungen"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="64" cy="64" r="63.5" fill="#E55E9C"></circle>


                                            <rect x="44" y="30" width="40" height="68" rx="6" fill="#FFFFFF"></rect>

                                            <rect x="58" y="34" width="12" height="2" fill="#B0B0B0"></rect>



                                            <rect x="50" y="36" width="10" height="10" fill="#FF7058"></rect>
                                            <rect x="68" y="36" width="10" height="10" fill="#FF7058"></rect>
                                            <rect x="50" y="64" width="10" height="10" fill="#FF7058"></rect>

                                            <rect x="60" y="48" width="6" height="6" fill="#FFD05B"></rect>
                                            <rect x="74" y="52" width="6" height="6" fill="#FFD05B"></rect>
                                            <rect x="60" y="70" width="6" height="6" fill="#FFD05B"></rect>


                                            <circle cx="64" cy="92" r="4" fill="#B0B0B0"></circle>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Bestellungen von Kunden
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Der Kunde bestellt selbstständig vom Tisch aus über die zugehörigen digitalen Menüs und sendet die Bestellung an die Produktionsbereiche.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/kitchen-display-system"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                            wow fadeInUp reveal revealleft p-6 active
                                            transition-all duration-300 ease-out
                                            hover:-translate-y-1 hover:shadow-xl
                                            hover:bg-gray-50dark:hover:bg-bodybg/80
                                            cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">

                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="64" cy="64" r="63.5" fill="#F19C65"></circle>


                                            <rect x="28" y="36" width="72" height="48" rx="4" fill="#FFFFFF"></rect>

                                            <rect x="28" y="36" width="72" height="10" fill="#FF7058"></rect>


                                            <rect x="36" y="50" width="16" height="20" fill="#FFD05B"></rect>
                                            <rect x="56" y="50" width="16" height="20" fill="#FFD05B"></rect>
                                            <rect x="76" y="50" width="16" height="20" fill="#FFD05B"></rect>


                                            <rect x="60" y="84" width="8" height="10" fill="#B0B0B0"></rect>
                                            <rect x="48" y="94" width="32" height="6" rx="3" fill="#B0B0B0"></rect>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            KDS
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Jeder Produktionsbereich erhält in Echtzeit die Bestellungen der Kellner oder Kundenaufträge.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/tisch-und-raumverwaltung"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="64" cy="64" r="63.5" fill="#67d3b3"></circle>

                                            <rect x="36" y="56" width="56" height="28" rx="4" fill="#FFFFFF"></rect>
                                            <rect x="36" y="46" width="56" height="8" rx="2" fill="#FF7058"></rect>

                                            <rect x="44" y="60" width="8" height="8" fill="#FFD05B"></rect>
                                            <rect x="56" y="60" width="8" height="8" fill="#FFD05B"></rect>
                                            <rect x="68" y="60" width="8" height="8" fill="#FFD05B"></rect>
                                            <rect x="44" y="70" width="8" height="8" fill="#FFD05B"></rect>
                                            <rect x="56" y="70" width="8" height="8" fill="#FFD05B"></rect>
                                            <rect x="68" y="70" width="8" height="8" fill="#FFD05B"></rect>

                                            <path d="M92 64h14" stroke="#FF7058" stroke-width="4" fill="none" stroke-linecap="round"></path>
                                            <path d="M100 58l6 6-6 6" stroke="#FF7058" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Tisch- und Raumverwaltung
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Konfiguriere Räume und Tische ganz einfach, optimiere den Platz und verbessere die Serviceorganisation.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>


                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/takeaway-bestellungen"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Take-away e Consegna" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#77d436"></circle>


                                            <rect x="24" y="50" width="40" height="44" rx="6" fill="#FFFFFF"></rect>
                                            <path d="M34 50c0-8 6-14 14-14s14 6 14 14" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round"></path>
                                            <rect x="24" y="58" width="40" height="8" rx="2" fill="#FF7058"></rect>
                                            <circle cx="36" cy="62" r="2" fill="#FFFFFF"></circle>
                                            <circle cx="52" cy="62" r="2" fill="#FFFFFF"></circle>


                                            <rect x="30" y="72" width="28" height="16" rx="3" fill="#FFD05B"></rect>
                                            <rect x="30" y="76" width="28" height="3" rx="1.5" fill="#FFFFFF" opacity="0.9"></rect>
                                            <rect x="34" y="82" width="10" height="3" rx="1.5" fill="#FFFFFF" opacity="0.9"></rect>


                                            <path d="M70 78h16c6 0 10-4 12-10l3-10h-14" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M87 58h16" fill="none" stroke="#FF7058" stroke-width="5" stroke-linecap="round"></path>
                                            <path d="M101 58l5 10" fill="none" stroke="#FF7058" stroke-width="5" stroke-linecap="round"></path>


                                            <path d="M70 78c2-10 10-18 22-18" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"></path>
                                            <path d="M80 70h10" fill="none" stroke="#FFD05B" stroke-width="5" stroke-linecap="round"></path>


                                            <circle cx="76" cy="88" r="7" fill="#FFFFFF"></circle>
                                            <circle cx="76" cy="88" r="3" fill="#6772E5"></circle>

                                            <circle cx="104" cy="88" r="7" fill="#FFFFFF"></circle>
                                            <circle cx="104" cy="88" r="3" fill="#6772E5"></circle>


                                            <path d="M66 88h6" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M60 82h8" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" opacity="0.9"></path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Take-away
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Kunden können von zu Hause aus bestellen, mit Karte oder bar bezahlen und sich liefern lassen oder im Restaurant abholen.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/treuekarte"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Treuekarte" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#00a5e2"></circle>


                                            <rect x="28" y="40" width="72" height="48" rx="8" fill="#FFFFFF"></rect>


                                            <rect x="28" y="48" width="72" height="8" rx="3" fill="#FF7058"></rect>


                                            <rect x="36" y="60" width="18" height="14" rx="3" fill="#FFD05B"></rect>
                                            <path d="M39 63h12M39 67h12M45 60v14" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" opacity="0.95"></path>


                                            <path d="M82 60l2.4 5.2 5.7.5-4.3 3.6 1.3 5.5-5.1-2.9-5.1 2.9 1.3-5.5-4.3-3.6 5.7-.5z"
                                                    fill="#FFD05B"></path>


                                            <rect x="36" y="78" width="56" height="6" rx="3" fill="#E9ECFF"></rect>
                                            <rect x="36" y="78" width="34" height="6" rx="3" fill="#6772E5"></rect>


                                            <circle cx="98" cy="79" r="3" fill="#FF7058"></circle>
                                            <circle cx="108" cy="79" r="3" fill="#FF7058" opacity="0.6"></circle>


                                            <path d="M98 56c8 0 14 6 14 14" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M112 70l-6 0 0-6" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Treuekarte
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Hole deine Kunden zurück oder gewinne neue, indem du sie registrieren lässt und ihnen bei jedem Besuch im Restaurant Punkte gibst.
                                        </p>

                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/kundenumfragen"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Kundenumfrage" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#6772E5"></circle>


                                            <rect x="30" y="34" width="52" height="64" rx="8" fill="#FFFFFF"></rect>
                                            <rect x="30" y="42" width="52" height="8" rx="3" fill="#FF7058"></rect>


                                            <rect x="38" y="58" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <path d="M40.5 63l2.2 2.2 4.8-5" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <rect x="52" y="60" width="24" height="4" rx="2" fill="#E9ECFF"></rect>

                                            <rect x="38" y="74" width="10" height="10" rx="2" fill="#E9ECFF"></rect>
                                            <rect x="52" y="76" width="24" height="4" rx="2" fill="#E9ECFF"></rect>

                                            <rect x="38" y="90" width="10" height="10" rx="2" fill="#E9ECFF"></rect>
                                            <rect x="52" y="92" width="24" height="4" rx="2" fill="#E9ECFF"></rect>


                                            <path d="M96 46l2.6 5.8 6.4.6-4.8 4 1.5 6.1-5.7-3.3-5.7 3.3 1.5-6.1-4.8-4 6.4-.6z"
                                                    fill="#FFD05B"></path>


                                            <path d="M88 70c0-6 5-11 11-11h8c6 0 11 5 11 11v7c0 6-5 11-11 11h-5l-6 6v-6h-3c-6 0-11-5-11-11z"
                                                    fill="#FFFFFF" opacity="0.95"></path>
                                            <rect x="96" y="70" width="18" height="4" rx="2" fill="#E9ECFF"></rect>
                                            <rect x="96" y="78" width="14" height="4" rx="2" fill="#E9ECFF"></rect>


                                            <path d="M84 92h34c2 0 4 2 4 4v6c-3 0-6 2.5-6 6s3 6 6 6v6c0 2-2 4-4 4H84c-2 0-4-2-4-4v-6c3 0 6-2.5 6-6s-3-6-6-6v-6c0-2 2-4 4-4z"
                                                    fill="#FF7058"></path>
                                            <path d="M100 94v34" stroke="#FFFFFF" stroke-width="3" stroke-dasharray="5 5" opacity="0.9"></path>
                                            <circle cx="92" cy="109" r="4" fill="#FFD05B"></circle>
                                            <circle cx="113" cy="109" r="4" fill="#FFD05B" opacity="0.85"></circle>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Kundenumfrage
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Sammle Feedback nach dem Service, belohne das Ausfüllen mit einem Gutschein und verwandle zufriedene Kunden in positive Bewertungen.
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/statistiken"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Statistiken" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#67afff"></circle>


                                            <rect x="28" y="34" width="72" height="60" rx="10" fill="#FFFFFF"></rect>
                                            <rect x="28" y="42" width="72" height="8" rx="3" fill="#FF7058"></rect>


                                            <rect x="36" y="54" width="16" height="8" rx="4" fill="#E9ECFF"></rect>
                                            <rect x="56" y="54" width="16" height="8" rx="4" fill="#E9ECFF"></rect>
                                            <rect x="76" y="54" width="16" height="8" rx="4" fill="#E9ECFF"></rect>


                                            <rect x="38" y="70" width="10" height="18" rx="3" fill="#FFD05B"></rect>
                                            <rect x="54" y="62" width="10" height="26" rx="3" fill="#FFD05B"></rect>
                                            <rect x="70" y="74" width="10" height="14" rx="3" fill="#FFD05B"></rect>
                                            <rect x="86" y="58" width="10" height="30" rx="3" fill="#FFD05B"></rect>


                                            <path d="M40 78 L58 68 L74 80 L90 64"
                                                    fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <circle cx="40" cy="78" r="3" fill="#FF7058"></circle>
                                            <circle cx="58" cy="68" r="3" fill="#FF7058"></circle>
                                            <circle cx="74" cy="80" r="3" fill="#FF7058"></circle>
                                            <circle cx="90" cy="64" r="3" fill="#FF7058"></circle>


                                            <circle cx="92" cy="98" r="10" fill="#FFFFFF" opacity="0.95"></circle>
                                            <circle cx="92" cy="98" r="6" fill="none" stroke="#6772E5" stroke-width="4"></circle>
                                            <path d="M100 106l8 8" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>
                                        </svg>
                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Statistiken
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Berichte und Diagramme in der App, um alles unter Kontrolle zu halten: Erkenne sofort, was nicht funktioniert, und triff schnellere Entscheidungen.
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>
{{--
                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/registratore-telematico"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Cassa con Elektronische Registrierkasse e POS-RT" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#ab42b4"></circle>


                                            <rect x="26" y="44" width="54" height="44" rx="8" fill="#FFFFFF"></rect>
                                            <rect x="26" y="52" width="54" height="8" rx="2" fill="#FF7058"></rect>


                                            <rect x="34" y="64" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <rect x="46" y="64" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <rect x="58" y="64" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <rect x="34" y="76" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <rect x="46" y="76" width="10" height="10" rx="2" fill="#FFD05B"></rect>
                                            <rect x="58" y="76" width="10" height="10" rx="2" fill="#FFD05B"></rect>


                                            <path d="M44 30h26v22l-3-2-3 2-3-2-3 2-3-2-3 2-3-2-3 2-3-2V30z"
                                                    fill="#FFFFFF" opacity="0.95"></path>
                                            <rect x="48" y="36" width="18" height="4" rx="2" fill="#E9ECFF"></rect>
                                            <rect x="48" y="44" width="14" height="4" rx="2" fill="#E9ECFF"></rect>


                                            <rect x="86" y="52" width="24" height="40" rx="6" fill="#FFFFFF"></rect>
                                            <rect x="90" y="58" width="16" height="10" rx="2" fill="#E9ECFF"></rect>
                                            <rect x="90" y="72" width="6" height="6" rx="1.5" fill="#FFD05B"></rect>
                                            <rect x="98" y="72" width="6" height="6" rx="1.5" fill="#FFD05B"></rect>
                                            <rect x="90" y="80" width="6" height="6" rx="1.5" fill="#FFD05B"></rect>
                                            <rect x="98" y="80" width="6" height="6" rx="1.5" fill="#FFD05B"></rect>


                                            <path d="M80 70h6" stroke="#FF7058" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M72 70h6" stroke="#FF7058" stroke-width="4" stroke-linecap="round" opacity="0.9"></path>
                                            <path d="M82 64l6 6-6 6" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>


                                            <path d="M92 34c-3.5 0-6.5 2-8 5-4.5.3-8 4-8 8.7 0 4.9 4 8.8 9 8.8h18c4.4 0 8-3.3 8-7.6 0-4-3.1-7.2-7.1-7.6-1.4-4-5-6.7-11-6.7z"
                                                    fill="#FFFFFF" opacity="0.95"></path>
                                            <path d="M94 46v10" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M94 56l-5-5" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M94 56l5-5" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>


                                            <circle cx="36" cy="96" r="10" fill="#FFFFFF" opacity="0.95"></circle>
                                            <path d="M32 96l3 3 7-8" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>

                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Elektronische Registrierkasse
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            POS e Elektronische Registrierkasse lavorano insieme e lo scontrino elettronico è inviato in tempo reale all'Agenzia delle Entrate
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>
--}}

                        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                            <a href="/de/funktionen/geschenkgutschein"
                               class="group rounded-sm focus:outline-none focus:ring-2 focus:ring-indigo-600">

                                <div class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-8
                                                wow fadeInUp reveal revealleft p-6 active
                                                transition-all duration-300 ease-out
                                                hover:-translate-y-1 hover:shadow-xl
                                                hover:bg-gray-50 dark:hover:bg-bodybg/80
                                                cursor-pointer h-full">


                                    <div class="bg-img mb-3 transition-transform duration-300 group-hover:scale-105">
                                        <svg width="50" height="50" class="inline-flex" viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Geschenkkarte" role="img">

                                            <circle cx="64" cy="64" r="63.5" fill="#67e5bb"></circle>


                                            <rect x="26" y="48" width="76" height="44" rx="10" fill="#FFFFFF"></rect>
                                            <rect x="26" y="56" width="76" height="8" rx="3" fill="#FF7058"></rect>


                                            <rect x="34" y="68" width="18" height="14" rx="3" fill="#FFD05B"></rect>
                                            <path d="M37 71h12M37 75h12M43 68v14" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" opacity="0.95"></path>


                                            <rect x="62" y="66" width="30" height="22" rx="5" fill="#E9ECFF"></rect>
                                            <path d="M77 66v22" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M62 76h30" stroke="#6772E5" stroke-width="4" stroke-linecap="round"></path>
                                            <path d="M73 66c-4 0-7-2.6-7-6 0-2.6 2.1-4.8 4.8-4.8 2.4 0 4.2 1.6 5.5 3.6 1.3-2 3.1-3.6 5.5-3.6 2.7 0 4.8 2.2 4.8 4.8 0 3.4-3 6-7 6"
                                                    fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>


                                            <rect x="86" y="30" width="26" height="42" rx="6" fill="#FFFFFF" opacity="0.95"></rect>
                                            <rect x="90" y="36" width="18" height="26" rx="3" fill="#E9ECFF"></rect>
                                            <circle cx="99" cy="66" r="2" fill="#6772E5"></circle>
                                            <path d="M92 44h14" stroke="#FF7058" stroke-width="3" stroke-linecap="round"></path>
                                            <path d="M92 50h10" stroke="#FF7058" stroke-width="3" stroke-linecap="round" opacity="0.9"></path>


                                            <path d="M34 40c0-8 6.5-14.5 14.5-14.5S63 32 63 40" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"></path>
                                            <path d="M63 40l-6-6" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M63 40l6-6" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"></path>


                                            <circle cx="44" cy="102" r="10" fill="#FFFFFF" opacity="0.95"></circle>
                                            <path d="M40 102l3 3 7-8" fill="none" stroke="#FF7058" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>


                                    </div>


                                    <div>
                                        <h5 class="font-bold text-gray-900 transition-colors duration-300 group-hover:text-indigo-600">
                                            Geschenkkarte
                                        </h5>

                                        <p class="mb-0 cursor-pointer">
                                            Verwandle ein Geschenk in einen sicheren Besuch: Du kassierst sofort und steigerst Reservierungen von neuen Kunden sowie Wiederbesuche im Laufe der Zeit.
                                        </p>
                                    </div>

                                </div>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>


    <section class="section landing-Features text-defaulttextcolor dark:text-defaulttextcolor/70 " id="features">
        <div class="container text-center">
            <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading !text-white">Technologie im Dienst der Gastronomie</span>
            </p>
            <h3 class="font-semibold mb-2 !text-white">Technologische Werkzeuge der neuesten Generation</h3>
            <div>
                <div class="xl:col-span-7 col-span-12">
                    <p class="text-white opacity-[0.8] text-[1.125rem] mb-4 font-normal">
                        Ristora.app sfrutta tecnologie moderne per offrirti la massima flessibilità: utilizzo multi-dispositivo, menu digitale con QR-code, gestione sala, prenotazioni e integrazioni con i principali
                        canali di marketing online.
                    </p>
                </div>
            </div>
            <div class="text-start">
                <div class="justify-center">
                    <div class="">
                        <div class="feature-logos sm:mt-[3rem] flex-wrap">
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-devices-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Auf jedem Gerät</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-qr-code-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Digitales Menü</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-stats-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Analyse und Statistik</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-automation-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Automatisierungen</h5>
                            </div>
                            <div class="sm:ms-[3rem] ms-2 text-center">
                                <img src="/assets/images/media/landing/icons-tech/mini-support-icon.png" alt="image" class="featur-icon">
                                <h5 class="mt-3 text-white text-[1.25rem] ">Persönlicher Support</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination mt-4"></div>
            </div>
        </div>
    </section>


    <section class="section dark:bg-bodybg text-defaulttextcolor dark:text-defaulttextcolor/70 " id="about">
        <div class="container text-center">
            <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading">Mission</span></p>
            <div class="landing-title"></div>
            <h3 class="font-semibold mb-2">Deine Arbeit vereinfachen.</h3>
            <p class="text-textmuted fs-15 mb-3 font-normal text-[1.125rem]">Ristora.app ermöglicht es Gastronomen, sich auf das zu konzentrieren, was wirklich zählt: ihren Gästen ein unvergessliches Erlebnis zu bieten.</p>
            <div class="flex justify-center items-center mx-0">

                    <div class="pt-5 pb-0 px-lg-2 px-5 text-start">

                            <h4 class="text-lg-start font-medium mb-4">Reduziere die Verwaltungskosten und maximiere die Produktivität</h4>
                            <div class="grid grid-cols-12 md:gap-6" id="mission-cards">
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <img src="/assets/images/media/ristopilot-home-spesa.png" class="card-img-top" alt="Lista della spesa Ristora.app">
                                        <div class="box-body">
                                            <h6 class="box-title font-semibold !text-[1rem]">Automatische und gemeinsam nutzbare Einkaufsliste
                                            </h6>
                                            <p class="card-text mb-4 text-gray-700 text-[1rem]">Ihre tägliche Einkaufsliste wird automatisch an die Lieferanten gesendet, kann vor jeder Lieferung bearbeitet und mit Ihrem Vorgesetzten und Mitarbeitern geteilt werden.</p>

                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <img src="/assets/images/media/ristopilot-home-fornitori.png" class="card-img-top" alt="Fornitori Ristora.app">
                                        <div class="box-body">
                                            <h6 class="box-title font-semibold !text-[1rem]">Produkte und Lieferanten einfach verwalten
                                            </h6>
                                            <p class="card-text mb-4 text-gray-700 text-[1rem]">Erstellen Sie Ihre eigene Lieferantenliste aus den Lieferanten unseres Netzwerks. Fügen Sie Lieferanten zu Ihrer privaten Liste hinzu und wechseln Sie ganz einfach mit einem Klick zwischen ihnen.</p>

                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-4 col-span-12">
                                    <div class="box">
                                        <img src="/assets/images/media/ristopilot-home-fidelizza.png" class="card-img-top" alt="Ristora.app Marketing">
                                        <div class="box-body">
                                            <h6 class="box-title font-semibold !text-[1rem]">Binde deine Kunden eigenständig
                                            </h6>
                                            <p class="card-text mb-4 text-gray-700 text-[1rem]">Erstellen und verwalten Sie intuitiv Coupons und Marketingbotschaften und sprechen Sie dabei nur die Kunden an, die Sie interessieren. Nach der Erstellung können Sie diese direkt über Ristora.app versenden.</p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
    </section>


    <section class="section bg-[#f9fafb] section-bg text-defaulttextcolor dark:text-defaulttextcolor/70 text-[0.813rem]" id="faq">
        <div class="container text-center">
            <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading">HÄUFIG GESTELLTE FRAGEN</span></p>
            <h3 class="font-semibold mb-2">Häufig gestellte Fragen?</h3>
            <div class="row justify-center">
                <div class="">
                    <p class="text-[#8c9097] text-[0.9375rem] mb-5 font-normal text-[1.125rem]">Wir haben einige der am häufigsten gestellten Fragen zusammengestellt, um dir zu helfen.</p>
                </div>
            </div>
            <div class="grid grid-cols-12 gap-x-6">
                <div class="xl:col-span-6 col-span-12">
                    <div class="accordion accordion-customicon1 accordion-primary accordions-items-seperate" id="accordionFAQ1">
                        <div class="hs-accordion-group">
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-one">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-one">
                                    Kann man Ristora.app vor dem Abonnement testen?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-one" class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300" aria-labelledby="faq-one" style="height: 0px;">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Ja. Um die Funktionen von Ristora.app zu testen, stellen wir dir eine kostenlose, personalisierte Demo zur Verfügung.
                                            <br>Fülle das Kontaktformular aus, um ein Online-Meeting zu vereinbaren: In etwa 45 Minuten zeigt dir einer unserer Berater alle Funktionen von Ristora.app, beantwortet deine Fragen
                                            und zeigt dir, wie sich die Software an die Abläufe deines Restaurants anpasst.
                                            <br>Am Ende kannst du in Ruhe entscheiden, ob du es für dein Restaurant aktivieren möchtest – ohne Verpflichtung und ohne Vorauszahlung.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border-defaultborder/10-white/10" id="faq-two">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-two">
                                    Lässt sich das Buchungsformular für Kunden in meine bestehende Website integrieren?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-two" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-two" style="height: 0px;">
                                    <div class="p-5  text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            <strong>Dein Buchungsformular lässt sich überall integrieren, wo du möchtest</strong>.
                                            <br>Du kannst die im Buchungsformular erforderlichen Felder vollständig selbst verwalten – abgesehen von den technischen Feldern, die für die Funktion der Buchung notwendig sind. Die von dir erstellten
                                            Buchungsformulare, über die Funktion "Gestisci Form Prenotazione", werden unter einer öffentlichen, speziell für dich reservierten Adresse verfügbar sein, die in deinem
                                            Verwaltungsbereich deutlich sichtbar ist. Ein Beispiel-Link könnte sein <code class="text-gray-700">https://mio-ristorante.ristopilot.com/form-prenotazione-ristorante</code>.
                                            <br>Du kannst das von dir erstellte Buchungsformular in deine Firmenwebsite integrieren. Du kannst den Link zum Buchungsformular in Social-Media-Kampagnen, Werbung oder
                                            Marketingkampagnen veröffentlichen, damit deine Kunden es erreichen können.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border-defaultborder/10-white/10" id="faq-twenty">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-three">
                                    Ich möchte die Kundenbindung und die Verwaltung von Stammkunden verbessern – ist das möglich?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-three" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-twenty" style="height: 0px;">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Dank Ristora.app hast du Zugriff auf ein detailliertes Profil für jeden Kunden, mit dem du frühere Reservierungen, eventuelle No-Shows und die Nutzung von
                                            Gutscheinen nachverfolgen kannst.
                                            <br>
                                            <br> Eine der innovativsten Funktionen ist die Möglichkeit, <strong>deine treuesten Kunden ganz einfach zu identifizieren</strong>, indem du siehst, wie oft sie reserviert haben und
                                            wie viel sie in deinem Restaurant ausgegeben haben. So kannst du personalisierte Angebote erstellen und ihre Treue mit gezielten Aktionen belohnen.
                                            <br>
                                            <br> Außerdem kannst du eventuelle <strong>No-Shows</strong> nachverfolgen und so das Risiko reduzieren, dass reservierte Tische leer bleiben. Wenn ein Kunde eine hohe
                                            Nichterscheinungsquote hat, kannst du entscheiden, für künftige Reservierungen spezielle Regeln anzuwenden.
                                            <br>
                                            <br> Das System ermöglicht dir außerdem, <strong>eingelöste und genutzte Gutscheine</strong> zu überwachen, sodass du einen klaren Überblick über die Wirkung deiner Werbekampagnen erhältst.
                                            So verstehst du besser, welche Angebote am besten funktionieren und wie du wiederholte Besuche fördern kannst.
                                            <br>
                                            <br> Mit diesen erweiterten Funktionen kannst du jede Reservierung in eine Chance verwandeln, den Service zu verbessern und eine stärkere Beziehung zu deinen Kunden aufzubauen.

                                            <br>Über die Kundenverwaltung kannst du entscheiden, ob du <strong>Marketingkampagnen</strong> per E-Mail oder SMS an Kundengruppen starten möchtest, basierend auf von dir festgelegten Metriken
                                            (zum Beispiel eine E-Mail-Marketingkampagne an Kunden senden, die im letzten Jahr mindestens 2 Mal im Restaurant waren).
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border-defaultborder/10-white/10" id="faq-thirty">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-four">
                                    Ich muss kurzfristige Stornierungen vermeiden und Reservierungen besser verwalten – wie mache ich das?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-four" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-thiery" style="height: 0px;">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Mit Ristora.app kannst du verschiedene Aspekte des Reservierungsmanagements automatisieren, um den Service zu optimieren und No-Shows zu reduzieren.
                                            <br>
                                            <br> Eine innovative Funktion ist die Möglichkeit, <strong>automatische Erinnerungen für Kunden</strong> einzurichten, indem personalisierte Benachrichtigungen vor der Reservierungszeit versendet werden.
                                            Das hilft dir, Vergesslichkeit und kurzfristige Stornierungen drastisch zu reduzieren.
                                            <br>
                                            <br> Außerdem kannst du die <strong>maximale Verweildauer am Tisch</strong> individuell festlegen, sodass du die Tischrotation optimieren und die Anzahl der bedienten Gäste zu Spitzenzeiten maximieren kannst.
                                            <br>
                                            <br> Das System ermöglicht dir auch, <strong>personalisierte Ablehnungsnachrichten</strong> für nicht angenommene Reservierungen zu konfigurieren – sowohl auf Italienisch als auch auf Englisch. Das
                                            sorgt für eine klare und professionelle Kommunikation mit den Kunden, vermeidet Missverständnisse und verbessert die Nutzererfahrung.
                                            <br>
                                            <br> Mit diesen erweiterten Einstellungen kannst du das Reservierungsmanagement automatisieren, die Effizienz des Services verbessern und eine bessere Organisation
                                            in deinem Restaurant sicherstellen.

                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border-defaultborder/10-white/10" id="faq-three">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-five">
                                    Wie einfach und schnell ist die Verwaltung der Produkte im digitalen Menü?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-five" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-three" style="height: 0px;">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Ristora.app bietet ein innovatives System für die Verwaltung des digitalen Menüs, mit dem du deine Gerichte mit nur wenigen Klicks aktualisieren und personalisieren kannst.
                                            <br>
                                            <br> Dank der <strong>zentralisierten Verwaltung</strong> kannst du Produkte mit einer intuitiven Oberfläche anzeigen, erstellen und bearbeiten, mit der du das Menü effizient organisieren kannst, während Informationen zu Zutaten, Allergenen und Kategorien stets aktuell bleiben.
                                            <br>
                                            <br> Das System integriert eine <strong>erweiterte Suche</strong>, um Produkte in deinem Katalog schnell zu finden und Zeitverschwendung bei der Menüverwaltung zu vermeiden.
                                            <br>
                                            <br> Mit der <strong>automatischen Zuordnung von Zutaten</strong> kannst du Zutaten auswählen und aktualisieren, die von Lieferanten in deiner Region importiert wurden, wodurch Genauigkeit bei den Mengen und eine effektivere Lagerverwaltung gewährleistet werden.
                                            <br>
                                            <br> Darüber hinaus sorgt die Integration von <strong>detaillierten Allergenlisten</strong> für Transparenz gegenüber den Kunden, verbessert die Nutzererfahrung und unterstützt die Einhaltung lebensmittelrechtlicher Vorschriften.
                                            <br>
                                            <br> Dieses System ermöglicht dir ein smartes Menümanagement, optimiert die Zeit, reduziert Fehler und bietet den Kunden stets präzise und aktuelle Informationen.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border-defaultborder/10-white/10" id="faq-four">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-six">
                                    Kann ich vermeiden, Reservierungen und Tischverwaltung persönlich organisieren zu müssen?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-six" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-four" style="height: 0px;">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Dir steht ein fortschrittliches System zur Verfügung, das das Reservierungsmanagement vereinfacht, die Serviceorganisation verbessert und das Fehlerrisiko auf ein Minimum reduziert.
                                            <br>
                                            <br> Dank der <strong>automatischen Zuweisung</strong> erkennt und vergibt das System den besten verfügbaren Tisch basierend auf Uhrzeit und Anzahl der Gäste, vermeidet Überschneidungen und gewährleistet maximale Raumeffizienz.
                                            <br>
                                            <br> Die <strong>dynamische Ansicht</strong> der Reservierungen ermöglicht es dir, Anfragen in Echtzeit nach Datum und Uhrzeit zu filtern und zu überwachen, mit einer intuitiven Oberfläche, die Reservierungen chronologisch organisiert.
                                            <br>
                                            <br> Darüber hinaus bietet dir die <strong>erweiterte Reservierungshistorie</strong> detaillierte Analysetools, um Kundenverhalten zu erkennen, Schichten zu optimieren und Strategien zur Kundenbindung zu verbessern.
                                            <br>
                                            <br> Mit diesen innovativen Funktionen kannst du das Risiko ungenutzter Tische reduzieren, die Anzahl der Gedecke maximieren und einen flüssigeren und besser organisierten Service bieten, wodurch die Gesamterfahrung deiner Kunden verbessert wird.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-6 col-span-12">
                    <div class="accordion accordion-customicon1 accordion-primary accordions-items-seperate" id="accordionFAQ2">
                        <div class="hs-accordion-group">
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-five">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-seven">
                                    Wie kann ich Tische verwalten, ohne Zeit zu verlieren, und den verfügbaren Platz optimal nutzen?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-seven" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-five">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Die Verwaltung des Gastraums ist vollständig automatisiert: Tische werden <strong>in Echtzeit</strong> sowohl für online vorgenommene Reservierungen als auch für manuell über die Anwendung eingegebene Reservierungen zugewiesen. Das System belegt Tische automatisch nach Kriterien der <strong>Optimierung der verfügbaren Plätze</strong>, vermeidet Platzverschwendung und verbessert die Tischrotation.<br><br>

                                            Das Personal muss nur die <strong>Reservierung annehmen</strong> oder – falls nötig – einen <strong>Gast an einen anderen Tisch umsetzen</strong>, je nach Anforderungen des Services. Du musst dir keine Gedanken mehr über die manuelle Platzvergabe oder Überschneidungen machen.<br><br>

                                            Dank einer <strong>interaktiven Karte</strong> kannst du den Status des Gastraums auf einen Blick überwachen. Der <strong>intelligente Farbcode</strong> vereinfacht die Erkennung der Situation in Echtzeit: reservierte Tische sind rot, solche, die auf Belegung warten, gelb, und verfügbare Tische grün.<br><br>

                                            Außerdem ermöglicht dir die <strong>Ansicht nach Zeitfenstern</strong>, die zukünftige Verfügbarkeit der Tische vorherzusehen, sodass du den Gästefluss besser organisieren und Wartezeiten reduzieren kannst.<br><br>

                                            Um alles noch unmittelbarer zu machen, erhältst du für jede Reservierung eine Benachrichtigung <strong>direkt aus dem Verwaltungssystem, per WhatsApp oder per Telegram</strong>, sodass du alles schnell und effektiv verwalten kannst, ohne das Risiko, Anfragen zu verpassen.<br><br>

                                            Mit dieser Automatisierung ist der Gastraum immer organisiert, der Service flüssiger und die Arbeit des Personals einfacher und effizienter.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-six">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-eight">
                                    Ich muss mehr Reservierungen erzielen und treue Kunden belohnen, ohne mir das Leben schwer zu machen. Was ist die Lösung?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-eight" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-six">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            <strong>Werbegutscheine</strong> können eine ausgezeichnete Strategie sein, um Reservierungen zu fördern und Kunden zu binden, aber ihre manuelle Verwaltung kann aufwendig sein. Mit einem System zur <strong>automatisierten Erstellung und Verteilung</strong> kannst du gezielte Angebote starten, ohne Zeit zu verschwenden und ohne externe Tools nutzen zu müssen.<br><br>

                                            Das System ermöglicht dir, <strong>aktive Aktionen in Echtzeit zu überwachen</strong>, bereits erstellte Gutscheine wiederzuverwenden, ihre verfügbare Menge zu ändern und ihre Wirksamkeit vor der Veröffentlichung zu testen. Außerdem kannst du dank der <strong>automatischen Verteilung</strong> personalisierte Gutscheine an Kunden senden, die dein Lokal besucht haben, sie in <strong>automatische Umfragen</strong> integrieren oder sie in <strong>gezielten Marketingkampagnen</strong> direkt aus der Anwendung heraus verwenden.<br><br>

                                            Gutscheine können per E-Mail verschickt, in sozialen Netzwerken geteilt, auf der Website veröffentlicht oder über deine digitalen Kampagnen verteilt werden, sodass du die richtige Zielgruppe zum richtigen Zeitpunkt erreichst.<br><br>

                                            Mit dieser Automatisierung <strong>steigerst du Reservierungen</strong>, belohnst treue Kunden und erstellst wirksame Aktionen, ohne alles manuell verwalten zu müssen.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-seven">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-nine">
                                    Ich möchte während der Reservierungen mehr nützliche Informationen über Kunden erhalten – ohne Komplikationen. Wie kann ich das tun?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-nine" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-seven">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Mit benutzerdefinierten Formularen kannst du Reservierungen vereinfachen und strategische Daten über deine Kunden sammeln, ohne Zeit zu verlieren. Dank eines <strong>erweiterten Editors</strong> kannst du jedes Formular individuell konfigurieren, auswählen, welche Informationen abgefragt werden sollen, und Pflicht- oder optionale Felder je nach Bedarf festlegen.<br><br>

                                            Du musst kein Technikexperte sein: Du kannst <strong>vordefinierte Reservierungsformulare</strong> erstellen oder sie vollständig anpassen, zum Beispiel um Ernährungspräferenzen, besondere Wünsche oder Kontaktdaten für künftige Werbeaktionen zu erfassen.<br><br>

                                            Eine innovative Funktion ist die <strong>Vorschauansicht</strong>, mit der du das Formular vor der Veröffentlichung testen kannst, sodass du prüfen kannst, ob alles klar und funktional ist, bevor es den Kunden zur Verfügung gestellt wird.<br><br>

                                            Sobald das Formular fertig ist, kann es <strong>überall integriert werden</strong>: Du kannst den Link per E-Mail, in sozialen Medien oder direkt auf deiner Website teilen, was die Sichtbarkeit erhöht und die Reservierungsverwaltung verbessert.<br><br>

                                            Mit diesem Tool automatisierst du die Datenerfassung, vereinfachst den Reservierungsprozess und bietest den Kunden ein flüssigeres und persönlicheres Erlebnis, wodurch der manuelle Aufwand des Personals reduziert wird.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-eight">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-ten">
                                    Ich muss das Menü häufig aktualisieren und es für Kunden attraktiver machen. Wie kann ich das tun, ohne Zeit zu verlieren?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-ten" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-eight">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Die Verwaltung des Restaurantmenüs muss nicht kompliziert sein. Mit einem flexiblen digitalen System kannst du das Menü mit nur wenigen Klicks <strong>erstellen, aktualisieren und personalisieren</strong> und es in Echtzeit an Jahreszeiten, besondere Ereignisse oder Änderungen bei der Verfügbarkeit der Zutaten anpassen.<br><br>

                                            Du musst gedruckte Materialien oder Tafeln nicht mehr manuell ändern: Du kannst Gerichte nach Kategorien organisieren, <strong>ansprechende Bilder</strong> und detaillierte Beschreibungen hinzufügen, um das Menü für Kunden klarer und einladender zu gestalten.<br><br>

                                            Eine innovative Funktion ist die Möglichkeit, vor der Veröffentlichung eine <strong>Vorschau</strong> anzuzeigen, damit du überprüfen kannst, ob alles perfekt ist, bevor es den Kunden sichtbar gemacht wird.<br><br>

                                            Das Menü ist immer <strong>über einen öffentlichen Link</strong> zugänglich, sodass Kunden es bequem über ihr Smartphone einsehen können, sogar noch bevor sie im Restaurant ankommen. Das verbessert die Nutzererfahrung und reduziert die Zeit, die das Personal darauf verwenden muss, die verfügbaren Optionen zu erklären.<br><br>

                                            Mit dieser Lösung wird das Aktualisieren des Menüs schnell und einfach, sodass dir mehr Zeit bleibt, dich auf die Servicequalität und das Erlebnis deiner Kunden zu konzentrieren.

                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-nine">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-eleven">
                                    Die Kommunikation mit Kunden nimmt mir zu viel Zeit und ich riskiere, Reservierungen zu verlieren. Wie kann ich schneller und effektiver sein?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-eleven" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-nine">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Dank der Funktionen für <strong>automatische Nachrichten</strong> kannst du personalisierte Benachrichtigungen für jede Phase der Reservierung konfigurieren und so eine klare und professionelle Kommunikation mit den Kunden sicherstellen, ohne alles manuell verwalten zu müssen.
                                            <br>
                                            <br> Das System ermöglicht es dir, <strong>automatische Nachrichten einzurichten, um Kunden an ihre Reservierung zu erinnern</strong>, wodurch das Risiko von No-Shows reduziert und das Tischmanagement verbessert wird.
                                            <br>
                                            <br> Außerdem kannst du <strong>Nachrichten zur Annahme oder Ablehnung von Reservierungen</strong> personalisieren, damit Kunden sofort eine transparente Antwort erhalten und ihre Erfahrung mit deinem Restaurant verbessert wird.
                                            <br>
                                            <br> Mit dieser Automatisierung sparst du wertvolle Zeit bei der Verwaltung von Reservierungen und kannst dich auf das konzentrieren, was am wichtigsten ist: deinen Kunden einen exzellenten Service zu bieten.

                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="hs-accordion bg-white dark:bg-bodybg border dark:border-defaultborder/10 mt-[0.5rem] rounded-sm dark:border dark:border-defaultborder/10-white/10" id="faq-ten">
                                <button type="button"
                                        class="hs-accordion-toggle hs-accordion-active:!text-primary hs-accordion-active:border dark:border-defaultborder/10-b hs-accordion-active:bg-primary/10   dark:border-defaultborder/10 dark:hs-accordion-active:border dark:border-defaultborder/10-white/10 justify-between inline-flex items-center w-full font-semibold text-start text-[0.9rem] transition py-3 px-4 dark:hs-accordion-active:!text-primary dark:text-gray-200 dark:hover:text-white/80"
                                        aria-controls="faq-collapse-twelve">
                                    Welche Lösung habt ihr, um Tischzeiten besser zu verwalten, ohne Verwirrung im Service zu schaffen?
                                    <svg class="hs-accordion-active:hidden hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary block w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        <path d="M8 15.36L8 2.35999" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hs-accordion-active:!text-primary hs-accordion-active:group-hover:!text-primary hidden w-3 h-3 text-gray-600 group-hover:text-defaulttextcolor dark:text-defaulttextcolor/70 "
                                         width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.85999L14.5 8.85998" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>
                                <div id="faq-collapse-twelve" class="hs-accordion-content w-full overflow-hidden hidden transition-[height] duration-300" aria-labelledby="faq-ten">
                                    <div class="p-5 text-start">
                                        <p class="text-defaulttextcolor dark:text-defaulttextcolor/70 ">
                                            Die Funktion <strong>Maximale Verweildauer</strong> ermöglicht es dir, die Tischrotation zu optimieren, ohne bei jeder Reservierung manuell eingreifen zu müssen. Du musst nur ein Zeitlimit pro Tisch festlegen, und das System wendet es automatisch auf alle Online-Reservierungen an.
                                            <br>
                                            <br> Das bedeutet, dass du den Gästefluss besser organisieren, Wartezeiten reduzieren und die Anzahl der Gedecke maximieren kannst, ohne dass das Personal die Verweildauer manuell verwalten muss. Das ist besonders nützlich in Zeiten hoher Auslastung, wie an Wochenenden oder bei besonderen Veranstaltungen, da verhindert wird, dass einige Tische zu lange besetzt bleiben, während andere Gäste warten.
                                            <br>
                                            <br> Die Einrichtung ist einfach: Gehe zu <strong>Einstellungen > Maximale Verweildauer</strong>, wähle die ideale Dauer und speichere. Das System erledigt den Rest und verbessert die Effizienz deines Restaurants automatisch und stressfrei.
                                            <br>
                                            <br>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="section text-defaulttextcolor dark:text-defaulttextcolor/70 text-[0.813rem]" id="contact">
        <div class="container text-center">
            <div class="grid lg:grid-cols-12 grid-cols-1 gap-5">
                <div>
                    <p class="text-[0.75rem] font-semibold text-success mb-1"><span class="landing-section-heading">KONTAKTIERE UNS</span></p>
                    <div class="landing-title"></div>
                    <h3 class="font-semibold mb-2">Bereit, dein Geschäft zu starten?</h3>
                    <div class="grid grid-cols-1 gap-x-6">
                        <div class="xl:col-span-9 col-span-12">
                            <p class="text-textmuted fs-15 mb-5 font-normal text-[1.125rem]">Wir sind hier, um dich Schritt für Schritt zum Erfolg zu begleiten.</p>
                        </div>
                    </div>
                </div>

            </div>
            <div class="text-start grid grid-cols-12 gap-x-6 justify-between">

                <livewire:contacts>

                    <div class="lg:col-span-4 col-span-12">
                        <div class="card bg-white dark:bg-bodybg !shadow-none rounded-sm">
                            <div class="box-body px-[3rem] py-[1.5rem]">

                                <div class="flex mb-3">
                                    <div class="contact-icon contact-icon-4 border !border-warning bg-warning/10">
                                        <i class="fe fe-airplay !text-warning text-[1.0625rem]"></i>
                                    </div>
                                    <div class="ms-3 text-start">
                                        <h6 class="mb-1 font-medium">Arbeitszeiten</h6>
                                        <p class="mb-0">Mo - Fr: 9:00 - 18:00</p>
                                    </div>
                                </div>
                                <div class="flex mb-2">
                                    <img src="/assets/images/media/ristopilot-home-razzo.png" />
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
        </div>
    </section>

    <section class="section landing-footer text-white text-[0.813rem] opacity-[0.87]">
        <div class="container">
            <div class="grid grid-cols-12">
                <div class="hidden colspan-0 md:colspan-2 md:block">
                    <div class="px-2">
                        <p class="font-semibold mb-4">
                            <a href="/de"><img src="/assets/ristora/logos/logo-on-dark.svg" alt="Ristora.app"></a>
                        </p>
                    </div>
                </div>
                <div class="col-span-12 md:col-span-10">
                    <div class="px-6">
                        <p class="mb-2 opacity-[0.6] font-normal">
                            Ristora.app: die Komplettlösung, um neue Kunden zu gewinnen, Marketing zu automatisieren und das gesamte Management deines Restaurants zu vereinfachen.
                        <p class="mb-0 opacity-[0.6] font-normal">
                            Maximiere deinen Umsatz mit einem einzigen Tool.
                        </p>
                    </div>
                </div>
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
