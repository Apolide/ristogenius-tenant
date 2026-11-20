@extends('layouts.landing')

@section('title')
Marketing ristorante: gestisci clienti e aumenta prenotazioni | Ristora.app
@endsection

@section('meta_description')
Raccogli i dati dei clienti e crea campagne marketing mirate per farli tornare più spesso. Con Ristora.app gestisci CRM, fidelizzazione e promozioni, in modo facile e misurabile.
@endsection

@section('og_title')
Marketing ristorante: gestisci clienti e aumenta prenotazioni | Ristora.app
@endsection

@section('og_description')
Raccogli i dati dei clienti e crea campagne marketing mirate per farli tornare più spesso. Con Ristora.app gestisci CRM, fidelizzazione e promozioni, in modo facile e misurabile.
@endsection

@section('meta_keywords')
gestione clienti ristorante, marketing ristorante, software marketing ristorante, crm ristorante, software crm ristorante, fidelizzazione clienti ristorante, clienti di ritorno ristorante, promozioni ristorante mirate, marketing automation ristorazione, aumentare prenotazioni ristorante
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
            background-image: url('{{asset('assets/images/media/modules/pagina-gestione-clienti-e-marketing.jpg')}}');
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
                                    Clienti che tornano con campagne mirate, coupon, sondaggi e fidelity card elettronica (tutto in app)
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Il cliente sceglie in fretta: per farlo tornare da te serve marketing efficace.</p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                Invia sondaggi, regala fidelity card o filtra i contatti e invia campagne premiando i clienti con coupon: meno tavoli vuoti, più ritorni, meno tempo perso.</div>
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
                        Clienti e Marketing
                    </li>
                </ol>
            </div>
            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Gestione clienti e marketing ristorante
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Scopri come far tornare i clienti con campagne mirate, coupon, sondaggi e fidelity card elettronica (tutto in app) 💌🎯
                </h2>

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Oggi il cliente sceglie in fretta, cambia idea ancora più in fretta e si ricorda del tuo locale... solo se glielo rendi facile.
                    La differenza non la fa “fare marketing”, la fa <strong>fare marketing pertinente</strong>: messaggi giusti, al momento giusto, alle persone giuste.
                </p>

                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Con Ristora.app, la <strong>gestione clienti ristorante</strong> e il <strong>marketing ristorante in app</strong> lavorano insieme:
                    i contatti entrano in modo ordinato, i consensi sono chiari, e tu puoi creare campagne via <strong>Email o Telegram</strong>, aggiungere <strong>coupon</strong>, usare i  <a href="/sondaggi" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Sondaggio Clienti">Sondaggi post-servizio</a> per migliorare reputazione e fidelizzazione, attivare la <strong>fidelity card elettronica</strong> e misurare cosa funziona davvero.
                    Risultato? <strong>Meno tavoli vuoti</strong>, più ritorni, meno tempo perso. 😄
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Gestione marketing ristorante: campagne mirate via Email o Telegram (anche programmate)</li>
                    <li>✅ App gestione clienti e marketing: segmentazione avanzata (compleanni, ultima visita, area geografica, fidelità...)</li>
                    <li>✅ Marketing ristorante in app: coupon e promozioni integrati</li>
                    <li>✅ Marketing ristorante in app: sondaggi post-servizio con coupon omaggio e richiesta recensioni</li>
                    <li>✅ Gestione clienti e marketing ristorante: fidelity card elettronica con punti e premi</li>
                    <li>✅ Gestione clienti ristorante: dati e consensi tracciati (comunicazioni solo a chi autorizza)</li>
                    <li>✅ Gestione clienti e marketing ristorante: analisi e risultati per migliorare nel tempo 📈</li>
                </ul>
            </div>


            <!-- PERCHÉ INTEGRATO -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Gestione clienti e marketing ristorante: perché l’integrazione batte gli strumenti sparsi 🧩
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Un ristorante non ha bisogno di dieci tool diversi, ognuno con i suoi dati. Ha bisogno di una cosa sola:
                    <strong>un flusso unico</strong> in cui clienti, comunicazioni, coupon, sondaggi e fidelity card elettronica si parlano tra loro.
                    Quando tutto è integrato, succedono due cose preziose: <strong>non perdi informazioni</strong> e <strong>non perdi tempo</strong>.
                </p>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    In pratica, la <strong>gestione clienti ristorante</strong> diventa una base ordinata su cui costruire il <strong>marketing ristorante in app</strong>.
                    E il marketing smette di essere “una cosa in più” da fare: diventa un’abitudine semplice, concreta, misurabile.
                </p>
            </div>

            <div class="container mt-4 text-center">
    
                <h3 class="font-semibold mb-4">Infografica funzionamento Gestione Clienti e Marketing in app Ristora.app</h3>
                <h4 class="font-normal text-sm mb-4">Configura e sfrutta la risposta dei clienti all'invio automatico di Sondaggi, Coupon, Fidelity Card e accogli i clienti al loro ritorno.</h4>
                <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="assets/images/media/modules/gestione-clienti-marketing/gestione-clienti--e-marketing-ristoranti-con-ristopilot.jpg">
                </div>

            </div>

            <!-- CAMPAGNE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Gestione marketing ristorante: campagne via Email o Telegram, con invio immediato o programmato ⏱️📩
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Creare una campagna è un processo lineare: scegli il pubblico, scegli il canale (Email o Telegram), scrivi il messaggio e invii.
                    Ma la vera differenza è che non sei costretto a farlo “al volo”: puoi anche <strong>programmare l’invio</strong>
                    (perfetto per compleanni, festività, promozioni a tempo o periodi di bassa affluenza).
                </p>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Il bello è che non stai sparando nel mucchio: con la <strong>gestione marketing ristorante</strong> di Ristora.app puoi costruire comunicazioni
                    che sembrano scritte a mano grazie a <strong>variabili dinamiche</strong>.
                    Risultato: tono più umano, messaggio più credibile, più probabilità che il cliente prenoti davvero. 🙂
                </p>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Marketing ristorante in app: coupon e offerte speciali dentro le campagne 🎁
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Quando vuoi rendere la comunicazione “azione immediata”, puoi abbinare alla campagna un coupon o un’offerta.
                        È il modo più semplice per trasformare un messaggio in una prenotazione: promozione chiara, scadenza chiara, beneficio chiaro.
                        E soprattutto: puoi inviare coupon via Email o Telegram senza dover gestire codici a mano o catene infinite di messaggi.
                    </p>
                </div>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Gestione marketing ristorante: sai chi riceve, chi legge e cosa funziona 📈
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Fare campagne senza misurare è come cambiare il menù senza ascoltare i clienti.
                        Ristora.app include una sezione analisi che ti aiuta a capire lo stato delle campagne: quanti messaggi inviati, quanti letti e quali comunicazioni
                        stanno portando i risultati migliori, così potrai <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche e report">misurare cosa funziona davvero</a> nel tempo senza dover ipotizzare.
                    </p>
                </div>
            </div>


            <!-- SONDAGGI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Marketing ristorante in app: Sondaggi post-servizio per fidelizzare, ottenere recensioni e proteggere la reputazione ⭐️🛡️
                </h2>

                <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                    <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                        <!-- Testo -->
                        <div class="md:w-7/12">
                            <p class="mt-6 text-base leading-7 text-gray-700">
                                I <strong>sondaggi</strong> sono uno strumento potentissimo di <strong>gestione clienti e marketing ristorante</strong> perché fanno tre cose insieme:
                                migliorano l’esperienza, aumentano i ritorni e ti aiutano a gestire la reputazione online in modo intelligente.
                                Dopo che il cliente è stato nel tuo locale, puoi inviare automaticamente un sondaggio per valutare l’ultima esperienza.
                            </p>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                                Puoi decidere <strong>dopo quante ore</strong> inviare il sondaggio e puoi associare un <strong>coupon omaggio</strong>
                                che viene inviato automaticamente al cliente <strong>dopo la compilazione</strong>.
                            </p>
                            <p class="mt-6 text-base leading-7 text-gray-700">

                                Inoltre puoi impostare una <strong>soglia media di soddisfazione</strong>: se il cliente è contento e il <strong>feedback è positivo</strong>, puoi chiedere una recensione
                                con link diretto a Google o ai canali che preferisci.
                            </p>
                            <p class="mt-6 text-base leading-7 text-gray-700">
                                Se invece il <strong>feedback è negativo</strong>, puoi intervenire prima che diventi una recensione pubblica,
                                contattando direttamente il cliente censito e risolvendo il malumore.
                            </p>
                        </div>

                        <!-- Immagine -->
                        <div class="md:w-5/12 flex-none flex flex-col items-center">

                            <!-- Didascalia -->
                            <p class="mb-3 text-sm text-gray-500 text-center">
                                Messaggio WhatsApp al cliente dopo il servizio per richiesta Sondaggio
                            </p>

                            <!-- Immagine -->
                            <img
                                src="assets/images/media/modules/gestione-clienti-marketing/sondaggio-ristopilot-invito-cliente-a-compilare-sondaggio-per-clienti-e-marketing-ristorante.jpg"
                                alt="WhatsApp automatico richiesta sondaggio al cliente Ristora.app"
                                class="w-80 max-w-sm h-auto object-contain"
                            />

                        </div>

                    </div>
                </div>


                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Gestione clienti e marketing ristorante: più risposte grazie a messaggi personalizzati (anche con variabili dinamiche) ✍️
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Puoi configurare testo e oggetto del messaggio di invio sondaggio e renderlo <strong>più “umano”</strong> usando <strong>variabili dinamiche per rivolgersi direttamente al singolo cliente</strong>.
                        Il cliente percepisce attenzione reale, risponde più volentieri e tu raccogli feedback utili per migliorare.
                    </p>
                </div>
            </div>


            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Gestione clienti e marketing ristorante: Fidelity Card elettronica con punti, premi e soglie di sconto 🎁📲
                </h2>

                <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                    <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                        <!-- Testo -->
                        <div class="md:w-7/12">
                            <p class="mt-6 text-base leading-7 text-gray-700">
                                La <a href="/fidelity-card" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Fidelity Card elettronica Ristora.app">Fidelity Card</a> elettronica è lo strumento più diretto per trasformare un cliente
                                “soddisfatto” in un cliente “abituale”. Non parliamo di sconti casuali, ma di un meccanismo chiaro e
                                motivante: il cliente accumula punti e vede che tornare conviene. Tu, invece, hai un sistema ordinato
                                e automatizzato che <strong>premia la frequenza</strong> senza complicarti la vita.
                            </p>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                                La fidelity card si attiva e si promuove in modo semplice: puoi condividerla tramite <strong>link</strong>
                                o <strong>QR code</strong> nel locale, sul sito e sui social. Puoi configurare un form di registrazione
                                dedicato, definire i <strong>punti di benvenuto</strong>, assegnare <strong>punti per ogni euro speso</strong>
                                e creare <strong>soglie di sconto</strong> (es. quanti punti servono per ottenere uno sconto in euro sul
                                totale scontrino).
                            </p>
                        </div>

                        <!-- Immagine -->
                        <div class="md:w-5/12 flex-none flex flex-col items-center">

                            <!-- Didascalia -->
                            <p class="mb-3 text-sm text-gray-500 text-center">
                                Messaggio WhatsApp per cliente che ha richiesto Fidelity Card
                            </p>

                            <!-- Immagine -->
                            <img
                                src="assets/images/media/modules/gestione-clienti-marketing/carta-fedelta-ristopilot-per-gestione-clienti-e-marketing-ristorante.jpg"
                                alt="Fidelity card elettronica ristorante"
                                class="w-full max-w-sm h-auto object-contain"
                            />

                        </div>

                    </div>
                </div>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        App gestione clienti e marketing: punti aggiornabili e storico cliente sempre visibile ✅
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Dopo il pagamento, puoi gestire l’assegnazione punti anche dalla scheda cliente.
                        E la cosa più utile è la trasparenza: nella scheda cliente vedi informazioni e storico utili per capire chi hai davanti,
                        e puoi usare quei dati per campagne mirate, coupon e inviti a eventi (gestibili anche dal <a href="/calendario-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Calendario">Calendario</a>).
                    </p>
                </div>

                <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Marketing ristorante in app: la fidelity diventa carburante per campagne più efficaci 🎯
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        La fidelity card non serve solo a “dare punti”: ti aiuta a segmentare i clienti in base alla fedeltà e alla frequenza.
                        Così puoi premiare davvero chi torna spesso, riattivare chi manca da tempo e costruire comunicazioni più pertinenti.
                        In pratica: meno sprechi, più risultati.
                    </p>
                </div>
            </div>


            <!-- SEGMENTAZIONE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    App gestione clienti e marketing: segmentazione clienti per inviare messaggi davvero pertinenti 🎯
                </h2>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Un messaggio utile non è quello “bello”: è quello che arriva alla persona giusta.
                    Per questo la segmentazione è il cuore del <strong>marketing ristorante in app</strong>.
                    Puoi creare pubblici mirati usando criteri pratici come <strong>clienti che mancano da tempo</strong>, <strong>clienti fedeli</strong>,
                    <strong>ricorrenze</strong> (compleanni) e altre informazioni operative.
                </p>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Vuoi riattivare chi non torna da mesi? Selezioni i clienti “dormienti” e invii una campagna con un invito chiaro.
                    Vuoi spingere un orario scarico? Comunichi solo a chi è più compatibile e proponi un’offerta a tempo.
                    Vuoi curare i compleanni? Puoi programmare invii dedicati con messaggi personalizzati. 🎂
                </p>

                <div class="mt-8 rounded-lg border border-gray-200 gray-50 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Gestione clienti e marketing ristorante: comunicazioni solo con consenso (no spam) ✅
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        La comunicazione funziona quando è rispettosa. Per questo i contatti vengono gestiti con consensi espliciti:
                        invii messaggi di marketing solo a chi ha autorizzato. È un vantaggio doppio: il cliente si fida di più e le campagne performano meglio,
                        perché parlano a persone davvero interessate.
                    </p>
                </div>
            </div>


            <!-- GESTIONE CLIENTI -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Gestione clienti ristorante: come entrano i dati, come li organizzi e perché ti semplificano il lavoro 🧠
                </h2>

                <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                    <!-- Testo -->
                    <div class="md:w-7/12">
                        <p class="mt-6 text-base leading-7 text-gray-700">
                            La <strong>gestione clienti ristorante</strong> funziona quando i dati arrivano senza fatica.
                            I contatti possono essere raccolti automaticamente dalla <a href="/gestione-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Agenda digitale delle Prenotazioni in app Ristora.app">Gestione Prenotazioni</a>, programmi di fidelizzazione, coupon, sondaggi e moduli online.
                            Così l’anagrafica cresce in modo naturale, mentre tu fai semplicemente il tuo lavoro: accogliere e servire bene.
                        </p>

                        <p class="mt-6 text-base leading-7 text-gray-700">
                            E se hai già una lista clienti? Puoi importarla (ad esempio da CSV o Excel) e integrare i campi principali come nome, email e telefono.
                            In questo modo non riparti da zero: inizi subito a comunicare in modo organizzato.
                        </p>
                    </div>

                    <!-- Immagine -->
                    <div class="md:w-5/12 flex-none flex flex-col items-center">

                        <!-- Didascalia -->
                        <p class="mb-3 text-sm text-gray-500 text-center">
                            Clienti prenotati del giorno con lista prenotazioni e tabella pax per slot orario visibile 
                        </p>

                        <!-- Immagine -->
                        <img
                            src="assets/images/media/modules/gestione-clienti-marketing/dettaglio-lista-prenotazioni-ristorante-accettate-e-pax-per-slot-orario-del-giorno-ristopilot.jpg"
                            alt="Dettaglio app risto pilot prenotazioni ristorante, lista prenotazioni ristorante accettate e pax per slot orario"
                            class="w-auto max-w-sm h-auto object-contain"
                        />

                    </div>

                </div>

                
                <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        App gestione clienti e marketing: gestisci tutto anche da smartphone o tablet 📱
                    </h3>
                    <p class="mt-3 text-base leading-7 text-gray-700">
                        Non serve essere davanti al PC: il pannello è pensato per essere usato anche da mobile.
                        Puoi creare campagne, modificare testi, controllare risultati e gestire la base clienti ovunque ti trovi.
                        È marketing “da ristoratore”, non “da ufficio”.
                    </p>
                </div>
            </div>


            <!-- WALKTHROUGH -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Marketing ristorante in app: come funziona nella pratica (in 8 passaggi) ⚙️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>I clienti entrano nella tua anagrafica da prenotazioni, coupon, moduli, sondaggi e fidelity card elettronica.</li>
                    <li>Controlli consensi e canali disponibili (Email e/o Telegram, e se serve SMS).</li>
                    <li>Crei una campagna e scegli il pubblico con filtri e segmentazione.</li>
                    <li>Scrivi un messaggio chiaro, con variabili dinamiche per renderlo personale.</li>
                    <li>Se vuoi, abbini un coupon per aumentare conversione e ritorni.</li>
                    <li>Attivi i sondaggi post-servizio con invio automatico dopo X ore e coupon omaggio alla compilazione.</li>
                    <li>Imposti soglia positiva per richiedere recensioni e gestisci feedback negativi contattando il cliente.</li>
                    <li>Analizzi i risultati e migliori nel tempo. 📈</li>
                </ol>

                <p class="mt-6 text-base leading-7 text-gray-700">
                    Così la gestione marketing ristorante diventa un processo leggero, ripetibile e finalmente utile.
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
                        La <strong>Gestione Clienti e Marketing ristorante</strong> funziona al massimo quando è collegata ai moduli che
                        raccolgono contatti, misurano soddisfazione e trasformano una visita in un ritorno.
                    </p>
                    </div>

                    <!-- 4 righe separate -->
                    <div class="mt-8 grid grid-cols-1 gap-4">
                    <a href="/fidelity-card"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🎟️
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Fidelity Card
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Punti e premi per far tornare i clienti: l’anagrafica diventa un programma fedeltà semplice, tracciato e motivante.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Vai al modulo
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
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
                            Feedback post-servizio: premi la compilazione con un coupon e gestisci la reputazione prima che finisca online.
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
                            I contatti entrano già “puliti” e organizzati: più prenotazioni tracciate, più base clienti su cui fare marketing mirato.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Vai al modulo
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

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
                            Report e grafici: misuri campagne, ritorni e comportamento clienti, così migliori nel tempo senza andare “a sensazione”.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Vai al modulo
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
                    Gestione clienti e marketing ristorante: provalo subito (test limitati) 🚀
                </h3>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Vuoi vedere dal vivo quanto può essere semplice far tornare i clienti con campagne mirate, coupon, sondaggi e fidelity card elettronica?
                    <strong>Testa subito la suite</strong>: le versioni di test disponibili sono limitate.
                </p>

                <div class="mt-6">
                    <a href="/richiedi-demo#contact"
                    class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Richiedi demo
                    </a>
                </div>

                <p class="mt-6 pb-6 text-base leading-7 text-gray-700">
                    Meno tavoli vuoti, più ritorni, più controllo. E più tempo per fare ristorazione come si deve. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

@endsection