# Ristora.app — mapping design system

Questo documento descrive il mapping proposto; non è stato applicato alcun token o asset.

## Principio di integrazione

Il brand kit usa valori CSS completi (`#0B5E66`), mentre Valex memorizza quasi tutti i colori come triplette RGB senza `rgb()` (`--primary: 1 98 232`) e Tailwind li consuma con `rgb(var(--primary))`. Il mapping deve quindi conservare due livelli:

1. token canonici Ristora `--rs-*`, in formato colore CSS;
2. adapter Valex con triplette RGB, scoped sul tema light/dark esistente.

Non va introdotto `data-rs-theme="dark"` come secondo motore: la sorgente di verità dell'app è la classe `.dark` sul nodo `<html>`, sincronizzata con `data-menu-styles` e `data-header-styles`.

## Tabella token → Valex/Tailwind

| Token Ristora | Valore light | Target Valex attuale | Classi/consumer | Mapping proposto |
|---|---:|---|---|---|
| `--rs-brand-700`, `--rs-primary` | `#0B5E66` | `--primary`, `--primary-rgb` | `text-primary`, `bg-primary`, `ti-btn-primary`, grafici/plugin | `--primary: 11 94 102`; `--primary-rgb: 11, 94, 102` |
| `--rs-brand-800`, `--rs-primary-hover` | `#08474E` | nessun token hover unico | hover di bottoni/link | nuova utility/var `--rs-primary-hover`; non alterare tutti gli hover Valex in una sola volta |
| `--rs-aqua-500`, `--rs-accent` | `#2EC4A6` | nessun accent unico; possibili `--teal`, `--success` | badge, grafici, highlight | mantenere `--rs-accent`; esporre `rs-accent` in Tailwind. Non aliasare globalmente a success |
| `--rs-mint-100` | `#D9F7EC` | `--light`, `--list-hover-focus-bg` solo semanticamente parziali | fondi soft, hover | usare `--rs-mint-100`/`rs-mint`; evitare di sostituire subito `--light` |
| `--rs-canvas` | `#F6FAF9` | `--body-bg`, `--custom-bg-color` | `bg-bodybg`, body/shell | `--body-bg: 246 250 249`; valutare `--custom-bg-color` per modulo |
| `--rs-surface` | `#FFFFFF` | `--custom-white`, `--form-control-bg`, `--header-bg`, `--menu-bg` | card, input, header, menu | alias graduale; surface generica prima, header/menu in POC shell |
| `--rs-surface-soft` | `#F0F7F5` | `--default-background`, `--list-hover-focus-bg` | righe, dropdown, hover | `--default-background: 240, 247, 245`; verificare il formato con virgole del consumer |
| `--rs-text` | `#203638` | `--default-text-color`, `--card-title-color` | `text-defaulttextcolor`, titoli | `--default-text-color: 32 54 56`; card title dopo visual test |
| `--rs-muted` | `#627879` | `--text-muted`, menu/header secondary | `text-textmuted` | `--text-muted: 98 120 121`; menu/header separatamente |
| `--rs-border` | `#DCE9E6` | `--default-border`, `--bootstrap-card-border`, `--input-border`, menu/header border | border/card/form | prima `--default-border: 220 233 230`; poi adapter specifici |
| `--rs-success` | `#167A61` | `--success` | badge/status/bottoni | `--success: 22 122 97` dopo test di contrasto e significato |
| `--rs-warning` | `#9A680D` | `--warning` | stati prenotazione | `--warning: 154 104 13` |
| `--rs-danger` | `#B63E49` | `--danger` | errori/azioni distruttive | `--danger: 182 62 73` |
| `--rs-info` | `#2466A5` | `--info` | info/link secondari | `--info: 36 102 165` |
| `--rs-focus` | `#0B5E66` | nessun focus token unico | ring/focus | nuova var; utility e regole focus opt-in, mantenendo `:focus-visible` |
| `--rs-radius-sm` | `8px` | Tailwind `sm=6px`, `md=8px` | `rounded-sm/md` | non rimappare subito le classi esistenti; aggiungere `rs-sm` |
| `--rs-radius-md` | `12px` | Tailwind `lg=12px` | card/input | aggiungere `rs-md`, poi migrare componenti POC |
| `--rs-radius-card` | `16px` | Tailwind `xl=16px` | `.box`, `.card` | aggiungere `rs-card`; adapter scoped POC |
| `--rs-radius-lg` | `24px` | Tailwind `3xl=24px` | hero/pannelli | aggiungere `rs-lg` |
| `--rs-shadow-card` | valore kit | `--card-box-shadow`, `boxShadow.defaultshadow` | card/box | nuova `shadow-rs-card`; non sostituire globalmente al primo passaggio |
| `--rs-shadow-float` | valore kit | nessun equivalente stabile | dropdown/hero | nuova `shadow-rs-float` opt-in |
| `--rs-font-heading` | Manrope/Inter | famiglie Roboto/Montserrat/Archivo | heading/hero | aggiungere `font-rs-heading`, solo dopo decisione font |
| `--rs-font-body` | Inter | font attuali multipli | UI e body | aggiungere `font-rs-body`; rollout per layout, non override universale iniziale |

In dark mode il kit propone canvas `#0E2024`, surface `#142B30`, soft `#18373B`, text `#E7F3EF`, muted `#ADC3BF`, border `#315056` e primary `#6DDDC6`. Questi valori vanno dichiarati sotto `.dark`, mantenendo `data-menu-styles="dark"` e `data-header-styles="dark"`. Il contrasto deve essere verificato sui componenti, non dedotto dalla sola palette.

## Estensione Tailwind 3 proposta

La versione reale richiede `tailwind.config.js`, non configurazione CSS-first Tailwind 4. In una fase autorizzata, solo `theme.extend` dovrebbe ricevere alias semantici, senza sostituire `colors`, `screens`, `borderRadius` o le classi Valex:

```js
colors: {
  'rs-primary': 'var(--rs-primary)',
  'rs-accent': 'var(--rs-accent)',
  'rs-canvas': 'var(--rs-canvas)',
  'rs-surface': 'var(--rs-surface)',
  'rs-text': 'var(--rs-text)',
  'rs-muted': 'var(--rs-muted)',
  'rs-border': 'var(--rs-border)',
}
```

Raggi, ombre e font devono avere nomi `rs-*` per evitare di cambiare retroattivamente centinaia di classi esistenti.

## Punti di ingresso proposti

| Nuovo elemento futuro | Percorso suggerito | Motivo |
|---|---|---|
| token canonici | `code/resources/assets/scss/brand/_ristora-tokens.scss` | una sorgente Vite, namespace `--rs-*` |
| adapter Valex | `code/resources/assets/scss/brand/_ristora-valex-adapter.scss` | separa token di brand dalla compatibilità legacy |
| import | `code/resources/assets/scss/style.scss`, subito dopo `_variables.scss` | l'adapter deve vincere sui default senza editare la blueprint |
| alias utility | `code/tailwind.config.js` in `theme.extend` | Tailwind 3 reale |
| asset piattaforma | `code/public/assets/ristora/` | percorso distinto da Valex e dagli asset tenant |
| manifest | `code/public/site.webmanifest` | solo dopo definizione URL/scope reali |

`tenant-public-form.scss`, `--tenant-form-*`, `public/tenant-assets/` e la collection media tenant restano fuori dal mapping globale.

## Componenti condivisi da adattare in sequenza

1. Metadati, favicon e varianti logo nei layout piattaforma.
2. Header/sidebar shell mantenendo tutte le classi e varianti desktop/toggle/dark/white.
3. Primitive visive già esistenti: `.box`, `.card`, `.ti-btn-*`, `.form-control`, `.form-select`, `.badge`, tabelle, modal/offcanvas.
4. Stati semantici (success/warning/danger/info), con test sui flussi prenotazione.
5. Grafici, filtri e plugin che leggono colori da JS o generano DOM proprio.

## Font e icone

Il kit non distribuisce Manrope o Inter. Prima dell'integrazione va approvato se self-hostarli e quali pesi includere; l'attuale `style.scss` chiama più famiglie Google. Una migrazione indiscriminata aumenterebbe richieste e rischio di layout shift.

Le icone del kit sono riservate al marchio/app icon. Non sostituiscono gli icon font funzionali (Remix, Tabler, Feather, Bootstrap Icons, Line Awesome, Boxicons, Font Awesome ecc.). Ridurre questi set è un progetto prestazionale separato.

## Logo, favicon e PWA

Le varianti brand-kit corrispondono concettualmente a:

| Uso | Asset kit candidato |
|---|---|
| header/landing chiari | `assets/logos/logo-primary.svg` |
| sidebar/fondo petrol | `assets/logos/logo-on-dark.svg` |
| menu compatto | `assets/logos/symbol-primary.svg` o `symbol-on-dark.svg` |
| favicon SVG | `assets/icons/favicon.svg` |
| fallback favicon | PNG 16/32/48 e `favicon.ico` |
| iOS | `assets/png/apple-touch-icon.png` |
| PWA | `assets/png/pwa-icon-192.png`, `pwa-icon-512.png` |

Non copiare questi file prima dell'approvazione finale del marchio. Il manifest di esempio usa `id`, `start_url` e `scope` uguali a `/`: in un SaaS tenant ciò può essere sbagliato e deve essere deciso esplicitamente.

## Regole di compatibilità

- non cambiare i data attribute Valex/Preline o i selettori usati da `defaultmenu.js`;
- non inizializzare due volte widget plugin dopo eventi Livewire;
- usare `wire:ignore` solo quando il plugin possiede il subtree DOM e prevedere sincronizzazione valore/eventi;
- aggiornare i colori JS hard-coded dei grafici solo nel componente POC e con fallback dark/light;
- evitare selettori globali su `img`, `button`, `table`, `input` nel nuovo layer;
- evitare `!important` nel layer token; usarlo solo in adapter circoscritti quando un componente legacy lo impone;
- mantenere i breakpoint Valex reali e validare 390/768/1440 px.

