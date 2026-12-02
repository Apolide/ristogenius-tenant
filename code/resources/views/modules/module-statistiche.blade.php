@extends('layouts.landing')

@section('title')
Statistiche ristorante: prenotazioni,clienti,incassi,marketing | Ristora.app
@endsection

@section('meta_description')
Monitora l’andamento del ristorante con statistiche chiare: prenotazioni, clienti, performance, marketing e trend per giorno e fascia oraria. Con Ristora.app trasformi i dati in decisioni migliori e gestione più profittevole.
@endsection

@section('og_title')
Statistiche ristorante: prenotazioni,clienti,incassi,marketing | Ristora.app
@endsection

@section('og_description')
Monitora l’andamento del ristorante con statistiche chiare: prenotazioni, clienti, performance, marketing e trend per giorno e fascia oraria. Con Ristora.app trasformi i dati in decisioni migliori e gestione più profittevole.
@endsection

@section('meta_keywords')
statistiche ristorante, report ristorante, analisi vendite ristorante, dashboard ristorante, statistiche gestionale ristorante, incassi ristorante, piatti più venduti ristorante, trend vendite ristorante, controllo performance ristorante, ottimizzare margini ristorante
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
            background-image: url('{{asset('assets/images/media/modules/pagina-statistiche.jpg')}}');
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
                                    Gestisci sale e tavoli in maniera rapida e intuitiva da ogni device
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Statistiche ristorante: più controllo, meno decisioni “a sensazione”
                            </p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                Prenotazioni, clienti, performance e marketing finiscono in un’unica dashboard in app: scegli il periodo e leggi l’andamento in pochi secondi. Risultato? Migliori turno dopo turno, riempi meglio le fasce vuote e prendi decisioni più sicure.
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

    <section class="bg-white pt-5">
        <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
            <div class="mx-auto pb-5">
                <ol class="flex items-center whitespace-nowrap min-w-0">
                    <li class="text-sm">
                        <a class="flex items-center text-primary hover:text-primary dark:text-primary" href="/caratteristiche">
                            Caratteristiche
                            <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-gray-300 dark:text-white/10 rtl:rotate-180"></i>
                        </a>
                    </li>
                    <li class="text-sm text-gray-500 dark:text-white/70 hover:text-primary truncate" aria-current="page">
                        Statistiche
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Statistiche ristorante
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Analizza report, metriche e grafici in un’unica dashboard con Ristora.app 📊
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Se gestisci un ristorante, sai già che “andare a sensazione” costa caro: un turno sottodimensionato, una sala
                    piena nel momento sbagliato, un giorno scarico per riempire le fasce vuote con una campagna mirata (vedi <a href="/gestione-clienti-e-marketing-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Clienti & Marketing">Gestione Clienti & Marketing</a>).
                    Con l’<strong>analitica ristorante</strong> di Ristora.app, hai <strong>statistiche e reports</strong>
                    chiari e consultabili in pochi click, direttamente dall’app.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    La logica è semplice: scegli la <strong>metrica</strong> (Prenotazioni, Clienti, Performance, Marketing),
                    selezioni la <strong>sottocategoria</strong> e imposti il <strong>periodo</strong>.
                    In cambio ottieni grafici e numeri immediatamente leggibili, utili per decidere <em>cosa fare oggi</em>
                    e <em>cosa migliorare domani</em>. ✅
                </p>

                <div class="mt-10 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Obiettivo pratico:</strong> trasformare dati “sparsi” (ad es. <a href="/gestione-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Prenotazioni">Prenotazioni</a>, clienti, cassa e marketing)
                        in un <strong>andamento ristorante</strong> misurabile: capire cosa funziona, cosa va sistemato e dove
                        intervenire per aumentare coperti, efficienza e margine (senza complicarti la vita). 🙂
                        Se l’obiettivo è aumentare il margine, collega anche acquisti e sprechi con <a href="/lista-spesa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Lista Spesa">Lista Spesa</a> Intelligente.
                    </p>
                </div>
            </div>

            <!-- INTRO: PERCHÉ CONTANO LE STATISTICHE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Statistiche ristorante: perché guardare i numeri ti fa lavorare meglio (e con meno stress) 🧠
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Le <strong>statistiche ristorante</strong> non servono a “fare contabilità”.
                    Servono a rispondere a domande operative, quelle che contano davvero:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>Quando mi conviene spingere una promo?</strong> (giorni e fasce orarie più scariche)</li>
                    <li><strong>Dove perdo coperti?</strong> (no-show, cancellazioni, overbooking, slot non ottimizzati)</li>
                    <li><strong>Quali clienti stanno tornando?</strong> (fidelizzazione reale, non “sensazioni”)</li>
                    <li><strong>Il servizio è fluido?</strong> (tempi medi, turnover tavoli, ore di punta)</li>
                    <li><strong>Le campagne funzionano?</strong> (invio, letture, risultati, coupon e ritorni)</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    In Ristora.app, l’<strong>analisi statistiche ristorante</strong> è pensata per essere letta velocemente:
                    meno grafici “da consulente”, più indicatori utili per fare scelte pratiche per <a href="/gestione-tavoli-sale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Tavoli e Sale ristorante">tavoli e sale</a>, in cucina e in cassa (e collegare vendite e incassi che arrivano da <a href="/comande-e-cassa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Comande e Cassa">Comande e Cassa</a>).
                </p>
            </div>

            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Statistiche ristorante</h3>
                <h4 class="font-normal text-sm mb-4">Vedi con chiarezza cosa è successo nel tempo per prendere decisioni consapevoli e produttive.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="assets/images/media/modules/statistiche/statistiche-ristorante-app-ristopilot-infografica.jpg">
                </div>
            </div>

            <!-- PRENOTAZIONI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Statistiche ristorante sulle Prenotazioni: trend, no-show, fasce orarie e fonti 📅
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    La sezione <a href="/gestione-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Agenda digitale Prenotazioni in app Ristora.app">prenotazioni</a> ti aiuta a leggere il flusso in modo chiaro. Non solo “quante prenotazioni”,
                    ma <strong>come</strong> arrivano, <strong>quando</strong> arrivano e <strong>che qualità</strong> hanno.
                    Così puoi impostare regole più intelligenti e ridurre buchi e picchi ingestibili.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Cosa guardi (in pratica):</strong> trend prenotazioni, prenotazioni per stato, no-show ultimo mese,
                        prenotazioni per fascia oraria e giorno settimana, media pax, tasso cancellazioni, fonti di prenotazione.
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Il vantaggio è che inizi a ragionare per <strong>slot</strong> e <strong>canali</strong>:
                    se una fascia oraria “muore” sempre, non è sfortuna... è un’indicazione.
                    Se una fonte porta prenotazioni più affidabili, puoi spingerla di più.
                    E se i no-show aumentano, puoi intervenire prima che diventi un’abitudine.
                </p>
            </div>

            <!-- CLIENTI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Andamento ristorante sui Clienti: ritorno, frequenza, retention e valore nel tempo 👥
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    I clienti non sono “tutti uguali”. Alcuni tornano, altri spariscono, altri diventano promotori del locale.
                    Qui l’<strong>analitica ristorante</strong> ti fa vedere la differenza con numeri semplici:
                    chi è nuovo, chi è di ritorno, chi viene spesso e chi è da riattivare.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Cosa trovi:</strong> nuovi vs ritorno, top clienti, frequenza visite, clienti per zona,
                        retention, iscritti fidelity e valore cliente nel tempo.
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Questo è oro per il marketing, ma anche per il servizio: se capisci chi sono i tuoi clienti migliori,
                    puoi costruire un’esperienza più coerente (e campagne molto più pertinenti).
                    E quando la retention scende, lo vedi subito: non quando arriva la settimana “vuota”. 📉
                </p>
            </div>

            <!-- PERFORMANCE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Analisi statistiche ristorante sulle Performance: occupazione, permanenza, turnover e ore di punta ⚡️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Qui si entra nel cuore operativo: quanto stai sfruttando lo spazio, quanto dura mediamente un tavolo,
                    dove si creano colli di bottiglia e quali momenti generano davvero volume.
                    Se il ristorante è un organismo, questa è la sua diagnostica.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Cosa guardi:</strong> fatturato giornaliero, tasso occupazione, tempo medio permanenza,
                        ore di punta, turnover tavoli, efficienza servizio.
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Un esempio concreto: <strong>tempo medio permanenza</strong> e <strong>turnover tavoli</strong> non servono
                    per “mettere fretta” al cliente. Servono per prevedere meglio i tempi, dare attese realistiche, gestire prenotazioni e servizio senza stress.
                    E l’<strong>occupazione</strong> ti aiuta a capire se stai lasciando coperti sul tavolo (o se stai correndo troppo vicino al limite). 🍽️
                </p>
            </div>

            <!-- MARKETING -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Statistiche e Reports sul Marketing: misuri campagne, letture e risultati (senza andare a intuito) 💌
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Fare campagne “a caso” è come cambiare menù senza assaggiare: prima o poi si paga.
                    Con le <strong>statistiche ristorante</strong> sul marketing puoi leggere cosa succede davvero:
                    quante persone raggiungi, quante aprono, quante rispondono, e quali messaggi portano più ritorni.
                </p>

                <div class="mt-8 rounded-xl bg-gray-50 p-6 ring-1 ring-gray-200">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>In pratica:</strong> confronti campagne, capisci quali comunicazioni performano meglio
                        e migliori nel tempo con piccoli aggiustamenti (pubblico, testo, timing, coupon).
                    </p>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    E la cosa più bella è che tutto resta <strong>tracciato</strong>: non devi ricostruire informazioni
                    tra fogli Excel, chat e app diverse. L’<strong>andamento ristorante</strong> diventa una storia leggibile,
                    non un puzzle. 🧩
                </p>
            </div>

            <!-- WORKFLOW -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Analitica ristorante: come usare le statistiche in 10 minuti a settimana (davvero) ⏱️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>
                        <strong>Apri “Statistiche ristorante”</strong> e seleziona la metrica (Prenotazioni / Clienti / Performance / Marketing).
                    </li>
                    <li>
                        <strong>Imposta periodo</strong> (ultima settimana o ultimi 30 giorni) e guarda trend + picchi.
                    </li>
                    <li>
                        <strong>Identifica 1 problema</strong> (es. fascia oraria scarica, no-show in crescita, retention in calo).
                    </li>
                    <li>
                        <strong>Fai 1 azione</strong> (regole slot, campagna mirata, ottimizzazione turni, promo su giorno debole).
                    </li>
                    <li>
                        <strong>Ricontrolla</strong> la settimana dopo: se migliora, lo vedi. Se non migliora, cambi senza perdere mesi.
                    </li>
                </ol>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Questo è il punto: le <strong>statistiche e reports</strong> non sono “una cosa in più”.
                    Diventano un’abitudine leggera che ti fa guadagnare tempo, controllo e serenità. 😄
                </p>
            </div>

            <!-- MODULI CORRELATI -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
                    <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Moduli Correlati 🔗
                    </h2>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Le <strong>Statistiche</strong> diventano davvero utili quando le colleghi ai moduli che generano i dati:
                        vendite, prenotazioni, marketing, acquisti e fiscalità. Così passi da “guardare numeri” a
                        <strong>capire cosa fare domani</strong> (e cosa smettere di fare oggi). 📈
                    </p>
                    </div>

                    <!-- 5 righe separate -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
                    <a href="/comande-e-cassa-ristorante"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        💳
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Comande e Cassa
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Collega i report ai dati reali di vendita: scontrino medio, picchi di servizio, piatti più richiesti e andamento incassi.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Vai al modulo
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/gestione-prenotazioni-ristorante"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        📅
                        </span>
                        <span>
                            <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                                Gestione Prenotazioni
                            </span>
                            <span class="mt-1 block text-sm leading-6 text-gray-700">
                                Leggi occupazione, no-show e canali che portano clienti: così migliori i turni e riduci tavoli vuoti.
                            </span>
                            <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                                Vai al modulo
                                <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                        </span>
                    </a>

                    <a href="/gestione-clienti-e-marketing-ristorante"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🎯
                        </span>
                        <span>
                            <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                                Gestione Clienti &amp; Marketing
                            </span>
                            <span class="mt-1 block text-sm leading-6 text-gray-700">
                                Misura cosa funziona davvero: performance campagne, ritorni clienti, coupon riscattati e segmenti più profittevoli.
                            </span>
                            <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                                Vai al modulo
                                <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                        </span>
                    </a>

                    <a href="/lista-spesa-ristorante"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🛒
                        </span>
                        <span>
                            <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                                Lista Spesa Intelligente
                            </span>
                            <span class="mt-1 block text-sm leading-6 text-gray-700">
                                Collega gli acquisti alle performance: controlli sprechi, confronti fornitori e capisci dove stai perdendo margine.
                            </span>
                            <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                                Vai al modulo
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
                                Registratore Telematico
                            </span>
                            <span class="mt-1 block text-sm leading-6 text-gray-700">
                                Incassi e fiscalità in ordine: documenti, corrispettivi e integrazione POS–RT per avere numeri tracciati e coerenti quando chiudi la giornata grazie al Registratore Telematico
                            </span>
                            <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                                Vai al modulo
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
                <h3 class="text-xl font-semibold text-gray-900">✅ Vuoi vedere le Statistiche del tuo ristorante in azione?</h3>
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Prova Ristora.app con una demo guidata: ti mostriamo come leggere trend, performance e marketing
                    in un’unica dashboard e come trasformare i numeri in scelte pratiche.
                </p>

                <div class="mt-6">
                    <a href="/richiedi-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Richiedi demo
                    </a>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Consiglio da ristoratore a ristoratore:</strong> se vuoi testare la suite, fallo adesso.
                    Le versioni di prova disponibili sono <strong>limitate</strong> e vengono assegnate in ordine di richiesta.
                </p>
            </div>

        </div>
    </section>

</div>

@endsection