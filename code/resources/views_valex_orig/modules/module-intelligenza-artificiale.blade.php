@extends('layouts.landing')

@section('title')
Assistente AI per ristorante: analisi e supporto in 1 click | Risto Pilot
@endsection

@section('meta_description')
Un assistente AI pensato per la ristorazione: ti aiuta a organizzare attività, ridurre errori e velocizzare la gestione del locale. Con Risto Pilot trasformi dati e operazioni in azioni pratiche, senza complicazioni.
@endsection

@section('og_title')
Assistente AI per ristorante: analisi e supporto in 1 click | Risto Pilot
@endsection

@section('og_description')
Un assistente AI pensato per la ristorazione: ti aiuta a organizzare attività, ridurre errori e velocizzare la gestione del locale. Con Risto Pilot trasformi dati e operazioni in azioni pratiche, senza complicazioni.
@endsection

@section('meta_keywords')
assistente ai ristorante, ai per ristoranti, assistente ai gestione ristorante, intelligenza artificiale ristorazione, gestionale ristorante con ai, assistente virtuale ristorante, automazione ristorante, software ai ristorazione, ottimizzazione gestione ristorante, strumenti ai per ristoratori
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
            background-image: url('{{asset('assets/images/media/modules/pagina-assistente-ai-gestione-ristoranti.jpg')}}');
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
                                    IA che ti assiste nella gestione del ristorante
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Assistente AI ristorante: analisi e reportistica in pochi secondi
                            </p>
                            <div class="fs-16 mb-1 text-fixed-white op-7">
                                I dati del gestionale diventano report chiari e pronti da usare. Fai una domanda (anche vocale) e Risto Pilot analizza clienti, prenotazioni, personale, ordini e magazzino.
                            </div>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                <strong>Risultato? Meno tempo sui numeri, più controllo sul ristorante e decisioni più rapide.</strong>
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
                        Intelligenza Artificiale
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">

                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Assistente AI nell'app Risto Pilot
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Scopri come ottenere supporto, reportistica e analisi dei dati con l'ausilio dell'intelligenza artificiale su app Risto Pilot 🤖📊
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Se nel tuo gestionale è già presente la <a href="/gestione-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Prenotazioni">gestione prenotazioni</a>, clienti, comande, ordini, magazzino e turni... allora hai già un tesoro.
                </p>
                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Il problema è sempre lo stesso: <strong>manca il tempo</strong> per estrarre i dati, leggerli bene e trasformarli in decisioni utili.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    <strong>AI Risto Pilot</strong> nasce per questo: fai una domanda (scritta o vocale) e l’assistente AI interroga i dati del tuo ristorante,
                    creando <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="statistiche e report">statistiche e report</a> dinamici, in modo rapido e leggibile. Risultato? Meno “ore di fogli”, più controllo.
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Report e analisi su clienti, prenotazioni, personale, comande, ordini, magazzino</li>
                    <li>✅ Domande in linguaggio naturale (anche vocali): niente formule, niente query</li>
                    <li>✅ Output chiari: trend, confronti tra periodi, anomalie, riepiloghi operativi</li>
                    <li>✅ Dati reali del tuo gestionale: report “vivi”, aggiornati, pronti da condividere</li>
                </ul>
            </div>


            <!-- PERCHÉ L’AI SERVE DAVVERO -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    IA nella gestione ristorante: perché conviene quando i dati crescono 📈
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Ogni giorno un ristorante produce dati: prenotazioni accettate e rifiutate, no-show, comande, tempi di preparazione,
                    scontrini, preferenze dei clienti, timbrature del personale, scorte e ordini ai fornitori.
                    Con il tempo, questi numeri diventano tanti... e “troppi” da leggere manualmente.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Qui entra in gioco l’AI: non per sostituire l’esperienza del ristoratore, ma per fare il lavoro sporco in pochi secondi:
                    <strong>cercare, aggregare, confrontare, spiegare</strong>. E lasciarti solo la parte che conta: decidere cosa fare domani.
                </p>
            </div>


            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Assistenti di Intelligenza Artificiale nel gestionale Risto Pilot</h3>
                <h4 class="font-normal text-sm mb-4">Ottieni reportistica, analisi, suggerimenti sul tuo ristorante semplicemente attraverso una richiesta vocale o un messaggio.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="assets/images/media/modules/assistente-ai/assistente-ai-gestione-ristoranti-infografica-reportistica-ai.jpg">
                </div>
            </div>

            <!-- COME FUNZIONA -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Come funziona AI Risto Pilot (senza tecnicismi) 🎙️🧠
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Il flusso è semplice, come parlare con un collaboratore super-preciso:
                    fai una richiesta in modo <strong>scritto</strong> o <strong>vocale</strong>, l’assistente AI interpreta la domanda,
                    interroga i database in base ai dati disponibili e restituisce un output leggibile.
                </p>

                <div class="mt-8 p-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Con l'ausilio dell'IA: report dinamici basati su scelte reali ✅
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Non parliamo di “report statici” da scaricare e dimenticare.
                        L’AI può generare <strong>report dinamici</strong> partendo dai tuoi filtri e dalle tue domande:
                        periodo, reparto, canale, tipologia di cliente, sala, fascia oraria, eventi e molto altro (in base ai dati che hai nel gestionale).
                    </p>
                </div>

                <div class="mt-8 p-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Assistente AI gestione ristorante: risposte veloci, spiegate bene (non solo numeri) 🧾
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Oltre ai valori, l’assistente può restituire letture utili: confronti tra settimane o mesi, variazioni percentuali,
                        top e bottom, segnali anomali e riepiloghi pronti da condividere con soci o responsabili.
                        In pratica: meno “caccia ai dati”, più chiarezza operativa.
                    </p>
                </div>
            </div>

            <!-- COSA PUOI ANALIZZARE -->
            <div class="mx-auto mt-10 sm:mt-16">
                <h2 class="mx-auto max-w-4xl text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Cosa può analizzare AI Risto Pilot per il tuo ristorante 📊🍽️
                </h2>

                <p class="mx-auto mt-6 max-w-4xl text-base leading-7 text-gray-700">
                    Qui sotto trovi le aree principali su cui l’assistente AI può lavorare.
                    Il punto non è “avere un grafico in più”, ma ottenere risposte che cambiano il modo in cui organizzi servizio, cucina e cassa.
                </p>

                <!-- Sezione lunga ben strutturata (invece di tanti box brevi) -->
                <div class="mx-auto mt-10 max-w-4xl space-y-10">

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Intelligenza Artificiale gestione ristorante: analisi delle prenotazioni 📅
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            L’IA può aiutarti a leggere l’andamento delle prenotazioni per giorno, fascia oraria e periodi,
                            evidenziando picchi, cali e trend. Se usi form online e la gestione prenotazioni in app,
                            puoi chiedere riepiloghi utili su richieste accettate/rifiutate, modifiche, cancellazioni e qualità delle presenze.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Obiettivo pratico: capire dove stai perdendo coperti, dove hai margine per spingere e cosa succede davvero nei “giorni strani”.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Analisi dei dati con l'aiuto dell'IA Risto Pilot: clienti e comportamento (anagrafica, presenze, no-show, ordini) 👥
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Se nel gestionale hai un’anagrafica clienti con storico prenotazioni, presenze, no-show e ordini (anche da QR),
                            l’assistente AI può creare report su frequenza, ritorni, periodi di inattività, ricorrenze e segmenti utili.
                            Non per “fare teoria”, ma per trasformare i dati in azioni operative (marketing mirato, policy no-show, gestione sala).
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Assistente AI gestione ristorante: personale (timbrature, turni, mansioni, reparti) 👩‍🍳🕒
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            L’AI può aiutarti a leggere timbrature, turni e distribuzione delle mansioni per reparto,
                            evidenziando coperture, carichi e ricorrenze. È utile quando vuoi rispondere a domande pratiche del tipo:
                            “dove si concentra davvero lo sforzo?”, “quando serve più supporto?”, “come stanno cambiando i carichi nel tempo?”.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Obiettivo pratico: meno stress organizzativo, più equilibrio tra servizio e costi, senza perdere qualità.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            App Ristorazione con IA: comande e ordini clienti (da camerieri e da QR) 🧾📲
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Se le comande vengono inserite in app dai camerieri e gli ordini arrivano anche da QR-code sui tavoli,
                            l’AI può creare report su quantità, categorie, prodotti più richiesti, fasce orarie e dinamiche del servizio.
                            È un modo semplice per capire cosa “tira” davvero, come cambia il mix e dove intervenire su menù e processi.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Intelligenza Artificiale per gestigestire il ristorante: KDS e tempi di preparazione (step loggati) 🍕🔥
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Quando comande e ordini vengono gestiti su <a href="/kds" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a> (monitor comande per cucina e altri reparti produttivi) con step di preparazione tracciati,
                            l’AI può aiutarti a leggere tempi medi, colli di bottiglia e differenze tra reparti (cucina, pizzeria, ecc.).
                            Tutto viene “loggato” e, se i dati sono presenti, puoi chiedere analisi per capire dove il servizio rallenta e perché.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Obiettivo pratico: migliorare ritmo, coordinamento e qualità percepita, senza stravolgere l’organizzazione.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            App ristoranti con AI: analizza cassa, pagamenti e documenti (scontrini e fatture) 💳🧾
                        </h3>
                            Se usi <a href="/comande-e-cassa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Comande e Cassa">Comande e Cassa</a> per gestire pagamenti (unici, alla romana o divisi), scontrini e fatture, l’AI può creare riepiloghi utili su volumi, andamenti, composizione degli scontrini e richieste ricorrenti.
                            E se gestisci anche fatturazione (scontrini e fatture con archivi e PDF), puoi chiedere report ordinati per periodo o tipologia.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Assistente AI gestione ristorante: magazzino, ingredienti e ordini ai fornitori 🧂📦
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Quando gestisci ingredienti, cataloghi fornitori e (dove previsto) magazzino con <a href="/lista-spesa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Lista Spesa Intelligente">Lista Spesa Intelligente</a> , i dati diventano una miniera:
                            consumi, rotazioni, articoli più “sensibili”, variazioni nel tempo, e controlli operativi.
                            L’AI ti aiuta a estrarre queste informazioni senza dover aprire mille schermate.
                        </p>
                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Obiettivo pratico: meno sprechi e meno “ordini a sensazione”, con numeri leggibili in pochi secondi.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Software gestione ristorante con intelligenza artificiale: operations e attività loggate (clienti e operatori) 🧠🧩
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Se il gestionale registra le operations (attività eseguite da clienti e operatori, con orari, tipo di attività e soggetti coinvolti),
                            l’AI può aiutarti a ricostruire “cosa succede davvero” nel flusso operativo: picchi di lavoro, passaggi ripetuti,
                            attività che consumano tempo e opportunità di automazione.
                        </p>
                    </div>

                </div>
            </div>


            <div class="container mt-4 text-center">
                <h3 class="font-semibold mb-4">Assistenti AI Risto Pilot in app</h3>
                <h4 class="font-normal text-sm mb-4">Interroga l'IA sui dati del tuo gestionale per ottenere informazioni, report e analisi immediate utili a prendere subito decisioni.</h4>
                <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="assets/images/media/modules/assistente-ai/assistente-ai-reportistica-analisi-gestione-ristoranti-infografica.jpg">
                </div>
            </div>

            <!-- ESEMPI DI DOMANDE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Assistente AI gestione ristorante: esempi di richieste utili (copy & paste) ✍️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Qui sotto trovi esempi di domande “da ristoratore”. Sono pensate per ottenere subito una risposta leggibile.
                    Puoi farle così come sono, oppure personalizzarle con periodo, reparto, sala, canale o fascia oraria.
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>“Fammi un report delle prenotazioni per giorno e fascia oraria nell’ultimo mese, con confronto col mese precedente.”</li>
                    <li>“Qual è il tasso di no-show e come varia per giorno della settimana?”</li>
                    <li>“Mostrami i clienti che non tornano da più di 90 giorni e quanti sono, divisi per provenienza.”</li>
                    <li>“Quali sono i piatti più ordinati e come cambia il mix tra pranzo e cena?”</li>
                    <li>“Riepilogo tempi medi di preparazione per reparto (cucina/pizzeria) nelle ultime 2 settimane.”</li>
                    <li>“Analisi turni e timbrature: dove si concentra il carico e in quali giorni serve più copertura?”</li>
                    <li>“Report magazzino/fornitori: quali ingredienti ruotano di più e quali generano più sprechi?”</li>
                </ul>

            </div>

            <!-- MODULI CORRELATI -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
                    <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Moduli Correlati 🔗
                    </h2>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        L’<strong>Assistente AI</strong> dà il meglio quando pesca dati reali dai moduli operativi: analizza, riassume,
                        trova pattern e ti aiuta a trasformare numeri e attività quotidiane in decisioni rapide (e più profittevoli).
                    </p>
                    </div>

                    <!-- 5 righe separate -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
                    <a href="/statistiche"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        📊
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Statistiche
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Report e grafici: l’AI ti aiuta a leggere trend, anomalie e opportunità senza perderti tra schermate e filtri.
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
                        💌
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Gestione Clienti &amp; Marketing
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Segmenti, campagne e ritorni: chiedi all’AI quali clienti riattivare e con che messaggio, basandoti sui dati.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Vai al modulo
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/sondaggi"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        ⭐
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Sondaggio Clienti
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Feedback e reputazione: l’AI può riassumere sentiment, evidenziare problemi ricorrenti e priorità d’intervento.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Vai al modulo
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/agenda-turni-ristorante"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🗓️
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Agenda Turni
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Pianificazione e coperture: chiedi all’AI di evidenziare scoperture, picchi e turnazioni da ottimizzare.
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
                            Acquisti e fornitori: l’AI può aiutarti a individuare sprechi, variazioni di prezzo e riordini più sensati.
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
                    App ristorante con IA: provala ora (test limitati) 🚀
                </h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Vuoi vedere dal vivo come l’AI può leggere i dati del tuo ristorante e generare report davvero utili?
                    <strong>Testa subito la suite</strong>: le versioni di test disponibili sono limitate.
                </p>

                <div class="mt-6">
                    <a href="/richiedi-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Richiedi demo
                    </a>
                </div>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Meno tempo a cercare numeri. Più tempo a far andare forte il locale. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

@endsection