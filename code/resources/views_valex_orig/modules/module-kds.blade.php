@extends('layouts.landing')

@section('title')
KDS ristorante: ordini in cucina su schermo, sotto controllo | Risto Pilot
@endsection

@section('meta_description')
Digitalizza la cucina con il KDS Risto Pilot: le comande arrivano live su schermo, con priorità chiare e meno errori. Miglior servizio e comunicazione sala-cucina con meno tempi di attesa.
@endsection

@section('og_title')
KDS ristorante: ordini in cucina su schermo, sotto controllo | Risto Pilot
@endsection

@section('og_description')
Digitalizza la cucina con il KDS Risto Pilot: le comande arrivano live su schermo, con priorità chiare e meno errori. Miglior servizio e comunicazione sala-cucina con meno tempi di attesa.
@endsection

@section('meta_keywords')
kds ristorante, kds per ristoranti, kitchen display system ristorante, monitor cucina ristorante, schermo comande cucina, display cucina ordini, software kds ristorante, comande digitali cucina, gestione ordini cucina ristorante, migliorare comunicazione sala cucina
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
      background-image: url('{{asset('assets/images/media/modules/pagina-kds-ristoranti.jpg')}}');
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
                  KDS ristorante: comande in tempo reale, reparti più coordinati
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni uscita diventa una lavorazione tracciata su cucina, pizzeria e bar
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Le comande dei camerieri (e gli ordini dei clienti) arrivano subito sul KDS, avanzano per stati fino al “pronto” e restano sincronizzate con sala e cassa. Risultato? Meno errori, meno urla in pass e servizio più veloce.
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
                  Kds
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          KDS per ristoranti
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Come inviare le comande in tempo reale ai reparti del ristorante (cucina, pizzeria, bar) con Risto Pilot 🍽️⚡
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Se oggi le comande “si perdono” tra carta, urla in pass e corse avanti e indietro, c’è un modo più semplice:
          un <strong>KDS display per ristorante</strong> (Kitchen Display System) che riceve le uscite in tempo reale e le
          organizza per stato di lavorazione.
        </p>
        <p class="mt-4 text-lg leading-8 text-gray-700">
          Con <strong>KDS reparti ristoranti</strong> di Risto Pilot, cucina e sala si parlano meglio: i reparti vedono cosa
          fare, quando farlo e cosa è già pronto. E tu hai più controllo, meno confusione e un servizio più fluido. ✅
        </p>
      </div>

      <!-- SEZIONE: COS'È UN KDS -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS per ristoranti: cos’è un Kitchen Display System (spiegato senza giri di parole) 👨‍🍳🖥️
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Un KDS è uno <strong>schermo in reparto</strong> che riceve gli ordini dal gestionale (comande dei camerieri e, se abilitati, anche gli <a href="/ordini-dai-clienti" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Ordini dai clienti">Ordini dai Clienti</a>) e li mostra in modo chiaro, aggiornato e “operativo”.
        </p>
        <p class="mt-4 text-base leading-7 text-gray-700">
          In pratica sostituisce (o affianca) i biglietti cartacei: niente calligrafie da decifrare, niente fogli persi,
          meno dimenticanze. Il reparto vede le richieste, le prende in carico e le porta avanti fino al “pronto”.
        </p>
        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Ordine e priorità</strong>: le uscite non si accavallano “a voce”.</li>
          <li><strong>Meno errori</strong>: ingredienti, note e variazioni restano tracciate.</li>
          <li><strong>Tempi più controllati</strong>: sai dove si crea coda e cosa rallenta il servizio (e lo misuri nelle <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche e Report">Statistiche e report</a>).</li>
        </ul>
      </div>

      <!-- SEZIONE: COME FUNZIONA IN RISTOPILOT -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Kds per reparti ristorante: come funziona il flusso comande → produzione (in Risto Pilot) 🔁
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Il flusso è lineare, e soprattutto ripetibile (che è ciò che rende un servizio “solido” anche nelle serate piene):
          il cameriere inserisce la comanda, decide quando inviare l’uscita, e il reparto la riceve immediatamente nel KDS.
          Nelle serate di picco (o con <a href="/takeaway" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Takeaway">Takeaway</a> attivo) il KDS ti aiuta a tenere la produzione in ordine.
        </p>
        <ol class="mt-6 list-decimal space-y-2 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Inserisci i piatti in comanda</strong> (anche per uscite diverse: 1ª, 2ª, ecc.).
          </li>
          <li>
            <strong>Invii l’uscita al reparto</strong> quando vuoi far partire la preparazione (non “a caso”, ma con metodo).
          </li>
          <li>
            <strong>Il reparto vede la richiesta sul KDS</strong> e la porta avanti con stati di lavorazione chiari.
          </li>
          <li>
            <strong>Sala e cassa restano allineate</strong> perché lo stato della preparazione è condiviso in tempo reale... la sala vede lo stato e si coordina meglio anche dalla <a href="/gestione-tavoli-sale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Tavoli e Sale">Gestione Tavoli e Sale</a>.
          </li>
        </ol>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Se abiliti anche gli <strong>ordini dei clienti al tavolo</strong>, il concetto non cambia: l’ordine entra nel gestionale
          e raggiunge gli stessi reparti. Risultato: meno passaggi manuali e meno “doppie trascrizioni”. 📲
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Kitchen Display System per il tuo ristorante</h3>
          <h4 class="font-normal text-sm mb-4">Comande e ordini dei clienti arrivano direttamente al reparto produttivo (le comande dei camerieri e gli ordini dei clienti arrivano dal flusso di <a href="/comande-e-cassa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Comande e Cassa">Comande e Cassa</a> e finiscono subito sul KDS.), snellendo la gestione e riducendo sprechi di tempo per il personale</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/kds-ristorante/kds-ristorante-ristopilot-infografica.jpg">
          </div>
      </div> 

      <!-- SEZIONE: STATI KDS -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Kds display per ristorante: stati di lavorazione chiari (da “Da fare” a “Servito”) ✅⏱️
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Il KDS rende visibile a colpo d’occhio cosa sta succedendo in reparto. Niente interpretazioni: ogni piatto è in uno
          stato preciso e avanzabile con un’azione semplice.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">Da Fare</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              Qui arriva ciò che è appena entrato in produzione. È la “coda” pulita del reparto: chi prende in carico sa cosa partire.
            </p>
          </div>
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">In Preparazione</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              Quando un piatto è in lavorazione, lo stato lo rende evidente. La sala capisce che non è fermo: è “in corso”.
            </p>
          </div>
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">Pronto</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              Quando è pronto, non servono urlate: la sala vede che può passare. E il pass diventa più ordinato.
            </p>
          </div>
          <div class="rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900">Servito</h3>
            <p class="mt-2 text-base leading-7 text-gray-700">
              Chiudi il ciclo: ciò che è stato consegnato non resta “appeso”. Meno caos, più pulizia operativa.
            </p>
          </div>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Questo approccio non è solo comodo: è un modo concreto per <strong>ridurre errori</strong>, migliorare comunicazione
          tra sala e produzione e aumentare la scorrevolezza del servizio. 🎯
        </p>
      </div>
      
      <!-- SEZIONE: REPARTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Kds reparti ristoranti: un KDS per cucina, pizzeria e bar (ognuno vede ciò che deve fare) 🍕🍸
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Nei locali con più reparti, il rischio è sempre lo stesso: “tutto arriva a tutti” e nessuno sa cosa è davvero suo.
          Con Risto Pilot puoi avere <strong>KDS per reparti ristorante</strong> separati: ogni reparto riceve le sue uscite,
          con contesto (tavolo/sala) e tempi.
        </p>
        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Cucina</strong>: primi, secondi, contorni, ecc.</li>
          <li><strong>Pizzeria</strong>: flusso dedicato, senza “mescolare” le priorità della cucina.</li>
          <li><strong>Bar</strong>: bevande e preparazioni veloci, con visibilità immediata.</li>
        </ul>
      </div>

      <!-- SEZIONE: BENEFICI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          KDS per ristoranti: vantaggi pratici che si sentono già nelle prime settimane 🚀
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Il punto non è “avere lo schermo”. Il punto è far lavorare meglio sala e produzione con un flusso unico.
          E i benefici sono molto concreti:
        </p>
        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Meno errori e ripetizioni</strong>: niente comande riscritte, niente “mi era sembrato...”</li>
          <li><strong>Servizio più veloce</strong>: meno passaggi manuali e meno attese inutili.</li>
          <li><strong>Coordinamento reale</strong>: la sala vede lo stato e gestisce meglio tempi e comunicazione col cliente.</li>
          <li><strong>Più controllo</strong>: tempi e stati aiutano a capire dove si crea collo di bottiglia.</li>
          <li><strong>Reparti più sereni</strong>: meno caos = più qualità e più consistenza del servizio.</li>
        </ul>
      </div>

      <!-- SEZIONE: KDS + STAMPANTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Kds display per ristorante: KDS o stampanti? La scelta intelligente è “dipende” (e spesso è “insieme”) 🖨️🖥️
        </h2>
        <p class="mt-4 text-base leading-7 text-gray-700">
          In alcuni reparti, una stampante può essere ancora utile (ad esempio per ritmi, abitudini o layout).
          In altri, il KDS è una svolta perché rende visibile tutto e riduce il rumore operativo.
        </p>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Il punto forte è la flessibilità: puoi impostare un flusso più “digital” dove serve velocità e tracciabilità,
          e mantenere supporti di stampa dove sono davvero utili. Così non imponi un cambio drastico: lo governi. ✅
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
              Il <strong>KDS</strong> dà il meglio quando è collegato ai punti di ingresso degli ordini:
              comande dei camerieri, ordini dei clienti e takeaway. Così la produzione lavora su un flusso unico,
              sempre aggiornato e senza “passaggi a voce”. 🍳⚡
            </p>
          </div>

          <!-- 3 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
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
                  Le uscite partono dalle comande e diventano produzione: tutto tracciato, sincronizzato e pronto anche per la chiusura in cassa.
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
                  Gli ordini dal tavolo entrano nel flusso come una comanda: arrivano al reparto giusto senza intermediari e senza errori di trascrizione.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/takeaway"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🛍️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Takeaway
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Ordini da casa → produzione e stampa/KDS: gestisci tempi, priorità e preparazione senza perdere il controllo del flusso.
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Vuoi vedere il KDS in azione nel tuo flusso reale?</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Ti facciamo vedere come le comande arrivano ai reparti, come si avanzano gli stati e come sala e produzione restano sincronizzate.
        </p>
        <p class="mt-4 text-base leading-7 text-gray-700">
          <strong>Consiglio spassionato:</strong> prova la suite adesso. Le versioni di test disponibili sono limitate e vengono assegnate in ordine di richiesta. ⏳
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