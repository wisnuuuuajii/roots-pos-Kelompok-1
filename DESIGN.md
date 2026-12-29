# Design System — Roots Coffee & Space POS (Outdoor Stone & Nature)

**Design Read:** Operational café POS & back-office ledger for Roots Coffee & Space staff (Kasir, Owner, Admin), inspired by the monochrome Roots logo with an outdoor stone & nature palette.

**Dial:** `ENERGY 2 / RHYTHM 2 / MOTION 1`
- **ENERGY 2:** Deep Basalt Charcoal (`#1E221F`) sidebar & headers contrasted against Limestone (`#F2F1ED`) canvas and Forest Moss (`#2D5A3F`) primary actions.
- **RHYTHM 2:** Left sidebar navigation shell (responsive drawer on mobile), POS terminal with menu catalog + sticky checkout ticket & quick-cash buttons, Owner dashboard with Chart.js visualizations, and full-width ledgers with unified Gear/Settings action menus.
- **MOTION 1:** Crisp 150ms hover, active, dropdown, and drawer transitions only; respects `prefers-reduced-motion: reduce`.

## Palette (R-25, R-29)
- **Outdoor Stone & Nature Core:**
  - Sidebar / Dark Basalt: `#1E221F`
  - App Canvas (Limestone): `#F2F1ED`
  - Card Surface (Travertine White): `#FFFFFF`
  - Subtle Inset / Table Header (Pebble): `#EAE8E1`
  - Hairline Border (River Stone): `#D8D5CB`
- **Primary Accent (Forest Moss):**
  - `#2D5A3F` (hover `#21442F`) — 7.94:1 contrast with white text.
- **Ink (WCAG AA >= 4.5:1 verified):**
  - Primary ink: `#1A1D1B`
  - Secondary ink: `#484D48` (7.64:1 on `#F2F1ED`)
  - Muted ink: `#606660` (5.89:1 on `#FFFFFF`)
  - Light ink on Basalt: `#FFFFFF` (16.11:1), `#CFD4CE` (10.71:1)
- **Semantic Status Colors (paired with text, never decorative):**
  - Success / Tunai / Aktif / Tersedia: `#166534` on `#ECFDF5`
  - Warning / Edit / QRIS: `#A16207` on `#FEFCE8`
  - Danger / Pengeluaran / Hapus / Nonaktif: `#B91C1C` on `#FEF2F2`

## Typography (R-06)
- **Headings / Brand:** `'Outfit', 'Plus Jakarta Sans', system-ui, sans-serif`
- **Body / Controls:** `'Plus Jakarta Sans', system-ui, sans-serif`
- **Tabular Numbers & Codes:** `'JetBrains Mono', ui-monospace, monospace` with `font-variant-numeric: tabular-nums`.
