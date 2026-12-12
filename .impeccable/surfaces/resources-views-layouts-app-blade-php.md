---
version: 1
slug: "resources-views-layouts-app-blade-php"
primary_target: "resources/views/layouts/app.blade.php"
related_targets: ["resources/views/dashboard.blade.php","resources/views/tickets/index.blade.php"]
---

# Surface brief — TicketBoard (all authenticated-less screens)

Scope: layout shell + dashboard, tickets (index/today/show/create/edit), verifications (index/show/edit), exports index.
Mode: Operate. Audience: one QA admin on a 1280–1440 laptop, working through the day.
Job: find a ticket, move its status, record dates and verification, export the finished set.

Constraints: structure, routes, fields, copy, export column names stay. No gamification, no playful illustration, no login.
Proof: real ticket rows, real counts from the dashboard controller, real export column list.

## Direction contract

**THESIS:** A QA workbench built like an inventory instrument: a graphite chassis holding a brushed-aluminium work surface, where every ticket is a serialised plate and every status is a punch mark. It refuses the violet-gradient card grid that AI-generated admin panels default to.

**OWN-WORLD:** Graphite `#22262a` chassis, aluminium ground `#e7e5e0`, panel `#f7f6f3`, hairline seams `#d2cfc7`, ink `#1c1f23`, signal yellow `#e6b31e`, bottle green `#2c6b4c`, brass `#b8850f`, vermilion `#b03a26`, slate blue `#4a6b86`. Archivo throughout with tabular figures; 2px radii; 1px seams instead of shadows; hairline rules and punched squares as the only ornament.

**STORY:** The admin sees today's load and the tickets needing attention, reads a row in one pass (serial number, title, module, priority, status rail, PIC), changes status by clicking a punch cell, and knows exactly what each export will contain.

**FIRST VIEWPORT:** Graphite sidebar (236px) with brand plate and five nav entries, active entry marked by a full signal-yellow hairline border and a tinted ground. Main column: page title + subtitle at 20/12px, search field and the single yellow primary action on the right, then four readout plates in one row — label 11px tracked caps, value 26px tabular, footnote 11px. Below them a 3-column band: segmented completion meter, priority scales, seven-day strip chart. No icon tiles, no gradient, no glow.

**FORM:** Grounded candidate 7 of 7, assigned by the roll; challenger 6 (dark-first developer console) donated hairline seams, one type size ladder, and destructive-action isolation. seed: 3ad8663213ca2257

**FINISH:** "unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance"
