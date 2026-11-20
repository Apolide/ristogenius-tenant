@extends('layouts.landing')

@section('title')
Timbrature personale ristorante: presenze e orari sempre chiari | Ristora.app
@endsection

@section('meta_description')
Gestisci timbrature, presenze e orari del personale in modo semplice e preciso. Con Ristora.app controlli entrate/uscite, riduci errori e hai dati utili per turni e costo del lavoro, senza fogli e confusione.
@endsection

@section('og_title')
Timbrature personale ristorante: presenze e orari sempre chiari | Ristora.app
@endsection

@section('og_description')
Gestisci timbrature, presenze e orari del personale in modo semplice e preciso. Con Ristora.app controlli entrate/uscite, riduci errori e hai dati utili per turni e costo del lavoro, senza fogli e confusione.
@endsection

@section('meta_keywords')
gestione tavoli ristorante, gestione sale ristorante, pianta tavoli ristorante, pianta tavoli digitale ristorante, software gestione tavoli ristorante, organizzazione sala ristorante, turnazione tavoli ristorante, gestione coperti ristorante, piantina tavoli ristorante, gestionale tavoli e sale ristorante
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
      background-image: url('{{asset('assets/images/media/modules/pagina-timbrature-personale.jpg')}}');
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
                  Timbrature e Personale ristorante: presenze digitali, turni più chiari
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni timbratura diventa ore e costi calcolati, senza discussioni
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Il team timbra con QR Code (inizio/fine turno e pause), tutto finisce nel timesheet con totali e export Excel. Risultato? Meno caos, più controllo dei costi e foglio ore pronto per il consulente.              </div>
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
                  Timbrature Personale
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Timbrature Personale ristorante
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Scopri come potrai gestire in digitale le presenze del presonale nel ristorante, calcolare costi orari e produrre il foglio ore pronto da esportare ✅⏱️
        </h2>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Nel servizio non si perde tempo solo “tra <a href="/gestione-tavoli-sale-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Tavoli e Sale ristorante">tavoli e sale</a>”: si perde tempo anche <strong>prima</strong> e <strong>dopo</strong>.
          Chi ha iniziato? Chi è in pausa? Quante ore sono state fatte davvero? E soprattutto: quanto è costato quel turno? (Qui tornano utili anche <a href="/statistiche" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Statistiche">statistiche e report</a>).
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          Con <strong>Gestione Timbrature e Personale</strong> di Ristora.app registri le presenze in modo digitale (QR Code),
          trovi tutte le ore lavorate nel <strong>registro ore (Timesheet)</strong>, calcoli importi e generi report chiari,
          fino all’<strong>esportazione Excel</strong> da inviare al consulente. Risultato? Meno caos, più controllo e meno discussioni “a memoria”. 🙂
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Timbratura con QR Code su device “Kiosk” dedicato</li>
          <li>✅ Inizio/fine turno + inizio/fine pausa (tutto tracciato)</li>
          <li>✅ Timesheet mensile: ore giornaliere e importo giornaliero</li>
          <li>✅ Totali mensili + riepilogo settimanale + esportazione Excel</li>
        </ul>
      </div>

      
      <!-- PROBLEMA / PERCHÉ SERVE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Timbrature e Orari lavorati dal personale ristorante: perché farlo digitale conviene davvero 📌
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La gestione presenze “a voce”, su fogli volanti o in chat è fragile: basta una giornata intensa e salta tutto.
          E quando salta, si perde tempo a ricostruire e si lavora con stime invece che con dati.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-6">
          <ul class="list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Chiarezza operativa</strong>: sai chi è in turno e chi è in pausa.</li>
            <li><strong>Controllo costi</strong>: ore e importi diventano leggibili, giorno per giorno.</li>
            <li><strong>Report pronti</strong>: il foglio ore non è più un lavoro extra a fine mese.</li>
            <li><strong>Tracciabilità</strong>: meno “secondo me”, più dati oggettivi.</li>
          </ul>
        </div>
      </div>

      
      <!-- COME FUNZIONA: KIOSK + QR -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Timbrature del Personale del tuo ristorante: come funziona il Kiosk con QR Code 🔐📱
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Ogni ristorante ha un account <strong>Kiosk</strong> dedicato: lo lasci loggato su un device in locale.
          La schermata mostra <strong>data e ora</strong> e un <strong>QR Code che si rigenera ogni 10 secondi</strong> per sicurezza.
          Il dipendente inquadra il QR e avvia la timbratura dal proprio profilo personale.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Timbrature Personale ristorante: timbra inizio/fine turno (senza passaggi inutili)
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Dal proprio account il dipendente vede i pulsanti dedicati e registra <strong>inizio turno</strong> e <strong>fine turno</strong>.
              In schermata sono sempre visibili data/ora e il tempo lavorato aggiornato.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Timbrature e ore lavorate dal Personale del ristorante: gestisci le pause senza confusione ☕
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Le pause non si “deducono”: si registrano.
              Il dipendente può timbrare <strong>inizio pausa</strong> e <strong>fine pausa</strong> con i pulsanti dedicati,
              così le ore risultano più coerenti e leggibili nel Timesheet.
            </p>
          </div>
        </div>

        <div class="mt-10 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Timbrature Personale ristorante: gestione turni oltre la mezzanotte 🌙
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Se un turno termina dopo mezzanotte rispetto all’orario di inizio, le ore lavorate vengono registrate nel <strong>giorno precedente</strong>
            (quello di partenza del turno). È un dettaglio pratico, ma importantissimo per avere conteggi coerenti.
          </p>
        </div>
      </div>

      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Gestione Personale e Timbrature</h3>
          <h4 class="font-normal text-sm mb-4">Acquisisci gli orari di lavoro del personale anche in tua assenza, controlla le ora lavorate ed esporta il foglio ore per il consulente del lavoro.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/timbrature-personale/timbrature-del-personale-e-foglio-ore-infografica.jpg">
          </div>
      </div>
      
      <!-- TIMESHEET -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Foglio Ore Personale Ristorante: il Timesheet mensile che ti fa leggere ore e costi in un colpo d’occhio 📊
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La parte migliore arriva dopo: tutto quello che è stato timbrato finisce nel <strong>Timesheet</strong>.
          Qui puoi filtrare per dipendente (o vedere tutti), scegliere il mese e controllare:
          <strong>ore giornaliere</strong>, <strong>importo giornaliero</strong>, <strong>totali mensili</strong> e <strong>riepilogo settimanale</strong>.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Timbrature e Orari lavorati dal personale ristorante: selezione lavoratore e navigazione mese 🗓️
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Selezioni il lavoratore (o “tutti”), cambi mese con input dedicato e navighi avanti/indietro.
              È pensato per controlli rapidi: anche quando hai poco tempo, trovi subito il dato che ti serve.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Timbrature e ore lavorate dal Personale del ristorante: tabella giornaliera + totali ✅
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Per ogni giorno del mese puoi visualizzare <strong>Ore Lavoro</strong> e <strong>Importo Giornaliero</strong>.
              Sotto trovi i <strong>Totali Mese</strong> (ore totali e importo totale), così non devi ricostruire niente manualmente.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Foglio Ore Personale Ristorante: riepilogo settimanale (ore e importo) 📈
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Oltre al dettaglio giornaliero, hai un riepilogo per settimane con periodo e totali.
              È comodo per analizzare andamento e distribuzione del lavoro, senza perdersi nei singoli giorni.
            </p>
          </div>
        </div>
      </div>

      
      <!-- EXPORT / CONSULENTE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Timbrature Personale ristorante: esporta Excel e invia il foglio ore al consulente in un attimo 📤
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          A fine mese (o quando serve) puoi <strong>esportare il Timesheet in Excel</strong>. Se vuoi evitare dimenticanze, imposta anche un reminder nel <a href="/calendario-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Calendario">Calendario con promemoria</a>.
          Così il foglio ore diventa un output ordinato e condivisibile, senza dover fare copia-incolla, screenshot o calcoli a mano.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Timbrature e Orari lavorati dal personale ristorante: report puliti, meno tempo perso 🧠
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Il punto non è “avere un file”: è togliere attrito.
            Con un export chiaro riduci rimbalzi, richieste di chiarimenti e ricostruzioni: chi deve elaborare i dati lavora meglio,
            e tu rimani concentrato sul servizio.
          </p>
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
              Le <strong>Timbrature &amp; Dipendenti</strong> funzionano al meglio quando si collegano alla pianificazione turni,
              ai promemoria operativi e ai report: così controlli presenze, costi e organizzazione senza rincorrere fogli e chat.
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
                  Turni e presenze si parlano: pianifichi, registri le ore reali e gestisci cambi e coperture con più ordine.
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
                  Controlli costi e performance: ore lavorate, picchi, produttività e segnali utili per migliorare nel tempo.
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
                  Scadenze, task e controlli diventano promemoria utili: meno dimenticanze su attività operative e gestione del personale.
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
                  Assistente AI (ottimizzazioni/costi)
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Chiedi analisi rapide su costi orari, scostamenti e ottimizzazioni: l’AI riassume i dati e ti suggerisce azioni concrete.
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
          Timbrature del Personale del tuo ristorante: provale ora (test limitati) 🚀
        </h3>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Vuoi vedere dal vivo la <strong>Gestione Timbrature e Personale</strong> con QR Code (Kiosk), pause, Timesheet mensile,
          riepiloghi e <strong>export Excel</strong>?
          <strong>Testa subito la suite</strong>: le versioni di test disponibili sono limitate.
        </p>

        <div class="mt-6">
          <a href="/richiedi-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Richiedi demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Meno “dove sei?” e “quanto hai fatto?”. Più controllo, più serenità. 🍽️
        </p>
      </div>

    </div>
  </section>

</div>

@endsection