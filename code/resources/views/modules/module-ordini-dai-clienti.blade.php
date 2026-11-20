@extends('layouts.landing')

@section('title')
Ordini clienti ristorante: self order QR code, meno errori | Risto Pilot
@endsection

@section('meta_description')
Fai ordinare i clienti in autonomia dal tavolo: meno attese, meno errori e servizio più fluido. Con Risto Pilot hai ordini integrati con cucina e cassa, anche con sala affollata.
@endsection

@section('og_title')
Ordini clienti ristorante: self order QR code, meno errori | Risto Pilot
@endsection

@section('og_description')
Fai ordinare i clienti in autonomia dal tavolo: meno attese, meno errori e servizio più fluido. Con Risto Pilot hai ordini integrati con cucina e cassa, anche con sala affollata.
@endsection

@section('meta_keywords')
ordini dai clienti, ordini clienti ristorante, ordini dal tavolo ristorante, self ordering ristorante, self order ristorante, qr code ordini ristorante, app ordini dal tavolo ristorante, software self order ristorante, menu digitale qr code ristorante, ordini integrati cucina e cassa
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
      background-image: url('{{asset('assets/images/media/modules/pagina-ordine-dai-clienti.jpg')}}');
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
                  Ordini dai Clienti al tavolo: meno attese, più ritmo in sala
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni QR Code ai tavoli diventa una comanda reale dentro il tuo gestionale
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Il cliente ordina in autonomia dal menù digitale, conferma via WhatsApp e l’ordine entra subito in produzione, su <a href="/kds" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a> o Stampanti WiFi, e in cassa, dentro <a href="/comande-e-cassa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Comande e Cassa">Comande e Cassa</a>, senza canali paralleli. Risultato? Meno giri a vuoto, meno errori e servizio più scorrevole.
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
                  Ordini Clienti
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Ordini dai Clienti al tavolo del ristorante
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Abilita l’ordine autonomo dei clienti via QR Code e invia tutto in produzione e in cassa 📲🍽️
        </h2>
        
        <p class="mt-4 text-lg leading-8 text-gray-700">
          Quando il locale gira, il collo di bottiglia è quasi sempre lo stesso: non la cucina, ma l’attesa.
          Attesa per ordinare, per aggiungere “solo una cosa”, per richiamare il cameriere, per far arrivare la comanda al reparto giusto.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Con gli <strong>Ordini Clienti al tavolo ristorante</strong> di Risto Pilot, il cliente inquadra un QR Code,
          sfoglia il <strong>menù digitale</strong>, ordina in autonomia e l’ordine entra nel tuo flusso operativo
          <strong>come una comanda</strong>: reparti produttivi e cassa lo ricevono in modo ordinato.
          Risultato? <strong>Meno attese</strong>, <strong>meno errori</strong>, <strong>più ritmo</strong>. ✅
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Ordini dai Clienti al tavolo del ristorante: il cliente ordina quando è pronto, senza rincorrere la sala</li>
          <li>✅ Ordini Clienti ristorante in autonomia: l’ordine entra nelle comande e segue lo stesso flusso</li>
          <li>✅ Ordini dai Clienti in app: invio ai reparti produttivi (<a href="/kds" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS, monitor in cucina per ricezione comande">KDS</a> con monitor in cucina e/o stampanti WiFi, a tua scelta)</li>
          <li>✅ Ordini Clienti al tavolo ristorante: verifica ordine via WhatsApp per ridurre ordini “fake”</li>
        </ul>
      </div>

      
      <!-- PERCHÉ ATTIVARLO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Ordini dai Clienti al tavolo: perché conviene (anche se hai già una sala efficiente) 🚀
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          L’obiettivo non è “sostituire il cameriere”. L’obiettivo è togliere attrito dalle micro-azioni ripetitive:
          portare il menù, aspettare che tutti decidano, tornare per aggiunte, trascrivere, ricontrollare, reinviare.
          Con l’ordine autonomo, il personale può comunque continuare a prendere le comande ma avrà  più tempo per fare la parte che conta davvero: <strong>accoglienza, consigli, servizio</strong>. 🙂
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <ul class="list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Meno tempi morti</strong>: il cliente ordina quando vuole, o fà aggiunte alla comanda in corso, soprattutto nei momenti di picco.</li>
            <li><strong>Meno incomprensioni</strong>: l’ordine è inserito dal cliente, con note e quantità chiare.</li>
            <li><strong>Flusso unico</strong>: non crei un “canale parallelo” da gestire a parte rispetto alle comande: è una comanda.</li>
          </ul>
        </div>
      </div>

      
      <!-- COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Ordini Clienti ristorante in autonomia: come funziona, passo dopo passo 📌
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Risto Pilot ti permette di attivare gli <strong>Ordini Clienti al tavolo ristorante</strong> per una sala specifica.
          Così puoi decidere dove ha senso usarli (ad esempio una sala interna, un dehor, una zona eventi) e dove preferisci lavorare in modo tradizionale.
        </p>

        <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>
            <strong>Abiliti gli Ordini Clienti al tavolo</strong> per la sala desiderata.
          </li>
          <li>
            <strong>Posizioni i QR Code</strong> sui <a href="/gestione-tavoli-sale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Tavoli e Sale">tavoli</a> della sala (uno per tavolo).
          </li>
          <li>
            Il cliente <strong>inquadra il QR Code</strong>, apre il <strong>menù digitale</strong> associato e seleziona i prodotti.
          </li>
          <li>
            L’ordine funziona come una comanda: il cliente può aggiungere quantità, note e confermare quando è pronto.
          </li>
          <li>
            Alla conferma dell'ordine da parte del cliente, l’ordine diventa “reale” e tracciabile.
          </li>
          <li>
            A quel punto l’ordine entra nel flusso del ristorante e può essere inviato <strong>in produzione</strong> e <strong>in cassa</strong>.
          </li>
        </ol>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Ordini Clienti in app: la cosa importante è che non cambia il tuo modo di lavorare
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Se oggi gestisci comande, uscite e conto tavolo, continuerai a farlo allo stesso modo:
            semplicemente alcuni ordini arrivano già “compilati” dal cliente, pronti per entrare nel servizio; quando chiudi il conto puoi gestire anche la parte fiscale con il <a href="/registratore-telematico" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Registratore Telematico">Registratore Telematico</a>.
          </p>
        </div>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Ordine dai Clienti del Ristorante</h3>
          <h4 class="font-normal text-sm mb-4">Abilita i qr code dai tavoli per integrare le comande con gli ordini direttametne dai clienti in sala.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/ordine-dai-clienti/ordine-dai-clienti-del-ristorante-flow-ristopilot-infografica.jpg">
          </div>
      </div>
      
      <!-- VERIFICA ORDINE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Ordini Clienti al tavolo ristorante: verifica WhatsApp e tracciabilità (per ridurre ordini non autentici) ✅📩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Un dubbio tipico è: “E se qualcuno manda ordini a caso?”.
          Per questo, al momento della conferma, il cliente inserisce un numero di telefono e riceve un messaggio WhatsApp.
          È un passaggio semplice, ma utile: ti aiuta a collegare l’ordine a un contatto reale e a dare più affidabilità al flusso (utile anche per <a href="/gestione-clienti-e-marketing-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Clienti & Marketing">Gestione Clienti & Marketing</a>).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In più, quando un ordine è tracciabile, diventa più facile gestire richieste e modifiche senza caos:
          <strong>sai chi è il cliente, su che tavolo è seduto e qual è lo stato della richiesta</strong>.
        </p>
      </div>

      
      <!-- PRODUZIONE: KDS / STAMPANTI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Ordini Clienti al tavolo del ristorante: invio ai reparti produttivi con KDS o stampanti WiFi (a scelta) 🔥🖨️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Quando l’ordine arriva, deve “atterrare” nel punto giusto: cucina, pizzeria, bar.
          Qui hai due modalità, e puoi anche combinarle: <strong>KDS</strong> (schermo di produzione) oppure <strong>stampanti WiFi</strong> per reparto.
          La scelta dipende da come preferisci lavorare e da quanto vuoi digitalizzare.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Ordini Clienti al tavolo ristorante: cos’è il KDS e perché aiuta davvero 📺👨‍🍳
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Il <strong>KDS (Kitchen Display System)</strong> è un sistema che mostra ai reparti le comande in modo chiaro e aggiornato:
              ogni reparto vede <strong>solo ciò che deve preparare</strong> (con note, quantità e ordine delle uscite),
              senza foglietti persi o passaggi “a voce”.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              Il vantaggio pratico è immediato: meno errori, meno rifacimenti, più controllo sui tempi.
              E quando il reparto aggiorna lo stato (in lavorazione, pronto, completato), la comunicazione con la sala diventa più pulita.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Ordini Clienti in app: stampanti WiFi per reparti e cassa (se preferisci la carta) 📶🧾
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Se vuoi, ogni reparto produttivo può avere la sua <strong>stampante WiFi</strong> collegata a Risto Pilot:
              quando l’ordine viene inviato, la comanda può essere stampata automaticamente <strong>solo sul reparto corretto</strong>
              (cucina, pizzeria, bar), con note e quantità. È comodo quando il team è abituato al cartaceo o vuoi un doppio controllo.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              Anche la <strong>cassa</strong> può avere la sua stampante principale: utile per scontrini, fatture e <strong>stampa pre-conto</strong>.
              Così gli ordini che entrano in comanda arrivano “preparati” anche al momento di chiudere il conto.
            </p>
          </div>
        </div>
      </div>

      <!-- MODULI CORRELATI -->
      <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
          <div>
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
              Moduli Correlati 🔗
            </h2>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Gli <strong>Ordini dai Clienti</strong> funzionano al massimo quando sono collegati alla produzione, alla cassa e
              ai flussi “fuori sala” (anche per il <a href="/takeaway" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Takeaway, Ordini da Asporto o Consegna a domicilio">Takeaway</a>). E se vuoi trasformare un ordine in un ritorno, la fidelizzazione completa il cerchio. 🙂
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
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
                  L’ordine del cliente arriva subito al reparto giusto, con stati chiari e meno errori di passaggio.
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
                  Gli ordini entrano nel flusso del locale: comande, conto, pre-conto e pagamenti senza “ricopiare” nulla.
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
                  Se gestisci anche asporto e consegne, mantieni lo stesso flusso: ordine → produzione → cassa → Ritiro in sede / Consegna con rider.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/fidelity-card"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🎁
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Fidelity Card
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Trasformi ordini e visite in punti e premi: più ritorni, più passaparola, senza dover “inseguire” i clienti.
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
      
      <!-- QUANDO HA SENSO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Ordini Clienti al tavolo ristorante: quando ha senso attivarli (e come farli funzionare bene) 🎯
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Gli ordini autonomi danno il meglio quando vuoi velocizzare i momenti ripetitivi del servizio.
          Per farli funzionare bene bastano poche regole pratiche: QR Code ben visibili in <a href="/gestione-tavoli-sale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Tavoli e Sale ristorante">tavoli e sale</a> attive, menù digitale ordinato,
          e una gestione chiara dei reparti (KDS con display in cucina o stampa per le comande).
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Picchi di affluenza</strong>: riduci l’attesa tra “sedersi” e “ordinare”.</li>
          <li><strong>Dehor o terrazze</strong>: più autonomia ai tavoli, meno giri a vuoto.</li>
          <li><strong>Sale eventi</strong>: flusso ordinato e meno confusione sulle richieste.</li>
          <li><strong>Team ridotto</strong>: liberi tempo per accoglienza e gestione del servizio.</li>
        </ul>
      </div>

      <!-- CTA -->
      <div class="mx-auto pb-6 mt-16 max-w-3xl text-center sm:mt-20">
        <h3 class="text-xl font-semibold text-gray-900">
          Ordini Clienti al tavolo del ristorante: provali dal vivo (test limitati) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Vuoi vedere in demo l’attivazione per sala, il QR Code al tavolo, la verifica WhatsApp e l’invio ai reparti (KDS o stampa)?
          <strong>Testa subito la suite</strong>: le versioni di test disponibili sono limitate.
        </p>

        <div class="mt-6">
          <a href="/richiedi-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Richiedi demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Meno attese, più controllo, e un servizio che scorre meglio. 🍽️😄
        </p>
      </div>

    </div>
  </section>

</div>

@endsection