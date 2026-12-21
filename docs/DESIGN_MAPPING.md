# EVENTLOGIX — Design Mapping & Inventory

This document maps every reference file in `desain/` to its corresponding Laravel Blade views, assets, components, and responsive behavior.
The `desain/` directory is preserved untouched as the single source of truth for the visual design system.

## Design System Tokens (Extracted from `desain/*.html`)

- **Colors**:
  - `deepblack`: `#0A0A0A` (Primary page background for landing/sidebar/footer)
  - `offblack`: `#121212` (Authenticated app background)
  - `surface`: `#1A1A1A` (Card / panel background)
  - `elevated`: `#222222` (Nested card / table header / hover surface)
  - `crimson-400`: `#E11D48` (Primary accent / highlight)
  - `crimson-500`: `#BE123C` (Primary button / active nav / badge)
  - `crimson-gradient`: `linear-gradient(135deg, #E11D48 0%, #BE123C 100%)`
- **Typography**:
  - Headings / Display: `Cal Sans` (`font-display`)
  - Body / UI: `Poppins` (`font-sans`, weights 400, 500, 600, 700)
- **Glassmorphism**:
  - `.glass-header`: `rgba(18, 18, 18, 0.85)`, `backdrop-filter: blur(16px)`, `border-bottom: 1px solid rgba(255,255,255,0.08)`
  - `.glass-panel`: `rgba(26, 26, 26, 0.7)`, `backdrop-filter: blur(12px)`, `border: 1px solid rgba(255,255,255,0.08)`
- **Transitions**:
  - `premium`: `cubic-bezier(0.4, 0, 0.2, 1)`
- **Icons**: Lucide icons (`iconify-icon` / Lucide SVG)

---

## File-by-File Design Mapping

| # | Design Filename | Corresponding Application Page(s) | Required Assets | Components to Implement | Responsive Behavior | Status |
|---|---|---|---|---|---|---|
| 1 | `desain/01-eventlogix-landing-page-navigation-updated.html` | Public Landing Page (`/` -> `landing.index`) | Cal Sans, Poppins, GSAP + ScrollTrigger, Lenis, Lucide icons, Hero/Showcase imagery | Sticky glass header, Hero section, Trust bar (4 pillars), Sticky 2-col Features grid with accordion & crimson/surface cards (`rounded-[32px]`), Horizontal operations showcase (`snap-x`), 3-col Benefits/Metrics cards (`rounded-[24px]`), Final crimson CTA banner, 5-col Footer | Mobile hamburger/compact nav, stacked grids on `<lg`, horizontal scroll-snap showcase (`w-[85vw] sm:w-[500px]`), zero horizontal overflow | Implemented |
| 2 | `desain/02-eventlogix-sign-in.html` | Auth Pages (`/login`, `/forgot-password`, `/reset-password`) | Cal Sans, Poppins, Lucide icons, Hero backdrop image | Split 50/50 layout: Left dark visual panel with glass quote card & crimson glow; Right crisp white form panel with icon inputs, password visibility toggle, remember me, crimson submit CTA, and quick demo role access | Left panel hidden on `<lg`, mobile logo header shown on `<lg`, centered max-w-md form | Implemented |
| 3 | `desain/03-admin-gudang-dashboard.html` | Admin Gudang Dashboard (`/admin-gudang/dashboard`) & Warehouse Shell | Cal Sans, Poppins, Lucide icons, Chart.js | Fixed `w-72` `#0A0A0A` sidebar (`AppSidebar`), sticky `.glass-header`, 5-col KPI metric cards (with highlighted crimson card), Recent Logistics Requests table, Equipment Condition Breakdown donut/progress chart, Crimson Quick Tasks card, Low Stock Alerts list, Upcoming Prep Timeline | Collapsible mobile drawer sidebar on `<lg`, responsive 1->3->5 KPI grid, `overflow-x-auto` tables | Implemented |
| 4 | `desain/04-koordinator-event-dashboard.html` | Koordinator Event Dashboard (`/koordinator-event/dashboard`) | Cal Sans, Poppins, Lucide icons | Shared `AppSidebar`, sticky `.glass-header` with user profile dropdown & notification bell, 5-col Event & Logistics KPI cards, My Events & Active Requests tables, Quick Request creation CTA, Stock Availability lookup | Collapsible mobile drawer sidebar on `<lg`, responsive 1->5 KPI grid, `overflow-x-auto` tables | Implemented |
| 5 | `desain/05-field-operations-dashboard.html` | Petugas Lapangan Dashboard (`/petugas-lapangan/dashboard`) | Cal Sans, Poppins, Lucide icons | Shared `AppSidebar`, sticky `.glass-header` with Assigned Tasks counter, 5-col Field Ops KPI cards (Today's tasks, Pending pickup, In transit, Completed handovers, Returns), Assigned Delivery Task cards/table with Surat Jalan & action triggers | Collapsible mobile drawer sidebar on `<lg`, mobile-friendly task action cards for field use | Implemented |
| 6 | `desain/06-manajer-dashboard.html` | Manajer Executive Dashboard (`/manajer/dashboard`) | Cal Sans, Poppins, Lucide icons, Chart.js | Shared `AppSidebar`, fixed `.glass-header` with period filter (`This Month` / `Last Quarter` / `YTD`), 5-col Executive KPI cards (`rounded-[24px]`), Monthly Operational Trends chart, Asset Utilization & Condition analytics, Approval Queue & System-wide Activity feed | Collapsible mobile drawer sidebar on `<lg`, `max-w-[1600px]` container, 1->3->5 KPI grid | Implemented |

## Shared Application Modules (Extending the Design System)

All CRUD, workflow, and reporting views inherit the exact `AppSidebar` + `.glass-header` + `bg-offblack` (`#121212`) + `bg-surface` (`#1A1A1A`) + `rounded-[24px]` + `crimson-500` (`#BE123C`) / `crimson-400` (`#E11D48`) design language:

- **Inventory & Categories** (`inventory/*`, `admin-gudang/categories/*`): Search/filter bar, item cards/table, image upload, stock adjustment modal, movement history ledger.
- **Events** (`events/*`): Event listing, create/edit form, status badges, event detail with linked logistics requests.
- **Logistics Requests** (`logistics/*`): Multi-item request builder with live stock check, status stepper (`DRAFT -> SUBMITTED -> STOCK CHECK -> APPROVED/REJECTED -> PREPARATION -> READY FOR DISTRIBUTION -> COMPLETED`), approval/rejection modal.
- **Borrowings & Returns** (`borrowings/*`): Outstanding quantity tracking, partial return & condition inspection form (`Baik`, `Rusak Ringan`, `Rusak Berat`, `Dalam Perbaikan`).
- **Distributions & Surat Jalan** (`distributions/*`): Multi-item allocation, field officer assignment, A4 print-ready Surat Jalan (`@media print` white paper layout) & PDF export.
- **Condition Monitoring** (`conditions/*`): Item condition history, photo evidence upload, filterable audit table.
- **Reports & Exports** (`reports/*`): 8 database-driven reports with server-side filters, Print, PDF (`barryvdh/laravel-dompdf`), and Excel/CSV (`maatwebsite/excel`) export.
- **Notifications & Activity Logs** (`notifications/*`, `activity-logs/*`): Notification dropdown & page, auditable activity log viewer.
- **User Management** (`admin-gudang/users/*`) & **Profile/Settings** (`profile/*`): Account activation/deactivation, role assignment, password update.
