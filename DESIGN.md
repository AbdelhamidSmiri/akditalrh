---
name: MGR Akdital
description: High-density utility portal for Akdital staff travel and logistics; hairline-ruled modules on a cool grey ground.
colors:
  accent: "#2056A8"
  accent-hover: "#1A4890"
  accent-press: "#153C79"
  accent-soft: "#E7EEF8"
  accent-fill: "#2056A8"
  accent-fill-hover: "#1A4890"
  accent-ink: "#1A4890"
  focus: "#3780CB"
  brand-navy: "#1E2C5A"
  brand-blue: "#3780CB"
  brand-drop-1: "#4FB5EA"
  brand-drop-2: "#2056A8"
  ground: "#F1F2F5"
  surface: "#FFFFFF"
  surface-2: "#F6F7F9"
  surface-3: "#EBEDF1"
  line: "#DFE2E8"
  line-strong: "#C5CAD4"
  ink: "#111A33"
  ink-2: "#444C63"
  ink-3: "#5F677C"
  ink-inverse: "#FFFFFF"
  ok: "#157F4F"
  ok-soft: "#E3F3EA"
  warn: "#8A5300"
  warn-soft: "#FCF0D9"
  warn-dot: "#D98E04"
  danger: "#C42532"
  danger-soft: "#FBE7E9"
  info: "#1D5FA8"
  info-soft: "#E5EFFA"
  muted-soft: "#ECEEF2"
  dark-ground: "#0D1222"
  dark-surface: "#151B2E"
  dark-surface-2: "#1B2238"
  dark-surface-3: "#232B44"
  dark-line: "#2A3350"
  dark-line-strong: "#3A4566"
  dark-ink: "#E8ECF5"
  dark-ink-2: "#BDC4D6"
  dark-ink-3: "#98A1B8"
  dark-accent: "#6FA6EA"
  dark-accent-soft: "#1C2B4A"
  dark-accent-fill: "#2B67B8"
  dark-accent-fill-hover: "#3474C6"
  dark-accent-ink: "#9CC2F3"
  dark-ok: "#4CC38A"
  dark-warn: "#F0B54A"
  dark-danger: "#F07079"
typography:
  display:
    fontFamily: "Figtree, system-ui, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 700
    lineHeight: 1
    letterSpacing: "-0.01em"
  headline:
    fontFamily: "Figtree, system-ui, sans-serif"
    fontSize: "1.875rem"
    fontWeight: 700
    lineHeight: 1.1
    letterSpacing: "-0.01em"
  title:
    fontFamily: "Figtree, system-ui, sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 700
    lineHeight: 1
    letterSpacing: "0.04em"
  body:
    fontFamily: "Figtree, system-ui, -apple-system, Segoe UI, Roboto, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
    fontFeature: "\"cv11\" 1, \"ss03\" 1"
  body-strong:
    fontFamily: "Figtree, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 600
    lineHeight: 1.3
  meta:
    fontFamily: "Figtree, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1.35
  label:
    fontFamily: "Figtree, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1
    letterSpacing: "0.08em"
rounded:
  tag: "2px"
  r-1: "4px"
  r-2: "6px"
  r-3: "8px"
  sheet: "14px"
  full: "999px"
spacing:
  s-1: "4px"
  s-2: "8px"
  s-3: "12px"
  s-4: "16px"
  s-5: "20px"
  s-6: "24px"
  s-8: "32px"
  s-10: "40px"
components:
  button-primary:
    backgroundColor: "{colors.accent-fill}"
    textColor: "{colors.ink-inverse}"
    typography: "{typography.body-strong}"
    rounded: "{rounded.r-2}"
    padding: "0 16px"
    height: "40px"
  button-primary-hover:
    backgroundColor: "{colors.accent-fill-hover}"
  button-primary-active:
    backgroundColor: "{colors.accent-press}"
  button-secondary:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    rounded: "{rounded.r-2}"
    padding: "0 16px"
    height: "40px"
  button-ghost:
    backgroundColor: "transparent"
    textColor: "{colors.ink-2}"
    rounded: "{rounded.r-2}"
    height: "40px"
  module:
    backgroundColor: "{colors.surface}"
    rounded: "{rounded.r-3}"
  module-count:
    backgroundColor: "{colors.accent-fill}"
    textColor: "{colors.ink-inverse}"
    width: "42px"
  module-count-quiet:
    backgroundColor: "{colors.surface-2}"
    textColor: "{colors.ink-3}"
  chip:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-2}"
    rounded: "{rounded.r-1}"
    padding: "0 12px"
    height: "32px"
  chip-pressed:
    backgroundColor: "{colors.accent-fill}"
    textColor: "{colors.ink-inverse}"
  tag-progress:
    backgroundColor: "{colors.warn-soft}"
    textColor: "{colors.warn}"
    rounded: "{rounded.tag}"
    height: "22px"
    padding: "0 7px"
  tag-ok:
    backgroundColor: "{colors.ok-soft}"
    textColor: "{colors.ok}"
    rounded: "{rounded.tag}"
    height: "22px"
  tag-danger:
    backgroundColor: "{colors.danger-soft}"
    textColor: "{colors.danger}"
    rounded: "{rounded.tag}"
    height: "22px"
  tag-muted:
    backgroundColor: "{colors.muted-soft}"
    textColor: "{colors.ink-3}"
    rounded: "{rounded.tag}"
    height: "22px"
  tag-solid:
    backgroundColor: "{colors.accent-fill}"
    textColor: "{colors.ink-inverse}"
    rounded: "{rounded.tag}"
    height: "22px"
  row:
    backgroundColor: "{colors.surface}"
    padding: "10px 16px"
    height: "60px"
  row-icon-flight:
    backgroundColor: "{colors.accent-soft}"
    textColor: "{colors.accent}"
    rounded: "{rounded.r-2}"
    size: "36px"
  row-icon-hotel:
    backgroundColor: "{colors.ok-soft}"
    textColor: "{colors.ok}"
    rounded: "{rounded.r-2}"
    size: "36px"
  avatar:
    backgroundColor: "{colors.brand-navy}"
    textColor: "{colors.ink-inverse}"
    rounded: "{rounded.r-2}"
    size: "32px"
  nav-item-active:
    backgroundColor: "{colors.accent-soft}"
    textColor: "{colors.accent-ink}"
    rounded: "{rounded.r-2}"
    height: "38px"
---

# Design System: MGR Akdital

## Overview

**Creative North Star: "The Dispatch Board"**

MGR is a high-density utility portal. Every screen is a mosaic of white, hairline-ruled modules tiled on a cool grey ground with 12px seams. Each module opens with a header tab whose filled blue cell carries a live count (or the module's icon), so the first thing read on any module is how much is in it. Text is small and dense (Figtree 14 to 15px), headings and numerals share the same soft humanist face (Figtree) at heavier weights, and colour is spent almost only on action and request state.

Two real experiences share one document and one data source: on desktop (992px and up) a white top bar and a white left rail frame a dense mosaic; on the phone the same content stacks edge to edge under a compact app bar, with a bottom tab bar, a centre "+" and bottom sheets. The world refuses the airy SaaS card grid: no navy sidebar, no big empty KPI tiles, no floating shadowed cards.

**Key Characteristics:**
- White modules on a cool grey ground, one 1px hairline system, 12px seams.
- Module tab: a filled blue count cell plus an uppercase condensed title.
- Akdital blue as the single utility colour; red only for refusé / annulé.
- Status chips with one vocabulary on every screen (StatusHelper).
- Flat at rest; the only shadow belongs to floating layers (menus, sheets, toasts).
- Light by default, full dark theme following the OS or the user's pinned choice.

## Colors

One brand blue used as a utility signal, a cool grey-to-ink neutral ladder, and four semantic pairs (solid text colour plus soft background).

### Primary
- **Akdital Drop Blue** (`accent` / `accent-fill`): the deep end of the logo's drop gradient. Primary buttons, the rail's "Nouvelle demande" block, the filled module count cell, the pressed filter chip, figure numerals, active nav icons, the tab bar's active state.
- **Pressed Drop Blue** (`accent-hover`, `accent-press`): hover and active steps of filled controls.
- **Wash Blue** (`accent-soft`): background of the active rail item and of flight row icons.
- **Link Blue** (`accent-ink`): link text and the active nav label; always the text-on-surface variant.
- **Focus Blue** (`focus`, the logo's tagline blue): the 2px focus ring, and nothing else.

**The Fill-versus-Ink Rule.** `--accent-fill` is for solid fills that carry white text; `--accent` is for blue text, icons, rules and indicators on a surface; `--accent-ink` is for links and active labels. In light they share a value, in dark they split (`dark-accent` #6FA6EA for text and indicators, `dark-accent-fill` #2B67B8 for white-text fills) so both stay AA. Never put white text on `--accent`, and never use `--accent-fill` as a text colour.

### Secondary
- **Wordmark Navy** (`brand-navy`): the avatar block and the logo. Ink-filled tags use `--ink` on `--surface`.

### Semantic
- **Progress Amber** (`warn` text on `warn-soft`, `warn-dot` for dots and pins): *En cours*, *En attente*.
- **Done Green** (`ok` on `ok-soft`): *Validé*, *Émis*, *Confirmé*; also the hotel row icon.
- **Refusal Red** (`danger` on `danger-soft`): *Refusé*, *Annulé*, the logout hover, destructive menu items.
- **Info Blue** (`info` on `info-soft`): info toasts only.

### Neutral
- **Cool Ground** (`ground`): the page behind modules.
- **Module White** (`surface`): modules, top bar, rail, sheets, menus.
- **Head Grey** (`surface-2`): hover, figures toolbar, table heads, quiet count cell. **Pressed Grey** (`surface-3`): active rows, skeleton.
- **Hairline** (`line`): every 1px rule and border. **Strong Hairline** (`line-strong`): chip and secondary button borders, timeline pins, scrollbars.
- **Ink ladder** (`ink`, `ink-2`, `ink-3`): titles and body; secondary text and nav; meta, labels and placeholders (`ink-3` is AA on both `surface` and `surface-2`).

### Dark theme
The `dark-*` values replace the same-named light tokens when the OS prefers dark and `<html>` has no `data-theme="light"`, or when `data-theme="dark"` is pinned. Ground goes to deep navy-black, surfaces step up in lightness (`surface` < `surface-2` < `surface-3`), semantic soft backgrounds become dark tints, and the floating shadow deepens. The logo swaps to its dark file on desktop; `theme-color` follows (#FFFFFF / #151B2E).

**The Accent-Is-Action Rule.** Blue marks something you can act on or a current state (selected, active, live count). It is never decoration: no blue section numbers, no blue headings, no blue background panels.

**The Red-Is-Refusal Rule.** Red appears only for refused or cancelled requests, errors, and destructive actions.

## Typography

**Display / Heading Font:** Figtree 600 (same family as the body, softer than the earlier condensed face; chosen by the client for comfort on long sessions)
**Body Font:** Figtree variable 400 to 600, 15px base, line-height 1.55 (with system-ui, -apple-system, Segoe UI, Roboto)

Self-hosted as variable woff2 (`fonts.css`), latin subset preloaded. Headings and module titles are sentence case, never uppercase; only airport codes stay in capitals. Numbers in figures, tables, times and counts use tabular numerals.

**Character:** A condensed, signage-like face for what is scanned (titles, counts, labels) against a compact neutral grotesque for what is read.

### Hierarchy
- **Display** (700, 2.25rem, 1; 1.875rem on phone): figure numerals in the figures strip, in `--accent`.
- **Headline** (700, 1.875rem, 1.1): the desktop page title. On the phone it is visually hidden and the app bar title (700, 1.125rem) takes over.
- **Title** (700, 0.9375rem, uppercase, +0.04em): module tab titles. Sheet titles use the same treatment at 1.125rem, +0.02em.
- **Count** (700, 1.125rem, tabular): the number in a module's count cell.
- **Body** (400, 0.875rem, 1.5): default text. Row titles 600 at 0.875rem/1.3, clamped to two lines.
- **Meta** (500, 0.75rem): row meta, figure labels and notes, timestamps, in `ink-3`.
- **Label** (600, 0.75rem, uppercase, +0.08em): rail section labels and sheet group labels only.

**The One-Soft-Face Rule.** One family (Figtree) for everything; hierarchy comes from size and weight (400 text, 500 labels, 600 titles), not from a second face, uppercase or letter-spacing.

## Layout

- **Breakpoint:** one switch at 992px (`max-width: 991.98px`). Content renders once; CSS swaps the navigation system.
- **Desktop shell:** sticky top bar 60px (brand cell the width of the rail with a hairline on its right, breadcrumb "Moyens généraux › page", user menu on the right). Left rail 264px, sticky, scrolls on its own. Main area padded 24px, content capped at 1440px.
- **Phone shell:** app bar 56px (logo mark, page title, avatar), no rail, no breadcrumb, page actions hidden. Fixed bottom tab bar 64px plus safe-area inset, translucent surface with backdrop blur. Main content padded to clear the tab bar.
- **Mosaic:** modules tile with 12px gaps (`s-3`). The dashboard is figures strip across, then a work column beside a 300 to 360px side column; between 992 and 1199px the side column drops under and splits into two. On the phone, modules stack with 8px gaps, go edge to edge (no side borders, no radius), and reorder so work lists come first and shortcuts last.
- **Spacing:** 4px base (`s-1` to `s-10`). Module bodies 16px, row padding 10px × 16px, page header gap 20px.
- **Density:** rows 60px minimum, link rows 44px, nav items 38px, figures toolbar 8px × 16px.
- Narrow phones (≤ 420px): the row's status chip drops under the title so the route is never truncated.

## Elevation & Depth

Flat by default. Structure comes from hairlines and tonal steps (`ground` → `surface` → `surface-2` → `surface-3`), never from shadow. One shadow token exists for things that float above the page.

### Shadow Vocabulary
- **Float** (`0 12px 32px -8px rgba(17,26,51,.28), 0 2px 6px rgba(17,26,51,.08)`; dark: `0 16px 40px -8px rgba(0,0,0,.6)`): user menu, sheets and the desktop sheet panel, toasts.
- Sheet backdrop: `rgba(10,15,30,.42)`.

**The Hairline-Not-Shadow Rule.** A module, row, table or rail never casts a shadow. If something needs separation at rest, it gets a 1px `--line` rule or a tonal step.

## Shapes

Tight, nearly square corners that get slightly softer as the object grows: 2px for tags and count badges, 4px for chips and small controls, 6px for buttons, inputs, nav items, avatars and row icons, 8px for modules, menus, toasts and the desktop sheet panel, 14px only for the top of the mobile bottom sheet. Borders are always 1px. On the phone, dashboard modules lose their radius and side borders to run edge to edge. The module head is a band: the count cell fills its full height on the left.

## Components

### Module (with tab and count cell)
The unit of the mosaic. White surface, 1px hairline, 8px radius, overflow clipped.
- **Head:** 42px minimum, hairline below. Left: the tab, an `h2` made of a count cell and an sentence-case Figtree 600 title. Right: an optional "Tout voir ›" style link in `ink-3`, turning `accent-ink` on hover.
- **Count cell:** full-height, at least 42px wide, `accent-fill` with white Figtree 600 numerals. When the count is 0 it goes quiet (`surface-2`, `ink-3`, hairline on its right). A module without a meaningful count shows its icon in the cell instead (e.g. Raccourcis). The cell holds a live count or an icon, never an ordinal.
- **Body:** 16px padding, or flush for lists. **Foot:** optional equal-width link cells split by hairlines, 44px tall.

### Figures strip
Up to four figures in one module, separated by vertical hairlines. Each: a meta label with an 8px square dot coloured by meaning (amber pending, green done, grey total), a Display numeral in `accent`, a meta note. Figures that link to a list get a `surface-2` hover. A toolbar band in `surface-2` under the figures holds the chip filter. Phone: three figures (the total is dropped), smaller numerals, notes hidden.

### Chips (filter)
32px, 4px radius, `line-strong` border on `surface`, Figtree 500 13px, optional small icon and a tabular count. Hover darkens border and text. Pressed (`aria-pressed="true"`) is `accent-fill` with white text. A chip group (`data-filter-scope`) shows or hides rows by `data-kind` (`vol` / `hotel`) across the lists it scopes and reveals each list's `data-filter-empty` line when nothing matches. Horizontally scrollable on the phone with the scrollbar hidden.

### Rows (request row)
One record, same markup on every breakpoint (`Elements/ui/request_row.ctp`). Grid: 36px icon tile, main text, aside. Icon tile is blue wash with a plane for flights, green wash with a bed for hotels. Title 600 (route with "→"), meta line with type and a French date range ("10 → 12 août", via UiHelper). Aside: status tag and a chevron. Rows are links; hover `surface-2`, press `surface-3`; rows are separated by hairlines. Lists can enter with a short stagger (rows start at 35% opacity, settle within 360ms).

### Link list
44px rows separated by hairlines, a leading icon in `accent`, Figtree 500 14px label, and one trailing item: a tag, a count badge (2px radius, `surface-2`, hairline) or a chevron.

### Timeline
A single vertical time axis: a 64px right-aligned relative time column ("Aujourd’hui", "Hier", "Il y a 3 j", then a date), a 9px ring pin on a 1px hairline, then the linked title (600) and a meta line "type · status". Pin state: amber ring for progress, filled green for done, red ring for refusal, grey otherwise.

### Tags and status vocabulary
22px, 2px radius, Figtree 600 12px, optional 13px icon. StatusHelper maps every stored status (including damaged values such as `Valid??`) to one of:

| Kind | Look | Icon | Labels |
|---|---|---|---|
| progress | amber on amber soft | clock | En cours (also *en attente*) |
| ok | green on green soft | circle-check | Validé, Émis, Confirmé (also *acceptée*) |
| danger | red on red soft | circle-x / ban | Refusé / Annulé |
| muted | `ink-3` on grey | calendar-x / circle-help | Passé, or the raw value, or Inconnu |

Non-status tags: **solid** (`accent-fill`, white), **outline** (blue border, `accent-ink` text), **ink** (`ink` on `surface`), **line** (`line-strong` border, `ink-2`). Status is always rendered through StatusHelper, never hand-written.

### Buttons
40px tall (44px on the phone), 6px radius, Figtree 600 14px, 16px horizontal padding, 8px icon gap; press scales to 0.97.
- **Primary:** `accent-fill`, white; hover `accent-fill-hover`; active `accent-press`.
- **Secondary:** `surface` with `line-strong` border, `ink` text; hover `surface-2` and `ink-3` border.
- **Ghost:** transparent, `ink-2`; hover `surface-2`.
- **Modifiers:** icon-only (40px square, needs `aria-label`), block, large (48px). Disabled is 50% opacity and inert. Loading hides the label behind a 16px spinner.

### Sheets
Native `<dialog class="ui-sheet">`. Phone: bottom sheet with a grab handle, 14px top corners, max 86dvh, slides up with a spring (320ms) and down on close; dismissed by Esc, backdrop tap, the close button or dragging down past 90px. Desktop (992px and up): the same dialog becomes a centred 560px panel at 14vh with 8px radius and a short fade-scale. Head: sentence-case Figtree 600 title plus a ghost icon close button. Contents: grouped 48px items with Figtree labels, the create grid (two tiles: Billet d’avion, Hôtel, each with icon tile, name and hint), the profile block, the theme switch, and a red "Se déconnecter". Focus moves to the first item on open.

### Toasts
Flash messages render as toasts in a live region under the top bar (right-aligned, up to 380px; full width minus 12px on the phone). Surface, hairline, 8px radius, Float shadow; a coloured leading icon only (success green, error red, warning amber, info blue), message, close button. Errors use `role="alert"` and stay 9s; others `role="status"` and 5s; hover pauses. `window.mgrToast(message, type)` creates one from script.

### Empty line
Inside a module, emptiness is one line, not a block: 13px `ink-3` text with a small leading icon and, when there is a next action, a trailing bold link ("Demander un billet", "Réserver un hôtel"). A centred block variant (`ui-empty`, 28px icon, bold title, 36ch text, optional button) exists for whole-page empties.

### Skeleton
`surface-3` blocks with a moving `surface-2` sheen (1.3s linear), 4px radius. Stilled by reduced motion.

### Avatar
Initials (UiHelper) in white Figtree 600 on `brand-navy`, 6px radius: 32px in the top bar, 44px in menus and sheets.

### User menu
Desktop: a `<details>` in the top bar with avatar, name and role; opens a 240px floating menu (Float shadow, pop-in) with a profile head, the "Apparence" theme switch and "Se déconnecter" (red on hover). Closes on outside click and Esc. Phone: the same avatar opens the Compte / Plus sheet instead.

### Theme switch
A three-way segmented control, "Clair / Sombre / Auto", on `surface-2` with a hairline; the pressed segment is `surface` with a hairline-weight shadow. Auto (default) follows the OS; a pinned choice is stored as `mgr-theme` and applied before first paint.

### Navigation
- **NavHelper is the single source.** The rail, the "Nouvelle demande" block, the tab bar, the create sheet and the Plus sheet all read `NavHelper` (`sections()`, `createItems()`, `tabs()`, `moreSections()`). Each permission check exists once.
- **Per role:** Agence gets Billetterie (Demandes en cours, Billets émis, Demandes annulées) and a four-tab bar with no create button. Directeur / Agent get Tableau de bord and Mes demandes; Admin adds Voyages, Logistique (Parc automobile, Appartements groups) and Paramètres, all reachable on the phone from the Plus sheet. Only roles that can create get the create block and the "+".
- **Rail:** filled "Nouvelle demande" disclosure on top, uppercase section labels, 38px items with icon (`ink-2`, `surface-2` hover), accordion groups with a hairline guide on sub-items, groups open when they contain the current page. Active item: `accent-soft` background, `accent-ink` 600 label, blue icon, `aria-current="page"`. Logout pinned at the bottom.
- **Tab bar:** up to five equal tabs, 22px icons with 11px labels in `ink-3`; active is `accent` with a short 2px indicator at the top edge; the centre create tab is a 48 × 40 `accent-fill` plate with a "+". When the current page belongs to no tab, the Plus / Compte tab carries the active state.

## Do's and Don'ts

### Do:
- **Do** get every navigation entry from NavHelper, and add new screens there, so desktop and phone stay in step.
- **Do** open every module with the tab: count cell (live count, quiet at 0, or the module icon) plus an sentence-case Figtree 600 title.
- **Do** separate with 1px `--line` hairlines and 12px seams; give modules 8px corners, tags 2px.
- **Do** render every request status through StatusHelper, with its icon and French label.
- **Do** use `--accent-fill` for white-text fills and `--accent` / `--accent-ink` for blue text, icons and indicators, and check both in dark.
- **Do** keep touch targets at 44px or more on the phone, form fields at 16px text there, and a visible 2px `--focus` ring on every focusable element.
- **Do** label icon-only buttons, mark decorative icons `aria-hidden` (IconHelper does this when no label is passed), use `aria-pressed` for chips and segments and `aria-current="page"` for active navigation.
- **Do** keep motion short (140 / 220 / 320ms, ease-out or the light spring) and let `prefers-reduced-motion` reduce it to nothing.
- **Do** write UI copy in French and dates through UiHelper ("10 août", "Il y a 3 j").
- **Do** add icons to `tools/build-icons.mjs` and rebuild the Lucide sprite; edit `src/`, run `npm run build`, commit `dist/`.

### Don't:
- **Don't** show a navigation entry, shortcut, tab or create action to a role that cannot reach it.
- **Don't** put decorative numbers ("01", "02") in module tabs or section heads; the cell holds a live count or an icon.
- **Don't** use one-sided coloured border bars on modules, rows, toasts or alerts; state is shown with a tag, a pin or an icon colour. The tab bar's 2px active indicator is the only edge indicator.
- **Don't** use blue for decoration, headings or background panels, and don't use red for anything but refusal, error and destructive actions.
- **Don't** put shadows on modules, rows or tables; the Float shadow is only for menus, sheets and toasts.
- **Don't** set running text, buttons, chips or tags in Figtree, or add a third typeface.
- **Don't** build an airy card grid, big empty KPI tiles or a navy sidebar.
- **Don't** load fonts, icons or scripts from a CDN, or use icon fonts or text glyphs for icons in new UI (Font Awesome survives only for not-yet-migrated legacy views).
- **Don't** fork a desktop-only and a phone-only copy of the same content; one markup, CSS switches at 992px.
