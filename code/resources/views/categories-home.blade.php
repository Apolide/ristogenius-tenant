@extends('layouts.landing')


@section('title')
Funzionalità Software Ristorante: Prenotazioni, Cassa, Marketing e Gestione | Ristora.app
@endsection

@section('meta_description')
Scopri le funzionalità di Ristora.app: prenotazioni, centralino telefonico, gestione tavoli, cassa, KDS, takeaway, marketing automatico, fidelity, gift card e strumenti AI.
@endsection

@section('og_title')
Funzionalità Software Ristorante: Prenotazioni, Cassa, Marketing e Gestione | Ristora.app
@endsection

@section('og_description')
Scopri un software per ristoranti con prenotazioni, centralino, gestione tavoli, cassa, KDS, takeaway, fidelity, gift card, marketing automatico e AI.
@endsection

@section('meta_keywords')
software ristorante ai, gestionale ristorante, funzionalità software ristorante, prenotazioni ristorante, centralino telefonico ristorante, gestione tavoli, cassa ristorante, comande ristorante, KDS ristorante, takeaway ristorante, marketing automatico ristorante, fidelity card ristorante, gift card ristorante, AI ristorante
@endsection


@section('contact-btn-href')
/richiedi-demo#contact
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
                            <div class="mb-3">
                                <h5 class="font-semibold text-fixed-white op-9">
                                    Caratteristiche di Ristora.app: più controllo, meno complessità nel locale
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Tutte le funzioni del ristorante in un’unica app, sempre sincronizzate
                            </p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                Una suite completa che collega prenotazioni, sala, cucina, magazzino, clienti e contabilità in un solo sistema. Risultato? Meno caos operativo, meno errori e più tempo per far crescere il
                                tuo ristorante.
                            </div>
                            <div class="py-14 pb-4 text-center">
                                <a href="/richiedi-demo#contact" class="ti-btn-primary border-2 border-white p-6 rounded-md !text-white py-6 text-2xl">
                                    Richiedi demo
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
               Quali sono le caratteristiche di Ristora.app?
            </h1>

            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl mb-2">
                Scopri le funzionalità della suite completa per la gestione ristorante 🚀
            </h2>

            <div class="grid grid-cols-12 gap-x-6">
                <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                    <div class="box overflow-hidden">
                        <div class="box-body !p-0">
                            <div class="swiper mySwiper8">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="rtl:dir-rtl">
                                            <a href="/statistiche" title="Statistiche nel gestionale per ristoranti Ristora.app">
                                                <img alt="Statistiche nella suite per ristorante Ristora.app" class="block-full"
                                                     src="{{asset('assets/images/media/categories-home/statistiche-ristorante-per-decisioni-consapevoli-in-app-ristorante.jpg')}}"
                                                     title="Statistiche nel gestionale per ristoranti Ristora.app" />
                                                <div class="blog-caption text-start bg-black bg-opacity-50 !px-[0.75rem] !py-[0.75rem]">
                                                    <p class="mb-2 text-xs">
                                                        L’app per ristoranti Ristora.app mostra report e grafici su vendite, costi e performance per capire cosa funziona, cosa migliorare e prendere decisioni più rapide e consapevoli.
                                                    </p>
                                                    <h6 class="text-base font-semibold mb-2">Statistiche e Report grafici</h6>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    {{-- <div class="swiper-slide">
                                        <div class="rtl:dir-rtl">
                                            <a href="/assistente-ai-gestione-ristorante" title="Assistente AI nel gestionale per ristoranti Ristora.app">
                                                <img alt="Assistente AI nella suite per ristorante Ristora.app" class="block-full"
                                                     src="{{asset('assets/images/media/modules/pagina-assistente-ai-gestione-ristoranti_mini.jpg')}}"
                                                     title="Assistente AI nel gestionale per ristoranti Ristora.app" />
                                                <div class="blog-caption text-start">
                                                    <p class="mb-2 text-xs">
                                                        L’assistente AI del sistema di gestione ristorante analizza dati, suggerisce azioni operative e automatizza risposte per aiutare il ristoratore a lavorare meglio,
                                                        più velocemente e con meno errori ogni giorno.
                                                    </p>
                                                    <h6 class="text-base font-semibold mb-2">Assistente AI</h6>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="rtl:dir-rtl">
                                            <a href="/gestione-clienti-e-marketing-ristorante" title="Gestione Clienti &amp; Marketing nel gestionale per ristoranti Ristora.app">
                                                <img alt="Gestione Clienti &amp; Marketing ristorante nel gestionale ristoranti Ristora.app" class="block-full" src="../assets/images/media/media-72.jpg"
                                                     title="Gestione Clienti &amp; Marketing nel gestionale per ristoranti Ristora.app" />
                                                <div class="blog-caption text-start">
                                                    <p class="mb-2 text-xs">
                                                        Il gestionale permette di creare comunicazioni personalizzate, inviare coupon mirati e fidelizzare i clienti in base alle loro preferenze, visite e comportamenti di acquisto nel ristorante.
                                                    </p>
                                                    <h6 class="text-base font-semibold mb-2">Marketing Clienti Efficace</h6>
                                                </div>
                                            </a>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xxl:col-span-6 xl:col-span-12 col-span-12">
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xxl:col-span-6 xl:col-span-6 lg:col-span-6 md:col-span-6 col-span-12">
                            <div class="box">
                                <a href="/gestione-prenotazioni-ristorante" title="Gestione Prenotazioni nel gestionale per ristoranti Ristora.app">
                                    <img alt="Gestione Prenotazioni nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                         src="{{asset('assets/images/media/categories-home/prenotazioni-ristorante-app-gestione-ristorante.jpg')}}"
                                         title="Gestione Prenotazioni nel gestionale per ristoranti Ristora.app" />
                                </a>
                                <div class="box-body">
                                    <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/gestione-prenotazioni-ristorante" title="Gestione Prenotazioni nel gestionale per ristoranti Ristora.app">Gestione
                                        Prenotazioni</a>
                                    <p class="card-text text-textmuted mb-3">
                                        Il sistema prenotazioni ristorante consente ai clienti di prenotare online, ricevere conferma automatica e permette al ristoratore di gestire tavoli, orari e disponibilità in modo
                                        semplice.
                                    </p>
                                    <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/gestione-prenotazioni-ristorante" title="Scopri Gestione Prenotazioni - Ristora.app">Scopri di più</a>
                                </div>
                            </div>
                        </div>
                        <div class="xxl:col-span-6 xl:col-span-6 lg:col-span-6 md:col-span-6 col-span-12">
                            <div class="box">
                                <a href="/centralino-telefonico-prenotazioni-ristorante" title="Centralino Telefonico nel gestionale per ristoranti Ristora.app">
                                    <img alt="Centralino Telefonico nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                         src="{{asset('assets/images/media/categories-home/centralino-telefonico-prenotazioni-ristorante-ristopilot.jpg')}}"
                                         title="Centralino Telefonico nel gestionale per ristoranti Ristora.app" />
                                </a>
                                <div class="box-body">
                                    <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/centralino-telefonico-prenotazioni-ristorante"
                                       title="Centralino Telefonico nel gestionale per ristoranti Ristora.app">Centralino Telefonico</a>
                                    <p class="card-text text-textmuted mb-3">
                                        Il centralino telefonico del gestionale risponde alle chiamate, indirizza i clienti verso prenotazioni automatiche o informazioni e riduce il carico telefonico sul
                                        personale. </p>
                                    <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/centralino-telefonico-prenotazioni-ristorante" title="Scopri Centralino Telefonico - Ristora.app">Scopri di più</a>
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
                                        <a href="/gestione-tavoli-sale-ristorante" title="Gestione Tavoli Intuitiva nel gestionale per ristoranti Ristora.app">
                                            <img alt="Gestione Tavoli Intuitiva nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/sala-tavoli-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Gestione Tavoli Intuitiva nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/gestione-tavoli-sale-ristorante"
                                               title="Gestione Tavoli Intuitiva nel gestionale per ristoranti Ristora.app">Gestione Tavoli Sale</a>
                                            <p class="card-text text-textmuted mb-3">
                                                L’app Ristora.app permette di configurare sale e tavoli in modo semplice per ottimizzare gli spazi, migliorare il flusso del servizio e ridurre i tempi di attesa
                                                dei clienti.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/gestione-tavoli-sale-ristorante" title="Scopri Gestione Tavoli Intuitiva - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/lista-spesa-ristorante" title="Lista Spesa Intelligente nel gestionale per ristoranti Ristora.app">
                                            <img alt="Lista Spesa Intelligente nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/lista-della-spesa-e-ordini-fornitori-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Lista Spesa Intelligente nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/lista-spesa-ristorante" title="Lista Spesa Intelligente nel gestionale per ristoranti Ristora.app">Lista Spesa
                                                Intelligente</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Direttamente in app crea liste spesa automatiche, suggerisce riordini ai fornitori, confronta prezzi e aiuta a ridurre sprechi, mancanze e costi di approvvigionamento.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/lista-spesa-ristorante" title="Scopri Lista Spesa Intelligente - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/calendario-ristorante" title="Calendario nel gestionale per ristoranti Ristora.app">
                                            <img alt="Calendario nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/calendario-scadenze--ed-eventi-ristorante-app-gestionale-ristorante.jpg')}}"
                                                 title="Calendario nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/calendario-ristorante" title="Calendario nel gestionale per ristoranti Ristora.app">Calendario</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Direttamente dall'applicazione organizzi eventi, scadenze e attività operative e invia promemoria automatici per evitare dimenticanze, ritardi e problemi organizzativi nel locale.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/calendario-ristorante" title="Scopri Calendario - Ristora.app">Scopri di più</a>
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
                                        <a href="/timbrature-personale-ristorante" title="Timbrature &amp; Dipendenti nel gestionale per ristoranti Ristora.app">
                                            <img alt="Timbrature &amp; Dipendenti nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/timbrature-ore-lavoro-personale-app-gestione-ristorante.jpg')}}"
                                                 title="Timbrature &amp; Dipendenti nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/timbrature-personale-ristorante"
                                               title="Timbrature &amp; Dipendenti nel gestionale per ristoranti Ristora.app">Timbrature &amp; Dipendenti</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Con l'app Ristora.app registra le presenze del personale, calcola le ore lavorate, stima i costi orari e genera report utili per il controllo del personale.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/timbrature-personale-ristorante" title="Scopri Timbrature &amp; Dipendenti - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/agenda-turni-ristorante" title="Agenda Turni nel gestionale per ristoranti Ristora.app">
                                            <img alt="Agenda Turni nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/turni-personale-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Agenda Turni nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/agenda-turni-ristorante" title="Agenda Turni nel gestionale per ristoranti Ristora.app">Agenda Turni</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Il software per la ristorazione ti permette di pianificare turni, gestire cambi e sostituzioni e comunicare lo staff in modo chiaro per evitare errori e sovrapposizioni.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/agenda-turni-ristorante" title="Scopri Agenda Turni - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/comande-e-cassa-ristorante" title="Comande e Cassa nel gestionale per ristoranti Ristora.app">
                                            <img alt="Comande e Cassa nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/comande-e-cassa-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Comande e Cassa nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/comande-e-cassa-ristorante" title="Comande e Cassa nel gestionale per ristoranti Ristora.app">Comande e Cassa</a>
                                            <p class="card-text text-textmuted mb-3">
                                                L'applicativo Ristora.app consente di creare comande digitali, monitorare lo stato degli ordini e verificare in cassa consumi, pagamenti e scontrini in tempo reale.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/comande-e-cassa-ristorante" title="Scopri Comande e Cassa - Ristora.app">Scopri di più</a>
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
                                        <a href="/ordini-dai-clienti" title="Ordini dai Clienti nel gestionale per ristoranti Ristora.app">
                                            <img alt="Ordini al tavolo dai Clienti nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/ordine-clienti-al-tavolo-del-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Ordini al tavolo dai Clienti nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/ordini-dai-clienti" title="Ordini dai Clienti nel gestionale per ristoranti Ristora.app">Ordini dai Clienti</a>
                                            <p class="card-text text-textmuted mb-3">
                                                I clienti ordinano dal tavolo con menu digitali, inviano la comanda in cucina e il gestionale ristorante gestisce automaticamente il flusso tra sala, cucina e cassa.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/ordini-dai-clienti" title="Scopri Ordini dai Clienti - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/kds" title="KDS nel gestionale per ristoranti Ristora.app">
                                            <img alt="KDS nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/kds-e-stampante-reparti-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="KDS nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/kds" title="KDS nel gestionale per ristoranti Ristora.app">KDS</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Il Kitchen Display System riceve le comande in tempo reale, organizza le priorità di produzione e aiuta la cucina a lavorare in modo più veloce, ordinato e senza errori.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/kds" title="Scopri KDS - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/takeaway" title="Takeaway nel gestionale per ristoranti Ristora.app">
                                            <img alt="Takeaway nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/takeaway-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Takeaway nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/takeaway" title="Takeaway nel gestionale per ristoranti Ristora.app">Takeaway</a>
                                            <p class="card-text text-textmuted mb-3">
                                                I clienti ordinano da casa, pagano con carta o contanti, scelgono consegna o ritiro nel ristorante e il gestionale ristorante organizza automaticamente ogni ordine.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/takeaway" title="Scopri Takeaway - Ristora.app">Scopri di più</a>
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
                                        <a href="/fidelity-card" title="Fidelity Card nel gestionale per ristoranti Ristora.app">
                                            <img alt="Fidelity Card nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/fidelity-card-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Fidelity Card nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/fidelity-card" title="Fidelity Card nel gestionale per ristoranti Ristora.app">Fidelity Card</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Il gestionale ristorante gestisce carte fedeltà digitali, assegna punti a ogni visita e incentiva i clienti a tornare più spesso aumentando la fidelizzazione.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/fidelity-card" title="Scopri Fidelity Card - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/sondaggi" title="Sondaggio Clienti nel gestionale per ristoranti Ristora.app">
                                            <img alt="Sondaggio Clienti nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/sondaggio-ristorante-app-gestione-ristorante.jpg')}}"
                                                 title="Sondaggio Clienti nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/sondaggi" title="Sondaggio Clienti nel gestionale per ristoranti Ristora.app">Sondaggio Clienti</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Il sistema gestione ristorante invia sondaggi post-servizio, raccoglie feedback, premia la compilazione con coupon e trasforma clienti soddisfatti in recensioni positive.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/sondaggi" title="Scopri Sondaggio Clienti - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/assistente-ai-gestione-ristorante" title="Assistente AI nel gestionale per ristoranti Ristora.app">
                                            <img alt="Assistente AI ristorante nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/assistente-ai-ristorante-in-app-gestione-ristorante.jpg')}}" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/assistente-ai-gestione-ristorante" title="Assistente AI nel gestionale per ristoranti Ristora.app">Assistente
                                                AI</a>
                                            <p class="card-text text-textmuted mb-3">
                                                L’assistente AI analizza dati, suggerisce azioni operative e automatizza risposte per aiutare il ristoratore a lavorare meglio, più velocemente e con meno errori ogni
                                                giorno.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/assistente-ai-gestione-ristorante" title="Scopri Assistente AI Ristorante - Ristora.app">Scopri di più</a>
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
                                        <a href="/gestione-clienti-e-marketing-ristorante" title="Gestione Clienti &amp; Marketing nel gestionale per ristoranti Ristora.app">
                                            <img alt="Gestione Clienti &amp; Marketing nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/marketing-clienti-ristorante-app-gestione-ristorante.jpg')}}" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/gestione-clienti-e-marketing-ristorante"
                                               title="Gestione Clienti &amp; Marketing nel gestionale per ristoranti Ristora.app">Marketing automatico Clienti</a>
                                            <p class="card-text text-textmuted mb-3">
                                                L'app per ristoranti consente di creare promozioni personalizzate, con email marketing e coupon mirati, per fidelizzare i clienti in base a preferenze o alle loro visite.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/gestione-clienti-e-marketing-ristorante" title="Scopri Marketing Clienti ristorante - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/registratore-telematico" title="Registratore di Cassa Telematico e Scontrino Elettronico nel gestionale per ristoranti Ristora.app">
                                            <img alt="Gestione Clienti &amp; Marketing nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/registratore-telematico-scontrino-elettronico-app-gestione-ristorante.jpg')}}" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/registratore-telematico"
                                               title="Gestione Scontrino Elettronico e Registratore Telematico nel gestionale ristoranti Ristora.app">Cassa con Registratore Telematico</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Ristora.app include la Cassa con il Registratore Telematico (secondo norme in vigore dal 2026), lo scontrino elettronico, le fatture elettroniche e il POS collegato all'RT.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/registratore-telematico" title="Scopri Registratore Telematico e Scontrino Elettronico ristorante - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>

                                {{-- <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/gift-card" title="Registratore di Cassa Telematico e Scontrino Elettronico nel gestionale per ristoranti Ristora.app">
                                            <img alt="Gestione Clienti &amp; Marketing nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                 src="{{asset('assets/images/media/categories-home/gift-card-ristorante-infografica-flow-ristopilot.jpg')}}" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/gift-card"
                                               title="Gestione Scontrino Elettronico e Registratore Telematico nel gestionale ristoranti Ristora.app">Cassa con Registratore Telematico</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Ristora.app include la cassa con il registratore telematico, lo sontrino elettronico e il POS collegato all'RT (secondo norme in vigore dal 2026).
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/gift-card" title="Scopri Registratore Telematico e Scontrino Elettronico ristorante - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div> --}}


                                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-12 md:col-span-12 col-span-12">
                                    <div class="box">
                                        <a href="/gift-card" title="Gift Card nel gestionale per ristoranti Ristora.app">
                                            <img alt="Gift Card nella suite per ristorante Ristora.app" class="card-img-top !rounded-t"
                                                src="{{asset('assets/images/media/categories-home/gift-card-ristorante-infografica-flow-ristopilot.jpg')}}"
                                                title="Gift Card nel gestionale per ristoranti Ristora.app" />
                                        </a>
                                        <div class="box-body">
                                            <a class="font-semibold text-[0.875rem] text-dark mb-1" href="/gift-card" title="Gift Card nel gestionale per ristoranti Ristora.app">Gift Card</a>
                                            <p class="card-text text-textmuted mb-3">
                                                Il gestionale ristorante gestisce Gift Card digitali e fisiche, permettendo di incassare subito e trasformare un regalo in una visita certa al locale, aumentando prenotazioni e ritorni.
                                            </p>
                                            <a class="ti-btn ti-btn-primary !font-medium !mb-0" href="/gift-card" title="Scopri Gift Card - Ristora.app">Scopri di più</a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>


            {{-- <!-- Start: pagination -->
            <div class="ltr:float-right rtl:float-left mb-6">
                <nav aria-label="Page navigation" class="">
                    <ul class="ti-pagination mb-0 flex flex-row rounded-sm text-[1rem]">
                        <li class="page-item disabled">
                            <a class="page-link !py-[0.375rem] !px-[0.75rem]" href="javascript:void(0);">
                                Prev
                            </a>
                        </li>
                        <li class="page-item active"><a class="page-link !bg-primary !text-white !py-[0.375rem] !px-[0.75rem]" href="javascript:void(0);">1</a></li>
                        <li class="page-item "><a class="page-link !py-[0.375rem] !px-[0.75rem]" href="javascript:void(0);">2</a></li>
                        <li class="page-item ">
                            <a aria-label="anchor" class="page-link !py-[0.375rem] !px-[0.75rem]" href="javascript:void(0);">
                                <i class="bi bi-three-dots"></i>
                            </a>
                        </li>
                        <li class="page-item "><a class="page-link !py-[0.375rem] !px-[0.75rem]" href="javascript:void(0);">17</a></li>
                        <li class="page-item">
                            <a class="page-link !text-primary !py-[0.375rem] !px-[0.75rem]" href="javascript:void(0);">
                                next
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            <!-- End: pagination --> --}}
        </div>
    </section>


    <section class="bg-white pt-5">
        <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">

            <div class="mx-auto max-w-3xl">

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Se gestisci un ristorante, lo sai: il problema non è “fare tutto”, è <strong>fare tutto bene</strong> con poco tempo.
                    Un’<strong>Applicazione per la Gestione del Ristorante</strong> utile è quella che semplifica il lavoro quotidiano, collega le informazioni 
                    e ti fa prendere decisioni più rapide (senza mille strumenti sparsi).
                </p>

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Ristora.app è un <strong>Software di Gestione per il Ristorante</strong> pensato per mettere ordine: prenotazioni, sala, cassa, produzione,
                    marketing, fornitori, personale e analitica... in un unico flusso. Risultato? <strong>meno caos operativo</strong>, più controllo,
                    e una gestione che finalmente “fila”. 😄
                </p>

                <div class="mt-10 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        Le funzionalità di una applicazione per ristoranti non servono se restano separate.
                        Qui lavorano insieme: ogni prenotazione diventa dato cliente, ogni ordine diventa produzione e cassa,
                        ogni feedback diventa reputazione, ogni numero diventa scelta. ✅
                    </p>
                </div>
            </div>

            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    L'applicazione per ristoranti per chi vuole lavorare meglio, non di più 🍽️
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Un'applicativo davvero utile deve coprire tre esigenze pratiche:
                    <strong>organizzare la sala</strong>, <strong>far scorrere la produzione</strong> e <strong>far tornare i clienti</strong>.
                    Ristora.app nasce con questa logica: una suite completa, chiara, con automatismi e strumenti integrati che riducono le attività ripetitive.
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>Operatività più snella</strong>: meno passaggi manuali tra telefonate, chat, fogli e app diverse.</li>
                    <li><strong>Controllo e tracciamento</strong>: sai cosa succede, quando succede, e chi lo sta gestendo.</li>
                    <li><strong>Crescita sostenibile</strong>: clienti, marketing e reputazione lavorano insieme (con consensi chiari).</li>
                </ul>
            </div>

            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Le funzionalità di una suite per ristoranti contano di più quando sono integrate 🧠🧩
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Un ristorante non ha bisogno di dieci strumenti che non si parlano: ha bisogno di un percorso unico.
                    Ecco cosa cambia quando usi una suite integrata:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>
                        <strong>Prenotazioni</strong> → diventano clienti censiti → alimentano marketing, sondaggi e fidelity.
                    </li>
                    <li>
                        <strong>Ordini e comande</strong> → entrano in produzione (KDS) → arrivano in cassa con coerenza.
                    </li>
                    <li>
                        <strong>Fornitori e spesa</strong> → diventano flusso ordinato → riduci sprechi e dimenticanze.
                    </li>
                    <li>
                        <strong>Statistiche ristorante</strong> → trasformano tutto in trend → migliori turno dopo turno.
                    </li>
                </ul>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Questo è il senso di una suite per ristoranti moderna: non aggiungere lavoro, ma toglierlo. 🙂
                </p>
            </div>

            <div class="mx-auto mt-16 max-w-3xl text-center sm:mt-20">
                <h3 class="text-xl font-semibold text-gray-900">✅ Vuoi vedere la suite completa in azione?</h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Richiedi una demo e ti mostriamo le funzionalità davvero utili per il tuo locale: sala, produzione, cassa, clienti e analytics.
                    <strong>Le versioni di test disponibili sono limitate</strong>: se vuoi bloccare la tua, fallo ora. 😉
                </p>

                <div class="mt-6">
                    <a href="/richiedi-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Richiedi demo
                    </a>
                </div>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Se stai cercando un <strong>Software Gestione Ristorante</strong> completo, pratico e integrato,
                    questa è la pagina giusta: la suite è pensata per ristoratori che vogliono più ordine, più controllo e più tempo. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17709737813"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());

    gtag('config', 'AW-17709737813');
</script>

@endsection
