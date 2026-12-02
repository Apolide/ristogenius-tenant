@extends('layouts.landing')

@section('title')
Comande e cassa ristorante: ordini, pagamenti e ricevute | Ristora.app
@endsection

@section('meta_description')
Gestisci comande e cassa in modo veloce e ordinato: invia gli ordini in cucina e fai pagare senza errori. Con Ristora.app migliori il servizio, riduci l’attesa e hai tutto sotto controllo.
@endsection

@section('og_title')
Comande e cassa ristorante: ordini, pagamenti e ricevute | Ristora.app
@endsection

@section('og_description')
Gestisci comande e cassa in modo veloce e ordinato: invia gli ordini in cucina e fai pagare senza errori. Con Ristora.app migliori il servizio, riduci l’attesa e hai tutto sotto controllo.
@endsection

@section('meta_keywords')
comande e cassa ristorante, software comande ristorante, app comande ristorante, comande digitali ristorante, software cassa ristorante, gestionale ristorante comande e cassa, ordini sala cucina ristorante, gestione conti ristorante, pos ristorante, gestione tavoli ristorante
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
      background-image: url('{{asset('assets/images/media/modules/pagina-comande-e-cassa-ristorante.jpg')}}');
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
                  Comande e Cassa ristorante: servizio più fluido, conti chiusi senza stress
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni comanda diventa un flusso chiaro tra sala, reparti e cassa
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                La sala invia le uscite, cucina/bar/pizzeria lavorano con KDS o stampanti WiFi, e in cassa chiudi conto unico, alla romana o parziale con stampa pre-conto. Risultato? Meno errori, più ritmo e pagamenti più veloci.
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
                  Comande e cassa
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Comande e cassa ristorante
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Scopri come è facile avere un servizio più fluido, con meno errori e con conti chiusi senza stress in pochi tocchi 🍽️💳
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          In un ristorante, il problema non è lavorare tanto. È lavorare “a strappi”:
          comande ripetute, piatti che si perdono, tavoli che chiedono il conto (soprattutto se la <a href="/gestione-tavoli-sale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Tavoli e Sale">gestione tavoli e sale</a> non è allineata al servizio) mentre la cucina sta ancora inseguendo dettagli.
          E alla fine, il tempo non lo perdi in cucina o in sala: lo perdi nel <strong>passaggio di informazioni</strong>.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Con Ristora.app, <strong>Comande e Cassa</strong> diventano un unico flusso:
          quello che inserisce la sala arriva subito dove deve arrivare, le uscite seguono un ordine logico,
          e in cassa trovi sempre una situazione chiara per chiudere in modo rapido e pulito.
          Risultato? <strong>Meno confusione</strong>, <strong>meno errori</strong>, <strong>più ritmo</strong>. ✅
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Comande più chiare e modifiche rapide durante il servizio</li>
          <li>✅ Sala e reparti sincronizzati: meno “doppie comande” e meno rifacimenti</li>
          <li>✅ Gestione uscite: organizzi i piatti per tempi, non per stress</li>
          <li>✅ Pagamenti flessibili: conto unico, alla romana o parziale senza impazzire</li>
          <li>✅ Scontrini e fatture ordinati e ritrovabili quando servono</li>
        </ul>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Vuoi approfondire la parte fiscale? Vedi 
          <a href="/registratore-telematico"
            class="font-semibold underline text-indigo-600 hover:text-indigo-700"
            title="Registratore Telematico e Fatturazione Elettronica Ristorante">
            Registratore Telematico</a> e Fatturazione Elettronica per ristorante (2026) dove vedrai, con esempi pratici e flusso completo in cassa, come funziona il Registratore Telematico direttamente dal software Ristora.app.
        </p>
      </div>

      
      <!-- PERCHÉ INTEGRATO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gestione Comande e Cassa: perché il vero guadagno è togliere attrito tra sala, cucina e pagamenti 🔁
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Ogni volta che la sala deve “spiegare di nuovo” un ordine, ogni volta che la cucina deve chiedere conferma,
          ogni volta che in cassa devi ricostruire cosa è stato consumato... stai pagando un costo invisibile:
          <strong>tempo perso</strong> e <strong>energia sprecata</strong>.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Un sistema integrato di <strong>Gestione Comande e Cassa</strong> serve a far succedere la cosa più semplice del mondo:
          l’ordine nasce una volta sola, viene lavorato dai reparti giusti, e poi diventa conto senza sorprese.
          Così il servizio è più prevedibile e tu prendi decisioni con più tranquillità. 🙂
        </p>
      </div>

      
      <!-- COMANDE: DAL TAVOLO AI REPARTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Comande ristorante: dall’ordine al piatto, con tempi più gestibili e meno errori ✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La presa comanda è fatta per il momento in cui il locale gira: pochi tocchi, poche distrazioni.
          Si inseriscono piatti e variazioni con semplicità, si gestiscono quantità e note, e si mantiene il controllo delle <strong>uscite</strong>
          per far uscire le portate con un ritmo più ordinato (anziché “tutto insieme e poi vediamo”).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il vantaggio pratico è che la comanda non resta “in sospeso”: va subito al reparto giusto... con visibilità su <a href="/kds" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS, monitor in cucina con comande">KDS</a> (stati, priorità e ordine delle uscite visibili in tempo reale sui monitor nei reparti produttivi).
          Cucina, pizzeria, bar: ognuno riceve quello che deve preparare, nel momento giusto.
          Così si riducono i classici problemi del servizio: ripetizioni, incomprensioni, piatti rifatti, corse inutili.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Gestione uscite: la differenza tra “servizio che scorre” e “servizio che rincorre” 🍽️
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Organizzare le uscite significa dare un ordine alla serata: antipasti, primi, secondi, dessert.
            Non è teoria: è il modo più semplice per evitare che un tavolo riceva portate sfasate o che la cucina si ritrovi
            a gestire urgenze create solo da comunicazioni imprecise.
          </p>
        </div>
      </div>
      
      <!-- REPARTI / KDS -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Comande ristorante: reparti sincronizzati (cucina, pizzeria, bar) e meno “dipendenza da passaparola” 🔥
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Quando i reparti vedono gli ordini in modo ordinato e aggiornato, cambia il clima del servizio:
          meno richieste di conferma, meno correzioni dell’ultimo minuto, più concentrazione su qualità e tempi.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il punto non è “digitalizzare” per moda. Il punto è <strong>ridurre l’errore umano</strong> nei passaggi ripetuti,
          soprattutto quando il locale è pieno. E questo si traduce in una cosa che il ristoratore sente subito:
          meno stress e più continuità.
        </p>

        <!-- NUOVO: MINI SPIEGA KDS -->
        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            KDS ristorante: cos’è e perché fa lavorare meglio cucina e sala 👨‍🍳📺
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Il <strong>KDS (Kitchen Display System</strong> è un sistema che mostra ai reparti produttivi le comande in modo chiaro e aggiornato attraverso schermi digitali (ad es: monitor, tablet o palmari):
            invece di foglietti che si perdono o comande ripetute, ogni reparto vede <strong>solo ciò che deve preparare</strong>,
            con note, quantità e ordine delle uscite.
          </p>
          <p class="mt-4 text-base leading-7 text-gray-700">
            Nella pratica succede una cosa semplice: la sala invia l’uscita, il reparto la prende in carico e può aggiornare lo stato
            (in lavorazione, pronto, completato). Risultato? <strong>meno errori</strong>, <strong>meno rifacimenti</strong>,
            <strong>tempi più controllabili</strong> e una comunicazione più pulita tra sala e cucina.
          </p>
        </div>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Flusso da Comande e Cassa sull'app di gestione ristoranti Ristora.app</h3>
          <h4 class="font-normal text-sm mb-4">Dalla sala con Comande o Ordini Clienti, si passa per la cucina con il KDS o le stampanti, fino ad arrivare alla emissione di scontrini e fatture elettroniche in cassa.</h4>
          <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/comande-e-cassa/comande-e-cassa-ristorante-infografica-flow-ristopilot.jpg">
          </div>
      </div>
      
      <!-- NUOVO: STAMPANTI WIFI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Stampanti WiFi ristorante: comande e conti stampati dove serve, quando serve 🖨️📶
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Ogni ristorante ha il suo modo di lavorare: c’è chi vuole cucina/bar/puzzeria che lavorano su KDS (i monitor con le comande), chi vuole ancora la carta in reparto,
          e chi sceglie un mix intelligente. Per questo Ristora.app supporta <strong>stampanti WiFi collegate al gestionale</strong>:
          in base alle configurazioni puoi decidere <strong>cosa stampare</strong>, <strong>dove</strong> e <strong>quando</strong>.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Stampante cassa ristorante: scontrini, pre-conti e ordini takeaway (se abilitati) 🧾
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Il reparto <strong>Cassa</strong> ha la sua stampante principale: è quella che usi per gestire i conti,
              stampare lo <strong>scontrino</strong>, la <strong>stampa pre-conto</strong> e, se hai abilitato il <a href="/takeaway" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Takeaway, Ordini da Apsporto o Consegna a domicilio">Takeaway</a>,
              stampare anche le comande per gli ordini <strong>Asporto/Consegna</strong>.
              In pratica: meno passaggi manuali e più velocità nei momenti “caldi”.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Stampanti reparti produttivi: cucina, bar, pizzeria (oppure solo KDS) 🍕🍸
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              I reparti produttivi possono avere la loro stampante dedicata (ad esempio <strong>cucina</strong>, <strong>pizzeria</strong>, <strong>bar</strong>).
              Quando il cameriere invia un’uscita, il sistema può stampare automaticamente la comanda <strong>solo per quel reparto</strong>,
              con note e quantità, così ognuno riceve ciò che deve fare senza “rumore”.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              Preferisci un servizio 100% digitale? Nessun problema: puoi scegliere di usare <strong>solo il KDS</strong> nei reparti,
              senza stampare nulla. L’obiettivo è lo stesso: ridurre errori e far scorrere il servizio.
            </p>
          </div>
        </div>
      </div>

      
      <!-- CASSA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Cassa ristorante: chiudi il conto senza ricostruire nulla (e gestisci ogni tipo di pagamento) 🧾💳
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Quando arriva il momento di pagare, l’obiettivo è uno: chiudere veloce e senza errori.
          Con la <strong>Cassa ristorante</strong> di Ristora.app non devi “ricordarti” cosa è stato consumato:
          il conto nasce direttamente da ciò che è stato ordinato e servito.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          E siccome la realtà è varia, la cassa è flessibile: puoi gestire <strong>conto unico</strong>,
          <strong>alla romana</strong> oppure pagamenti <strong>parziali</strong> (solo alcuni prodotti).
          Poi scegli se emettere <strong>scontrino</strong> o <strong>fattura</strong> e mantieni uno storico ordinato dei documenti.
        </p>

        <!-- NUOVO: STAMPA PRE-CONTO -->
        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Pre-conto ristorante: stampa immediata dal tavolo (con un pulsante) 🧾🖨️
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Nella gestione del conto hai anche il pulsante <strong>Stampa Pre-Conto</strong>:
            lo premi e la stampante della cassa stampa subito il conto del tavolo.
            È una piccola funzione, ma in sala vale oro: riduce attese, velocizza la rotazione e rende il pagamento più “pulito”.
          </p>
        </div>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Scontrini e fatture: meno richieste dopo, più ordine subito 📩
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Tenere i documenti ben organizzati significa ridurre anche il “post servizio”:
            meno clienti che richiamano per una copia, meno ricerche, meno tempo perso.
            E quando serve, sai dove mettere le mani.
          </p>

        </div>
      </div>

      <div class="mt-10 rounded-xl border border-gray-200 bg-gray-50 p-6">
        <h3 class="text-lg font-semibold text-gray-900">
          Registratore Telematico &amp; Fatturazione Elettronica Ristorante (2026) 🧾💳
        </h3>
        <p class="mt-2 text-base leading-7 text-gray-700">
          Se vuoi capire come funziona il flusso completo di <strong>scontrino elettronico</strong>,
          <strong>corrispettivi</strong> e <strong>fatture</strong> con <strong>collegamento POS–RT</strong>,
          qui trovi la guida dedicata al 
          <a href="/registratore-telematico"
            class="font-semibold underline text-indigo-600 hover:text-indigo-700"
            title="Registratore Telematico e Fatturazione Elettronica Ristorante 2026">
            Registratore Telematico</a>.
        </p>
      </div>

      <!-- ORDINI DA QR (OPZIONALE) -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Comande ristorante: ordini cliente da QR Code (opzionale) senza creare un “canale parallelo” 📲
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Se vuoi, puoi abilitare anche gli <a href="/ordini-dai-clienti" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Ordini dai clienti">ordini del cliente da QR Code</a> al tavolo.
          Il vantaggio sta nel fatto che questi ordini non finiscono “da un’altra parte”:
          entrano nello stesso flusso di comande e cassa, senza spezzare l’operatività del locale.
        </p>
      </div>

      
      <!-- BENEFICI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gestione Comande e Cassa: vantaggi concreti che senti già dalla prima settimana 🏆
        </h2>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Servizio più fluido</strong>: meno corse “per chiarire”, più ritmo.</li>
          <li><strong>Meno errori</strong>: comande più chiare e reparti sincronizzati (KDS o stampa reparto).</li>
          <li><strong>Più controllo</strong>: sai cosa sta succedendo senza fare domande a tutti (e lo misuri in <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche">Statistiche</a>).</li>
          <li><strong>Pagamenti più semplici</strong>: conti divisi senza stress e senza ricostruzioni.</li>
          <li><strong>Documenti ordinati</strong>: scontrini e <a href="/registratore-telematico" class="font-semibold underline text-indigo-600 hover:text-indigo-700" title="Fatturazione elettronica in Registratore Telematico ristorante">fatturazione elettronica</a>, con documenti sempre ritrovabili.</li>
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
              <strong>Comande e Cassa</strong> danno il meglio quando si collegano ai reparti produttivi, alla gestione dei tavoli,
              agli ordini digitali e alla parte fiscale: così ogni uscita arriva dove deve arrivare e il conto si chiude senza attriti.
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/kds"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🍳
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  KDS - monitor delle comande per i reparti
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Le uscite arrivano in tempo reale ai reparti: stati di lavorazione chiari, meno confusione e tempi più controllati.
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
                  Dal tavolo alla comanda: assegnazioni più ordinate, gestione sale più fluida e servizio più prevedibile.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/ordini-dai-clienti"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📲
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Ordini dai Clienti
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Il cliente ordina dal QR: l’ordine entra nelle comande, va in produzione e arriva in cassa senza passaggi manuali.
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
                  Dal conto allo scontrino/fattura: documenti fiscali ordinati e pronti per l’invio secondo la gestione telematica.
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
                  Statistiche (Report e grafici)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Leggi vendite, scontrino medio e colli di bottiglia: così migliori il servizio con dati, non “a sensazione”.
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
          Comande e cassa ristorante: provale dal vivo (test limitati) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Vuoi vedere in demo come rendere il servizio più scorrevole, sincronizzare reparti (KDS o stampanti) e chiudere i conti senza stress?
          <strong>Testa subito la suite</strong>: le versioni di test disponibili sono limitate.
        </p>

        <div class="mt-6">
          <a href="/richiedi-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Richiedi demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Meno confusione in sala, più ritmo in cucina, conti chiari in cassa. Buon servizio. 😄
        </p>
      </div>

    </div>
  </section>

</div>

@endsection