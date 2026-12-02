@extends('layouts.landing')

@section('title')
Gestione prenotazioni ristorante: online e telefono, meno no-show | Ristora.app
@endsection

@section('meta_description')
Gestisci le prenotazioni in modo semplice e professionale: tavoli, orari e richieste clienti sempre sotto controllo. Con Ristora.app riduci il caos ed eviti errori con meno no-show.
@endsection

@section('og_title')
Gestione prenotazioni ristorante: online e telefono, meno no-show | Ristora.app
@endsection

@section('og_description')
Gestisci le prenotazioni in modo semplice e professionale: tavoli, orari e richieste clienti sempre sotto controllo. Con Ristora.app riduci il caos ed eviti errori con meno no-show.
@endsection

@section('meta_keywords')
gestione prenotazioni ristorante, software prenotazioni ristorante, prenotazioni ristorante online, gestionale prenotazioni ristorante, gestione tavoli ristorante, turnazione tavoli ristorante, ridurre no-show ristorante, lista attesa ristorante, conferma prenotazioni ristorante, app prenotazioni ristorante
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
            background-image: url('{{asset('assets/images/media/modules/pagina-gestione-prenotazioni.jpg')}}');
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
                                    Gestione Prenotazioni Ristorante: più prenotazioni, meno caos in sala
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Ogni prenotazione viene aggiornata e tracciata in agenda
                            </p>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                            I clienti prenotano da sito, social e Google tramite form rapidi, o se vuoi con Centralino Telefonico, e possono modificare o annullare via WhatsApp.
                            Risultato? Meno tempo sprecato tra telefonate e messaggi, meno no-show e un’agenda con clienti da ricontattare con campagne mirate.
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
                        Prenotazioni
                    </li>
                </ol>
            </div>

            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Gestione Prenotazioni Ristorante
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Scopri come far prenotare dai social, profilare i clienti e aumentare le prenotazioni del tuo ristorante 🍽️📲
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Le prenotazioni non sono solo “tavoli da riempire”: sono <strong>tempo risparmiato</strong>, <strong>servizio più ordinato</strong> e
                    <strong>un’agenda elettronica piena di contatti utili</strong>.
                    Il punto è semplice: se il cliente può prenotare in autonomia da sito, social e Google, tu intercetti più richieste e il personale lavora meglio.
                </p>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Con Ristora.app, la <strong>Gestione prenotazioni ristorante</strong> diventa un sistema completo:
                    <strong>Form Prenotazioni</strong> e telefono del <strong><a href="/centralino-telefonico-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Centralino Telefonico">centralino telefonico</a></strong> condivisibili ovunque, profilazione intelligente dei clienti,
                    notifiche operative, e un flusso che permette al cliente di <strong>modificare o annullare</strong> senza “ping-pong” di messaggi.
                    Risultato? Meno caos, meno no-show, più controllo.
                </p>

                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Prenotazioni ordinate dentro l’agenda elettronica (strumento di lavoro del team)</li>
                    <li>✅ Form snelli e personalizzabili: dati essenziali + campi utili per profilare</li>
                    <li>✅ Prenotazioni da sito, social, Google, centralino telefonico e link diretti</li>
                    <li>✅ Cliente autonomo su modifiche e disdette via WhatsApp</li>
                    <li>✅ Contatti pronti per campagne marketing mirate (compleanni, giorni scarichi, eventi) 🎯</li>
                </ul>
            </div>

            
            <!-- SEZIONE: PERCHÉ SERVE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Gestione prenotazioni ristorante: perché oggi serve un sistema davvero moderno 🧠
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Se la prenotazione passa da telefonate, messaggi, foglietti e gruppi WhatsApp, il rischio è sempre lo stesso:
                    <strong>errori</strong>, <strong>doppioni</strong>, <strong>modifiche che si perdono</strong> e personale che spreca tempo mentre dovrebbe seguire i clienti.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Un sistema moderno di <strong>agenda prenotazioni ristorante</strong> fa due cose bene:
                    <strong>rende facile prenotare</strong> (per il cliente) e <strong>rende facile gestire</strong> (per il ristorante).
                    È qui che entra in gioco l’approccio di Ristora.app: un’unica regia per prenotazioni, agenda e comunicazioni operative.
                </p>
            </div>

            <div class="container mt-4 text-center">
    
                <h3 class="font-semibold mb-4">Gestione Prenotazioni Ristoranti automatica con app Ristora.app</h3>
                <h4 class="font-normal text-sm mb-4">Ricevi più prenotazioni in automatico con l'<strong>80% di chiamate in meno</strong>, grazie al <a href="/centralino-telefonico-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Prenotazioni con il Centralino Telefonico Ristora.app">centralino telefonico</a>, ottenendo dati dai clienti consultabili in ogni momento.</h4>
                <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                    <img src="assets/images/media/modules/gestione-prenotazioni/infografica-gestione-prenotazioni-ristoranti-app-ristopilot.jpg">
                </div>

            </div>
            
            <!-- SEZIONE: PRENOTAZIONI ONLINE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Prenotazioni Ristorante Online: intercetta richieste anche fuori orario (senza alzare un dito) 🌙
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Le prenotazioni online hanno un vantaggio enorme: <strong>non chiudono mai</strong>.
                    Il cliente prenota quando vuole, anche quando il locale è chiuso o il personale è impegnato.
                    Questo significa meno occasioni perse e un flusso più prevedibile, perché le richieste arrivano già strutturate.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Con Ristora.app, le <strong>Prenotazioni Ristorante Online</strong> non sono un “pezzo a parte”:
                    finiscono direttamente nell’agenda elettronica del ristorante, dove il team lavora ogni giorno.
                </p>
            </div>

            
            <!-- SEZIONE: FORM -->
            <div class="mx-auto mt-10 sm:mt-16">
                <h2 class="mx-auto max-w-4xl text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Form Prenotazioni Ristorante: standard pronto + form dedicati per eventi e occasioni speciali 🎉
                </h2>

                <div class="mx-auto mt-8 grid max-w-5xl grid-cols-1 gap-10 sm:grid-cols-2">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Form Prenotazioni Ristorante standard (di default)
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Copre <strong>tutti i timeslot</strong>, tutti i <a href="/gestione-tavoli-sale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Tavoli e Sale">tavoli e sale</a> attive, per <strong>tutti i posti</strong> configurati.
                            È pronto all’uso: lo condividi e inizi a raccogliere prenotazioni ordinate in agenda.
                        </p>
                        <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
                            <li>Campi base per prenotare: coperti, data, orario, note</li>
                            <li>Campi extra a scelta per profilare il cliente già in prenotazione</li>
                            <li>Consensi gestiti in modo chiaro (inclusa autorizzazione marketing)</li>
                        </ul>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Form Prenotazioni Ristorante per eventi (uno o più link dedicati)
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                            Per occasioni in cui vuoi controllo totale: <strong>Cenone di Capodanno</strong>, <strong>Pranzo di Natale</strong>,
                            feste private, serate a tema, menù degustazione.
                            Crei un form specifico per <strong>giorno e orario</strong> e lo pubblichi con un link dedicato.
                        </p>
                        <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
                            <li>Gestione più pulita delle richieste (niente “liste parallele”)</li>
                            <li>Messaggio chiaro per il cliente: prenota proprio quell’evento</li>
                            <li>Agenda più ordinata e staff più sereno (che non guasta mai 😄)</li>
                        </ul>
                    </div>
                </div>

                <div class="container mt-4 text-center">
    
                    <h3 class="font-semibold mb-4">Guarda il video su uso della gestione prenotazioni ristorante</h3>
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                        <iframe
                                src="https://www.youtube.com/embed/Ng6npCmn3wE"
                                title="Come gestire le prenotazioni con Ristora.app"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                style="position: absolute; top:0; left:0; width:100%; height:100%;">
                        </iframe>
                    </div>
                    <p class="text-textmuted fs-15 mt-3">
                        <a class="ti-btn bg-success/10 text-success hover:bg-success hover:text-white" href="https://www.youtube.com/playlist?list=PLkdD53R2TKpv4AaUkRQdyZXbbVTxyKkBS">Guarda la playlist completa</a>
                    </p>
                </div>

            </div>

            
            <!-- SEZIONE: SOCIAL -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Prenotazioni Ristorante dai Social: dal post alla prenotazione in pochi tocchi 📣
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Se il cliente ti scopre su Instagram, Facebook o TikTok, spesso decide in pochi secondi.
                    Il punto è ridurre l’attrito: niente “scrivimi in DM”, niente “chiama e sentiamo”.
                    Con un <strong>Form Prenotazioni Ristorante</strong> condivisibile tramite link, porti le persone direttamente all’azione.
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>📌 Link in bio, post, stories, messaggi e campagne sponsorizzate</li>
                    <li>📌 Link dedicati per eventi specifici (così non si crea confusione)</li>
                    <li>📌 Prenotazioni che finiscono subito nell’agenda elettronica</li>
                </ul>
            </div>

            
            <!-- SEZIONE: INTERNET / GOOGLE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Prenotazioni Ristorante da Internet: quando il cliente cerca su Google, tu devi essere prenotabile ✅
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Quando una persona cerca “ristorante vicino a me” o legge le recensioni, spesso vuole fare una cosa sola:
                    <strong>prenotare</strong>. Rendere prenotabile il tuo ristorante nel momento della ricerca significa intercettare richieste che,
                    altrimenti, andrebbero a chi ha un percorso più semplice.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Con Ristora.app, le <strong>Prenotazioni Ristorante da Internet</strong> diventano parte dello stesso flusso operativo:
                    clic, form, richiesta in agenda, notifica al team. Niente salti, niente “dove l’abbiamo segnata?”.
                </p>
            </div>

            
            <!-- SEZIONE: APP / NOTIFICHE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    App Prenotazioni Ristorante: notifiche operative e gestione richieste senza caos 🔔
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Ogni richiesta arriva in modo chiaro al personale: <strong>app Ristora.app</strong>, <strong>WhatsApp</strong> o <strong>Telegram</strong>.
                    In un click si apre la prenotazione, si controlla lo storico del cliente e si decide:
                    <strong>accetta</strong>, <strong>modifica</strong> o <strong>rifiuta</strong>.
                </p>

                <blockquote class="mt-8 rounded-lg border-l-4 border-indigo-600 bg-gray-50 p-6">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>In pratica (flusso reale):</strong><br>
                        il cliente compila il form, il ristorante riceve una notifica, il team gestisce la richiesta e il cliente riceve aggiornamenti sullo stato via WhatsApp.
                    </p>
                </blockquote>
            </div>
            
            <!-- SEZIONE: WHATSAPP + AUTONOMIA CLIENTE -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Prenotazioni Ristorante Online: modifica e annullo in autonomia via WhatsApp (senza inseguimenti) 📲
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Dopo la prenotazione, il cliente riceve un messaggio WhatsApp con strumenti pratici per interagire con il sistema:
                    può <strong>modificare orario</strong>, <strong>numero persone</strong>, <strong>note</strong> e persino <strong>annullare</strong>.
                    Ogni variazione arriva come richiesta tracciata e il ristorante interviene con lo stesso flusso di gestione.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Risultato: <strong>meno telefonate</strong>, meno messaggi sparsi, meno cambi “persi nel gruppo”.
                    E sì: anche meno stress. Perché l’ansia da prenotazione non dovrebbe far parte del menù 😄
                </p>
            </div>







            
            
            <!-- SEZIONE: NO-SHOW / OVERBOOKING -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Gestione prenotazioni ristorante: riduci no-show e overbooking configurando posti e slot orari 🚫🗓️
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Una buona gestione non significa “prendere più prenotazioni e poi si vede”.
                    Significa distribuire bene i coperti, evitare picchi ingestibili e proteggere il servizio.
                    Con Ristora.app puoi configurare <strong>posti prenotabili per ogni slot orario della settimana</strong>:
                    così eviti overbooking e rendi la sala più prevedibile.
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Posti prenotabili configurabili per fascia oraria</li>
                    <li>✅ Variazioni e disdette tracciate nella scheda cliente</li>
                    <li>✅ (Opzionale) strategie di conferma e garanzia per ridurre le mancate presentazioni</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Il punto è ottenere un servizio più regolare: meno tavoli vuoti “a sorpresa” e meno serate in cui sembra di giocare a Tetris con i coperti. 🧩
                </p>
            </div>

            
            <!-- SEZIONE: DATI CLIENTI + MARKETING -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Prenotazioni Ristorante da Internet: i dati raccolti diventano clienti di ritorno (con marketing mirato) 💌
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Il vantaggio “nascosto” di un sistema di prenotazioni fatto bene è che costruisce un patrimonio:
                    <strong>una rubrica clienti reale</strong> (non una lista casuale). Se nel form scegli di inserire campi utili e raccogliere consensi in modo chiaro,
                    quei contatti diventano la base per campagne mirate nell’app (<a href="/gestione-clienti-e-marketing-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Marketing automatico Clienti">Marketing automatico Clienti</a>).
                </p>

                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>🎂 Compleanni: messaggi e inviti personalizzati</li>
                    <li>📉 Giorni e orari scarichi: promozioni mirate per riempire</li>
                    <li>🎉 Eventi speciali: inviti ai clienti giusti, nel momento giusto</li>
                </ul>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Non è marketing “a caso”: è marketing basato su dati e consenso. E questo piace sia al ristoratore sia ai clienti. ✅
                </p>
            </div>

            
            <!-- SEZIONE: WALKTHROUGH -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Form Prenotazioni Ristorante: come funziona nella pratica (in breve) ⚙️
                </h2>

                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>Il cliente arriva al form da sito, social, Google o link diretto.</li>
                    <li>Il sistema riconosce il numero: se il cliente è già registrato, compila solo i dati necessari.</li>
                    <li>La richiesta entra nell’agenda elettronica e il team riceve notifica su app, WhatsApp e/o Telegram.</li>
                    <li>Il ristorante accetta, modifica o rifiuta; il cliente viene aggiornato via WhatsApp.</li>
                    <li>Il cliente può modificare o annullare in autonomia; ogni variazione resta tracciata.</li>
                </ol>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    È qui che si sente la differenza: la prenotazione non è un problema da gestire, ma un processo che scorre. 🚀
                </p>
            </div>

            
            <!-- FAQ -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    App Prenotazioni Ristorante: domande frequenti (FAQ) 🙋
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Gestione prenotazioni ristorante: il cliente deve usare WhatsApp?</strong><br>
                    WhatsApp rende tutto più rapido e autonomo per modifiche e disdette, ma la gestione resta centralizzata in agenda e il team può intervenire sempre.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Prenotazioni Ristorante dai Social: posso creare link diversi per eventi diversi?</strong><br>
                    Sì: puoi creare più form, anche dedicati a un evento specifico in un giorno e orario preciso, e pubblicare ogni link dove preferisci.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Prenotazioni Ristorante Online: come evito picchi e overbooking?</strong><br>
                    Configurando posti disponibili per slot orario e distribuendo i coperti nel modo più sostenibile per il tuo servizio.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Prenotazioni Ristorante da Internet: i dati dei clienti come vengono usati?</strong><br>
                    Servono per gestire le prenotazioni e, solo con autorizzazione, per inviare comunicazioni marketing mirate e pertinenti.
                </p>
            </div>


            <!-- MODULI CORRELATI -->
            <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
                    <div class="flex items-start justify-between gap-6">
                    <div>
                        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Moduli Correlati 🔗
                        </h2>
                        <p class="mt-3 text-base leading-7 text-gray-700">
                        La <strong>Gestione Prenotazioni Ristorante</strong> rende al massimo quando è collegata agli altri moduli:
                        trasformi chiamate in prenotazioni, ottimizzi la sala, riattivi i clienti e misuri conversioni e no-show.
                        </p>
                    </div>
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <a href="/centralino-telefonico-prenotazioni-ristorante"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        ☎️
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Centralino Telefonico
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Chiamate → prenotazioni: intercetti richieste anche fuori orario e le fai entrare direttamente in agenda.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Vai al modulo
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/gestione-tavoli-sale-ristorante"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        🪑
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Gestione Tavoli e Sale
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Assegnazione e ottimizzazione sala: mappe chiare, capacità sotto controllo, servizio più ordinato.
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
                            Marketing automatico
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Riattivazione clienti e follow-up: campagne mirate, coupon e messaggi programmati per riempire i buchi.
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
                            Feedback post-servizio: premia chi compila sondaggi con un coupon e gestisci il cliente prima di commenti negativi sui social.
                        </span>
                        <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                            Vai al modulo
                            <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        </span>
                    </a>

                    <a href="/statistiche"
                        class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                        📈
                        </span>
                        <span>
                        <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                            Statistiche e report
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Conversioni, no-show e canali: capisci cosa porta clienti e cosa crea perdite, senza andare a sensazione.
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
            <div class="mx-auto mt-16 max-w-3xl text-center sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Gestione prenotazioni ristorante: prova la suite ora (test limitati) ✅
                </h2>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Il modo migliore per capire quanto tempo può liberare una <strong>Gestione prenotazioni ristorante</strong> ben fatta è semplice: provarla sul campo.
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>👉 Testa subito Ristora.app:</strong> le versioni di test disponibili sono limitate.
                    Se vuoi assicurarti un accesso di prova, fallo ora e porta ordine nelle prenotazioni prima del prossimo servizio “da battaglia”. 😄
                </p>

                

                <div class="mt-8">
                    <a href="/richiedi-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Richiedi demo
                    </a>
                </div>

                <p class="mt-4 pb-6 text-base leading-7 text-gray-700">
                    Meno telefonate, meno confusione, più prenotazioni ordinate in agenda. E più tempo per quello che conta: l’ospitalità. 🍽️
                </p>
            </div>

        </div>
    </section>

</div>

@endsection