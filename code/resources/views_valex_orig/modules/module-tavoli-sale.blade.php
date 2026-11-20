@extends('layouts.landing')

@section('title')
Gestione tavoli e sale ristorante: pianta tavoli interattiva | Risto Pilot
@endsection

@section('meta_description')
Gestisci tavoli e sale del ristorante con una pianta digitale chiara: prenotazioni, turni e coperti sempre sotto controllo. Con Risto Pilot organizzi la sala in modo fluido, riduci errori e migliori l’esperienza del cliente.
@endsection

@section('og_title')
Gestione tavoli e sale ristorante: pianta tavoli interattiva | Risto Pilot
@endsection

@section('og_description')
Gestisci tavoli e sale del ristorante con una pianta digitale chiara: prenotazioni, turni e coperti sempre sotto controllo. Con Risto Pilot organizzi la sala in modo fluido, riduci errori e migliori l’esperienza del cliente.
@endsection

@section('meta_keywords')
gestione tavoli ristorante, gestione sale ristorante, pianta tavoli ristorante, pianta tavoli digitale ristorante, software gestione tavoli ristorante, organizzazione sala ristorante, turnazione tavoli ristorante, gestione coperti ristorante, piantina tavoli ristorante, gestionale tavoli e sale ristorante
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
            background-image: url('{{asset('assets/images/media/modules/pagine-gestione-sale-tavoli-ristorante.jpg')}}');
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
                                Ogni sala diventa una piantina ordinata, aggiornata e facile da usare
                            </p>
                            <div class="fs-16 mb-1 text-fixed-white op-7">
                                Configuri sale e tavoli, li posizioni con drag & drop (allineamento, resize e rotazione) e organizzi meglio i coperti.
                            </div>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                <strong>Risultato? Meno caos in sala, meno errori di assegnazione e servizio più fluido.</strong>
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
                        Tavoli e Sale
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">

                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Gestione Tavoli e Sale ristorante
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Scopri come configurare sale e tavoli in maniera intuitiva e organizza il servizio con Risto Pilot (da ogni device) 🗺️🍽️
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    La sala è il tuo “motore”: se tavoli e spazi sono chiari, il servizio fila. Se non lo sono, anche il miglior staff si ritrova a
                    improvvisare tra tavoli da spostare, capienze da ricordare a memoria e incastri da rifare mille volte.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Con la <strong>Gestione Tavoli e Sale ristorante</strong> di Risto Pilot costruisci una mappa precisa, aggiornata e facile da usare:
                    ogni tavolo ha la sua sala, la sua capienza e la sua posizione. Il risultato è semplice da vedere: più ordine, più velocità, meno errori. ✅
                    Quando la mappa tavoli è chiara, anche ordine e conto scorrono meglio con <a href="/comande-e-cassa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Comande e Cassa">Comande e Cassa</a>.
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Configuri sale e capienze in pochi minuti</li>
                    <li>✅ Crei tavoli con min/max coperti e forma (quadrato, rettangolare, circolare)</li>
                    <li>✅ Li posizioni su una mappa grafica con drag & drop, allineamento, resize e rotazione</li>
                    <li>✅ La mappa può scorrere (overflow) per gestire anche sale “piene di tavoli” senza impazzire</li>
                </ul>
            </div>

            
            <!-- PERCHÉ CONVIENE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                Gestione Tavoli e Sale ristorante: perché una mappa tavoli fatta bene migliora subito il servizio ⚡
            </h2>

            <p class="mt-4 text-base leading-7 text-gray-700">
                Una gestione tavoli efficace non è “estetica”: è operativa. Quando la sala è mappata bene, il personale vede al volo dove mettere un 2, un 4,
                un gruppo o un tavolo che può crescere di coperti. E soprattutto lavora con una logica: meno “dove li mettiamo?”, più “come li facciamo stare bene”.
            </p>

            <p class="mt-4 text-base leading-7 text-gray-700">
                In pratica, una buona <strong>App Gestione Sale e Tavoli Ristorante</strong> ti aiuta a:
                ridurre gli errori di assegnazione, evitare incastri scomodi, velocizzare l’organizzazione delle sale e mantenere coerenza tra capienza reale e servizio (poi la leggi anche in <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche">Statistiche</a>: occupazione, turnover, ore di punta).
                È una di quelle cose che, una volta attive, ti chiedi come facevi prima. 😄
            </p>
            </div>

            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Gestione Sala Intuitiva</h3>
                <h4 class="font-normal text-sm mb-4">Vedi in tempo reale e per ogni slot orario la disponibilitä dei tavoli o lo stato delle <a href="/gestione-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Agenda Prenotazioni Ristorante">prenotazioni</a> dei tavoli</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="assets/images/media/modules/gestione-sale-tavoli/gestione-sala-ristorante-vista-sala-con-tavoli-prenotati-app-ristopilot.jpg">
                </div>
            </div>
            
            <!-- SALE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                App Gestione Sale e Tavoli Ristorante: configurazione Sale (Rooms) semplice e ordinata 🏷️
            </h2>

            <p class="mt-4 text-base leading-7 text-gray-700">
                La <strong>Gestione Tavoli e Sale ristorante</strong> parte sempre dalle sale. Risto Pilot ti permette di definire le sale con i campi essenziali:
                <strong>nome</strong> e <strong>capienza</strong>. Niente fronzoli inutili: le informazioni che servono davvero per lavorare bene.
            </p>

            <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
                <h3 class="text-lg font-semibold text-gray-900">
                Gestione Tavoli e Sale ristorante: cosa ottieni configurando bene le sale ✅
                </h3>
                <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
                <li>Una struttura chiara: sala interna, dehors, veranda, privè... ognuna con la sua logica.</li>
                <li>Una capienza di riferimento per organizzare il servizio senza “andare a occhio”.</li>
                <li>Una base stabile su cui posizionare i tavoli e rendere la mappa leggibile anche al primo colpo.</li>
                </ul>
            </div>
            </div>

            
            <!-- TAVOLI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                Gestione Tavoli e Sale ristorante: configurazione Tavoli (Tables) con capienze, forme e posizione 🪑
            </h2>

            <p class="mt-4 text-base leading-7 text-gray-700">
                Ogni tavolo non è solo “un numero”: è un elemento operativo. In Risto Pilot, nella <strong>Gestione grafica sale e tavoli ristorante</strong>,
                puoi definire per ogni tavolo i campi chiave:
                <strong>sala di appartenenza</strong> (room), <strong>nome</strong>, <strong>pax min</strong>, <strong>pax max</strong>,
                <strong>posizione</strong> (coordinate), e <strong>forma</strong> (quadrato, rettangolare, circolare).
            </p>

            <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900">
                App Gestione Sale e Tavoli Ristorante: perché min/max coperti ti salva la giornata 👌
                </h3>
                <p class="mt-3 text-base leading-7 text-gray-700">
                Impostare <strong>pax min</strong> e <strong>pax max</strong> rende la sala più “prevedibile”: ti evita di assegnare a caso un tavolo piccolo a un gruppo
                o di sprecare un tavolo grande per una coppia quando non te lo puoi permettere. È una scelta semplice che porta ordine nelle decisioni.
                </p>
            </div>

            <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
                <h3 class="text-lg font-semibold text-gray-900">
                Gestione Tavoli e Sale ristorante: forme tavolo (quadrato, rettangolare, circolare) per una mappa più realistica 🧩
                </h3>
                <p class="mt-3 text-base leading-7 text-gray-700">
                La forma non è un dettaglio: aiuta a visualizzare meglio gli spazi e a creare una mappa che somiglia davvero alla tua sala.
                Questo rende più rapida la lettura e riduce fraintendimenti durante il servizio (specialmente nei momenti caldi).
                </p>
            </div>
            </div>

            
            <!-- EDITOR GRAFICO -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Gestione grafica sale e tavoli ristorante: editor con drag & drop, allineamento, resize e rotazione 🧲
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Il cuore della <strong>Gestione Tavoli e Sale ristorante</strong> è l’editor grafico: serve per posizionare i tavoli in modo preciso,
                    con un’esperienza “da mappa” e non “da elenco”.
                    L’obiettivo è semplice: far lavorare bene i camerieri e chi gestisce il servizio, senza dover indovinare.
                </p>


                <div class="mt-8 space-y-8">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Gestione grafica sale e tavoli ristorante: posizionamento preciso con trascinamento (drag & drop) 🎯
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            I tavoli si posizionano trascinandoli nella sala. È il modo più veloce per riprodurre la sala reale
                            e fare modifiche quando cambi disposizione (stagione, eventi, nuove esigenze di spazio).
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Gestione grafica sale e tavoli ristorante: allineamento verticale e orizzontale “a colpo d’occhio” 📐
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Prima di “mollare” un tavolo vicino a un altro, deve essere chiaro se sono allineati.
                            Per questo l’editor prevede un comportamento che rende evidente l’allineamento (verticale e orizzontale),
                            così puoi costruire file ordinate e mantenere una pianta pulita e leggibile.
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Gestione grafica sale e tavoli ristorante: tavoli ridimensionabili e ruotabili per adattarsi agli spazi 🔄
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Non tutte le sale sono “perfette”: colonne, angoli, passaggi, muri, dehors stretti.
                            Per questo i tavoli possono essere <strong>ridimensionati</strong> e <strong>ruotati</strong>.
                            Così la mappa diventa davvero fedele alla realtà, e non una rappresentazione approssimativa.
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Gestione grafica sale e tavoli ristorante: sale grandi? la mappa scorre (overflow) senza limiti 🧭
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Alcuni locali hanno tante sedute, più sale o configurazioni “dense”.
                            L’editor è pensato per gestire <strong>overflow verticale e orizzontale</strong>: la stanza può scorrere per contenere molti tavoli,
                            evitando che la mappa si “rompa” o diventi ingestibile quando la disposizione supera lo spazio visibile.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- CONSIGLI PRATICI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Gestione Tavoli e Sale ristorante: consigli pratici per ottimizzare spazio e flusso del servizio 🧠
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Una buona mappa tavoli non serve solo a “mettere i tavoli in ordine”: serve a far muovere bene le persone,
                    ridurre attriti, mantenendo il servizio stabile anche quando arriva il pienone... e il passaggio comande in cucina diventa più lineare con <a href="/kds" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a>.
                    Ecco alcune scelte pratiche che funzionano quasi sempre:
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>Disegna prima i passaggi</strong>: lascia corridoi comodi per camerieri e clienti, poi posiziona i tavoli.</li>
                    <li><strong>Raggruppa per logica</strong>: crea “zone” (anche solo visive) per migliorare l’organizzazione del personale (ancora meglio se allinei con <a href="/agenda-turni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Agenda Turni del Personale">Agenda Turni</a>).</li>
                    <li><strong>Rispetta la capienza reale</strong>: capienza sala e min/max tavolo devono riflettere come lavori davvero, non “come sarebbe bello”.</li>
                    <li><strong>Prepara la sala per i gruppi</strong>: prevedi tavoli con capienze flessibili e disposizione coerente.</li>
                    <li><strong>Aggiorna quando cambi layout</strong>: una mappa precisa vale oro, una mappa vecchia crea solo confusione.</li>
                </ul>
            </div>

            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Gestione Sala e Tavoli Ristorante</h3>
                <h4 class="font-normal text-sm mb-4">Cambia velocemente la disposizione dei tavoli in sala e rendi le modifiche immediatamente disponibili per tutto il personale.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="assets/images/media/modules/gestione-sale-tavoli/gestione-sala-tavoli-ristorante-app-ristopilo-infografica.jpg">
                </div>
            </div>
            
            <!-- WORKFLOW -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    App Gestione Sale e Tavoli Ristorante: configurazione rapida in 6 passaggi ⚙️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>Crea le <strong>sale</strong> con nome e capienza.</li>
                    <li>Aggiungi i <strong>tavoli</strong> scegliendo sala di appartenenza e nome.</li>
                    <li>Imposta <strong>pax min</strong> e <strong>pax max</strong> per ogni tavolo.</li>
                    <li>Scegli la <strong>forma</strong> (quadrato, rettangolare, circolare).</li>
                    <li>Posiziona sulla mappa con <strong>drag & drop</strong>, allineamento, <strong>resize</strong> e <strong>rotazione</strong>.</li>
                    <li>Salva: la mappa è pronta per essere usata come riferimento operativo.</li>
                </ol>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    È un lavoro che si fa una volta bene... e poi ti ripaga ogni giorno in ordine, velocità e controllo. ✅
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
                        La <strong>Gestione Tavoli e Sale ristorante</strong> è il “ponte” tra prenotazioni, servizio e incasso:
                        quando i moduli si parlano, assegni meglio i coperti, servi più veloce e chiudi i conti senza intoppi.
                    </p>
                    </div>

                    <!-- 4 righe separate -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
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
                            Flusso prenota → assegna: le richieste entrano in agenda e tu le trasformi in tavoli gestiti, senza overbooking.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Vai al modulo
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/comande-e-cassa-ristorante"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🧾
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Comande e Cassa
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Tavolo → ordine → conto: dalla sala alla chiusura, ogni consumo resta tracciato e pronto da incassare.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Vai al modulo
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/kds"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🍳
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            KDS
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Passaggio comande in cucina: le uscite arrivano in tempo reale ai reparti e lo stato torna visibile in sala.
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
                        💳
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Registratore Telematico
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Paga conto → ricevuta elettronica: scontrino o fattura tracciati, per il cliente e per l’Agenzia delle Entrate.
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
            <div class="mx-auto pb-6 mt-16 max-w-3xl text-center sm:mt-20">
                <h3 class="text-xl font-semibold text-gray-900">
                    Gestione Tavoli e Sale ristorante: provala ora (test limitati) 🚀
                </h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Vuoi vedere dal vivo come funziona la <strong>Gestione grafica sale e tavoli ristorante</strong> e quanto può semplificare l’organizzazione del servizio?
                    <strong>Testa subito la suite</strong>: le versioni di test disponibili sono limitate.
                </p>

                <div class="mt-6">
                    <a href="/richiedi-demo#contact"
                    class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Richiedi demo
                    </a>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Più ordine in sala. Più controllo nel servizio. Più tempo per fare ristorazione come si deve. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

@endsection