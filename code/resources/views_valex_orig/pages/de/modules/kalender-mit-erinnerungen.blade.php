@extends('layouts.landing')

@section('title')
Restaurantkalender: Veranstaltungen, Fristen und automatische Erinnerungen | Risto Pilot
@endsection

@section('meta_description')
Organisieren Sie die Veranstaltungen und Fristen Ihres Lokals in einem einzigen Kalender und erhalten Sie automatische Erinnerungen über WhatsApp. Schluss mit dem Vergessen – behalten Sie Aufgaben und Termine stets im Blick.
@endsection

@section('og_title')
Restaurantkalender: Veranstaltungen, Fristen und automatische Erinnerungen | Risto Pilot
@endsection

@section('og_description')
Organisieren Sie die Veranstaltungen und Fristen Ihres Lokals in einem einzigen Kalender und erhalten Sie automatische Erinnerungen über WhatsApp. Schluss mit dem Vergessen – behalten Sie Aufgaben und Termine stets im Blick.
@endsection

@section('meta_keywords')
restaurantkalender, kalender restaurant software, online restaurantkalender, restaurant kalender software, fristenverwaltung restaurant, WhatsApp erinnerungen restaurant, veranstaltungsmanagement restaurant, digitaler restaurantkalender, erinnerungen gastronomie fristen, organisation restaurant aktivitäten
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
      background-image: url('{{asset('assets/images/media/modules/pagina-calendario-ristorante.jpg')}}');
    }

    [data-nav-layout=horizontal] .landing-body .section {
      padding-bottom: 0px;
    }
  </style>

  <div class="landing-banner" id="home">
    <section class="section !pt-[6rem]">
      <div class="container main-banner-container !pt-3 sm:!pt-[6rem]">
        <div class="grid grid-cols-12 gap-x-6">
          <div class="xxl:col-span-1 xl:col-span-1 lg:col-span-1 md:col-span-1 col-span-1"></div>
          <div class="xxl:col-span-10 xl:col-span-10 lg:col-span-10 md:col-span-10 col-span-10">
            <div class="py-4 pb-lg-0 text-center">
              <div class="mb-3 hidden lg:block md:block">
                <h5 class="font-semibold text-fixed-white op-9">
                  Restaurantkalender: Fristen im Griff, nichts mehr vergessen
                </h5>
              </div>
              <p class="landing-banner-heading mb-3 cursor-default">
                Jede Aktivität wird zu einer klaren und nachvollziehbaren Erinnerung
              </p>
              <div class="fs-16 mb-5 text-fixed-white op-7">
                Erstelle Ereignisse und Fristen, weise sie dir selbst oder dem Team zu und erhalte Benachrichtigungen in der App oder auf WhatsApp am selben Tag und 1 Stunde vorher. Überwache administrative oder persönliche Fristen, Rechnungen, wiederkehrende Zahlungen und F24-Formulare. Das Ergebnis? Weniger Stress, weniger Fehler und ein besser organisiertes Restaurant.
              </div>
              <div class="py-14 pb-4 text-center">
                <a href="/{{app()->getLocale()}}/request-demo#contact" class="ti-btn-primary border-2 border-white p-6 rounded-md !text-white py-6 text-2xl">
                  Demo anfordern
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
                  <a class="flex items-center text-primary hover:text-primary dark:text-primary" href="/de/funktionen" title="Funktionen">
                      Funktionen
                      <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-gray-300 dark:text-white/10 rtl:rotate-180"></i>
                  </a>
              </li>
              <li class="text-sm text-gray-500 dark:text-white/70 hover:text-primary truncate" aria-current="page">
                  Kalender
              </li>
          </ol>
      </div>

      <!-- HERO -->
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 md:text-4xl">
          Restaurantkalender
        </h1>

        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 md:text-2xl">
            Entdecke, wie du Aufgaben oder Fristen organisierst und Erinnerungen auf WhatsApp oder in der App erhältst, damit du nie wieder etwas vergisst 📅✅
        </h2>

        <p class="mt-6 text-lg leading-8 text-gray-700">
          In einem Restaurant gibt es unendlich viele Dinge, an die man denken muss: HACCP-Fristen, Wartungen, Kontrollen, Zahlungen, Inventuren, Einkäufe (die mit der <a href="/de/funktionen/lieferantenbestellungen-und-einkaufsliste" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Intelligente Einkaufsliste">Einkaufsliste für Restaurants</a> verknüpft werden können), Briefings,
          saisonale Veranstaltungen. Das Problem ist nicht „zu wissen, was zu tun ist“: Es ist, <strong>sich im richtigen Moment daran zu erinnern</strong>, ohne Zeit zu verlieren und ohne Stress.
        </p>

        <p class="mt-6 text-lg leading-8 text-gray-700">
          Mit dem <strong>Restaurantkalender mit automatischen Erinnerungen</strong> von Risto Pilot erstellst du Ereignisse und Fristen, weist sie zu (auch dem Team)
          und erhältst Benachrichtigungen <strong>in der App oder über WhatsApp</strong> am Tag der Aktivität und <strong>1 Stunde vorher</strong>.
          Das Ergebnis? Weniger Vergessen, mehr operative Ordnung und klarere Verantwortlichkeiten. 😄
        </p>

        <ul class="mt-8 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li>✅ Automatische Erinnerung am Tag des Ereignisses und 1 Stunde vorher (in der App oder auf WhatsApp)</li>
          <li>✅ Ereignisse und Fristen nach Abteilungen (Küche, Gastraum, Bar, Verwaltung, Lager)</li>
          <li>✅ Mitarbeiter aktivieren: Jede Person erhält Erinnerungen für ihre eigene Arbeit</li>
          <li>✅ Morgendliche Zusammenfassung der Aktivitäten (falls vorhanden) + Benachrichtigung vor der Aktivität</li>
        </ul>
      </div>


      <!-- COSA FA -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Fristenkalender für Restaurants: Was du erstellen kannst und wie er dir Zeit spart ⏱️
        </h2>

        <p class="mt-6 text-base leading-7 text-gray-700">
          Der <strong>Fristenkalender für Restaurants</strong> dient dazu, eine „aus dem Kopf“ geführte Verwaltung in einen wiederholbaren Ablauf zu verwandeln.
          Anstatt dem Team mit verstreuten Nachrichten und Erinnerungen hinterherzulaufen, legst du wichtige Ereignisse
          einmal fest und lässt dich vom System benachrichtigen, wenn es wirklich nötig ist.
        </p>

        <div class="mt-8 space-y-8">
          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant-Eventkalender: Fristen und Ereignisse mit automatischen Benachrichtigungen 🔔
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Du erstellst ein Ereignis oder eine Frist (einmalig oder wiederkehrend), wählst aus, wer sich darum kümmern soll, und legst Erinnerungen fest:
              <strong>am Tag der Aktivität</strong> und <strong>1 Stunde vorher</strong>. 
              Die Benachrichtigungen findest du immer im Dashboard (in der <strong>App</strong>) und, wenn du möchtest, auch auf <strong>WhatsApp</strong>, um das „Vergessen“ auf ein Minimum zu reduzieren.
            </p>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurantkalender mit automatischen Erinnerungen: weniger Chats, klarere Verantwortlichkeiten ✅
            </h3>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Eine Frist ist nicht nützlich, wenn nicht klar ist, „wer sie erledigt“.
              Der Kalender hilft dabei, Arbeit im Laufe der Zeit sichtbar und nachvollziehbar zu machen: zugewiesene Aufgaben, pünktliche Erinnerungen, kein „Ich habe es übersehen“ mehr.
              Es ist eine kleine methodische Änderung, die den Betrieb jede Woche verbessert.
            </p>
          </div>
        </div>
      </div>


      <!-- TEAM -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurantkalender: Mitarbeiter aktivieren und dem Team helfen, besser zu arbeiten 👥
        </h2>

        <p class="mt-6 text-base leading-7 text-gray-700">
          Der Kalender ist nicht „nur für den Inhaber“. Wenn du Mitarbeiter aktivierst, können sie den <strong>Restaurantkalender</strong> nutzen, um
          ihre eigenen Arbeitsaufgaben und Fristen einzutragen und Benachrichtigungen in der App-Dashboard und über WhatsApp zu erhalten (wenn sie für WhatsApp-Nachrichten aktiviert sind).
          So wird das Restaurant besser organisiert, ohne dass du alles persönlich überwachen musst.
        </p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Restaurantkalender mit automatischen Erinnerungen: morgendliche Zusammenfassung + Hinweis vor der Aktivität ☀️
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Jedes Teammitglied kann eine <strong>morgendliche Zusammenfassung</strong> der geplanten Aktivitäten (falls vorhanden)
            und einen <strong>Hinweis vor der Aktivität</strong> erhalten. Das ist perfekt für <a href="/de/funktionen/dienstplan" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Personal-Schichtverwaltung">Schichten</a> und Abteilungen: Wer zur Arbeit kommt, weiß, was zu tun ist,
            und der Service startet reibungsloser.
          </p>
        </div>
      </div>


      <div class="container mt-4 text-center">
          <h3 class="font-semibold mb-4">Kalender für Fristen und Ereignisse im Restaurant</h3>
          <h4 class="font-normal text-sm mb-4">Verpasse nie wieder wichtige Fristen und Ereignisse für dich und deine Mitarbeitenden.</h4>
          <div style="position: relative;  overflow: hidden; max-width: 100%; background-color: #000;">
              <img src="/assets/images/media/modules/calendario/pagina-calendario-ristorante-infografica.jpg" alt="Infografik der Restaurantkalender-Seite in Risto Pilot">
          </div>
      </div>

      <!-- ESEMPI UTILISSIMI -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Fristenkalender für Restaurants: praktische Beispiele für Aufgaben, die du eintragen kannst 🧠
        </h2>

        <p class="mt-6 text-base leading-7 text-gray-700">
          Ein Kalender funktioniert, wenn er dich an die richtigen Dinge in der richtigen Häufigkeit erinnert.
          Die Produktionsabteilungen des Restaurants, die Unternehmensverwaltung oder einzelne Mitarbeitende müssen sich an Fristen erinnern, manchmal auch an wiederkehrende, und rechtzeitig handeln, um organisatorische Probleme oder Sanktionen zu vermeiden.
          Unten findest du einige konkrete Ideen, nach Bereichen aufgeteilt, die auf dein Unternehmen angewendet werden könnten.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-10 sm:grid-cols-2">
          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurant-Eventkalender: Hygiene und Lebensmittelsicherheit (HACCP) 🧼
            </h3>
            <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
              <li>Temperaturprotokolle (Kühl-/Gefrierzellen, Kühltheke) – täglich oder pro Schicht.</li>
              <li>Geplante Reinigungen und Desinfektionen (Flächen, Geräte, Dunstabzugshauben) – täglich/wöchentlich.</li>
              <li>Kontrolle von Ablaufdaten und FIFO/FEFO-Rotation – täglich oder wöchentlich.</li>
              <li>Interne Audits, Allergene, regelmäßige Kontrollen – monatlich/vierteljährlich.</li>
            </ul>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Fristenkalender für Restaurants: Wartung und technische Kontrollen 🔧
            </h3>
            <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
              <li>Reinigung von Hauben-/Leitungsfiltern – monatlich/vierteljährlich.</li>
              <li>Wartung von Kühlschränken/Kühlzellen und Dichtungskontrollen – monatlich/vierteljährlich.</li>
              <li>Feuerlöscher und Sicherheit (Tests/Kontrollen) – nach Kalender für jede einzelne Frist.</li>
              <li>Spülmaschine, Wasserenthärter, Filter – täglich + regelmäßige Grundreinigung.</li>
            </ul>
          </div>

          <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurantkalender: Lager, Einkäufe und Inventuren 📦
            </h3>
            <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
              <li>Inventur von Lebensmitteln/Getränken/Verpackungen – wöchentlich oder monatlich.</li>
              <li>Kontrolle der Mindestbestände pro Abteilung – wöchentlich.</li>
              <li>Prüfung von Lieferungen und Dokumenten (Lieferscheine/Rechnungen) – täglich.</li>
              <li>Retouren-/Nichtkonformitätsmanagement – innerhalb von 24–48 Stunden nach Lieferung.</li>
            </ul>
          </div>

          <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
            <h3 class="text-lg font-semibold text-gray-900">
              Restaurantkalender mit automatischen Erinnerungen: Gastraum, Reputation und Verwaltung 💼⭐
            </h3>
            <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-7 text-gray-700">
              <li>Briefing vor dem Service (<a href="/de/funktionen/reservierungen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Reservierungsagenda in der Risto Pilot App">Reservierungen</a>, Allergene, Tagesangebote) – bei jedem Service.</li>
              <li>Kontrolle und Beantwortung von Bewertungen – täglich/wöchentlich (oder Sammlung von Feedback nach dem Service mit <a href="/de/funktionen/kundenumfragen" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kundenumfrage">Kundenumfrage</a>).</li>
              <li>Wiederkehrende Zahlungen (Miete, Nebenkosten, Einkaufsliste der Lieferanten) – monatlich.</li>
              <li>Steuerfristen und F24 (Steuerberater, MwSt., Sozialabgaben usw.) – Jahreskalender mit frühzeitigen Erinnerungen.</li>
            </ul>
          </div>
        </div>

        <div class="mt-10 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h3 class="text-lg font-semibold text-gray-900">
            Fristenkalender für Restaurants: saisonale und einmalige Ereignisse (mit mehrstufigen Erinnerungen) 🎉
          </h3>
          <p class="mt-3 text-base leading-7 text-gray-700">
            Für besondere Fristen oder spezielle Veranstaltungen bzw. Themenabende (unterstützt durch <a href="/de/funktionen/kunden-und-marketing" class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600" title="Kundenverwaltung & Marketing">Kundenverwaltung & Marketing</a>), die eine langfristige Planung und Organisation erfordern (Weihnachten, Silvester, Valentinstag, saisonale Menüs, Catering), funktioniert ein „mehrstufiger“ Ansatz sehr gut:
            Erinnerungen <strong>60/30/14 Tage</strong> vorher und dann am Tag des Ereignisses + 1 Stunde vorher.
            So organisierst du alles im Voraus und gerätst nicht in Eile, wenn es schon zu spät ist.
          </p>
        </div>
      </div>


      <!-- COME USARLO BENE -->
      <div class="mx-auto mt-10 max-w-4xl sm:mt-16">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
          Restaurantkalender: wie man nützliche Erinnerungen einrichtet 🎯
        </h2>

        <ul class="mt-6 list-disc space-y-3 pl-6 text-base leading-7 text-gray-700">
          <li><strong>Weise immer eine verantwortliche Person zu</strong>: „Wer macht was?“ ist wichtiger als die Erinnerung selbst.</li>
          <li><strong>Nutze mehrstufige Erinnerungen</strong> nur für kritische Dinge (Wartungen, Verlängerungen, Steuerfristen).</li>
          <li><strong>Pro Schicht</strong>: Tätigkeiten wie Temperaturkontrollen oder Briefings funktionieren besser, wenn sie an den Service gebunden sind.</li>
          <li><strong>Morgendliche Zusammenfassung</strong>: nützlich für die Person, die öffnet, und für diejenige, die den Tag koordiniert.</li>
        </ul>
      </div>

      <!-- MODULI CORRELATI -->
      <div class="mx-auto mt-16 max-w-4xl sm:mt-20">
        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
          <div>
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
              Verwandte Module 🔗
            </h2>
            <p class="mt-3 text-base leading-7 text-gray-700">
              Der <strong>Restaurantkalender mit Erinnerungen</strong> macht die Organisation wirklich „operativ“, wenn er mit
              Schichten, Anwesenheiten und wiederkehrenden Aktivitäten wie Nachbestellungen und Kontrollen verbunden ist. So werden Fristen zu Aktionen, nicht zu Stress.
            </p>
          </div>

          <!-- 4 righe separate -->
          <div class="mt-8 grid grid-cols-1 gap-4">
            <a href="/de/funktionen/dienstplan"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🗓️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Dienstplan
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Du planst Schichten und findest sie im Fristenfluss wieder: Änderungen, Abdeckungen und Vertretungen werden einfacher und nachvollziehbar.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/mitarbeiter-zeiterfassung"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                ⏱️
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Zeiterfassung &amp; Mitarbeiter
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Anwesenheiten, Stunden und Kosten: Mit Erinnerungen kannst du operative Kontrollen (Schließung, Lieferungen, Überprüfungen) im Blick behalten und alles geordnet halten.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
                  <svg class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a1 1 0 0 1 1-1h9.586L11.293 6.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414-1.414L13.586 11H4a1 1 0 0 1-1-1z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </span>
            </a>

            <a href="/de/funktionen/lieferantenbestellungen-und-einkaufsliste"
              class="group flex items-start gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gray-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-600">
              <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white">
                🛒
              </span>
              <span>
                <span class="block text-base font-semibold text-gray-900 group-hover:text-indigo-700">
                  Intelligente Einkaufsliste
                </span>
                <span class="mt-1 block text-sm leading-6 text-gray-700">
                  Du legst Nachbestellfristen und wiederkehrende Aufgaben fest: weniger Vergessen, weniger Last-Minute-Notfälle, mehr Kontrolle über den Einkauf.
                </span>
                <span class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700">
                  Zum Modul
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
          Restaurantkalender mit automatischen Erinnerungen: Jetzt ausprobieren (begrenzte Tests) 🚀
        </h3>
        <p class="mt-4 text-base leading-7 text-gray-700">
          Möchtest du live sehen, wie der <strong>Fristenkalender für Restaurants</strong> mit Erinnerungen in der App und auf WhatsApp,
          morgendlicher Zusammenfassung und Hinweisen vor der Aktivität funktioniert?
          <strong>Teste die Suite jetzt</strong>: Die verfügbaren Testversionen sind begrenzt.
        </p>
        <div class="mt-6">
          <a href="/{{app()->getLocale()}}/request-demo#contact"
             class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm ring-1 ring-indigo-600/10 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600">
            Demo anfordern
          </a>
        </div>
        <p class="mt-6 text-base leading-7 text-gray-700">
          Weniger Vergessenes. Mehr Ordnung. Mehr Zeit, um Gastronomie richtig zu machen. 🍽️
        </p>
      </div>

    </div>
  </section>



</div>

@endsection