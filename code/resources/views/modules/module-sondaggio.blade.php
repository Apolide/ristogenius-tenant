@extends('layouts.landing')

@section('title')
Sondaggi clienti ristorante: migliora servizio e recensioni | Risto Pilot
@endsection

@section('meta_description')
Raccogli feedback reali dai tuoi clienti con sondaggi digitali. Con Risto Pilot capisci cosa migliorare, aumenti soddisfazione e fidelizzazione, migliorando le recensioni online.
@endsection

@section('og_title')
Sondaggi clienti ristorante: migliora servizio e recensioni | Risto Pilot
@endsection

@section('og_description')
Raccogli feedback reali dai tuoi clienti con sondaggi digitali. Con Risto Pilot capisci cosa migliorare, aumenti soddisfazione e fidelizzazione, migliorando le recensioni online.
@endsection

@section('meta_keywords')
sondaggi ristorante, sondaggi per ristoranti, feedback clienti ristorante, questionario ristorante, customer satisfaction ristorante, software sondaggi ristorante, questionari digitali ristorante, raccogliere feedback clienti ristorante, migliorare servizio ristorante, evitare recensioni negative ristorante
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
      background-image: url('{{asset('assets/images/media/modules/pagina-sondaggio-cliente.jpg')}}');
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
                  Sondaggio clienti ristorante: più feedback, meno recensioni “a sorpresa”
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni visita diventa un’opinione misurabile, archiviata e subito leggibile
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Invii automaticamente il sondaggio via WhatsApp ed email dopo il servizio, ringrazi con un coupon e distingui subito chi è soddisfatto e chi va recuperato. Risultato? Mitighi le recensioni negative online, aumenti quelle positive e fai tornare più clienti.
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
                  Sondaggi
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">

        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Sondaggio Cliente Ristorante
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
          Raccogli feedback, riduci recensioni negative online e aumenta la tua reputazione con Risto Pilot ⭐️🛡️
        </h2>        

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Le recensioni “a caldo” arrivano comunque. La differenza è se arrivano prima da te (in privato, con un sondaggio)
          oppure direttamente sul web (quando ormai il danno è fatto).
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Con i <strong>sondaggi post-servizio</strong> di Risto Pilot invii automaticamente un breve questionario dopo la visita,
          misuri il sentiment, ringrazi con un <strong>coupon omaggio</strong> per la compilazione e, quando il cliente è soddisfatto,
          lo inviti a lasciare una recensione sui canali che contano. Risultato? <strong>più controllo, più qualità, più reputazione</strong>. 😄
        </p>

        <ul class="mt-8 space-y-3 text-base leading-7 text-gray-700">
          <li class="flex gap-3">
            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-900"></span>
            <span><strong>Sondaggio servizio ristorante</strong>: capisci cosa funziona (e cosa no) con domande personalizzabili.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-900"></span>
            <span><strong>Sondaggio contro recensioni negative online</strong>: intercetti i malumori e puoi intervenire subito, con i dati del cliente già censiti.</span>
          </li>
          <li class="flex gap-3">
            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-900"></span>
            <span><strong>Sondaggio per migliorare le recensioni</strong>: quando il punteggio è alto, chiedi un feedback pubblico con un messaggio “umano” e mirato.</span>
          </li>
        </ul>
      </div>

      <!-- SEZIONE: PERCHÉ I SONDAGGI CAMBIANO DAVVERO LE COSE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Sondaggio ristorante: perché conviene (anche se hai già tante recensioni) 🧠📈
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Le recensioni non sono solo “stelle”: sono un termometro della sala, della cucina e dell’organizzazione.
          Il problema è che spesso arrivano quando sei già nel pieno del servizio successivo. Un <strong>sondaggio ristorante</strong> ben impostato
          ti porta le risposte <strong>subito</strong>, in un canale più gestibile, con un contesto chiaro: quando è venuto il cliente,
          che esperienza ha avuto, che cosa ha valutato bene e dove invece si è “rotto” qualcosa.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          E non è solo una questione di “prevenire”: è un metodo pratico per migliorare nel tempo. Se misuri in modo costante, smetti di andare a sensazione (aiutati con <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche">Statistiche</a>, visualizzando Report e grafici).
          E quando fai un cambiamento (menu, personale, turni, organizzazione), hai un riscontro reale.
        </p>
      </div>

      <!-- SEZIONE: COME FUNZIONA L’INVIO AUTOMATICO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Sondaggio servizio ristorante: invio automatico dopo la visita (senza inseguire nessuno) ⏱️📩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il flusso è semplice: il cliente viene da te, vive l’esperienza, e dopo un numero di ore deciso da te
          riceve un messaggio con l’invito a compilare il sondaggio. Tu scegli il “timing” giusto: abbastanza vicino
          all’esperienza da avere un ricordo fresco, abbastanza lontano da non disturbare.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il messaggio può arrivare via <strong>WhatsApp</strong> e <strong>email</strong> (e, se serve, anche in formato SMS).
          La cosa importante è che il testo non dev’essere freddo: dev’essere <strong>personale</strong>.
          Per questo puoi usare <strong>variabili dinamiche</strong> (nome cliente, nome locale, data, orario, coperti), agganciandoti a visite reali da <a href="/gestione-prenotazioni-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Prenotazioni">Gestione Prenotazioni</a>, per farlo sembrare scritto davvero per quella persona,
          non “sparato” a una lista.
        </p>
      </div>

      <!-- SEZIONE: DOMANDE, PUNTEGGIO E SENTIMENT -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Sondaggio per cliente ristorante: domande su misura e punteggio leggibile (sentiment chiaro) 🎛️⭐️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Un buon <strong>sondaggio per cliente ristorante</strong> non deve essere lungo: deve essere utile.
          In Risto Pilot puoi creare domande personalizzate (valutazioni, scelte rapide, risposte testuali) per misurare
          aspetti diversi: qualità del cibo, velocità, accoglienza, pulizia, organizzazione del servizio, e qualsiasi elemento
          che per te è decisivo.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Ogni compilazione produce un risultato chiaro: non devi “interpretare”, perché puoi impostare una soglia (ad esempio 4 su 5)
          che distingue automaticamente un’esperienza positiva da una da approfondire. Così sai subito dove intervenire, senza perdere tempo.
        </p>
      </div>

      <!-- SEZIONE: COUPON + RINGRAZIAMENTO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Sondaggio ristorante con coupon: ringrazi davvero il cliente (e lo inviti a tornare) 🎁🍽️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La compilazione di un sondaggio è un favore. Per questo puoi abbinare un <strong>coupon omaggio</strong> al completamento:
          un gesto semplice che aumenta le risposte e, soprattutto, crea un ponte concreto verso la visita successiva (ottimo con <a href="/fidelity-card" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Fidelity Card elettronica Risto Pilot">Fidelity Card</a>).
          Il coupon non è “marketing rumoroso”: è un ringraziamento pulito, utile, misurabile.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Nota importante: il coupon può essere usato per premiare la compilazione del sondaggio e incentivare il ritorno,
          ma non va legato alla pubblicazione di una recensione. Le piattaforme di recensioni possono vietare incentivi in cambio di recensioni:
          la strada giusta è <strong>prima</strong> chiedere un feedback privato, <strong>poi</strong> invitare chi è soddisfatto a condividere pubblicamente l’esperienza. ✅
        </p>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Sondaggio per Clienti Ristorante</h3>
          <h4 class="font-normal text-sm mb-4">Invia sondaggio post-servizio ai clienti per feedback e migliorare le recensioni sui social.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/sondaggio-cliente/sondaggio-cliente-post-visita-infografica-ristopilot.jpg">
          </div>
      </div>

      <!-- SEZIONE: POSITIVO → RECENSIONE, NEGATIVO → RECUPERO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Sondaggio contro recensioni negative online: la logica “protezione reputazione” 🛡️💬
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Qui succede la magia (quella utile, non quella da fumo negli occhi): quando il sondaggio supera la soglia che imposti,
          il sistema può inviare un messaggio di follow-up per chiedere una recensione su Google o sui canali che preferisci.
          Se invece il punteggio è basso, tu lo scopri subito e puoi <strong>contattare direttamente</strong> il cliente, capire cosa è successo e recuperare.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          È un vantaggio enorme perché il cliente scontento, spesso, non vuole “punirti”: vuole sentirsi ascoltato.
          Intercettare quel momento ti permette di mitigare danni collaterali (recensioni negative impulsive) e trasformare un problema in un miglioramento reale.
          E quando il cliente è soddisfatto, chiedere una recensione diventa naturale: non forzi, accompagni.
        </p>
      </div>

      <!-- SEZIONE: NOTIFICHE E ARCHIVIO -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Sondaggio ristorante: notifiche immediate e storico sempre consultabile 🗂️🔔
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Ogni risposta viene archiviata, così puoi rivedere lo storico quando vuoi (utile anche per valutare periodi, cambi staff, eventi, weekend intensi).
          Inoltre ricevi una notifica quando un cliente compila: non devi controllare manualmente, non devi inseguire file o screenshot,
          non devi “chiedere in giro” com’è andata. I dati arrivano dove lavori.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          E siccome tutto è collegato alla gestione clienti, non parli con “un numero”: parli con una persona censita,
          con contatti e storico, e con consensi gestiti in modo chiaro. Comunicazioni solo a chi ha autorizzato: più professionalità, meno confusione... e i consensi restano chiari (vedi <a href="/gestione-clienti-e-marketing-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Clienti & Marketing">Gestione Clienti & Marketing</a>). ✅
        </p>
      </div>

      <!-- SEZIONE: INTEGRAZIONE CON MARKETING -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Sondaggio per migliorare le recensioni: quando il feedback diventa crescita (non solo “dati”) 🚀📊
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Un <strong>sondaggio ristorante</strong> fatto bene non resta chiuso in una cartella. Alimenta le decisioni:
          quali piatti funzionano davvero, quali giornate hanno più criticità, dove il servizio “si inceppa”, quali reparti vanno rinforzati(puoi anche far emergere temi ricorrenti e azioni con <a href="/assistente-ai-gestione-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Assistente AI">Assistente AI</a>).

          E quando vuoi riempire i periodi più scarichi, i contatti e i consensi raccolti diventano la base perfetta per campagne mirate (Email o Telegram),
          senza improvvisare e senza “sparare nel mucchio”.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In pratica, i sondaggi ti aiutano a costruire un circolo virtuoso: <strong>migliori l’esperienza</strong> → <strong>aumenti soddisfazione</strong> →
          <strong>crescono le recensioni positive</strong> → <strong>arrivano più clienti</strong> → e tu hai più controllo perché misuri tutto.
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
              I <strong>Sondaggi Clienti</strong> sono ancora più potenti quando li colleghi ai moduli che “generano contatti”,
              “premiano il ritorno” e “misurano l’impatto”. Così trasformi il feedback in azioni concrete: miglioramenti operativi,
              reputazione più solida e clienti che tornano davvero. 📝⭐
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
                  Usa i contatti e i consensi raccolti per fare follow-up mirati, inviare coupon e riattivare i clienti nei periodi più scarichi.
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
                  Trasforma il “grazie per il feedback” in ritorni concreti: punti, premi e motivi reali per tornare a prenotare.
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
                  Leggi subito trend e segnali: qualità percepita, ritorni, impatto dei coupon e miglioramenti nel tempo.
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
                  Trasforma feedback e dati in decisioni: chiedi report rapidi su soddisfazione clienti, criticità ricorrenti e azioni consigliate.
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
                  I sondaggi si attivano su visite reali: prenotazioni e storico cliente diventano la base perfetta per follow-up e miglioramenti mirati.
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Vuoi vedere i Sondaggi in azione?</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Richiedi una demo e ti facciamo vedere come impostare un <strong>sondaggio ristorante</strong> efficace (messaggi, soglia, coupon e follow-up),
          in base al tuo stile di servizio e ai tuoi obiettivi.
        </p>
        <div class="mt-6">
          <a href="/richiedi-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Richiedi demo
          </a>
        </div>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Le versioni di test disponibili sono limitate: se vuoi provarlo sul tuo locale, questo è il momento giusto. 💡
        </p>
      </div>

    </div>
  </section>

</div>

@endsection