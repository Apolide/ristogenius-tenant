@extends('layouts.landing')

@section('title')
Lista spesa ristorante: organizza acquisti e riduci sprechi | Ristora.app
@endsection

@section('meta_description')
Crea e gestisci la lista spesa del ristorante in modo ordinato e condiviso. Con Ristora.app eviti dimenticanze, riduci sprechi e tieni sotto controllo gli acquisti, migliorando organizzazione e lavoro in cucina.
@endsection

@section('og_title')
Lista spesa ristorante: organizza acquisti e riduci sprechi | Ristora.app
@endsection

@section('og_description')
Crea e gestisci la lista spesa del ristorante in modo ordinato e condiviso. Con Ristora.app eviti dimenticanze, riduci sprechi e tieni sotto controllo gli acquisti, migliorando organizzazione e lavoro in cucina.
@endsection

@section('meta_keywords')
lista spesa ristorante, lista spesa ristorante digitale, gestione lista spesa ristorante, software lista spesa ristorante, app lista spesa ristorante, gestione acquisti ristorante, organizzazione spesa ristorante, ridurre sprechi ristorante, controllo acquisti cucina ristorante, approvvigionamenti ristorante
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
      background-image: url('{{asset('assets/images/media/modules/pagina-lista-spesa.jpg')}}');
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
                  Lista Spesa ristorante: ordini fornitori più veloci, zero dimenticanze
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni prodotto finisce nel carrello e diventa un ordine chiaro e tracciato
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
              Cerchi, aggiungi e invii: l’ordine si divide automaticamente per fornitore e arriva via WhatsApp ed email con link e PDF.
              Risultato? <strong>Meno caos negli acquisti, meno sprechi e magazzino più sotto controllo.</strong>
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
                  Lista Spesa
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Lista spesa ristorante automatica
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Scopri come fare ordini ai fornitori, confrontare i prezzi e fare acquisti intelligenti con Ristora.app 🛒📦
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          La spesa del ristorante non è “solo comprare”: è evitare rotture di stock, limitare sprechi, ricordarsi tutto e non perdere ore tra chiamate,
          messaggi e listini sparsi.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Con la <strong>Gestione Lista Spesa ristorante</strong> di Ristora.app lavori in stile marketplace: cerchi i prodotti, li aggiungi al carrello,
          modifichi quantità in un attimo e poi <strong>generi automaticamente gli ordini suddivisi per fornitore</strong>.
          Ogni fornitore riceve il suo ordine in modo chiaro e tracciabile, e tu hai sempre lo storico sotto controllo (utile anche in <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche">statistiche e report</a>).
          Risultato? Più controllo, meno dimenticanze, meno errori. ✅
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Lista Spesa ristorante innovativa: prodotti da più fornitori in un’unica interfaccia</li>
          <li>✅ Gestione Ordini Fornitori ristorante innovativa: carrello unico → ordini separati per fornitore in automatico</li>
          <li>✅ Lista Spesa ristorante automatica: invio ordine rapido e tracciabile (con stati e aggiornamenti)</li>
          <li>✅ Ordini Fornitori Ristorante: prezzi, IVA, unità di misura e quantità minima ordinabile sempre visibili</li>
        </ul>
      </div>

      <!-- PERCHÉ È UTILE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Lista Spesa ristorante innovativa: perché cambia davvero il modo di acquistare 🍽️➡️📦
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Quando la spesa è gestita “a pezzi” (fogli, WhatsApp, chiamate, note vocali e listini diversi), succedono sempre le stesse cose:
          ci si dimentica qualcosa, si compra troppo di altro, si perde tempo e si fatica a ricostruire cosa è stato ordinato e quando.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Una <strong>Lista spesa ristorante automatica</strong> non serve a fare magia: serve a rendere il processo ripetibile e controllabile.
          Vedi i prodotti, li metti nel carrello, confermi e hai ordini puliti e tracciati.
          Il beneficio è concreto: meno stress operativo e più decisioni basate su dati (non su memoria). 😄
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Gestione Ordini Fornitori ristorante: meno sprechi e meno rotture di stock ✅
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Nella ristorazione, “mancare un ingrediente” è un costo nascosto enorme. E “comprare troppo” spesso significa spreco.
            Un flusso digitale di acquisto e controllo aiuta a prevenire overstock e stockout perché rende chiaro cosa stai ordinando (e puoi far emergere pattern con <a href="/assistente-ai-gestione-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Assistente AI">Assistente AI</a>),
            in che quantità e da chi, con più facilità di revisione e correzione prima dell’invio. 📉
          </p>
        </div>
      </div>

      
      <!-- QUALI PRODOTTI PUOI ORDINARE (NUOVO BLOCCO UNITO) -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Lista spesa ristorante innovativa: quali prodotti puoi ordinare (dipende dai tuoi fornitori) 🧾🚚
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Una domanda naturale è: “Ok, ma <strong>quali prodotti vedrò</strong> nella lista della spesa?”.
          La risposta è molto concreta: vedrai i prodotti dei <strong>fornitori che hai configurato</strong> e che <strong>possono consegnare nella tua zona</strong>,
          nei <strong>giorni di consegna</strong> che hai definito con loro.
          In pratica, la lista non è un catalogo generico: è la tua <strong>spesa reale</strong>, costruita sui tuoi accordi e sulle tue consegne.
        </p>

        <div class="mt-8 p-6">

          <div class="mx-auto mt-10 max-w-4xl sm:mt-16">

                    <div class="flex flex-col md:flex-row md:items-center md:gap-8">


                        <!-- Testo -->
                        <div class="md:w-6/12">

                        <h3 class="text-lg font-semibold text-gray-900">
                          Gestione Ordini Fornitori ristorante: configuri aree e giorni di consegna (per avere tempi certi) 📅✅
                        </h3>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                              Puoi inserire nel sistema le configurazioni dei tuoi fornitori: <strong>aree servite</strong> (regione/provincia o zone)
                              e <strong>giorni di consegna</strong>. Così quando fai la spesa sai già “chi consegna dove e quando”, e soprattutto puoi organizzarti
                              per ricevere merce in tempi prevedibili.
                            </p>

                            <p class="mt-6 text-base leading-7 text-gray-700">
                              In più, puoi definire anche una regola fondamentale per lavorare bene: <strong>entro quando inviare l’ordine</strong> per ricevere la consegna
                              nei tempi concordati (puoi anche inserire un <a href="/calendario-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Calendario">promemoria nel Calendario</a> per te o per i tuoi dipendenti). È quel dettaglio che evita urgenze, telefonate e “mi serve subito” all’ultimo minuto.
                            </p>
                        </div>

                        <!-- Immagine -->
                        <div class="md:w-6/12 flex-none flex flex-col items-center">
                            <!-- Didascalia -->
                            <p class="mb-3 text-sm text-gray-500 text-center">
                                Messaggio WhatsApp al cliente dopo il servizio per richiesta Sondaggio
                            </p>

                            <!-- Immagine -->
                            <img
                                src="assets/images/media/modules/lista-spesa/ristopilot-calendario-tempi-ordini-consegne-fornitori-lista-spesa.jpg"
                                alt="WhatsApp automatico richiesta sondaggio al cliente Ristora.app"
                                class="w-80 max-w-sm h-auto object-contain"
                            />

                        </div>

                    </div>
                </div>

        </div>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Lista spesa ristorante automatica: importi il listino prezzi del fornitore (CSV o Excel) e lo aggiorni facilmente 📥📊
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            I prodotti ordinabili derivano dai <strong>listini digitali</strong> dei tuoi fornitori.
            Se il fornitore ti fornisce un listino in formato <strong>CSV o Excel</strong>, puoi caricarlo nel sistema e rendere subito disponibili
            articoli, unità di misura, quantità minime e prezzi.
          </p>
          <p class="mt-4 text-base leading-7 text-gray-700">
            Il vantaggio per il ristoratore è enorme: <strong>niente ricopiature</strong> e niente listini “sparsi”.
            Quando un listino cambia, lo aggiorni in modo rapido e la tua lista della spesa resta allineata alla realtà.
            Risultato? Più precisione negli acquisti e meno errori di prezzo o quantità. ✅
          </p>
        </div>





        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Gestione Lista Spesa ristorante: perché questa configurazione conviene anche a te 🍽️
          </h3>
          <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Ordini solo ciò che è davvero consegnabile</strong> nella tua zona, nei giorni giusti.</li>
            <li><strong>Hai tempi certi</strong> perché sai entro quando inviare l’ordine per ricevere la consegna.</li>
            <li><strong>Vedi prezzi e condizioni in modo ordinato</strong>, senza aprire mille file o chat.</li>
            <li><strong>Riduci errori e dimenticanze</strong>: la spesa diventa un flusso ripetibile, non una corsa.</li>
          </ul>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In sintesi: la <strong>Lista Spesa innovativa per Ristorante e Fornitore</strong> funziona bene perché si basa sui tuoi fornitori reali,
          con le loro regole di consegna e i loro listini aggiornabili. È il modo più semplice per avere una spesa “da marketplace”,
          ma con logica e controllo da ristoratore.
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Gestione Ordini ai Fornitori con Lista Spesa Ristora.app</h3>
          <h4 class="font-normal text-sm mb-4">Permetti acquisti al tuo personale per reperire velocemente i prodotti mancanti, informa automaticamente i fornitori per non trovarti mai senza il prodotto per il tuo ristorante</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/lista-spesa/lista-della-spesa-ristorante-ristopilot-infografica.jpg">
          </div>
      </div>
      
      <!-- COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gestione Lista Spesa ristorante: come funziona in pratica (carrello e invio ordini) 🛒⚙️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La sezione <strong>Magazzino &gt; Spesa</strong> è pensata per fare una cosa semplice: costruire la lista della spesa e trasformarla in ordini inviabili,
          senza perdere tempo a ricopiare prodotti o a “spacchettare” manualmente gli acquisti per ogni fornitore.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Lista Spesa ristorante automatica: cerca prodotti per nome o fornitore 🔎
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Visualizzi una lista paginata di prodotti dai listini dei fornitori e puoi filtrare per <strong>nome prodotto</strong> o <strong>fornitore</strong>.
              Vedi solo i prodotti <strong>consegnabili nella tua zona</strong>, così eviti perdite di tempo con articoli non disponibili per la tua area.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Lista Spesa innovativa per Ristorante e Fornitore: tutte le info utili “in chiaro” 🧾
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Per ogni prodotto trovi i dati che servono davvero quando stai ordinando: <strong>nome prodotto</strong>, <strong>nome fornitore</strong>,
              <strong>prezzo</strong>, <strong>IVA</strong>, <strong>quantità minima ordinabile</strong> e <strong>unità di misura</strong>.
              Questo rende semplice confrontare scelte e capire subito se un articolo “ha senso” per la tua spesa.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Gestione Lista Spesa ristorante: aggiungi al carrello con un click 🛒
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Accanto a ogni prodotto hai l’icona carrello: clicchi e il prodotto entra nella lista della spesa.
              Il carrello è sempre accessibile (icona in alto a destra), così puoi controllare velocemente cosa hai già inserito.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Gestione Ordini Fornitori ristorante: modifica quantità o rimuovi prodotti in pochi secondi ✍️
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Dentro il carrello puoi <strong>editare le quantità</strong> o <strong>rimuovere</strong> i prodotti senza complicazioni.
              È la parte che fa risparmiare tempo sul serio: prima di inviare, sistemi tutto con calma e mandi un ordine pulito.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Ordini Fornitori Ristorante automatico: invio ordine e suddivisione automatica per fornitore 🚚✅
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Quando premi <strong>Invia Ordine</strong>, la lista della spesa viene trasformata in <strong>ordini separati per fornitore</strong>.
              Tu lavori con un carrello unico, ma ogni grossista riceve l’ordine di sua competenza: più chiarezza per tutti, meno errori e meno rimpalli.
            </p>
            <p class="mt-4 text-base leading-7 text-gray-700">
              In più, ogni fornitore riceve automaticamente:
              <strong>un messaggio WhatsApp</strong> al numero dedicato agli ordini e <strong>una email</strong> all’indirizzo configurato per gli ordini ricevuti,
              con il <strong>link diretto</strong> alla pagina ordine su Ristora.app.
            </p>
          </div>
          

          <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Gestione Ordini Fornitori ristorante innovativa: pagina ordine chiara e scaricabile in PDF 📄
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              La pagina dell’ordine vista dal fornitore contiene: <strong>data e orario</strong>, <strong>lista prodotti</strong> e un link per
              <strong>scaricare o stampare l’ordine in PDF</strong>. Questo rende tutto più pulito: meno chiamate, meno “me lo rimandi?”, più operatività.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Gestione Ordini Fornitori ristorante: stato ordine interattivo (in preparazione, spedito) 🔄📩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Il fornitore può interagire con il ristorante attraverso pulsanti che permettono di aggiornare lo stato dell’ordine
              (es. <strong>In preparazione</strong>, <strong>Spedito</strong>). Ogni cambio stato invia automaticamente una comunicazione al ristoratore,
              così sai sempre a che punto è la consegna senza inseguire nessuno.
            </p>
          </div>
        </div>
      </div>

      
      <!-- SCARICO MERCE E PROBLEMI CONSEGNA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gestione Lista Spesa ristorante: scarico merce e segnalazione problemi (mancante o danneggiato) 🧾🛡️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Quando arriva la merce, la parte importante non è solo “riceverla”: è <strong>scaricarla correttamente</strong> e registrare eventuali problemi
          senza perdere tempo e senza discussioni “a memoria”.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Gestione Ordini Fornitori ristorante innovativa: scarico con segnalazione immediata al fornitore ✅
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Al momento dello scarico, il ristoratore può marcare prodotti <strong>mancanti</strong> o <strong>danneggiati</strong> (e in generale segnalare anomalie).
            Questo aggiorna automaticamente lo stato dello scarico merce e comunica al fornitore cosa non è andato bene.
          </p>
          <p class="mt-4 text-base leading-7 text-gray-700">
            Anche qui il flusso resta “tracciato”: il fornitore riceve l’aggiornamento via <strong>WhatsApp</strong> e <strong>email</strong> e può vedere
            immediatamente i dettagli, riducendo tempi morti e fraintendimenti.
          </p>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In pratica: tu controlli davvero la merce che entra, il fornitore ha visibilità immediata su eventuali problemi,
          e tutto resta documentato. È una piccola grande differenza, soprattutto quando il servizio non può aspettare.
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
              La <strong>Lista Spesa Intelligente</strong> diventa davvero “automatica” quando si collega ai numeri del locale,
              al flusso di vendita e ai promemoria operativi: così riordini meglio, sprechi meno e non ti dimentichi niente.
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/statistiche"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                📊
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Statistiche (Report e grafici)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Leggi consumi e trend: capisci cosa “gira” davvero e quando conviene riordinare, senza andare a sensazione.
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
                  Dalle vendite reali agli acquisti: le comande “raccontano” cosa stai consumando e ti aiutano a riordinare in modo più preciso.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/assistente-ai-gestione-ristorante"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🤖
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Assistente AI
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Chiedi “cosa riordinare” e “cosa sta aumentando di consumo”: l’AI riassume dati e ti propone azioni rapide, leggibili e utili.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/calendario-ristorante"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🗓️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Calendario con promemoria (scadenze riordino / task operativi)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Imposti scadenze e attività ricorrenti: riordini al momento giusto e non perdi mai un’azione operativa importante.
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
          Gestione Ordini Fornitori ristorante innovativa: provala ora (test limitati) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Vuoi vedere dal vivo come funziona la <strong>Lista spesa ristorante automatica</strong> con import listini (CSV/Excel), ordini divisi per fornitore,
          notifiche WhatsApp/email, stati ordine e scarico merce con segnalazione problemi?
          <strong>Testa subito la suite</strong>: le versioni di test disponibili sono limitate.
        </p>

        <div class="mt-6">
          <a href="/richiedi-demo#contact"
             class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Richiedi demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Meno tempo a rincorrere fornitori. Più controllo sugli acquisti. Più serenità in cucina. 🍽️
        </p>
      </div>

    </div>
  </section>

</div>

@endsection