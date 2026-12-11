@extends('layouts.landing')

@section('title')
Software turni ristorante: pianifica e invia da dashboard
@endsection

@section('meta_description')
Pianifica i turni del personale in modo semplice e flessibile: assegnazioni, sostituzioni e coperture sempre sotto controllo in un’unica dashboard. Con Agenda Turni Ristora App riduci errori, stress e tempo perso.
@endsection

@section('og_title')
Software turni ristorante: pianifica e invia da dashboard
@endsection

@section('og_description')
Pianifica i turni del personale in modo semplice e flessibile: assegnazioni, sostituzioni e coperture sempre sotto controllo in un’unica dashboard. Con Agenda Turni Ristora App riduci errori, stress e tempo perso.
@endsection

@section('meta_keywords')
agenda turni ristorante, software turni ristorante, gestione turni personale ristorante, pianificazione turni ristorante, app turni dipendenti ristorante, sostituzioni turni ristorante, organizzazione staff ristorante, gestione personale ristorazione, turni camerieri, turni cucina
@endsection


@section('contact-btn-href')
/{{app()->getLocale()}}/request-demo#contact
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
      background-image: url('{{asset('assets/images/media/modules/pagina-agenda-turni-personale-ristorante.jpg')}}');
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
                  IT Agenda Turni personale ristorante: turnazione chiara, meno caos in chat
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni turno diventa un piano settimanale con ruoli e orari definiti
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Pianifichi per reparto, assegni orari e ruoli, invii la notifica turni al team e aggiorni tutto in dashboard. Risultato? Meno “mi confermi?”, più organizzazione e servizio più stabile.
              </div>
              <div class="py-14 pb-4 text-center">
                <a href="/{{app()->getLocale()}}/request-demo#contact" class="ti-btn-primary border-2 border-white p-6 rounded-md !text-white py-6 text-2xl">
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
                  Agenda turni
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">

        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Agenda turni ristorante
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Scopri come pianificare la settimana, gestire ruoli e inviare i turni al personale in un click 🗓️✅
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          I turni non sono “solo una tabella”: sono organizzazione, serenità del team e servizio che parte senza intoppi.
          Il problema nasce quando i turni sono sparsi tra fogli, chat e modifiche dell’ultimo minuto: si perde tempo e si crea confusione.
          Con Ristora App riuscirai a confrontare i turni con le ore reali di <a href="/timbrature-personale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Timbrature Dipendenti">Timbrature Dipendenti</a>.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Con <strong>Gestione turni personale ristorante</strong> di Ristora App costruisci la settimana in modo flessibile,
          filtrando per reparto, assegnando orari e ruoli, e poi puoi <strong>inviare una notifica turni</strong> a chi deve riceverla.
          Risultato? Turnazione chiara, meno messaggi “a raffica” e più controllo in una sola dashboard. 🙂
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Navigazione settimane + selezione rapida (input week)</li>
          <li>✅ Filtro per reparto: vedi solo persone e turni del team selezionato</li>
          <li>✅ Orari inizio/fine e ruolo per ogni turno (anche diversi per giorno)</li>
          <li>✅ Invio notifica turni: comunichi la settimana al personale in modo ordinato</li>
        </ul>
      </div>

      
      <!-- PERCHÉ SERVE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Gestione turni personale ristorante: perché l’Agenda Turni cambia davvero il lavoro di tutti 👥
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Quando la <strong>Turnazione del Personale del ristorante</strong> è chiara e aggiornata, succedono tre cose importanti:
          il team sa cosa fare, tu smetti di rincorrere e il servizio parte con meno attrito.
          L’Agenda Turni serve proprio a questo: dare una vista unica, condivisibile e facilmente modificabile.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <ul class="list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Meno errori</strong>: niente turni “dimenticati” o sovrapposti in chat.</li>
            <li><strong>Ruoli chiari</strong>: non basta esserci, bisogna sapere “in che ruolo” si lavora.</li>
            <li><strong>Più flessibilità</strong>: un cambio si fa in dashboard, non in 20 messaggi.</li>
            <li><strong>Meno stress</strong>: il personale riceve comunicazioni ordinate e coerenti.</li>
          </ul>
        </div>
      </div>

      <div class="container mt-4 text-center">
            <h3 class="font-semibold mb-4">Gestione Turnazione Personale</h3>
            <h4 class="font-normal text-sm mb-4">Configura i turni della settimana in maniera rapida e intuitiva; inviali automaticamente ad ognuno; tutto da un'unica app</h4>
            <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
                <img src="assets/images/media/modules/agenda-turni-personale/gestione-turnazione-personale-ristorante-infografica-ristopilot.jpg">
            </div>
        </div>
      
      <!-- COME FUNZIONA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Turni Personale Ristorante: come pianificare la settimana nella dashboard 📋
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          L’Agenda Turni è pensata per essere usata “al volo”, anche quando il locale corre.
          In alto navighi tra le settimane, al centro scegli direttamente la settimana dall’input,
          e quando hai completato la pianificazione puoi inviare la notifica turni al personale.
          Tutto in una sola vista, senza aprire mille pagine.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Agenda turni ristorante: navigazione settimane e pianificazione rapida ⏩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Puoi passare alla settimana precedente o successiva con i pulsanti dedicati, oppure selezionare direttamente la settimana dall’input.
              Questo rende semplice costruire la turnazione a blocchi: settimana per settimana, con un metodo ripetibile.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Turnazione del Personale del ristorante: filtro per reparto (sala, cucina, bar, pizzeria...) 🧩
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Il filtro per reparto (utile per allineare lo staffing al flusso in <a href="/gestione-tavoli-sale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Tavoli e Sale">Gestione Tavoli e Sale</a>) ti fa lavorare in modo più pulito: selezioni “Cucina” o “Sala” e vedi solo
              le persone di quel reparto e i loro turni. È utile quando hai molti dipendenti e vuoi evitare confusione.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Turni del Personale del tuo ristorante: assegni orari e ruoli per ogni giorno ✅
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Ogni riga è un dipendente, ogni colonna un giorno della settimana. Dentro ogni cella puoi configurare
              <strong>inizio turno</strong>, <strong>fine turno</strong> e <strong>ruolo</strong>.
              La cosa utile è proprio questa: lo stesso dipendente può avere ruoli diversi in giorni diversi,
              e la turnazione rimane leggibile.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Gestione turni personale ristorante: “Fino a fine servizio” quando serve davvero 🍽️
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Non tutti i turni finiscono con un orario preciso: ci sono giornate in cui il servizio scorre e si chiude “quando si chiude”.
              Per questo puoi impostare la fine turno anche come <strong>fino a fine servizio</strong>, mantenendo comunque una pianificazione chiara.
            </p>
          </div>
        </div>
      </div>

      
      <!-- INVIO TURNI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Agenda turni ristorante: invio turni al personale con notifica (senza rincorrere nessuno) 📩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Una volta completata la settimana, puoi usare il pulsante <strong>Invia notifica turni via WhatsApp e Email</strong>.
          Per ferie, scadenze e attività operative puoi appoggiarti anche al <a href="/calendario-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Calendario">Calendario con promemoria</a>.
          È un passaggio semplice, ma fa la differenza: invece di riscrivere orari e cambi in chat,
          comunichi i turni in modo ordinato e coerente solo a chi deve riceverli.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Turni Personale Ristorante: più chiarezza per il team, meno ping per te 🔕
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Quando il personale riceve i turni in modo chiaro, diminuiscono i “mi confermi?”, “a che ora entro?”, “che ruolo faccio?”.
            È un beneficio piccolo ogni giorno, ma enorme sul mese: meno interruzioni e più tempo sul servizio e sulla gestione.
          </p>
        </div>
      </div>

      
      <!-- LEGAME CON TIMESHEET -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Agenda turni ristorante + timesheet: pianificazione e consuntivo lavorano insieme 📊
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          L’Agenda Turni è la parte “pianificazione”. Il <strong>timesheet</strong> (registro ore) è la parte “consuntivo” (<a href="/timbrature-personale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Timbrature Dipendenti">timesheet - registro ore</a>).
          Quando usi entrambe, ottieni un vantaggio pratico: pianifichi il lavoro in modo più pulito e poi controlli
          le ore lavorate reali senza dover ricostruire nulla a fine mese.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          È un modo semplice per tenere insieme organizzazione e controllo: meno improvvisazione e più dati utili per decidere (che poi leggi bene in <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche">Statistiche</a>).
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
              L’<strong>Agenda Turni personale ristorante</strong> rende davvero semplice organizzare il team quando è collegata alle
              presenze reali, al flusso della sala, ai promemoria e ai report. Risultato: turni più coerenti con i coperti, meno caos e più controllo.
              Se vuoi suggerimenti rapidi su costi e staffing, puoi sempre chiedere all’<a href="/assistente-ai-gestione-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Assistente AI">Assistente AI</a>
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/timbrature-personale-ristorante"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                ⏱️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Timbrature &amp; Dipendenti
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Confronti turni pianificati e ore reali: presenze, extra, assenze e costi diventano subito leggibili e tracciati.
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
                🍽️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Gestione Tavoli e Sale (staffing vs flusso sala)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Allinei persone e servizio: capisci quali sale aprire, come distribuire il team e dove serve rinforzo nei momenti caldi.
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
                📊
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Statistiche (Report e grafici)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Leggi l’impatto dei turni: produttività, picchi, tempi e segnali utili per migliorare settimana dopo settimana.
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
                🔔
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Calendario con promemoria
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Scadenze, task e alert: ferie, formazione, documenti e attività operative diventano promemoria automatici utili.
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
                  Chiedi ottimizzazioni su costi e staffing: l’AI riassume i dati e suggerisce scelte pratiche per turni e carichi di lavoro. 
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
          Gestione turni personale ristorante: provala ora (test limitati) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Vuoi vedere dal vivo l’<strong>Agenda turni ristorante</strong> con filtro reparti, ruoli per turno,
          navigazione settimanale e invio notifiche al personale?
          <strong>Testa subito la suite</strong>: le versioni di test disponibili sono limitate.
        </p>

        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Richiedi demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Turni più chiari, team più sereno, servizio più stabile. 🍽️
        </p>
      </div>

    </div>
  </section>

</div>

@endsection