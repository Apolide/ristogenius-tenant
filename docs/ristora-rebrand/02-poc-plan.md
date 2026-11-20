# Ristora.app — piano POC incrementale

Il piano parte dall'app reale e non modifica la blueprint. Nessuna attività seguente è stata eseguita in questa fase.

## Scelta delle tre schermate

| POC | Rotta reale | Scelta | Motivazione |
|---|---|---|---|
| Home pubblica | `/` | `welcome.blade.php` | è la landing piattaforma effettiva, non il mockup del kit |
| Dashboard gestionale | `/manage/statistics` | `statistics/index.blade.php` | è la pagina esistente più vicina a una dashboard analitica e include filtri, tabella e grafico |
| Prenotazioni | `/manage/bookings` (anche `/manage`) | `Bookings\BookingIndex` | è il flusso operativo principale, Livewire, responsive, con filtri/modali/stati |

Alternativa dashboard: usare `/manage`, ma oggi è esattamente `BookingIndex`, quindi duplicherebbe la terza POC. Creare una dashboard KPI nuova o cambiare la destinazione `/manage` richiede approvazione esplicita perché amplia routing e prodotto.

## Fase A — token e adapter

Obiettivo: introdurre fondamenta isolate senza cambiare business logic o markup comportamentale.

File che si toccherebbero:

- nuovi `resources/assets/scss/brand/_ristora-tokens.scss` e `_ristora-valex-adapter.scss`;
- `resources/assets/scss/style.scss` per due import controllati;
- `tailwind.config.js` solo in `theme.extend`;
- `public/assets/ristora/` per asset approvati;
- i layout per favicon/meta, senza toccare `tenant-assets`.

Gate: build Vite pulita, nessuna classe rimossa, light/dark invariati prima di attivare adapter sui componenti.

## Fase B — componenti condivisi

Obiettivo: applicare il linguaggio Ristora a shell e primitive riutilizzate.

File candidati:

- `resources/views/layouts/app.blade.php`;
- `resources/views/components/layouts/app.blade.php`;
- `resources/views/layouts/header/base.blade.php`;
- `resources/views/layouts/sidebar/base.blade.php` e partial a ruoli;
- `resources/views/layouts/header/theme-mode.blade.php`;
- `resources/views/layouts/landing.blade.php` e `layouts/sidebar/landing.blade.php`;
- `resources/views/layouts/auth.blade.php` solo dopo stabilità POC;
- SCSS componenti Valex mirati (`tailwind/_buttons.scss`, `_cards.scss`, `_forms.scss`, `_tables.scss`) oppure, preferibilmente all'inizio, un adapter nuovo che non riscriva gli originali.

Vincoli: preservare ID/classi/data attribute della navigazione; mantenere varianti logo desktop/toggle/dark; aggiornare entrambi i layout app nello stesso commit.

## Fase C — POC delle schermate

### 1. Homepage pubblica

File diretti:

- `resources/views/welcome.blade.php`;
- `resources/views/layouts/landing.blade.php`;
- `resources/views/layouts/sidebar/landing.blade.php`;
- `resources/assets/scss/custom/_landing.scss`;
- `public/assets/js/landing.js` soltanto se un comportamento reale lo richiede.

Intervento proposto: rebrand di nav, hero, CTA e una sezione caratteristiche rappresentativa; non riscrivere l'intera pagina monolitica nella POC. Eliminare gradualmente colori inline solo nelle sezioni POC. Conservare iframe, analytics e ancore esistenti.

Accettazione: logo corretto su fondi chiari/scuri; CTA con contrasto AA; nav e switcher funzionanti; nessun overflow a 390 px; hero leggibile a 200% zoom; nessuna copia dell'HTML dimostrativo.

### 2. Dashboard/Statistiche

File diretti:

- `resources/views/statistics/index.blade.php`;
- `resources/views/layouts/app.blade.php` per shell condivisa;
- `resources/views/layouts/header/base.blade.php` e `sidebar/base.blade.php`;
- eventuale nuovo JS dedicato al grafico, preferibile allo script inline quando autorizzato.

Intervento proposto: shell petrol/mint, filtri, box, tabella accessibile e palette Chart.js derivata dai token. Il controller e `StatisticsService` non cambiano. Il grafico deve ricalcolare colori leggibili in light/dark e mantenere la tabella dati fallback.

Accettazione: filtri GET invariati; range date e validazione invariati; Chart.js responsive; tabella fruibile senza grafico; grafico leggibile in entrambi i temi; accesso admin invariato.

### 3. Prenotazioni Livewire

File diretti:

- `resources/views/livewire/bookings/booking-index.blade.php`;
- `resources/views/livewire/bookings/partials/timeslot-stats.blade.php`;
- `resources/views/livewire/bookings/partials/table-picker-modal.blade.php` e `table-picker-option.blade.php`;
- `resources/views/components/orders/date-navigation.blade.php` se effettivamente condiviso nel flusso;
- nessuna modifica prevista a `app/Livewire/Bookings/BookingIndex.php` nella POC visiva.

Intervento proposto: gerarchia visiva di KPI, filtri e stati; touch target delle azioni; tabella desktop e presentazione mobile; modali e badge. Mantenere tutti i `wire:model`, `wire:click`, parametri URL, route e valori di stato.

Accettazione: cambio data/pasto/ricerca; toggle storico; azioni accept/deny/seat/no-show/finalize; assegnazione tavolo; apertura/chiusura modali; link edit/show; nessun reset inatteso dopo morph; focus restituito correttamente; nessun contenuto fuori viewport a 390 px.

## Fase D — validazione

### Matrice visuale

Per ognuna delle tre URL, acquisire baseline e risultato con stesso dataset e account:

| Viewport | Light | Dark | Controlli principali |
|---:|:---:|:---:|---|
| 1440 × 900 | sì | sì | sidebar espansa, grafici/tabelle, densità |
| 768 × 1024 | sì | sì | breakpoint `md`, overlay/sidebar, filtri |
| 390 × 844 | sì | sì | touch, modali, overflow, CTA/nav |

Firefox host può essere usato manualmente quando Compose è attivo. Per automazione visual regression serve approvare un runner (Playwright consigliabile) e relative dipendenze; non è presente oggi e non va installato implicitamente.

### Comandi previsti, non eseguiti in audit

Con stack dev avviato tramite `docker-compose-dev.yml`:

```text
docker compose -f docker-compose-dev.yml exec ristopilot-tenant_php php artisan route:list
docker compose -f docker-compose-dev.yml exec ristopilot-tenant_php php artisan test --filter=SidebarMenuTest
docker compose -f docker-compose-dev.yml exec ristopilot-tenant_php php artisan test --filter=BookingIndexShowAllTest
docker compose -f docker-compose-dev.yml exec ristopilot-tenant_php php artisan test --filter=StatisticsTest
docker compose -f docker-compose-dev.yml exec ristopilot-tenant_php php artisan test --filter=TenantProfileSettingsTest
```

La build frontend va eseguita nel runtime Node concordato; gli attuali container PHP non installano Node. Prima di decidere il comando, verificare il workflow CI/deploy effettivo. Non committare `public/build` senza conoscere la policy del repository.

### Test manuali obbligatori

- login/logout e autorizzazioni/ruoli;
- sidebar, menu mobile, responsive overlay e dropdown;
- tema persistente tra navigazioni full-page e Livewire;
- Preline overlay/tab/dropdown dopo aggiornamenti Livewire;
- tabelle, filtri, date/time picker, popup, notifiche e modali;
- grafici al cambio tema e resize;
- keyboard navigation, `:focus-visible`, screen reader labels, contrasto AA;
- branding tenant su prenotazione pubblica, form, coupon, menu e ordini;
- assenza di richieste 404 per logo/favicon/font/manifest.

## Fase E — rollout per moduli

Ordine consigliato dopo approvazione POC:

1. shell gestionale e autenticazione;
2. prenotazioni e clienti;
3. sala, ordini, cassa e KDS;
4. marketing, coupon, fidelity e statistiche;
5. impostazioni/personale;
6. superfici pubbliche tenant, limitando l'intervento all'attribution piattaforma approvata;
7. email e documenti/PDF;
8. cleanup separato di asset duplicati e layout legacy.

Ogni modulo deve passare build, test mirati e matrice 1440/768/390 prima del successivo.

## Gate di approvazione prima dell'implementazione

Occorre approvare:

1. `/manage/statistics` come dashboard POC o un'alternativa;
2. versione finale del logo e diritto d'uso degli SVG;
3. strategia font e hosting;
4. comportamento dark mode e ampiezza del theme switcher Valex;
5. ambito PWA e URL reali;
6. se consolidare subito i due layout app o aggiornarli in parallelo;
7. runner e dataset per screenshot ripetibili.

Fino a tali decisioni, il lavoro si ferma all'audit e al piano.
