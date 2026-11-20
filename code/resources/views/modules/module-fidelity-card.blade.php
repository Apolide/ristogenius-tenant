@extends('layouts.landing')

@section('title')
Fidelity card ristorante: punti e premi automatici per clienti | Risto Pilot
@endsection

@section('meta_description')
Crea la fidelity card digitale del tuo ristorante e premia i clienti con punti e premi. Con Risto Pilot fidelizzi senza complicationi con più ritorni e un rapporto più forte con i tuoi clienti.
@endsection

@section('og_title')
Fidelity card ristorante: punti e premi automatici per clienti | Risto Pilot
@endsection

@section('og_description')
Crea la fidelity card digitale del tuo ristorante e premia i clienti con punti e premi. Con Risto Pilot fidelizzi senza complicationi con più ritorni e un rapporto più forte con i tuoi clienti.
@endsection

@section('meta_keywords')
fidelity card ristorante, fidelity card digitale ristorante, tessera punti ristorante, tessera fedeltà ristorante, programma fedeltà ristorante, fidelizzazione clienti ristorante, raccolta punti digitale ristorazione, software fidelity card ristorante, app fidelizzazione ristorante, aumentare clienti di ritorno ristorante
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
      background-image: url('{{asset('assets/images/media/modules/pagina-fidelity-card-ristorante.jpg')}}');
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
                  Fidelity Card ristorante: più ritorni, meno clienti “di passaggio”
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni spesa diventa punti, premi e un contatto ordinato nel tuo gestionale
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Il cliente si iscrive con link o QR code, riceve notifiche via WhatsApp ed email e vede punti e soglie dal telefono. Tu accrediti punti in cassa e gestisci i premi in modo chiaro. Risultato? Più prenotazioni nel tempo, più passaparola e meno tavoli vuoti.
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
                  Fidelity card
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">

        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Fidelity Card ristorante
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Scopri quanto è facile far tornare i clienti con una carta fedeltà digitale a punti (in app) 🎟️✨
        </h2>        

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Una <strong>Fidelity Card del ristorante</strong> funziona quando è semplice per il cliente e comoda per te:
          iscrizione con <strong>link o QR code</strong>, punti accreditati in cassa, premi chiari da riscattare e
          contatti dei clienti ordinati ordinati e archiviati per inviare future comunicazioni.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Con Risto Pilot la <strong>carta fedeltà ristorante</strong> non è “una tessera in più”: è un flusso integrato.
          Il cliente ha tutto sul telefono, tu hai <strong>punti, soglie, messaggi e tracciamento</strong> in un’unica suite.
          Risultato? Più ritorni, più continuità, meno improvvisazione 😄
        </p>

        <ul class="mt-8 space-y-3 text-base leading-7 text-gray-700">
          <li class="flex gap-3">
            <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">✅</span>
            <span><strong>Fidelity card in app</strong> attivabile con link/QR code: dal sito, social, pubblicità o dal materiale esposto nel locale.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">✅</span>
            <span><strong>Carta fedeltà ristorante</strong> a punti: accredito automatico in base alla spesa e notifiche al cliente per tenerlo ingaggiato.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">✅</span>
            <span><strong>Fidelity Card ristorante</strong> + marketing: ottieni contatti ordinati e consensi chiari per inviare campagne promozionali mirate.</span>
          </li>
        </ul>
      </div>

      <!-- SEZIONE: PERCHÉ FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Fidelity Card ristorante: perché la carta fedeltà digitale batte la tessera cartacea 🧩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La <strong>Fidelity Card ristorante</strong> funziona quando è “sempre in tasca” e non richiede frizioni:
          niente tessere perse, niente timbri da inseguire, niente conti “a memoria”.
          Il cliente controlla punti e vantaggi dal suo device, tu gestisci tutto in modo ordinato e misurabile (poi lo vedi in <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche">Statistiche</a> e Report).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In pratica: più è facile capire <strong>quanto manca al prossimo premio</strong>, più il programma diventa un’abitudine.
          E quando l’abitudine è positiva... il locale smette di dipendere solo dal “passaggio” del momento 😉
        </p>
      </div>

      <!-- SEZIONE: COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Carta fedeltà ristorante: come funziona nella pratica (senza complicazioni) ⚙️
        </h2>

        <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Pubblicizzi l’iscrizione</strong> con un link o un QR code: sul sito, sui social, su una locandina in cassa, sul tavolo o su materiale stampato.
          </li>
          <li>
            <strong>Il cliente compila il form</strong> con i suoi dati e (se lo desidera) concede l’autorizzazione a ricevere comunicazioni promozionali.
            Tutto tracciato e chiaro.
          </li>
          <li>
            <strong>Il cliente riceve una notifica</strong> di iscrizione e il link alla sua “home cliente” via WhatsApp e via email,
            per vedere le fidelity attive, il saldo punti e i vantaggi.
          </li>
          <li>
            <strong>Ogni consumo genera punti</strong> (gestito dentro <a href="/comande-e-cassa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Comande e Cassa">Comande e Cassa</a>): al pagamento in cassa accrediti i punti in base alla spesa.
            Il cliente riceve una notifica dell’aggiornamento e può controllare lo storico.
          </li>
          <li>
            <strong>Al raggiungimento delle soglie</strong>, il cliente può riscattare il premio: sconto, omaggio o vantaggio impostato da te.
            Niente “conti a mano”, niente confusione.
          </li>
        </ol>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il punto forte della <strong>Fidelity card in app</strong> è che il cliente vede sempre dove si trova:
          punti accumulati, punti spesi, soglie disponibili e cosa ottiene al prossimo step.
          Questo rende il programma immediato, e quindi usato davvero.
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Fidelity Card ristorante Risto Pilot</h3>
          <h4 class="font-normal text-sm mb-4">La carta fedeltà gestibila dalla tua applicazione per rivedere vecchi clienti e conquistarne di nuovi.</h4>
          <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/fidelity-card/fidelity-card-infografica-funzionamento-ristopilot.jpg">
          </div>
      </div>      

      <!-- SEZIONE: CONFIGURAZIONE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Fidelity Card ristorante: cosa puoi configurare (e come scegliere bene) 🎛️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Una <strong>carta fedeltà ristorante</strong> efficace è chiara: pochi parametri, ma scelti bene.
          In Risto Pilot puoi impostare le regole in base al tuo stile di locale e ai margini reali.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Fidelity Card ristorante: punti iniziali</strong> (un “benvenuto” che invoglia a iniziare subito).
          </li>
          <li>
            <strong>Fidelity card in app: punti per euro</strong> (quanto vale ogni spesa in termini di accumulo).
          </li>
          <li>
            <strong>Carta fedeltà ristorante: soglie premio</strong> (es. X punti = Y euro di sconto, oppure un omaggio).
          </li>
          <li>
            <strong>Fidelity Card ristorante: messaggi e notifiche</strong> (testi personalizzati per iscrizione e aggiornamento punti).
          </li>
          <li>
            <strong>Carta fedeltà ristorante: storico e trasparenza</strong> (saldo, delta, motivi di accredito: tutto tracciato).
          </li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Suggerimento pratico: se vuoi farla “partire” davvero, rendi il primo traguardo raggiungibile.
          Una soglia iniziale troppo alta spegne l’entusiasmo; una soglia troppo bassa rischia di diventare un costo.
          L’equilibrio giusto è quello che il cliente percepisce come <strong>premio concreto</strong> e tu come <strong>ritorno sostenibile</strong>.
        </p>
      </div>

      <!-- SEZIONE: INTEGRAZIONE CON MARKETING -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gestione clienti e marketing ristorante: perché la Fidelity Card funziona meglio quando è integrata 💌🎯
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La differenza non la fa “avere una tessera”, la fa avere un sistema unico dove
          <strong>clienti, consensi, punti e comunicazioni</strong> si parlano tra loro (vedi <a href="/gestione-clienti-e-marketing-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Clienti & Marketing">Gestione Clienti & Marketing</a>).
          Quando il cliente è già censito (es. da <a href="/gestione-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Prenotazioni">Gestione Prenotazioni</a>, campagne, coupon o fidelity), diventa più semplice creare azioni mirate e coerenti.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Esempio concreto: la <strong>Fidelity Card ristorante</strong> porta ritorni “naturali” (il cliente vuole arrivare al premio),
          mentre le campagne aiutano a riempire i momenti scarichi con comunicazioni pertinenti (solo verso chi ha autorizzato).
          Insieme, sono molto più forti di strumenti separati.
        </p>
      </div>

      <!-- SEZIONE: CONSENSI E BUONE PRATICHE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Carta fedeltà ristorante: dati e consenso marketing, in modo chiaro ✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La <strong>Fidelity card in app</strong> è potente perché collega punti e identità del clientee; lo stesso contatto può arrivare anche dagli <a href="/ordini-dai-clienti" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Ordini dai clienti">Ordini dai Clienti</a>.
          Proprio per questo è importante gestire i consensi in modo trasparente:
          comunicazioni promozionali solo a chi le ha autorizzate, e messaggi che restano utili (non invasivi).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In altre parole: fiducia prima di tutto. Un cliente che si fida si iscrive più volentieri,
          torna più volentieri e parla meglio del locale. E questo, nel lungo periodo, vale più di qualsiasi “promo aggressiva”.
        </p>
      </div>

      <!-- SEZIONE: IN SINTESI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Fidelity Card ristorante: in sintesi, cosa ottieni davvero 🏁
        </h2>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Più ritorni</strong>: i punti spingono il cliente a tornare e a “finire il percorso”.</li>
          <li><strong>Più ordine</strong>: clienti, contatti e storico diventano una base pulita e utilizzabile.</li>
          <li><strong>Più controllo</strong>: regole chiare, soglie configurabili, tracciamento e notifiche.</li>
          <li><strong>Più coerenza</strong>: la carta fedeltà lavora insieme a prenotazioni e marketing, senza dati dispersi.</li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Se vuoi una <strong>Fidelity Card ristorante</strong> che non resti “una bella idea”, ma diventi uno strumento pratico
          per far tornare i clienti, Risto Pilot è progettato per questo: semplice per il cliente, sostenibile per il ristoratore.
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
              La <strong>Fidelity Card</strong> rende al massimo quando è collegata ai tuoi flussi reali: contatti che entrano
              da prenotazioni e ordini, feedback che diventano reputazione, e dati che ti dicono cosa sta funzionando davvero.
              Così la fidelizzazione non è “un’idea carina”, ma un’abitudine semplice e misurabile. ⭐🎁
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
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
                  Segmenta i clienti, invia campagne mirate e abbina coupon e fidelity per far tornare le persone giuste, al momento giusto.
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
                📝
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Sondaggio Clienti
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Raccogli feedback post-servizio, premia con un coupon e trasforma i clienti soddisfatti in recensioni positive.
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
                  Ogni ordine dal tavolo diventa un contatto reale: perfetto per attivare punti, premi e comunicazioni successive.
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
                  Le prenotazioni portano nuovi contatti in agenda: da lì puoi attivare fidelity, coupon e follow-up in modo pulito e automatico.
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
                  Statistiche
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Misura cosa funziona: ritorni dei clienti, impatto dei premi, frequenza visite e risultati delle attività di marketing.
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Prova la Fidelity Card ristorante in app</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Testa la suite e scopri come può lavorare per te: fidelizzazione, dati ordinati e automazioni reali.
          <strong>Le versioni di test disponibili sono limitate</strong>: se vuoi bloccare la tua, muoviti ora 😉
        </p>
        <div class="mt-6">
          <a href="/richiedi-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Richiedi demo
          </a>
        </div>
      </div>

    </div>
  </section>

</div>

@endsection