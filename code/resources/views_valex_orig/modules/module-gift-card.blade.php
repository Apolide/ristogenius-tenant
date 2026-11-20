@extends('layouts.landing')

@section('title')
Gift card ristorante: incassi anticipati e clienti che tornano | Risto Pilot
@endsection

@section('meta_description')
Attiva le Gift Card per il tuo ristorante con Risto Pilot: vendi online o in cassa, incassa subito e porta nuovi clienti al tavolo. Gestione semplice del credito, utilizzo fluido in cassa e più prenotazioni nel tempo.
@endsection

@section('og_title')
Gift card ristorante: incassi anticipati e clienti che tornano | Risto Pilot
@endsection

@section('og_description')
Con le Gift Card Risto Pilot trasformi un regalo in una visita sicura al tuo ristorante. Vendita online o in cassa, credito sempre tracciato e più clienti predisposti_attach spendere e tornare.
@endsection

@section('meta_keywords')
gift card ristorante, buoni regalo ristorante, gift card ristoranti digitali, incassi anticipati ristorante, fidelizzazione clienti ristorante, software gift card ristorante, buoni regalo digitali ristoranti, gestione gift card ristorante, marketing ristorante, aumentare prenotazioni ristorante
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
      background-image: url('{{asset('assets/images/media/modules/pagina-gift-card-ristorante.jpg')}}');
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
                  Gift Card ristorante: incassi anticipati e più clienti che tornano
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Trasformi un regalo in una visita sicura al tuo locale
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Il cliente acquista la Gift Card online o in cassa, la regala in pochi secondi e chi la riceve la usa quando vuole. Tu incassi subito, tieni traccia del credito nel gestionale e aumenti le prenotazioni future. Risultato? Più flusso di cassa, più tavoli occupati e clienti già predisposti a spendere.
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

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Gift Card ristorante
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Aumenta le vendite e attrai nuovi clienti con la Gift Card elettronica per il tuo locale 🎁📲
        </h2>   

        <p class="mt-4 text-lg leading-8 text-gray-700">
          La <strong>Gift Card ristorante</strong> è una di quelle idee semplici che, quando sono fatte bene, diventano un
          motore di incassi e passaparola. 
          Non è “marketing astratto”: è un buono regalo che viaggia su <strong>WhatsApp</strong>... e diventa ancora più efficace se lo colleghi a <a href="/gestione-clienti-e-marketing-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Clienti & Marketing">Marketing automatico Clienti</a>.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Con RistoPilot crei una <strong>gift card elettronica</strong> che porta nuovi ospiti, anticipa cassa e ti aiuta
          a riempire il locale nei momenti giusti, senza impazzire tra screenshot, codici sparsi e “te lo giro quando lo trovo”.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
          <span class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 ring-1 ring-indigo-600/10">
            ✅ Invio automatico via WhatsApp
          </span>
          <span class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 ring-1 ring-indigo-600/10">
            ✅ Link al buono sempre disponibile
          </span>
          <span class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 ring-1 ring-indigo-600/10">
            ✅ Gestione e tracciamento dal gestionale
          </span>
        </div>
      </div>

      <!-- PERCHÉ FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gift Card ristorante: perché funziona davvero (anche quando non stai “facendo marketing”) 💡
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La <strong>Gift Card per ristorante</strong> ha un super potere: trasforma un’occasione (compleanno, anniversario,
          ringraziamento, regalo aziendale) in una visita reale nel tuo locale. E lo fa con un vantaggio pratico:
          <strong>l’incasso arriva prima</strong>, mentre la visita arriva dopo (e la parte fiscale rimane ordinata con <a href="/registratore-telematico" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Registratore Telematico">Registratore Telematico</a>).
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Incasso anticipato</strong>: la gift card viene acquistata oggi (online o in <a href="/comande-e-cassa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Comande e Cassa">cassa</a>), la consumazione avviene quando il cliente viene da te.</li>
          <li><strong>Nuovi clienti</strong>: spesso chi riceve il regalo è un ospite che non ti conosce ancora.</li>
          <li><strong>Passaparola “automatico”</strong>: chi regala la gift card sta già consigliando il tuo ristorante.</li>
          <li><strong>Meno frizioni</strong>: tutto digitale, tutto tracciato, nessuna gestione manuale di codici e messaggi.</li>
        </ul>
      </div>

      <!-- COME SI CREA E SI DIFFONDE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gift Card ristorante: come si crea e come si diffonde (link e QR code) 🔗📌
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La <strong>Gift Card ristorante</strong> nasce per essere condivisa nel modo più naturale possibile: un
          <strong>link</strong> o un <strong>QR code</strong>. Il cliente lo trova dove già ti sta cercando:
          sito, social, materiale stampato nel locale (tovagliette, vetrofanie, menu, cartellini al banco).
        </p>

        <div class="mt-10 rounded-2xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Gift Card ristorante: dove metterla per venderne di più 📣
          </h3>
          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li>Instagram bio + stories in evidenza (con “Regala una cena”).</li>
            <li>Sito del ristorante (header o footer + pagina dedicata).</li>
            <li>Google: link in scheda e post (quando fai comunicazioni).</li>
            <li>In sala: QR code su tavoli, cassa, menu e materiali cartacei.</li>
          </ul>
        </div>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Gift Card elettronica di Risto Pilot</h3>
          <h4 class="font-normal text-sm mb-4">La carta regalo elettronica potrà essere acquistata e pagata direttamente dai clienti: incasserai subito per ricevere successivamente nuovi clienti.</h4>
          <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/gift-card/gift-card-ristorante-infografica-flow-ristopilot.jpg">
          </div>
      </div> 

      <!-- ESPERIENZA CLIENTE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gift Card ristorante: cosa succede dopo l’acquisto (esperienza cliente) 📲✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Dopo l’acquisto, la <strong>gift card elettronica</strong> deve essere chiara e “a prova di distrazione”.
          Per questo RistoPilot invia automaticamente le comunicazioni fondamentali su WhatsApp:
          <strong>conferma</strong>, <strong>buono pronto</strong>, <strong>link sempre recuperabile</strong>.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div class="rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Gift Card ristorante: invio al mittente e al destinatario su WhatsApp 💬📩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              La persona che riceve il regalo ottiene un messaggio personalizzato con il <strong>buono digitale</strong>
              e un <strong>link</strong> per visualizzare tutti i dettagli: ristorante, valore, stato del buono e uso.
              Niente “me lo hai mandato?”: è già lì, pronto.
            </p>
          </div>

          <div class="rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Gift Card ristorante: invio anche al mittente su WhatsApp (chi compra) 🔁
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Anche il cliente che acquista riceve la stessa esperienza del destinatario: stesso messaggio WhatsApp, stesso link,
              stessa chiarezza. Così sa esattamente cosa ha regalato e può recuperare il buono se serve.
            </p>
          </div>
        </div>
      </div>

      <!-- UTILIZZO IN LOCALE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gift Card ristorante: come si usa nel locale (senza caos in cassa) 🍽️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Quando il destinatario arriva nel tuo ristorante, la <strong>Gift Card per ristorante</strong> deve essere
          facile da verificare e da chiudere correttamente. Nel gestionale RistoPilot la gift card è tracciata,
          con stato e dettagli, così sai sempre se è disponibile o già utilizzata.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Verifica rapida</strong>: trovi la gift card per codice o per contatto (nome/telefono).</li>
          <li><strong>Stato chiaro</strong>: “da usare”, “già usata”, oppure lista completa per controllo.</li>
          <li><strong>Gestione ordinata</strong>: al momento dell’utilizzo puoi chiudere/annullare la gift card in modo tracciato.</li>
        </ul>
      </div>

      <!-- PANNELLO RISTORATORE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gift Card ristorante: cosa vede il ristoratore nel gestionale (controllo totale) 🧩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Nel gestionale hai una sezione dedicata alle <strong>Gift Card ristorante</strong> con una logica semplice:
          trovare velocemente, capire lo stato, gestire l’uso senza ambiguità. È la differenza tra un sistema “carino”
          e uno davvero operativo.
        </p>

        <div class="mt-10 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Gift Card ristorante: strumenti pratici che userai ogni settimana 🧰
          </h3>

          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Ricerca</strong> per codice, telefono o nome (quando sei in servizio e hai poco tempo).</li>
            <li><strong>Filtri</strong> per vedere prima quelle “da usare”, oppure quelle già utilizzate.</li>
            <li><strong>Dettaglio completo</strong> con mittente, destinatario, stato e cronologia.</li>
            <li><strong>Azioni rapide</strong> per gestire l’utilizzo/annullamento quando il cliente si presenta.</li>
          </ul>
        </div>
      </div>

      <!-- COME METTERLA A TERRA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gift Card ristorante: come usarla per riempire giorni “scarichi” senza stress 📅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La <strong>Gift Card ristorante</strong> non è solo “regalo”. È anche un modo intelligente per creare abitudini di ritorno: chi riceve un buono spesso prenota in date specifiche (weekend, ricorrenze, periodi festivi) aumentando le prenotazioni future gestibili con la <a href="/gestione-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Prenotazioni">Gestione Prenotazioni</a>.
          E tu puoi promuoverla nei momenti in cui ti serve più domanda: prima delle feste, a fine mese, o quando vuoi aumentare prenotazioni in una fascia oraria meno piena (aiutati con <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche">Statistiche</a> - Report e grafici) per capire quali giorni e orari spingere).
        </p>

        <div class="mt-8 rounded-2xl border border-indigo-200 bg-indigo-50 p-6">
          <p class="text-base leading-7 text-gray-800">
            💡 Suggerimento pratico: promuovi la gift card con un messaggio semplice tipo
            <strong>“Regala una cena qui”</strong> e rendi il link sempre raggiungibile (bio social + sito + QR in cassa).
            Più è facile comprarla, più spesso viene scelta.
          </p>
        </div>
      </div>

      <!-- IN SINTESI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gift Card ristorante: in sintesi, cosa ottieni con RistoPilot ✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Se vuoi una <strong>Gift Card ristorante</strong> che non sia solo “un buono”, ma un vero strumento di crescita,
          qui la differenza la fa l’integrazione: messaggi automatici, link recuperabili, stati tracciati e gestione chiara.
          Risultato: <strong>più vendite</strong>, <strong>più nuovi clienti</strong> e <strong>meno caos operativo</strong>.
        </p>
      </div>

      <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
          <div>
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
              Moduli Correlati 🔗
            </h2>
            <p class="mt-3 text-base leading-7 text-gray-700">
              La <strong>Gift Card</strong> rende al massimo quando è collegata ai moduli che trasformano un credito in una visita reale:
              incasso, prenotazioni, ritorno clienti e analisi. In pratica: un flusso unico
              <strong>gift card → credito → visita → conto</strong>, senza passaggi manuali. 🎁✅
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/comande-e-cassa-ristorante" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                💳
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Comande e Cassa
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Riscatto semplice: applichi il credito Gift Card direttamente al conto e tieni tutto tracciato nel flusso di cassa, senza “giri” manuali.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/gestione-prenotazioni-ristorante" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📅
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Gestione Prenotazioni
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Trasforma il regalo in una visita certa: il cliente prenota in pochi secondi e tu riempi fasce orarie utili con conferme e reminder.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/gestione-clienti-e-marketing-ristorante" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🎯
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Gestione Clienti &amp; Marketing
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Aumenti redemption e ritorni: campagne, coupon e comunicazioni mirate per far utilizzare la Gift Card e far tornare il cliente.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/statistiche" class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📈
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Statistiche (Report e grafici)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Controllo immediato: venduto vs riscattato, utilizzi, fasce più efficaci e impatto su prenotazioni e ritorni.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </span>
              </span>
            </a>
          </div>
        </div>
      </div>



      <!-- CTA -->
      <div class="mx-auto pb-6 mt-10 max-w-3xl text-center sm:mt-20">
        <h3 class="text-xl font-semibold text-gray-900">✅ Prova la Gift Card elettronica in demo</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Vuoi vedere dal vivo come si crea, come si invia su WhatsApp e come si gestisce in cassa?
          Testa la suite: le versioni di prova disponibili sono limitate.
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
          Porta nel tuo ristorante un regalo che fa felici i clienti… e mette ordine anche nel tuo lavoro. 🎁
        </p>
      </div>

    </div>
  </section>


</div>

@endsection