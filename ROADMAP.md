# Roadmap

Phase 1 (done) is the foundation. Each later phase is a shippable slice with its own
migrations, Livewire screens, permissions and tests.

## Phase 1 - Foundation (delivered)

- [x] Laravel 12 project, private repo, sqlite-ready
- [x] Registration, sign in, sign out, email verification
- [x] spatie/laravel-permission roles and permissions
- [x] Countries with Egypt default and per-country access switches
- [x] Category tree (two levels) with dashboard management
- [x] Livewire admin shell: dashboard, countries, categories, accounts
- [x] Design system: tokens, status badges, cards, tables, forms, mobile-first layouts
- [x] Seeders with Egyptian trade data
- [x] Feature tests for auth, country access, admin access, category tree

## Phase 2 - Business profiles and verification

- Company profile: legal name, trade name, registration number, tax ID, address, contacts
- Documents: trade licence, tax card, bank letter - upload, private storage, expiry dates
- Verification workflow: unverified -> pending -> verified / rejected, with reasons
- Staff review queue with document viewer
- Buyer/supplier profile pages, country and category coverage
- Permissions: `vendors.verify`, `profiles.edit`

## Phase 3 - Product catalogue

- Products: title, description, category, MOQ, unit, price bands, lead time, incoterms
- Images with ordering and a primary image; image processing on upload
- Documents per product (spec sheet, COA, certificates)
- Draft / pending / approved / rejected lifecycle; soft deletes
- Vendor catalogue management screens
- Permissions: `products.manage`, `products.moderate`

## Phase 4 - Search and filters

- Full-text product search, category and country facets, MOQ and price range
- Sorting: relevance, newest, price, verified suppliers first
- Saved searches and supplier follows (later)
- React island for the filter matrix, mounted into the Blade shell

## Phase 5 - RFQs and quoting

- Buyer RFQ: category, quantity, destination country, target price, attachments, deadline
- Supplier invitations, quote submission (price, MOQ, lead time, validity)
- Side-by-side quote comparison, award, and conversion of the award into an order
- Permissions: `rfqs.manage`

## Phase 6 - Messaging

- Thread per RFQ / order, with attachments and read state
- Notification fan-out to mail and in-app inbox
- Abuse reporting hooks for moderators

## Phase 7 - Orders and shipping milestones

- Order states: draft -> confirmed -> production -> ready -> shipped -> delivered -> closed
- Incoterms, ports, container/consignment data
- Milestone timeline with documents per milestone
- Buyer and supplier order screens with clear status badges

## Phase 8 - Disputes

- Raise a dispute against an order, evidence uploads, response window
- Staff decision with resolution notes; status badges across the UI
- Permissions: `disputes.manage`

## Phase 9 - Notifications

- Database and mail channels, per-user preferences, digest scheduling
- Queue-backed delivery with failure visibility

## Phase 10 - Moderation, featured listings and audit logs

- Moderation queue for profiles, products and RFQs
- Featured slots with start/end dates and ordering
- Audit log: actor, action, subject, before/after payload, filterable by staff member
- Permissions: `products.moderate`, `audit.view`

## Cross-cutting work tracked alongside the phases

- Pest/PHPUnit coverage per phase, keeping the suite green
- Localisation: Arabic (RTL) alongside English
- Export-ready admin reports (CSV) for orders and RFQs
