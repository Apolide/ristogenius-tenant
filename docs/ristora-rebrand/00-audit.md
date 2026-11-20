# Ristora.app — audit frontend read-only

Data audit: 20 novembre 2026. Questa fase ha ispezionato i file e lo stato dei servizi senza modificare codice applicativo, dipendenze, asset, database, Docker o blueprint. I soli file prodotti sono i documenti in questa directory.

## Ambito e percorsi verificati

| Ruolo | Percorso reale | Esito |
|---|---|---|
| Applicazione | `/home/toni/Projects/ristopilot/saas-infra/ristopilot-tenant` (`code/` è la root Laravel) | leggibile |
| Blueprint Valex | `/home/toni/Projects/ristopilot/saas-infra/spruko-valex-admin-tailwind-css` | leggibile, non modificata |
| Brand kit | `/home/toni/Projects/ristopilot/saas-infra/ristora-brandkit-v1` | leggibile, non modificato |

Sono stati letti tutti i materiali prioritari del brand kit, gli SVG e l'inventario PNG; `anteprima-web.html`, `anteprima-desktop.png` e `anteprima-mobile.png` sono stati trattati esclusivamente come riferimenti visivi. Le schermate mostrate non corrispondono alle viste di produzione.

## Sintesi esecutiva

1. Il progetto reale non è Laravel 12: il lock installato dichiara **Laravel 11.34.2**. L'integrazione va progettata sullo stack reale, non sul presupposto del prompt.
2. Valex è effettivamente la variante Tailwind, ma è **ibrida a livello di API e markup**: Tailwind 3 genera le utility; Sass aggiunge componenti con nomi Bootstrap (`.row`, `.col-*`, `.form-control`, `.btn`, `.badge`, `.modal`); nel markup restano attributi `data-bs-*`; Preline gestisce molte interazioni `data-hs-*`; Popper e numerosi plugin sono caricati come asset statici. Non risulta un pacchetto Bootstrap installato né un bundle Bootstrap esplicitamente caricato nei layout principali.
3. Esistono due pipeline parallele: Vite compila Sass/Tailwind e icone, mentre molti JS/CSS Valex sono serviti direttamente da `public/assets`. `resources/js/app.js` è un entrypoint Vite ma non è incluso nei layout esaminati.
4. Il gestionale usa due copie quasi uguali del layout principale: `layouts.app` per Blade classico e `components.layouts.app` come layout Livewire predefinito. Una modifica al solo layout sbagliato produrrebbe un rebrand parziale.
5. `/manage` non è una dashboard KPI: punta allo stesso componente della pagina prenotazioni. `/manage/statistics` è la schermata esistente più vicina a una dashboard analitica, ma è riservata al ruolo admin.
6. Il branding tenant è già separato e funzionante (`TenantProfile`, `TenantBrandingService`, `tenant-assets/{tenant}/logo`). Non deve essere sostituito dagli asset Ristora.
7. La webapp è responsive, non esiste un'app mobile distinta. La navigazione Valex dipende strettamente da classi, ID e attributi del markup.
8. Non esistono manifest PWA applicativi o riferimenti a `site.webmanifest`; il manifest del kit è un esempio e non può essere copiato senza decidere scope, start URL e comportamento in ambiente multi-tenant.

## Stack effettivo

Versioni risolte dai lock file:

| Tecnologia | Versione reale | Evidenza |
|---|---:|---|
| PHP richiesto | `^8.2` | `code/composer.json` |
| Laravel | `11.34.2` | `code/composer.lock` |
| Livewire | `3.5.16` | `code/composer.lock` |
| Jetstream | `5.3.3` | `code/composer.lock` |
| Fortify | `1.25.0` | `code/composer.lock` |
| Tailwind CSS | `3.4.15` | `code/package-lock.json` |
| Vite | `5.4.11` | `code/package-lock.json` |
| laravel-vite-plugin | `1.1.1` | `code/package-lock.json` |
| Sass | `1.101.3` | `code/package-lock.json` |
| PostCSS / Autoprefixer | `8.4.49` / `10.4.20` | `code/package-lock.json` |
| Preline | `2.5.1` | `code/package-lock.json` |
| PHPUnit | `11.4.4` | `code/composer.lock` |

Librerie UI principali risolte: ApexCharts 3.54.1, Chart.js 3.9.1, Choices 10.2.0, Flatpickr 4.6.13, FullCalendar 5.11.5, Simplebar 5.3.9, Swiper 8.4.7, SweetAlert2 11.14.5, Tabulator 5.6.1, Tom Select 2.4.1, FilePond 4.32.5 e Awesome Notifications 3.1.3. Il catalogo `package.json` contiene inoltre ECharts, Grid.js, Dropzone, Quill, Leaflet e altri plugin Valex.

La blueprint originale usa Tailwind 3.4.x, Sass e Gulp. L'app ha trasposto gli asset in Laravel/Vite, aggiornato vari pacchetti e modificato tutti i file core confrontati (`style.scss`, `_variables.scss`, `main.js`, `defaultmenu.js`, `switch.js`, `custom.js`): non è sicuro ricopiare file dalla demo.

## Pipeline CSS e JavaScript

### Entrypoint Vite

`code/vite.config.js` compila:

- `resources/assets/scss/style.scss` — bundle globale Valex + Tailwind;
- `resources/assets/scss/tenant-public-form.scss` — stile isolato per moduli pubblici tenant;
- `resources/assets/css/icons.css` — icon font;
- `resources/js/app.js` — importa soltanto `resources/js/bootstrap.js`, ma non viene richiesto dai layout censiti.

`style.scss` importa, nell'ordine, Google Fonts (Roboto, Montserrat, Archivo/Noto/Nunito), direttive Tailwind, `_variables.scss`, custom, layout, pagine, plugin, switcher e componenti Tailwind/Valex. Non è presente un preset Tailwind separato. `tailwind.config.js` usa `darkMode: "class"`, plugin Forms e Preline, e breakpoint non standard: `sm 480`, `md 768`, `lg 992`, `xl 1200`, `xxl 1400`, `xxxl 1800`.

Il file contiene un probabile difetto preesistente: il colore `tealmain` usa `rgb(var(-teal))`, con un solo trattino. Non è parte del rebrand, ma va corretto o escluso con una PR separata.

### Matrice di caricamento reale

| Superficie | CSS | JS/layout |
|---|---|---|
| Gestionale Blade | Vite `style.scss` + `icons.css`; Simplebar, Pickr, Awesome Notifications statici | `manage-theme.js` sulle URL `/manage*`, `main.js` nel `<head>`; a fondo pagina Popper, Pickr, `defaultmenu.js`, `switch.js`, `sticky.js`, Simplebar, Preline, `custom.js`, notifiche, Livewire |
| Gestionale Livewire | stessa pipeline, ma tramite `components/layouts/app.blade.php` | stesso stack; layout distinto |
| Landing `/` | Vite `style.scss` + `icons.css`; Simplebar, Pickr, Swiper | Popper, Pickr, Swiper, `defaultmenu.js`, `landing.js`, `switch.js`, Preline, Simplebar, `sticky.js`; Google Analytics |
| Auth | Vite `style.scss` + `icons.css`; Simplebar, Pickr, Swiper | `authentication-main.js`, `show-password.js` |
| Moduli/prenotazioni pubbliche tenant | Vite `style.scss` + `tenant-public-form.scss` | Livewire auto-iniettato; stack CSS tenant con variabili runtime |
| Menu digitale | Vite `style.scss` | Livewire; stile pubblico specifico nella view |
| `guest` e `menu` legacy | `public/assets/css/style.min.css` statico, non Vite | stack Valex statico + Livewire |
| Legal | Vite `style.scss` | nessuno stack interattivo globale |

Il doppio uso di sorgenti in `resources/assets` e copie compilate/statiche in `public/assets` crea rischio di deriva. Il manifest Vite attuale include i tre entrypoint CSS e `app.js`, ma i layout non includono `app.js`.

## Tema, switcher e markup vincolante

Il nodo `<html>` usa principalmente:

- `class="light|dark"`;
- `data-nav-layout="vertical|horizontal"`;
- `data-vertical-style="default|closed|icontext|overlay|detached|doublemenu"`;
- `data-nav-style="menu-click|menu-hover|icon-click|icon-hover"`;
- `data-menu-styles="light|dark|color|gradient|transparent"`;
- `data-header-styles="light|dark|color|gradient|transparent"`;
- `data-toggled`, `data-width`, `data-page-style`, `data-header-position`, `data-menu-position` e `bg-img`.

`main.js`, `defaultmenu.js`, `switch.js` e gli SCSS switcher leggono questi valori e numerose chiavi `localStorage` con prefisso `valex`. Il gestionale ha anche `manage-theme.js`, che usa la chiave separata `ristopilotManageTheme`, sincronizza `.dark`, `data-header-styles`, `data-menu-styles` e si riaggancia su `livewire:navigated`. Questa duplicazione può produrre preferenze incoerenti tra landing e gestionale.

Non vanno rinominati o rimossi, durante il rebrand:

- `#sidebar`, `.main-sidebar`, `.main-menu`, `.main-content`, `.sidemenu-toggle`;
- `#responsive-overlay`, `.slide`, `.has-sub`, `.slide-menu`, `.side-menu__item`;
- attributi Preline `data-hs-*`, attributi residui `data-bs-*`, ID di modal/tab/dropdown;
- classi di stato aggiunte a runtime (`open`, `active`, `collapsed`, valori `data-toggled`).

Preline è caricato come script globale e si basa sul markup. Non è stata trovata una reinizializzazione globale esplicita dopo ogni morph Livewire; i componenti interattivi sostituiti dinamicamente dovranno essere testati e, se necessario, reinizializzati con hook idempotenti. Alpine non è una dipendenza npm esplicita: è fornito dal runtime Livewire 3; sono presenti `x-data` e `Alpine.data` nelle viste.

## Layout, viste e superfici

Inventario: 283 viste Blade, 96 classi Livewire, 111 view Livewire, 38 layout/partial/component condivisi e 107 dichiarazioni `Route::get` nel solo `routes/web.php`.

### Layout principali

- `resources/views/layouts/app.blade.php`: layout Blade gestionale con `@yield`.
- `resources/views/components/layouts/app.blade.php`: layout componente e default Livewire (`config/livewire.php`), con slot, titolo dinamico e stack head.
- `resources/views/layouts/landing.blade.php`: sito pubblico piattaforma.
- `resources/views/layouts/auth.blade.php`: login, registrazione, password reset.
- `resources/views/layouts/customer-booking.blade.php`: prenotazioni, coupon e form tenant.
- `resources/views/layouts/digital-menu.blade.php`: menu e ordini pubblici tenant.
- `resources/views/layouts/guest.blade.php`, `menu.blade.php`: layout legacy statici.
- `resources/views/layouts/legal.blade.php`: contenuti legali.
- header/sidebar/footer a ruoli in `resources/views/layouts/{header,sidebar,footer}/`.

`app.blade.php` e `components/layouts/app.blade.php` differiscono solo in punti piccoli ma importanti (titolo/meta, `@yield` contro slot, stack head); devono essere mantenuti coerenti o consolidati in una fase esplicitamente approvata.

### Rotte e candidati POC reali

| Funzione | Rotta | Implementazione | Layout/dipendenze |
|---|---|---|---|
| Homepage piattaforma | `GET /` nel gruppo `Route::domain(env('DOMAIN'))` | `resources/views/welcome.blade.php` | `layouts.landing`, `layouts.sidebar.landing`, landing SCSS/JS, Swiper, asset immagini. La rotta è dichiarata due volte in modo equivalente. |
| Ingresso gestionale | `GET /manage`, nome `manage` | `App\Livewire\Bookings\BookingIndex` | layout Livewire gestionale, auth Sanctum e permesso bookings |
| Prenotazioni | `GET /manage/bookings`, nome `bookings.index` | stesso `BookingIndex` e `livewire/bookings/booking-index.blade.php` | filtri URL, modali, tabella/cards responsive, partial `timeslot-stats` e `table-picker-modal` |
| Analisi/dashboard candidata | `GET /manage/statistics`, nome `statistics.index` | `StatisticsController`, `statistics/index.blade.php` | layout Blade gestionale, ruolo admin, Chart.js statico, JS inline |
| Prenotazione cliente | URL firmate `/customer/bookings/{customer}/{booking}/{language}` | `PublicBookingShow/Edit` | layout `customer-booking`, brand e logo tenant |
| Form marketing tenant | `/form/{language}/{form:slug}` | `Marketing\Forms\PublicForm` | layout `customer-booking`, stile e asset configurabili per form |
| Menu tenant | `/menu/{language}/{menu:slug}` | `Menu\PublicMenu` | layout `digital-menu`, colori tenant/menu inline |

Non esiste una schermata dashboard gestionale autonoma equivalente al mockup del brand kit. Per una POC senza routing o business logic nuovi, `/manage/statistics` è la candidata consigliata. Se la dashboard deve coincidere con `/manage`, occorre approvare se mantenere la lista prenotazioni come home oppure introdurre in futuro una nuova pagina/rotta.

## Brand piattaforma e brand tenant

### Asset piattaforma attuali

I loghi RistoPilot sono in `public/assets/images/brand-logos/` e sono referenziati da header, sidebar, landing, auth, mail e metadata. Le versioni sorgente omonime in `resources/assets/images/brand-logos/` non coincidono sempre per dimensione con quelle pubbliche. Il favicon applicativo è sia `code/public/favicon.ico` sia `public/assets/images/brand-logos/favicon.ico`.

Punti piattaforma candidati per il futuro:

- favicon/meta/layout: entrambi i layout app, landing, auth e gli eventuali legacy;
- logo shell: `layouts/header/base.blade.php` e `layouts/sidebar/base.blade.php`, con tutte le varianti desktop/toggle/dark/white;
- landing: `welcome.blade.php` e `layouts/sidebar/landing.blade.php`;
- mail: `resources/views/vendor/mail/html/header.blade.php`;
- token: nuovo partial Sass dedicato importato da `style.scss`, più mapping Tailwind 3 in `tailwind.config.js`;
- PWA: nuovo manifest pubblico e link nei soli layout approvati, dopo definizione di scope e start URL.

### Area tenant da preservare

`TenantProfile` usa Spatie Media Library con collection `logo`; `TenantBrandingService` restituisce nome, indirizzo e `logo_url`; `TenantPublicAssetService` pubblica sotto `public/tenant-assets/{tenant-slug}/logo/`. `components/public/header`, `footer` e `page` visualizzano questi dati. `tenant-public-form.scss` e `FormStyleService` usano token `--tenant-form-*` configurabili per cliente.

Gli asset Ristora non devono entrare in `tenant-assets`, nella collection `logo`, nei token `--tenant-form-*`, nel menu pubblico del ristorante o nelle impostazioni marketing tenant. Il brand piattaforma può comparire eventualmente come attribution separata, solo dopo approvazione prodotto.

## Responsive e stato mobile

La stessa app Laravel/Livewire gestisce desktop e mobile. Il layout Valex usa sidebar collassabile, overlay responsive e breakpoints Tailwind personalizzati. La pagina prenotazioni possiede presentazioni responsive (tabella/azioni/modali), mentre landing e alcuni layout legacy contengono molte classi e regole inline storiche. Non è presente una bottom navigation equivalente al mockup del kit: aggiungerla sarebbe una nuova scelta UX, non un semplice rebrand.

Validazione minima futura: 1440 px, 768 px e 390 px, sia light sia dark, con test di sidebar/menu/overlay, zoom testo, focus tastiera, touch target, overflow tabelle e modali. Aqua Green non deve essere usato con testo bianco, come specificato dal kit.

## Docker, test e screenshot

`docker-compose.yml` definisce PHP-FPM, nginx e Redis. `docker-compose-dev.yml` aggiunge MySQL 8, phpMyAdmin e Mailhog; nginx espone normalmente la porta host 8002. I Dockerfile usano PHP 8.2 Alpine. Il file production Compose usa ancora la chiave `version`, segnalata da Docker come obsoleta.

Al momento dell'audit `docker compose ps` non ha restituito container attivi. Sul sistema host non sono disponibili `php`, `node` o `npx`; `vendor/` e `node_modules/` esistono, ma l'esecuzione prevista è nei container. Non sono stati quindi lanciati `artisan route:list`, PHPUnit o build Vite.

Script npm disponibili: `npm run dev` e `npm run build`. PHPUnit usa MySQL `ristopilot_tenant_testing`; sono presenti suite estese per prenotazioni, layout/sidebar, statistiche, autenticazione, tenant profile, marketing e moduli pubblici. Test mirati utili: `Feature/Layout/SidebarMenuTest.php`, `Feature/Bookings/BookingIndexShowAllTest.php`, `Feature/Bookings/BookingLocalizationTest.php`, `Feature/Statistics/StatisticsTest.php`, `Feature/Profile/TenantProfileSettingsTest.php`, `Feature/Bookings/PublicBookingTest.php` e `Feature/Marketing/MarketingFormsTest.php`.

Firefox è disponibile sull'host, ma non risultano Playwright, Puppeteer o Cypress nel lock. Screenshot manuali sono possibili quando lo stack dev e dati fixture controllati sono attivi; screenshot automatizzati richiederebbero una decisione separata su un runner, senza installarlo in questa fase.

## Criticità e rischi

| Priorità | Rischio | Mitigazione proposta |
|---|---|---|
| Alta | Presupposto Laravel 12 errato | basare ogni modifica su Laravel 11.34.2; valutare upgrade separatamente |
| Alta | Due layout app quasi duplicati | modifiche atomiche su entrambi o consolidamento prima del rollout |
| Alta | JS Valex accoppiato a ID/classi/data attribute | mantenere markup comportamentale invariato e fare smoke test per viewport |
| Alta | Collisione brand piattaforma/tenant | namespace `--rs-*`; asset piattaforma separati da `tenant-assets` e `--tenant-form-*` |
| Alta | Due gestioni dark mode/localStorage | scegliere una sola strategia di mapping, senza introdurre `[data-rs-theme]` parallelo |
| Media | Pipeline Vite + asset statici e duplicati | definire per ogni layout una sola fonte; non editare bundle/minificati |
| Media | 23.805 occorrenze `!important` negli asset CSS/SCSS esaminati e 173 style attribute Blade | adapter a specificità controllata; niente override globali massivi |
| Media | Font attuali multipli e Google-hosted; Manrope/Inter non inclusi | decidere hosting, privacy, pesi e fallback prima della POC |
| Media | Manifest kit con `/` globale in ambiente tenant | definire id/scope/start_url e se la PWA è piattaforma, gestionale o tenant |
| Media | Componenti Preline/plugin dopo morph Livewire | inizializzazione idempotente e `wire:ignore` solo sui widget che possiedono il DOM |
| Media | Landing monolitica con CSS/SVG/iframe inline | rebrand per sezioni; nessuna riscrittura totale durante POC |
| Bassa | Duplicati `routes/web copy.php` e `layouts/app.blade copy.php` | non usarli come sorgente; cleanup separato |
| Bassa | `tealmain` Tailwind probabilmente errato | fix separato e test build |

## Decisioni che richiedono approvazione

1. Confermare `/manage/statistics` come “dashboard” POC oppure definire una nuova dashboard/nuova destinazione di `/manage`.
2. Approvare il marchio v1 dopo revisione di curva, proporzioni, spaziatura e diritti; gli SVG non sono definitivi.
3. Decidere strategia font: self-hosted Inter/Manrope, provider esterno o fallback di sistema.
4. Decidere se mantenere il selettore completo Valex o limitare le varianti configurabili al tema Ristora.
5. Definire PWA: perimetro, URL iniziale, scope, installabilità e rapporto con i domini tenant.
6. Approvare l'eventuale consolidamento dei due layout gestionali e la rimozione futura degli asset statici/duplicati; non è necessaria per iniziare una POC prudente.

