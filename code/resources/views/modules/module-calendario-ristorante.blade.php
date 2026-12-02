@extends('layouts.landing')

@section('title')
Calendario ristorante: eventi, scadenze e promemoria automatici | Ristora.app
@endsection

@section('meta_description')
Organizza eventi e scadenze del locale in un unico calendario e ricevi promemoria automatici su WhatsApp. Basta dimenticare, tieni sotto controllo attività e appuntamenti.
@endsection

@section('og_title')
Calendario ristorante: eventi, scadenze e promemoria automatici | Ristora.app
@endsection

@section('og_description')
Organizza eventi e scadenze del locale in un unico calendario e ricevi promemoria automatici su WhatsApp. Basta dimenticare, tieni sotto controllo attività e appuntamenti.
@endsection

@section('meta_keywords')
calendario ristorante, calendario gestionale ristorante, calendario ristorante online, software calendario ristorante, gestione scadenze ristorante, promemoria WhatsApp ristorante, gestione eventi ristorante, calendario digitale ristorante, reminder scadenze ristorazione, organizzazione attività ristorante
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
      background-image: url('{{asset('assets/images/media/modules/pagina-calendario-ristorante.jpg')}}');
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
                  Calendario Ristorante: scadenze sotto controllo, zero dimenticanze
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni attività diventa un promemoria chiaro e tracciabile
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Crea eventi e scadenze, assegnali a te o al team e ricevi notifiche in app o su WhatsApp il giorno stesso e 1 ora prima. Monitora scadenze amministrative o personali, fatture, pagamenti ricorrenti e moduli F24. Risultato? Meno stress, meno errori e un ristorante più organizzato.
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
                  Calendario
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Calendario Ristorante
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Scopri come organizzare impegni o scadenze e ricevi reminder su WhatsApp, o in app, per non dimenticare più nulla 📅✅
        </h2>

        <p class="mt-6 text-lg leading-8 text-gray-700">
          In un ristorante le cose da ricordare non finiscono mai: scadenze HACCP, manutenzioni, controlli, pagamenti, inventari, acquisti (collegabili alla <a href="/lista-spesa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Lista Spesa Intelligente">Lista Spesa Ristorante</a>), briefing,
          eventi stagionali. Il problema non è “sapere cosa fare”: è <strong>ricordarselo nel momento giusto</strong>, senza perdere tempo e senza stress.
        </p>

        <p class="mt-6 text-lg leading-8 text-gray-700">
          Con il <strong>Calendario ristorante con reminder automatici</strong> di Ristora.app crei eventi e scadenze, li assegni (anche al team)
          e ricevi notifiche <strong>in app o via WhatsApp</strong> il giorno dell’attività e <strong>1 ora prima</strong>.
          Risultato? Meno dimenticanze, più ordine operativo e responsabilità più chiare. 😄
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Reminder automatico il giorno dell’evento e 1 ora prima (in app o WhatsApp)</li>
          <li>✅ Eventi e scadenze per reparti (cucina, sala, bar, amministrazione, magazzino)</li>
          <li>✅ Abiliti i dipendenti: ognuno riceve i promemoria del proprio lavoro</li>
          <li>✅ Riepilogo mattutino delle attività (se presenti) + alert prima dell’attività</li>
        </ul>
      </div>


      <!-- COSA FA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Calendario Scadenze Ristorante: cosa puoi creare e come ti fa risparmiare tempo ⏱️
        </h2>

        <p class="mt-6 text-base leading-7 text-gray-700">
          Il <strong>Calendario Scadenze Ristorante</strong> serve a trasformare la gestione “a memoria” in un flusso ripetibile.
          Invece di rincorrere la squadra con messaggi e promemoria sparsi, imposti una volta gli eventi importanti
          e lasci che il sistema ti avvisi quando serve davvero.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Calendario Eventi ristorante: scadenze ed eventi con notifiche automatiche 🔔
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Crei un evento o una scadenza (una tantum o ricorrente), scegli chi deve occuparsene e imposti i reminder:
              <strong>il giorno dell’attività</strong> e <strong>1 ora prima</strong>. 
              Le notifiche le trovi sempre nella dashboard (in <strong>app</strong>) e, se vuoi, anche su <strong>WhatsApp</strong> per ridurre al minimo le “dimenticanze”.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Calendario ristorante con reminder automatici: meno chat, più responsabilità chiare ✅
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Una scadenza non è utile se non è chiaro “chi la fa”.
              Il calendario aiuta a rendere visibile e tracciabile il lavoro nel tempo: attività assegnate, promemoria puntuali, niente “me lo sono perso”.
              È un piccolo cambio di metodo che migliora l’operatività ogni settimana.
            </p>
          </div>
        </div>
      </div>


      <!-- TEAM -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Calendario Ristorante: abiliti i dipendenti e fai lavorare meglio il team 👥
        </h2>

        <p class="mt-6 text-base leading-7 text-gray-700">
          Il calendario non è “solo per il titolare”. Se abiliti i dipendenti, possono utilizzare il <strong>Calendario Ristorante</strong> per inserire
          le proprie attività e scadenze di lavoro e ricevere notifiche in app nella dashboard e via WhatsApp (se abilitati a ricevere messaggi WhatsApp).
          Così il ristorante diventa più organizzato senza dover controllare tutto in prima persona.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Calendario ristorante con reminder automatici: riepilogo mattutino + alert prima dell’attività ☀️
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Ogni membro del team può ricevere un <strong>riepilogo mattutino</strong> delle attività previste (se presenti)
            e un <strong>alert prima dell’attività</strong>. È perfetto per <a href="/agenda-turni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Turni del Personale">turni</a> e reparti: chi entra sa cosa c’è da fare,
            e il servizio parte più “pulito”.
          </p>
        </div>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Calendario scadenze ed eventi ristorante</h3>
          <h4 class="font-normal text-sm mb-4">Non saltare mai più scadenze ed eventi importanti per te e per i tuoi collaboratori.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/calendario/pagina-calendario-ristorante-infografica.jpg">
          </div>
      </div>

      <!-- ESEMPI UTILISSIMI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Calendario Scadenze Ristorante: esempi pratici di attività da inserire 🧠
        </h2>

        <p class="mt-6 text-base leading-7 text-gray-700">
          Un calendario funziona se ti ricorda le cose giuste, con la frequenza giusta.
          I reparti produttivi del ristorante, l'amministrazione aziendale o i singoli collaboratori hanno bisogno di ricordare scadenze, a volte anche ricorrenti, e di agire in tempo per non incorrere problemi organizzativi o sanzioni.
          Qui sotto trovi alcune idee concrete, divise per aree, che potrebbero essere applicate alla tua attività.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Calendario Eventi ristorante: igiene e sicurezza alimentare (HACCP) 🧼
            </h3>
            <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
              <li>Registri temperature (celle frigo/freezer, banco frigo) – giornaliero o per turno.</li>
              <li>Pulizie e sanificazioni programmate (piani, attrezzature, cappe) – giornaliero/settimanale.</li>
              <li>Verifica scadenze e rotazione FIFO/FEFO – giornaliero o settimanale.</li>
              <li>Audit interno, allergeni, controlli periodici – mensile/trimestrale.</li>
            </ul>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Calendario Scadenze Ristorante: manutenzioni e controlli tecnici 🔧
            </h3>
            <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
              <li>Pulizia filtri cappe/condotti – mensile/trimestrale.</li>
              <li>Manutenzione frigo/celle e controlli guarnizioni – mensile/trimestrale.</li>
              <li>Estintori e sicurezza (test/verifiche) – a calendario per singola scadenza.</li>
              <li>Lavastoviglie, addolcitore, filtri – giornaliero + deep clean periodico.</li>
            </ul>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Calendario Ristorante: magazzino, acquisti e inventari 📦
            </h3>
            <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
              <li>Inventario food/beverage/packaging – settimanale o mensile.</li>
              <li>Controllo scorte minime per reparto – settimanale.</li>
              <li>Verifica consegne e documenti (DDT/fatture) – giornaliero.</li>
              <li>Gestione resi/non conformità – entro 24–48h dalla consegna.</li>
            </ul>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Calendario ristorante con reminder automatici: sala, reputazione e amministrazione 💼⭐
            </h3>
            <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
              <li>Briefing pre-servizio (<a href="/gestione-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Agenda Prenotazioni in app Ristora.app">prenotazioni</a>, allergeni, fuori carta) – ogni servizio.</li>
              <li>Controllo recensioni e risposte – giornaliero/settimanale (o raccolta feedback post-servizio con <a href="/sondaggi" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Sondaggio Clienti">Sondaggio Clienti</a>).</li>
              <li>Pagamenti ricorrenti (affitti, utenze, lista spesa fornitori) – mensile.</li>
              <li>Scadenze fiscali e F24 (commercialista, IVA, INPS, ecc.) – calendario annuale con reminder anticipati.</li>
            </ul>
          </div>
        </div>

        <div class="mt-10 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Calendario Scadenze Ristorante: eventi stagionali e “una tantum” (con reminder a più step) 🎉
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Per scadenze particolari, oppure eventi speciali o serate a tema (supportati da <a href="/gestione-clienti-e-marketing-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Clienti & Marketing">Gestione Clienti & Marketing</a>) per cui occorre lunga pianificazione e organizzazione (Natale, Capodanno, San Valentino, menù stagionali, catering) funziona benissimo un approccio “a più step”:
            promemoria a <strong>60/30/14 giorni</strong> prima e poi il giorno dell’evento + 1 ora prima.
            Così organizzi in anticipo e non ti ritrovi a correre quando ormai è tardi.
          </p>
        </div>
      </div>


      <!-- COME USARLO BENE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Calendario Ristorante: come impostare reminder utili 🎯
        </h2>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Assegna sempre un responsabile</strong>: “chi fa cosa” è più importante del promemoria stesso.</li>
          <li><strong>Usa reminder a più step</strong> solo per le cose critiche (manutenzioni, rinnovi, scadenze fiscali).</li>
          <li><strong>Per turno</strong>: attività come controlli temperatura o briefing funzionano meglio se legate al servizio.</li>
          <li><strong>Riepilogo mattutino</strong>: utile per chi apre e per chi coordina la giornata.</li>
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
              Il <strong>Calendario ristorante con promemoria</strong> rende davvero “operativa” l’organizzazione quando si collega
              ai turni, alle presenze e alle attività ricorrenti come riordini e controlli. Così le scadenze diventano azioni, non stress.
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/agenda-turni-ristorante"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🗓️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Agenda Turni
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Pianifichi i turni e li ritrovi nel flusso delle scadenze: cambi, coperture e sostituzioni diventano più semplici e tracciati.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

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
                  Presenze, ore e costi: con i promemoria puoi ricordare check operativi (chiusure, consegne, verifiche) e avere tutto ordinato.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/lista-spesa-ristorante"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🛒
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Lista Spesa Intelligente
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Imposti scadenze di riordino e task ricorrenti: meno dimenticanze, meno urgenze last-minute, più controllo sugli acquisti.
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
          Calendario ristorante con reminder automatici: provalo ora (test limitati) 🚀
        </h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Vuoi vedere dal vivo come funziona il <strong>Calendario Scadenze Ristorante</strong> con reminder in app e WhatsApp,
          riepilogo mattutino e alert prima dell’attività?
          <strong>Testa subito la suite</strong>: le versioni di test disponibili sono limitate.
        </p>
        <div class="mt-6">
          <a href="/richiedi-demo#contact"
             class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Richiedi demo
          </a>
        </div>
        <p class="mt-6 text-base leading-7 text-gray-700">
          Meno cose dimenticate. Più ordine. Più tempo per fare ristorazione come si deve. 🍽️
        </p>
      </div>

    </div>
  </section>

</div>

@endsection