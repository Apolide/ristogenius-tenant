@extends('layouts.landing')

@section('title')
Takeaway ristorante: gestisci asporto e consegna con precisione | Ristora.app
@endsection

@section('meta_description')
Gestisci takeaway e asporto in modo ordinato: ricevi ordini, organizza tempi e preparazioni e riduci errori. Con Ristora.app gestisci il flusso ordini senza stress e migliori il servizio anche nelle ore di punta.
@endsection

@section('og_title')
Takeaway ristorante: gestisci asporto e consegna con precisione | Ristora.app
@endsection

@section('og_description')
Gestisci takeaway e asporto in modo ordinato: ricevi ordini, organizza tempi e preparazioni e riduci errori. Con Ristora.app gestisci il flusso ordini senza stress e migliori il servizio anche nelle ore di punta.
@endsection

@section('meta_keywords')
takeaway ristorante, gestione takeaway ristorante, gestione asporto ristorante, ordini asporto ristorante, software takeaway ristorante, app takeaway ristorante, sistema ordini asporto ristorante, software gestione asporto, delivery ristorante, organizzazione ordini takeaway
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
      background-image: url('{{asset('assets/images/media/modules/pagina-takeaway-ristorante.jpg')}}');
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
                  Takeaway ristorante: ordini più organizzati, consegne più puntuali
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Ogni ordine diventa una lavorazione tracciata fino al ritiro o alla consegna
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Imposti orari, tempi e regole, gestisci pagamenti online o alla consegna e fai scorrere gli ordini tra produzione e cassa senza caos. Risultato? Meno errori, meno urgenze e un asporto che non ti ruba la serata.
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
                  Takeaway
              </li>
          </ol>
      </div>
      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
            Takeaway ristorante
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Scopri quanto è facile gestire gli ordini online, asporto o consegne a domicilio in autonomia con Ristora.app 🛵📦
        </h2>
        <p class="mt-4 text-lg leading-8 text-gray-700">
          Se il <strong>Takeaway ristorante</strong> oggi è diventato una seconda sala, serve un sistema che non aggiunga caos.
          Con Ristora.app puoi gestire <strong>asporto ristorante</strong>, <strong>consegne a domicilio ristorante</strong> e
          <strong>ordini takeaway</strong> con regole chiare, tempi sotto controllo e un flusso integrato con <a href="/comande-e-cassa-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Comande e Cassa">Comande e Cassa</a>.
        </p>

        <p class="mt-4 text-lg leading-8 text-gray-700">
          L’obiettivo è semplice: <strong>meno errori, meno telefonate, meno “dove sta il mio ordine?”</strong>.
          E più ordine (quello giusto 😄), nella tua operatività quotidiana.
        </p>
      </div>

      <!-- SEZIONE: Perché serve un sistema integrato -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway ristorante: perché la gestione “a pezzi” ti fa perdere tempo (e serenità) 🧩
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il <strong>takeaway</strong> e il delivery funzionano davvero quando il flusso è lineare: l’ordine entra, viene preparato,
          viene consegnato o ritirato, viene incassato. Senza passaggi manuali infiniti, senza appunti volanti, senza “me lo ripeti un attimo?”.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Con un sistema integrato, l’<strong>asporto ristorante</strong> smette di essere un’attività parallela e diventa un processo gestibile:
          priorità chiare, tempi coerenti, comunicazioni automatiche e staff più leggero.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Riduci errori</strong>: meno inserimenti manuali, meno incomprensioni, meno ordini sbagliati.</li>
          <li><strong>Acceleri la produzione</strong>: l’ordine arriva “pulito” e pronto per essere lavorato.</li>
          <li><strong>Allinei sala e cucina</strong>: takeaway, tavoli e produzione parlano la stessa lingua operativa.</li>
        </ul>
      </div>

      <!-- NUOVO: ORDINI ONLINE + LINK DA DISTRIBUIRE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway ristorante: ordini online con link da condividere su social, sito e in locale 🔗📲
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Uno dei vantaggi più concreti del <strong>Takeaway</strong> è che puoi venderlo senza dipendere da piattaforme esterne:

          hai un <strong>link ordini</strong> che puoi distribuire su sito e social, o nelle campagne pubblicitarie (coerente con <a href="/gestione-clienti-e-marketing-ristorante" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Gestione Clienti & Marketing">Gestione Clienti & Marketing</a>), 
          oppure con un QR Code (stampato e esposto nel locale) e in materiali promozionali.

          che puoi distribuire su sito e social, o nelle campagne pubblicitarie (coerente con Gestione Clienti & Marketing).

          Hai un link ordini da distribuire dove vuoi... oppure con un QR Code stampato... (stessa logica degli <a href="/ordini-dai-clienti" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Ordini dai clienti">Ordini dai Clienti</a>).
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Quando il servizio è attivo, il cliente apre il link dal suo device e può <strong>consultare il menù digitale</strong>
          comodamente da casa, scegliere i prodotti e concludere l’ordine in pochi passaggi.
          In pratica: meno frizione, più ordini e meno tempo speso al telefono.
        </p>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Asporto e Consegna ordini ristorante</h3>
          <h4 class="font-normal text-sm mb-4">Il cliente ordina e paga e tu ricevi notifiche direttamente in app e su whatsapp, i reparti ricevono comande al momento giusto, sul <a href="/kds" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="KDS">KDS</a> (con monitor touch con comande in cucina) o stampante Wi-Fi, ed il cliente riceve l'ordine quando richiesto.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/takeaway/takeaway-ristorante-ristopilot-infografica-funzionamento.jpg">
          </div>
      </div>
      
      <!-- NUOVO: FLUSSO CLIENTE (RITIRO / CONSEGNA, PAGAMENTO) -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Ordini takeaway: il cliente ordina da casa, paga come preferisce e sceglie ritiro o consegna 🏠💳
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il flusso è pensato per essere semplice per il cliente e sostenibile per il ristorante:
          il cliente sceglie dal menù digitale, invia l’ordine e decide <strong>come pagare</strong> e <strong>come ricevere</strong> il cibo.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Pagare subito con carta</strong> (perfetto per ridurre i tempi e confermare l’ordine).</li>
          <li><strong>Pagare alla consegna in contanti</strong>, se preferisci mantenere anche questa opzione.</li>
          <li><strong>Ritiro in sede (Asporto)</strong>: il cliente passa a ritirare l’ordine nel tuo ristorante.</li>
          <li><strong>Consegna a domicilio</strong>: il cliente riceve l’ordine tramite il rider del ristorante.</li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Così, il <strong>takeaway ristorante</strong> smette di essere una gestione “improvvisata” e diventa un canale ordinato,
          in cui cliente e staff sanno sempre cosa succede e quando.
        </p>
      </div>

      <!-- NUOVO: NOTIFICHE WHATSAPP + EMAIL -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway ristorante: notifiche automatiche via WhatsApp ed email per cliente e gestore 📩✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Ogni ordine deve essere “visibile” subito, senza rincorrere informazioni.
          Per questo, quando arriva un ordine takeaway, partono <strong>notifiche automatiche via WhatsApp ed email</strong>
          sia al cliente che ha ordinato, sia al gestore del ristorante.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il risultato è molto pratico: il cliente riceve conferma e si sente seguito, mentre tu e lo staff sapete immediatamente
          che è entrato un nuovo ordine, senza controlli manuali continui.
        </p>
      </div>

      <!-- SEZIONE: Come funziona -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Asporto e consegne a domicilio ristorante: come funziona nella pratica (senza tecnicismi) 🛵✅
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Il punto non è “avere il takeaway”. Il punto è <strong>gestirlo bene</strong>.
          Con Ristora.app imposti le regole del servizio e poi lavori con una routine semplice:
          gli ordini entrano, lo staff li prepara, la cassa li gestisce, e tu hai tutto tracciato.
        </p>

        <ol class="mt-6 list-decimal space-y-2 pl-6 text-base leading-7 text-gray-700">
          <li>Attivi <strong>Ordini da Asporto</strong> e/o <strong>Consegne a domicilio ristorante</strong>.</li>
          <li>Decidi <strong>orari, tempi di preparazione, preavvisi</strong> e gestione disponibilità.</li>
          <li>Configuri pagamenti: <strong>online con carta</strong> oppure <strong>alla consegna</strong>.</li>
          <li>Gli ordini entrano nel tuo flusso di lavoro, pronti per essere lavorati e incassati.</li>
        </ol>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Risultato: un servizio più affidabile per il cliente e un flusso più stabile per chi lavora nel locale.
        </p>
      </div>

      <!-- NUOVO: KDS + STAMPA CASSA / COPIE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Ordini takeaway: entrano direttamente in app e in stampa cassa (così tutti vedono subito che è arrivato) 🖨️📺
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Un ordine takeaway funziona davvero quando non resta “nascosto” in un angolo:
          deve arrivare subito dove serve. Per questo, gli ordini vengono notificati in app e via whatsapp, entrano direttamente nella lista degli ordini e vanno anche in <strong>stampa sulla stampante della cassa</strong>.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In questo modo, nel ristorante è chiaro a tutti che è entrato un nuovo ordine.
          E la stampa può includere le copie utili al flusso: <strong>una per i reparti produttivi</strong>,
          <strong>una per il cliente</strong> e <strong>una per il rider</strong>.
          Risultato? Meno dimenticanze, meno confusione e preparazione più puntuale. ✅
        </p>
      </div>

      <!-- SEZIONE: Impostazioni intelligenti -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway ristorante: impostazioni intelligenti per evitare stress e ritardi ⏱️
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          La differenza tra “takeaway che funziona” e “takeaway che ti mangia vivo” sta nelle regole.
          Ristora.app ti permette di configurare le impostazioni in modo pratico, così la tua giornata resta prevedibile.
        </p>

        <div class="mt-8 rounded-2xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Asporto e Consegne ordini: tempi, orari e disponibilità
          </h3>
          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Tempi di preparazione</strong>: imposti un tempo medio e riduci le sorprese.</li>
            <li><strong>Preavviso minimo</strong>: proteggi la cucina dai picchi improvvisi.</li>
            <li><strong>Orari settimanali</strong>: definisci quando accetti ordini e quando no (senza improvvisare).</li>
            <li><strong>Chiusure straordinarie</strong>: puoi disattivare temporaneamente asporto, delivery o entrambi, con motivazione chiara.</li>
          </ul>
        </div>

        <div class="mt-10 rounded-2xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-lg font-semibold text-gray-900">
            Consegne a domicilio ristorante: regole per costi e soglie (senza complicazioni)
          </h3>
          <ul class="mt-4 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
            <li><strong>Importo minimo ordine</strong>: filtri gli ordini poco sostenibili.</li>
            <li><strong>Gestione costo consegna</strong>: imposti le regole del delivery in modo coerente.</li>
            <li><strong>Soglia per consegna agevolata</strong>: incentivi carrelli più interessanti e ottimizzi i giri.</li>
          </ul>
        </div>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Takeaway Ottimizzazione Ordini</h3>
          <h4 class="font-normal text-sm mb-4">Con l'asporto Ristora.app riesci a gestire con facilità ordini provenienti da diverse fonti e a comunicare correttamente allo staff e al cliente lo stato dell'ordine.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="assets/images/media/modules/takeaway/takeaway-ristorante-ottimizzazione-ordini-ristopilot-infografica.jpg">
          </div>
      </div>

      <!-- SEZIONE: Pagamenti -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway ristorante: pagamenti online o alla consegna, senza confusione 💳🤝
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Alcuni clienti vogliono pagare subito. Altri preferiscono pagare alla consegna o al ritiro.
          Con Ristora.app puoi gestire entrambe le modalità: <strong>pagamento con carta online</strong> oppure <strong>pagamento in contanti</strong> e quando chiudi l’ordine, se serve, generi anche il documento fiscale corretto con il <a href="/registratore-telematico" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Registratore Telematico">Registratore Telematico</a>.
        </p>

        <p class="mt-4 text-base leading-7 text-gray-700">
          In pratica: tu decidi la regola, il sistema si adatta. ✅
        </p>
      </div>

      <!-- SEZIONE: Operatività con produzione e cassa -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Ordini da Asporto: dal click alla cucina (e alla cassa) con un flusso unico 🔁
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Quando l’ordine entra, deve diventare operativo in pochi secondi.
          Ristora.app mantiene il flusso ordinato: il <strong>takeaway ristorante</strong> non vive “fuori” dal gestionale,
          ma dentro la stessa logica con cui gestisci servizio, reparti e incasso.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Produzione più fluida</strong>: gli ordini sono pronti per essere lavorati senza passaggi extra.</li>
          <li><strong>Staff più coordinato</strong>: meno chiamate interne, meno “chi deve fare cosa?”.</li>
          <li><strong>Controllo reale</strong>: sai sempre cosa è in lavorazione e cosa è pronto.</li>
        </ul>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Questo è il vantaggio di un sistema pensato per la ristorazione: non ti chiede di cambiare abitudini,
          ti aiuta a renderle più veloci e più affidabili.
        </p>
      </div>

      <!-- SEZIONE: Benefici concreti -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway ristorante: vantaggi concreti per te e per i clienti 🎯
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Un servizio di <strong>asporto e consegne ordini</strong> ben gestito migliora l’esperienza cliente e alleggerisce il lavoro interno.
          Quando i processi sono chiari, anche i momenti di picco diventano più gestibili.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Asporto ristorante: meno errori, più velocità
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Meno passaggi manuali significa meno refusi, meno piatti rifatti, meno rimborsi e meno nervosismo.
              La cucina lavora su informazioni più pulite e il servizio si muove meglio.
            </p>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Ordini takeaway: più controllo sui tempi
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Orari, preavviso e tempi di preparazione impostano aspettative chiare.
              Il cliente capisce cosa aspettarsi e tu riduci le urgenze inutili.
            </p>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Consegne a domicilio ristorante: regole chiare, servizio sostenibile
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Importo minimo, costo consegna e soglie sono strumenti semplici ma potenti:
              aiutano a tenere il servizio in equilibrio senza “regalare” tempo e margine.
            </p>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              Takeaway ristorante: un canale che non ti ruba la giornata
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Quando il takeaway è integrato nella tua routine, non diventa un lavoro in più.
              Diventa un servizio stabile, con meno interruzioni e più continuità.
            </p>
          </div>
        </div>
      </div>

      <!-- SEZIONE: In sintesi -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Takeaway ristorante con Ristora.app: in sintesi
        </h2>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Se cerchi una gestione <strong>takeaway ristorante</strong> che sia davvero praticabile, la parola chiave è integrazione:
          link ordini condivisibile, menù digitale consultabile da casa, pagamenti flessibili e un flusso unico con produzione e cassa.
        </p>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>Distribuisci il <strong>link takeaway</strong> su sito, social, QR Code e campagne.</li>
          <li>Il cliente ordina da casa, paga con carta o alla consegna e sceglie <strong>ritiro (asporto)</strong> o <strong>delivery</strong>.</li>
          <li>Notifiche automatiche via <strong>WhatsApp</strong> ed <strong>email</strong> a cliente e ristorante.</li>
          <li>Ordini in <strong>KDS</strong> e in <strong>stampa cassa</strong> per rendere l’ordine visibile a tutto lo staff.</li>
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
              Il <strong>Takeaway</strong> funziona davvero quando è integrato: l’ordine entra nel flusso, va in produzione,
              arriva in cassa pronto da chiudere e, se serve, genera anche il documento fiscale corretto. In più, quei contatti
              possono diventare <strong>clienti che tornano</strong> (non solo “un ordine e via”). 🛍️⚡
            </p>
          </div>

          <!-- 5 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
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
                  Stessa logica del takeaway: l’ordine entra da solo nel sistema, senza chiamate e senza ricopiare.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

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
                  Produzione in tempo reale: le uscite arrivano al reparto giusto, con priorità e stati sempre visibili.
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
                  Takeaway, sala e produzione nello stesso flusso: incassi più rapidi, meno errori, stampa immediata quando serve.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/registratore-telematico"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🏛️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Registratore Telematico
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Chiudi l’ordine takeaway con documento fiscale corretto: scontrino/fattura, tracciato e pronto per i corrispettivi.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Vai al modulo
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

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
                  Trasforma chi ordina da casa in un contatto riattivabile: campagne mirate, coupon e fidelizzazione (con consensi chiari).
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
        <h3 class="text-xl font-semibold text-gray-900">✅ Vuoi vedere il takeaway in azione?</h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Richiedi una demo e scopri come impostare <strong>takeaway</strong>, <strong>asporto</strong> e <strong>consegne a domicilio</strong>
          con regole intelligenti e un flusso operativo più semplice.
          Le versioni di test disponibili sono limitate: se vuoi provarlo, questo è il momento giusto.
        </p>

        <div class="mt-6">
          <a href="/richiedi-demo#contact"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Richiedi demo
          </a>
        </div>

        <p class="mt-4 text-base leading-7 text-gray-700">
          Meno caos, più controllo, più qualità percepita. E un takeaway che lavora con te, non contro di te. 😄
        </p>
      </div>

    </div>
  </section>

</div>

@endsection
