---
version: 1
slug: "app-view-users-dashboard-ctp"
primary_target: "app/View/Users/dashboard.ctp"
related_targets: ["app/View/Layouts/default.ctp"]
---

## Scope

App shell (all authenticated screens) + Dashboard as the reference screen. Mode: Operate. Users: Directeur/Agent (phone-heavy, create + track equally), Agence (queue), Admin (dense desktop).

## Direction contract

THESIS: MGR as a high-density utility portal: every screen is a mosaic of hairline-ruled modules, each with a small numbered header tab, packing requests, statuses and counts edge to edge. Refuses the airy SaaS card grid with a navy sidebar and big empty KPI tiles.

OWN-WORLD: Bright white modules on a cool light-grey ground (#F2F3F6), dense ink text (#111A33), one hairline system (#E0E3EA, 1px). Akdital blue #2056A8 takes the world's utility-red role (translated for the brand commitment): primary buttons, active tab, numbered tab heads, figures. Navy #1E2C5A for ink-filled tags and the logo. Red #D92D3A only for refusé/annulé. Inter for UI at 13-14px, Barlow Semi Condensed (DIN-like) for tab labels, numerals and module titles. Tags as small square chips: filled blue, outline, grey, ink-filled.

STORY: The Directeur opens the phone, sees in one screen what is waiting, what is coming up and the next action; the Agence and Admin scan a desk-sized mosaic and act without hunting.

FIRST VIEWPORT: Desktop: white top bar (logo, breadcrumb, user menu), white left rail with a filled blue "Nouvelle demande" block and accordion module groups; content is a 12-col mosaic: KPI strip module (4 figures in DIN blue), a type filter (Tout / Billets / Hôtels) under the figures; "À traiter", "Prochains vols" and "Hébergements" list modules in the work column; "Raccourcis" link list and "Activité récente" timeline in the side column. Phone: compact top bar (logo mark, title, avatar), figures + chip row, stacked modules edge to edge, bottom tab bar (Accueil, Billets, +, Hôtels, Plus/Compte); primary action is the centre + opening a sheet.

FORM: challenger japanese-high-density-web, adopted by the user over the roll (list position: declined challenger, adopted anyway). seed:bcdae6eb8f206b7c. Signature move: every module opens with a filled blue tab cell carrying its live count (or its icon), the mosaic tiling them on 12px seams.

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance

## Deliberate omissions (recorded after finish review)

- Global search: no search endpoint exists; adding one is backend logic, out of scope. Per-list search stays on list screens.
- Tab-bar count badges: the layout has no counts without new queries on every request; revisit with a cached counter.
