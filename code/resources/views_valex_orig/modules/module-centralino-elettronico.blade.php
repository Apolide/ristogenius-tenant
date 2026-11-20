@extends('layouts.landing')

@section('title')
Centralino prenotazioni ristorante: stop a chiamate perse | Risto Pilot
@endsection

@section('meta_description')
Gestisci telefonate e prenotazioni senza caos: il Centralino Risto Pilot aiuta il ristorante a non perdere richieste, registrare i dati del cliente e coordinare tavoli e disponibilità in modo rapido e professionale.
@endsection

@section('og_title')
Centralino prenotazioni ristorante: stop a chiamate perse | Risto Pilot
@endsection

@section('og_description')
Gestisci telefonate e prenotazioni senza caos: il Centralino Risto Pilot aiuta il ristorante a non perdere richieste, registrare i dati del cliente e coordinare tavoli e disponibilità in modo rapido e professionale.
@endsection

@section('meta_keywords')
centralino prenotazioni ristorante, centralino telefonico ristorante, gestione telefonate ristorante, software prenotazioni ristorante telefono, prenotazioni ristorante telefoniche, centralino virtuale ristorante, sistema prenotazioni ristorante, gestione richieste prenotazione ristorante, non perdere telefonate ristorante, gestione tavoli ristorante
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
            background-image: url('{{asset('assets/images/media/modules/pagina-ivr-centralino-telefonico-prenotazioni.jpg')}}');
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
                                    Centralino Telefonico: più prenotazioni, meno telefonate al ristorante       
                                </h5>
                            </div>
                            <p class="landing-banner-heading mb-3 cursor-default">
                                Ogni chiamata diventa una prenotazione gestita e tracciata
                            </p>
                            <div class="fs-16 mb-1 text-fixed-white op-7">
                                Ogni chiamata è intercettata, guidata e trasformata in una prenotazione che entra subito in agenda.
                            </div>
                            <div class="fs-16 mb-5 text-fixed-white op-7">
                                <strong>Risultato? Meno tempo al telefono, meno no-show e più clienti nel locale.</strong>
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
                        Centralino telefonico
                    </li>
                </ol>
            </div> 

            <!-- HERO -->
            <div class="mx-auto max-w-3xl">
                <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
                    Centralino Telefonico Prenotazioni Ristorante
                </h1>

                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
                    Scopri come intercettare più clienti e risparmiare tempo con l’innovativo sistema di prenotazioni ristoranti di Risto Pilot ☎️📲
                </h2>

                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Se gestisci un ristorante, lo sai già: <strong>le prenotazioni telefoniche non arrivano “quando hai tempo”</strong>. Arrivano quando sei in pieno servizio, quando stai gestendo un problema in sala, quando
                    la linea cade o quando il locale è chiuso. E ogni chiamata persa non è solo una telefonata: spesso è un tavolo che va altrove.
                </p>
    
                <p class="mt-4 text-lg leading-8 text-gray-700">
                    Con <strong>Risto Pilot</strong> puoi trasformare la classica chiamata in un processo moderno e automatico: <strong>Centralino Telefonico (IVR) + WhatsApp + agenda elettronica</strong>. Risultato? 📌 Più
                    richieste intercettate, meno tempo al telefono, meno richieste perse e <a href="/gestione-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Agenda Prenotazioni">prenotazioni</a> ordinate dentro l’app, e contatti utili per far tornare i clienti con <a href="/gestione-clienti-e-marketing-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Clienti & Marketing">campagne mirate</a>.
                </p>
    
                <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Il cliente sceglie: prenotare in autonomia o parlare con un operatore</li>
                    <li>✅ Prenotazioni, modifiche e disdette gestibili da WhatsApp</li>
                    <li>✅ Notifiche al ristorante su app Risto Pilot, WhatsApp e/o Telegram</li>
                    <li>✅ Agenda elettronica sempre aggiornata e consultabile dal team</li>
                    <li>✅ Meno no-show e più controllo su coperti e fasce orarie grazie a <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche">statistiche e report</a></li>
                </ul>
            </div>
    
                
            <!-- SEZIONE 1 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Centralino telefonico ristorante: perché “non rispondere” significa perdere prenotazioni ☎️
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Le telefonate non rispettano i turni del personale. E nelle ore calde, rispondere significa interrompere il lavoro: chi è in cassa si blocca, chi è in sala perde il filo, chi è in cucina... giustamente non
                    può mollare i fornelli.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Il punto non è “fare più chiamate”. Il punto è <strong>trasformare ogni chiamata in un canale ordinato di prenotazione</strong>, senza far dipendere tutto dalla disponibilità del momento. È esattamente
                    qui che entra in gioco il <strong>Centralino telefonico ristorante</strong> di Risto Pilot.
                </p>
            </div>
    
                
            <!-- SEZIONE 2 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Centralino Telefonico Prenotazioni Ristorante: come funziona l’IVR di Risto Pilot 📞➡️📲
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Quando un cliente chiama, il <strong>Centralino Telefonico Prenotazioni Ristorante</strong> risponde in automatico con un messaggio vocale chiaro e rapidissimo. Il cliente sceglie con la tastiera del
                    telefono:
                </p>
    
                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>1</strong> = riceve un messaggio WhatsApp con il link per prenotare</li>
                    <li><strong>2</strong> = viene reindirizzato a un operatore (al numero scelto dal ristorante)</li>
                </ul>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    In pratica: <strong>il telefono smette di essere un collo di bottiglia</strong> e diventa un sistema guidato. Il cliente non resta “appeso”, il ristorante non deve correre, e la prenotazione finisce dove
                    deve finire: dentro l’agenda elettronica.
                </p>


                <div class="container mt-4 text-center">
    
                    <h3 class="font-semibold mb-4">Infografica funzionamento Centralino Telefonico Prenotazioni Ristorante</h3>
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                        <img src="assets/images/media/modules/centralino-telefonico-prenotazioni/ristopilot-infografica-centralino-telefonico-prenotazioni.jpg">
                    </div>

                </div>
    
                <blockquote class="mt-8 rounded-lg border-l-4 border-indigo-600 bg-gray-50 p-6">
                    <p class="text-base leading-7 text-gray-700">
                        <strong>Questo è un esempio di cosa dirà la voce del centralino telefonico:</strong><br>
                        “Grazie per aver chiamato il Ristorante. Per prenotare un tavolo, digita 1. Per parlare con un operatore, digita 2.”
                    </p>
                </blockquote>
    
            </div>
    
                
            <!-- SEZIONE 3 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Prenotazioni telefoniche con centralino: dal WhatsApp del cliente al form prenotazione 🟢
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Quando il cliente sceglie l’opzione “prenota”, riceve subito un WhatsApp con un link. Il link porta a un form semplice, guidato e veloce. Il cliente inserisce i dati essenziali (coperti, data, orario,
                    note) e invia la richiesta.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Vantaggio evidente per il ristoratore:</strong> il cliente completa la prenotazione senza occupare il telefono, e <strong>la richiesta arriva già ordinata</strong> nel sistema. 🕒
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Vantaggio evidente per il cliente:</strong> prenota in pochi tocchi, anche se il ristorante è impegnato o fuori orario. 📲
                </p>
            </div>
    
                
            <!-- SEZIONE 4 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Prenotazioni Ristorante dal Centralino: tutto finisce nell’agenda elettronica (e non si perde più nulla) 🗓️
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    La differenza tra “una prenotazione presa al volo” e una prenotazione gestita bene è una: <strong>la tracciabilità</strong>.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Con <strong>Prenotazioni Ristorante dal Centralino</strong> di Risto Pilot, ogni richiesta finisce nell’agenda elettronica: lo strumento di lavoro del personale. E il team riceve notifiche su <strong>app
                        Risto Pilot</strong>, <strong>WhatsApp</strong> e/o <strong>Telegram</strong>, così non serve “stare davanti al telefono” per capire cosa sta succedendo.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    In più, il sistema riconosce il numero di telefono: se è un cliente già presente, il form richiede solo i dati necessari. ✅ Meno frizioni, più conversioni.
                </p>


                <div class="container mt-4 text-center">
    
                    <h3 class="font-semibold mb-4">Guarda il video su uso del centralino per le prenotazioni ristorante</h3>
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
                        <iframe
                                src="https://www.youtube.com/embed/Ng6npCmn3wE"
                                title="Come gestire le prenotazioni con Risto Pilot"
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
    
                
            <!-- SEZIONE 5 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Centralini Prenotazioni Ristorante: accetta, modifica o rifiuta con un click (senza scambi infiniti) ✅
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Le comunicazioni sulle prenotazioni diventano rapide e pulite. I messaggi inviati al ristorante e al cliente possono includere pulsanti di interazione (es. “Vedi prenotazione”).
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win per il ristoratore:</strong> si vede lo storico del cliente e si decide al volo se accettare, modificare o rifiutare. Niente ping-pong di chiamate. 🔁
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win per il cliente:</strong> riceve sempre lo stato aggiornato della prenotazione e sa cosa aspettarsi. 👍
                </p>
            </div>
    
                
            <!-- SEZIONE 6 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Prenotazioni telefoniche con centralino: il cliente modifica o annulla in autonomia (e tu risparmi ore) ⏱️
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Una delle cose più “costose” per un ristorante sono le micro-modifiche: “spostiamo di mezz’ora”, “siamo in 7 e non in 6”, “aggiungo una nota”.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Con <strong>Prenotazioni telefoniche con centralino</strong> e gestione WhatsApp, il cliente può <strong>modificare orario, coperti, note</strong> e perfino <strong>annullare</strong> in autonomia.
                    Quando succede, tu ricevi la notifica e puoi gestirla come una nuova richiesta.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win per il ristoratore:</strong> meno telefonate, meno interruzioni, agenda sempre aggiornata. 🧠
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win per il cliente:</strong> libertà e velocità: nessuna attesa, nessun “richiama più tardi”. 📲
                </p>
            </div>
    
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <div class="flex flex-col md:flex-row md:items-center md:gap-8">
                    
                    <!-- Testo -->
                    <div class="md:w-2/3">
                        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                            Prenotazioni telefoniche con centralino: il cliente modifica o annulla in autonomia (e tu risparmi ore) ⏱️
                        </h2>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Una delle cose più “costose” per un ristorante sono le micro-modifiche: “spostiamo di mezz’ora”, “siamo in 7 e non in 6”, “aggiungo una nota”.
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Con <strong>Prenotazioni telefoniche con centralino</strong> e gestione WhatsApp, il cliente può
                            <strong>modificare orario, coperti, note</strong> e perfino <strong>annullare</strong> in autonomia.
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            Il cliente potrà effettuare le modifiche <strong>direttamente da WhatsApp attraverso i pulsanti dedicati</strong>. 
                            Quando succede, tu ricevi la notifica e puoi gestirla come una nuova richiesta.
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            <strong>All win per il ristoratore:</strong> meno telefonate, meno interruzioni, agenda sempre aggiornata. 🧠
                        </p>

                        <p class="mt-4 text-base leading-7 text-gray-700">
                            <strong>All win per il cliente:</strong> libertà e velocità: nessuna attesa, nessun “richiama più tardi”. 📲
                        </p>
                    </div>

                    <!-- Immagine -->
                    <div class="mt-6 md:mt-0 md:w-1/3 flex justify-center">
                        <img
                            src="assets/images/media/modules/centralino-telefonico-prenotazioni/ristopilot-whatsapp-user-prenotazione-accettata-modificabile-in-autonomia.jpg"
                            alt="Gestione Prenotazioni Cliente in Autonomia con Ristopilot WhatsApp Intefactive Messaging"
                            class="max-w-full h-auto"
                        />
                    </div>

                </div>
            </div>


                
            <!-- SEZIONE 7 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Centralino Telefonico Prenotazioni Ristorante: meno no-show, più controllo su coperti e fasce orarie 🚫
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Il no-show non è “sfortuna”. Spesso è un problema di processo: conferme, comunicazioni, disdette non registrate, overbooking involontario.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Con <strong>Centralino Telefonico Prenotazioni Ristorante</strong> puoi:
                </p>
    
                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>✅ Registrare disdette e variazioni in modo automatico e tracciato</li>
                    <li>✅ Configurare facilmente il numero di posti prenotabili per ogni slot orario della settimana</li>
                    <li>✅ Evitare picchi ingestibili e overbooking, distribuendo meglio i coperti</li>
                    <li>✅ (Se previsto nella tua configurazione) attivare conferme e opzioni di garanzia per ridurre le mancate presentazioni</li>
                </ul>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Risultato pratico:</strong> meno tavoli vuoti “a sorpresa” e un servizio più gestibile anche nei giorni complicati. 🍽️
                </p>
            </div>
    
                
            <!-- SEZIONE 8 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Centralino telefonico ristorante: numerazione locale e reindirizzamento all’operatore 🔁
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Il <strong>Centralino telefonico ristorante</strong> può avere, a scelta, una <strong>numerazione telefonica locale</strong>. Se il cliente vuole parlare con una persona, basta premere 2 e la chiamata
                    viene <strong>reindirizzata al numero scelto dal ristorante</strong>.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Questo è importante perché il sistema resta flessibile: <strong>automazione quando serve</strong>, ma con la possibilità di passare la mano a un operatore quando la richiesta è particolare o quando vuoi
                    gestire tu la relazione. 🤝
                </p>
            </div>
    
                
            <!-- SEZIONE 9 -->
            <!-- <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Prenotazioni Ristorante dal Centralino: più contatti utili oggi, più clienti di ritorno domani 💌
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Ogni prenotazione non è solo un tavolo: è un contatto reale, una preferenza, una ricorrenza, una relazione. E qui succede la magia “utile” (non quella da fumo negli occhi): <strong>i contatti entrati in
                        agenda diventano la base per il marketing mirato</strong>.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Con Risto Pilot, quando il cliente ha dato <strong>autorizzazione alle comunicazioni marketing</strong>, puoi usare quei dati per campagne intelligenti dentro l’app:
                </p>
    
                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>🎂 Compleanni e ricorrenze (messaggi mirati, non spam)</li>
                    <li>📉 Giorni e orari più scarichi (promozioni intelligenti per riempire)</li>
                    <li>🎉 Eventi speciali e serate a tema (inviti ai clienti giusti)</li>
                </ul>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>All win totale:</strong> il ristorante riempie meglio, il cliente riceve offerte pertinenti, e la comunicazione diventa più rispettosa (perché è basata su consenso e interesse). ✅
                </p>
            </div>
     -->
        <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
            <div class="flex flex-col md:flex-row md:items-center md:gap-8">

                <!-- Testo -->
                <div class="md:w-2/3">
                    <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                        Prenotazioni Ristorante dal Centralino: più contatti utili oggi, più clienti di ritorno domani 💌
                    </h2>

                    <p class="mt-4 text-base leading-7 text-gray-700">
                        Ogni prenotazione non è solo un tavolo: è un contatto reale, una preferenza, una ricorrenza, una relazione.
                        E qui succede la magia “utile” (non quella da fumo negli occhi):
                        <strong>i contatti entrati in agenda diventano la base per il marketing mirato</strong>.
                    </p>

                    <p class="mt-4 text-base leading-7 text-gray-700">
                        Con Risto Pilot, quando il cliente ha dato
                        <strong>autorizzazione alle comunicazioni marketing</strong>,
                        puoi usare quei dati per campagne intelligenti dentro l’app:
                    </p>

                    <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                        <li>🎂 Compleanni e ricorrenze (messaggi mirati, non spam)</li>
                        <li>📉 Giorni e orari più scarichi (promozioni intelligenti per riempire)</li>
                        <li>🎉 Eventi speciali e serate a tema (inviti ai clienti giusti)</li>
                    </ul>

                    <p class="mt-4 text-base leading-7 text-gray-700">
                        <strong>All win totale:</strong> il ristorante riempie meglio, il cliente riceve offerte pertinenti,
                        e la comunicazione diventa più rispettosa (perché è basata su consenso e interesse). ✅
                    </p>
                </div>

                <!-- Immagine -->
                <div class="mt-6 md:mt-0 md:w-1/3 flex justify-center">
                    <img
                        src="assets/images/media/modules/centralino-telefonico-prenotazioni/ristopilot-centralino-telefonico-invio-messaggio-whatsapp-al-cliente-per-prenotare.jpg"
                        alt="Centralino Telefonico Prenotazioni Ristorante da Risto Pilot, invio whatsapp al cliente per prenotare"
                        class="max-w-full h-auto"
                    />
                </div>

            </div>
        </div>

                
            <!-- SEZIONE 10 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Centralini Prenotazioni Ristorante: quando fa davvero la differenza (casi pratici) 🕒
                </h2>
    
                <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li>📞 Linea occupata o personale impegnato: il cliente prenota lo stesso</li>
                    <li>🌙 Fuori orario: la chiamata non si perde, si converte</li>
                    <li>⚡ Problemi tecnici o momenti di caos: l’IVR mantiene ordine</li>
                    <li>🍽️ Durante il servizio: meno interruzioni, più concentrazione sul cliente in sala</li>
                </ul>
            </div>
    
                
            <!-- SEZIONE 11 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Prenotazioni telefoniche con centralino: come attivarlo in pochi passaggi ⚙️
                </h2>
    
                <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
                    <li><strong>Scegli la numerazione</strong> (locale) e configura il menu IVR (tasto 1 / tasto 2)</li>
                    <li><strong>Imposta il reindirizzamento</strong> verso l’operatore (numero scelto dal ristorante)</li>
                    <li><strong>Personalizza il messaggio WhatsApp</strong> e il link al form prenotazione</li>
                    <li><strong>Configura coperti e slot orari</strong> per evitare overbooking con la gestione <a href="/gestione-tavoli-sale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Tavoli e Sale">tavoli e sale</a></li>
                    <li><strong>Attiva notifiche</strong> su app Risto Pilot, WhatsApp e/o Telegram per il team</li>
                    <li><strong>Collega i form</strong> anche ai tuoi canali (Google, social, sito) per prenotazioni multicanale</li>
                </ol>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Il risultato è un flusso in cui ogni canale porta allo stesso punto: <strong>agenda elettronica ordinata</strong>. 🗓️
                </p>
            </div>
    
                
            <!-- SEZIONE 12 -->
            <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Centralino Telefonico Prenotazioni Ristorante: domande frequenti (FAQ) 🙋
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Centralino Telefonico Prenotazioni Ristorante: il cliente deve avere WhatsApp?</strong><br>
                    Consigliato, perché rende tutto più rapido. In ogni caso il sistema può sempre prevedere l’opzione “parla con un operatore”.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Centralino telefonico ristorante: e se il cliente vuole parlare con una persona?</strong><br>
                    Premendo 2, la chiamata viene reindirizzata al numero scelto dal ristorante. Quindi l’automazione non “taglia” la relazione: la organizza.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Prenotazioni Ristorante dal Centralino: le modifiche del cliente creano caos?</strong><br>
                    No: ogni modifica arriva come richiesta tracciata e notificata. E l’agenda resta aggiornata in tempo reale.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Prenotazioni telefoniche con centralino: i dati dei clienti come vengono usati?</strong><br>
                    I dati servono per gestire le prenotazioni e, solo con autorizzazione, per inviare comunicazioni marketing mirate e pertinenti. Nessuna comunicazione “a pioggia”.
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
                        Il <strong>Centralino Telefonico del Ristorante</strong> funziona al massimo quando è collegato al flusso:
                        prenotazione → disponibilità tavoli → follow-up. Qui trovi i moduli che completano il processo.
                        </p>
                    </div>
                    </div>

                    <!-- 3 righe separate -->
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
                            Core use-case: tutte le richieste (telefoniche e online) entrano in agenda, con notifiche e gestione rapida.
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
                            Gestione Tavoli
                        </span>
                        <span class="mt-1 block text-sm leading-6 text-gray-700">
                            Disponibilità e assegnazioni: controlli capacità e sala, eviti overbooking e organizzi il servizio con ordine.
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
                            Riattivazione clienti e follow-up: usi i contatti raccolti dal centralino per inviare campagne mirate,
                            coupon e promemoria (solo a chi autorizza), riempiendo i periodi scarichi.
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


            <!-- CTA FINALE -->
            <div class="mx-auto mt-16 max-w-3xl text-center sm:mt-20">
                <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                    Centralino Telefonico Prenotazioni Ristorante: prova la suite ora (test limitati) 🚀
                </h2>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    Se vuoi vedere dal vivo quanto tempo può liberare un <strong>Centralino Telefonico Prenotazioni Ristorante</strong> ben fatto, il modo migliore è semplice: <strong>provarlo</strong>.
                </p>
    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>👉 Testa subito Risto Pilot:</strong> le versioni di test disponibili sono limitate.                    
                </p>

                <p class="mt-4 text-base leading-7 text-gray-700">
                    Se vuoi assicurarti un accesso di prova, fallo ora e porta ordine nelle prenotazioni (prima del prossimo servizio “da battaglia”). 😄
                </p>    
                <p class="mt-4 text-base leading-7 text-gray-700">
                    <strong>Richiedi una demo</strong> e scopri come trasformare le chiamate in prenotazioni ordinate dentro l’agenda elettronica, con meno telefonate e più controllo.
                </p>
    
                <div class="mt-8">
                    <a href="/richiedi-demo#contact"
                       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
                        Richiedi demo
                    </a>
                </div>
    
                <p class="mt-4 pb-6 text-base leading-7 text-gray-700">
                    Le versioni di test sono limitate: se vuoi provarlo, questo è il momento giusto.
                </p>
            </div>
    
        </div>
    </section>
    
</div>

@endsection