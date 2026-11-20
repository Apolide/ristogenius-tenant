@extends('layouts.landing')

@section('title')
Comande e Cassa ristorante: Ordini, Conti, Pagamenti e Ricevute in 1 Sistema | Risto Pilot
@endsection

@section('meta_description')
Gestisci comande e cassa in modo veloce e ordinato: invia gli ordini in cucina e fai pagare senza errori. Con Risto Pilot migliori il servizio, riduci l’attesa e hai tutto sotto controllo.
@endsection

@section('og_title')
Comande e Cassa ristorante: Ordini, Conti, Pagamenti e Ricevute in 1 Sistema | Risto Pilot
@endsection

@section('og_description')
Gestisci comande e cassa in modo veloce e ordinato: invia gli ordini in cucina e fai pagare senza errori. Con Risto Pilot migliori il servizio, riduci l’attesa e hai tutto sotto controllo.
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
      background-image: url('{{asset('assets/images/media/modules/pagina-comande-registratore-telematico-cassa.jpg')}}');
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
                  Cassa con Registratore Telematico: scontrino elettronico e collegamento POS–RT
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni incasso diventa un documento fiscale chiaro, tracciato e pronto per i corrispettivi telematici
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Comande e pagamenti si chiudono in cassa con un flusso unico: POS e Registratore Telematico lavorano insieme e lo scontrino elettronico è gestito senza doppie operazioni. Risultato? Meno errori, meno tempo perso e più controllo a fine giornata.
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
                  Registratore Telematico
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Cassa per Ristorante con Registratore Telematico
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Scopri come scontrino fiscale, corrispettivi telematici e POS lavorano in maniera integrata da un'unica applicazione (2026) 🧾💳
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Se in cassa oggi ti senti “a metà” tra comande, pagamenti e adempimenti, non sei solo. Dal 2026 il tema diventa ancora più chiaro:
          <strong>registratore telematico, scontrino elettronico e collegamento POS–RT</strong> devono lavorare insieme, senza complicarti la vita.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Con RistoPilot unisci <strong>comande, cassa e documento commerciale</strong> in un flusso unico: prendi l’ordine, chiudi il conto, gestisci i pagamenti
          e generi i documenti fiscali in modo ordinato, tracciabile e pronto per la trasmissione dei corrispettivi.
          Risultato? Meno errori, meno passaggi manuali, più tempo per il servizio. 😄
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-5">
          <p class="text-base leading-7 text-gray-700">
            <strong>✅ Focus 2026:</strong> il <strong>Collegamento POS–RT 2026</strong> punta a rendere coerenti pagamenti elettronici e memorizzazione/trasmissione fiscale.
            Tradotto per il ristorante: meno “doppi inserimenti”, più controllo e una cassa che non ti lascia dubbi su cosa è stato incassato e come. 📌
          </p>
        </div>
      </div>

      <!-- SEZIONE: COS'È -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Registratore Telematico: cosa significa davvero per un ristorante 🍽️
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Quando parliamo di <strong>Registratore Telematico</strong> parliamo di un sistema che permette di gestire la parte fiscale della cassa
          (emissione del documento commerciale e trasmissione dei <strong>corrispettivi telematici</strong>), mantenendo i dati in modo sicuro e coerente.
          Nel quotidiano del ristorante, però, la differenza non la fa il “tecnicismo”: la differenza la fa avere una cassa che si integra con ciò che già usi
          (sale, tavoli, comande, pagamenti, stampe, produzione).
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Scontrino fiscale (documento commerciale) senza caos:</strong> dal conto tavolo arrivi al documento con un flusso lineare.
          </li>
          <li>
            <strong>Corrispettivi telematici più ordinati:</strong> meno discrepanze tra ciò che hai incassato e ciò che risulta trasmesso.
          </li>
          <li>
            <strong>Comande e cassa collegate:</strong> niente conti “in giro” tra fogli, chat e app diverse.
          </li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In pratica: la cassa diventa un pezzo del servizio, non un ostacolo a fine serata.
        </p>
      </div>

      <!-- SEZIONE: COLLEGAMENTO POS-RT 2026 -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Collegamento POS–RT 2026: perché ti conviene pensarci adesso 💳🔗
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il tema <strong>abbinamento POS RT</strong> non è “una moda del settore”: è un’esigenza concreta per evitare confusione tra incasso e fiscalità.
          Una cassa moderna deve aiutarti a riconciliare i pagamenti elettronici con ciò che viene memorizzato e trasmesso.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Collegare POS e Registratore Telematico: cosa cambia nella pratica
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Quando <strong>POS</strong> e <strong>Registratore Telematico</strong> dialogano correttamente, riduci i “buchi” organizzativi:
            sai sempre <strong>quanto</strong> hai incassato, <strong>come</strong> (carta/contanti) e <strong>a cosa</strong> si riferisce (tavolo, asporto, consegna, ecc.).
            Questo rende più semplice anche il confronto con chi ti segue lato amministrativo.
          </p>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Piccola nota di buon senso: ogni realtà ha casistiche diverse (più punti cassa, più sale, eventi, pagamenti misti).
          Qui l’obiettivo è uno: <strong>una cassa che ti faccia dormire tranquillo</strong>, non che aggiunga passaggi.
        </p>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Cassa Ristorante con Registratore Telematico e Scontrino Elettronico</h3>
          <h4 class="font-normal text-sm mb-4">La cassa elettronica Risto Pilot ti permette di emettere Scontrini Elettronici direttamente dal tuo tablet e di inviare i corrispettivi in tempo reale all'Agenzia delle Entrate.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/registratore-telematico-cassa/registratore-telematico-ristorante-infografica-flow-ristopilot.jpg">
          </div>
      </div>

      <!-- SEZIONE: RISTOPILOT + INTEGRAZIONE -->
      <div class="mx-auto mt-10 sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Scontrino Telematico con RistoPilot: comande, pagamenti e documenti fiscali nello stesso flusso 🧾⚡
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La forza di RistoPilot è l’integrazione: non stai “aggiungendo” un pezzo fiscale a un gestionale qualsiasi, stai usando una suite in cui
          l'operatività di sala è integrata, con <strong><a href="/comande-e-cassa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Vedi come interagiscono Comande e Cassa">comande e cassa</a></strong> che si parlano davvero.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div class="rounded-lg border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Scontrino Fiscale: dal tavolo al documento in pochi click
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Apri il conto del tavolo, controlli cosa è stato consumato (comande camerieri e, se attivi, ordini clienti),
              scegli la modalità di pagamento e generi lo scontrino/documento commerciale senza ricopiare nulla.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Corrispettivi telematici: ordine e tracciabilità senza stress
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              A fine giornata vuoi certezza, non sorprese. Con una cassa integrata, i dati sono già coerenti con le operazioni fatte:
              meno “ricostruzioni”, più controllo.
            </p>
          </div>
        </div>

        <p class="mt-8 text-base leading-7 text-gray-700">
          E sì: tutto questo ha senso solo se resta <strong>semplice</strong> per il personale. Perché se la cassa è difficile, qualcuno torna al “fai da te”.
          Qui l’obiettivo è l’opposto: <strong>un flusso chiaro che il team adotta subito</strong>. ✅
        </p>
      </div>

      <!-- SEZIONE: PAGAMENTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          POS RT 2026: pagamenti chiari (unico, alla romana, parziale) e meno discussioni al tavolo 😅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Nel ristorante i pagamenti non sono mai “standard”: c’è chi paga tutto, chi divide, chi fa alla romana, chi aggiunge un ultimo giro.
          Una cassa fatta bene ti permette di gestire queste situazioni senza impazzire e senza perdere traccia.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Conto unico:</strong> chiudi rapidamente il tavolo e stampi/archivi il documento.</li>
          <li><strong>Alla romana:</strong> gestisci divisioni in modo ordinato, senza ricalcoli manuali.</li>
          <li><strong>Parziale:</strong> incassi step-by-step mantenendo chiaro cosa resta aperto.</li>
        </ul>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Scontrino Fiscale: stampa pre-conto per velocizzare il servizio 🖨️
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Quando un tavolo chiede “ci fai il conto?”, la velocità conta. La vista conto tavolo include il pulsante
            <strong>Stampa Pre-Conto</strong>, così stampi subito il riepilogo e riduci attese e code in cassa.
          </p>
        </div>
      </div>

      <!-- SEZIONE: STAMPANTI E OPERATIVITÀ -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Registratore Telematico e stampanti WiFi: organizzazione reale tra cassa e reparti 🖨️📡
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In un ristorante ben rodato, la cassa non vive da sola: deve parlare con sala e produzione.
          Per questo puoi configurare <strong>stampanti WiFi</strong> collegate al gestionale, con ruoli diversi a seconda della postazione.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Stampante cassa:</strong> utile per pre-conti, documenti e gestione rapida dei flussi (inclusi asporto/takeaway se attivo).
          </li>
          <li>
            <strong>Stampanti reparti (bar, cucina, pizzeria):</strong> stampa automatica delle uscite per reparto quando il cameriere invia la comanda.
          </li>
          <li>
            <strong>KDS o stampa:</strong> puoi scegliere se usare solo KDS, solo stampanti, o entrambi (in base a come lavora il tuo team).
          </li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il vantaggio è semplice: <strong>ognuno vede quello che deve fare</strong>, nel momento giusto, senza rimpalli e senza “me lo ristampi?”.
        </p>
      </div>

      <!-- SEZIONE: FATTURE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Fattura elettronica e documenti: meno corse, più ordine (anche per eventi e aziende) 📄✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La cassa in un ristorante non è solo scontrino: spesso serve anche la <strong>fattura</strong> (clienti business, eventi, sale, convenzioni).
          Con un flusso integrato puoi gestire la documentazione senza uscire dal gestionale e mantenere tutto archiviato in modo coerente.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Così non “sposti il problema” a fine mese: lo risolvi nel momento in cui incassi. E il bello è che il team lavora con una sola interfaccia.
        </p>
      </div>

      <!-- SEZIONE: INTEGRAZIONE CERTIFICATA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Corrispettivi telematici e conformità: integrazione con un provider specializzato 🛡️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Per la parte fiscale, RistoPilot può appoggiarsi a un’integrazione con un provider specializzato nello <strong>scontrino elettronico</strong>
          e nei <strong>corrispettivi</strong>, progettata per rispettare requisiti di sicurezza e immutabilità dei dati previsti dagli standard più recenti.
          Questo significa meno complessità “dietro le quinte” e più serenità operativa per te.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 p-6">
          <p class="text-base leading-7 text-gray-700">
            <strong>In breve:</strong> tu lavori con comande e cassa, il sistema gestisce la parte di registrazione/trasmissione secondo le regole del modello telematico.
            Se vuoi, confrontati con il tuo consulente fiscale per allineare la configurazione alla tua casistica (più punti vendita, più casse, eventi, ecc.). 🙂
          </p>
        </div>
      </div>

      <!-- CTA -->
      <div class="mx-auto mt-10 pb-6 max-w-3xl text-center sm:mt-20">
        <h3 class="text-xl font-semibold text-gray-900">✅ Vuoi vedere la cassa “2026-ready” in azione?</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Prenota una demo e guarda come <strong>Registratore Telematico, Scontrino Telematico, comande e POS</strong> possono stare nello stesso flusso,
          senza complicazioni per il personale.
        </p>
        <div class="mt-6">
          <a
            href="/richiedi-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600"
          >
            Richiedi demo
          </a>
        </div>
        <p class="mt-4 text-base leading-7 text-gray-700">
          🔥 Le versioni di test disponibili sono limitate: se vuoi provarla sul tuo caso reale (sale, tavoli, flussi di pagamento), conviene muoversi ora.
        </p>
      </div>

    </div>
  </section>

</div>

@endsection