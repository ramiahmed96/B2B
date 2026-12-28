# B2B Marketplace

A B2B import/export marketplace in the spirit of Alibaba, built as one Laravel application.
Egypt is the default trading country, and any country can be switched on or off for
registration, buying and selling. Everyone can register and browse; staff control the
marketplace from a Livewire admin dashboard.

**Status: Phase 1 (foundation).** Accounts, roles and permissions, countries with
per-country access, the category tree, the admin shell and the design system are in place.
Business profiles, catalogues, RFQs, messaging, orders, disputes and audit logs are
roadmap items, listed at the end of this file.

---

## Stack

| Layer | Choice | Why |
| --- | --- | --- |
| Framework | Laravel 12 (PHP 8.2+) | Laravel-first, as requested |
| Interactive UI | Livewire 4 | Dashboards and forms without a JS framework |
| Authorisation | spatie/laravel-permission | Roles + granular permissions, cache-friendly |
| Styling | Hand-written CSS design system (`public/css/app.css`) | Tokens, badges and mobile-first layouts with no build step |
| Database | SQLite locally, MySQL/PostgreSQL in production | Zero-setup local runs |
| Frontend build | None required | `public/css` and `public/js` are shipped files |

React is deliberately absent: nothing in Phase 1 needs it. The roadmap notes the one
screen (a product filter matrix) where a React island is worth the extra build step.

## What works today

- **Storefront home** at `/`: search bar (query + category + country) that posts to the listing
  route, a category rail, a live product grid, a verified-supplier strip, and the trust and
  how-it-works material below the fold.
- **Listings** at `/products`: published products with filters for text, trade line (root
  categories include their children) and supplier country, paginated 24 to a page.
- **Catalogue data**: `suppliers` (company, country, city, verified flag, years trading) and
  `products` (name, category, supplier, price range, currency, MOQ, unit, status, featured),
  seeded with 100 Egyptian export listings across the trade lines from 12 suppliers.
- **Product imagery**: deterministic SVG tiles generated per product at
  `/media/product/{id}.svg` (palette keyed to the trade line, cached immutably). No stock
  photos, no external requests, no binary assets in the repo.
- **Registration** with a trading country (Egypt preselected) and a country-level gate:
  a country with registration closed cannot be used to sign up.
- **Sign in / sign out**, rate limited to five attempts per minute per email+IP.
- **Email verification** (Laravel signed links, resend, verified-only admin access).
- **Roles and permissions**: `super-admin`, `admin`, `moderator`, `vendor`, `buyer`, with
  ten seeded permissions (`countries.manage`, `categories.manage`, `products.moderate`, ...).
- **Countries**: 44 seeded markets, Egypt default, per-country flags for registration,
  buying and selling, plus active/inactive and default switching.
- **Categories**: two-level tree seeded with Egyptian export lines (fresh produce, textiles,
  building materials, ...), created and edited from the dashboard.
- **Admin dashboard** at `/admin` (Livewire, sidebar shell, mobile off-canvas):
  dashboard stats, countries and access, categories, accounts and roles.
- **Design system**: spacing scale, status badges, cards, tables, forms, flash messages,
  mobile-first layouts at 640 / 900 / 1200 breakpoints.

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # only if you keep the default sqlite connection
php artisan migrate --seed
php artisan serve
```

Seeded accounts (local only, change the password before deploying):

| Email | Password | Role |
| --- | --- | --- |
| `admin@b2b.test` | `password` | super-admin |
| `buyer@b2b.test` | `password` | buyer |

Override with `B2B_SEED_ADMIN_EMAIL` / `B2B_SEED_ADMIN_PASSWORD` in `.env`.

### Tests

```bash
php artisan test
```

Feature tests cover registration (including a closed country), the Egypt default, country
switching, admin access control, the Livewire country and category screens, and the
category tree.

## How the pieces fit

```
app/
  Http/Controllers/Auth/       register, sign in, email verification
  Http/Middleware/             SetCurrentCountry - session country + view share
  Livewire/Admin/              dashboard, countries, categories, accounts
  Livewire/Public/             country switcher
  Models/                      User, Country, Category, Setting
  Policies/                    Country, Category, User
database/
  migrations/                  every migration has up() and down()
  seeders/                     roles, countries, categories, bootstrap accounts
public/css/app.css             the design system (tokens -> primitives -> layout)
resources/views/               Blade layouts, auth screens, Livewire views
```

### Country access model

Each country row carries the switches the marketplace needs:

- `is_default` - the country visitors see first (Egypt on a fresh install)
- `is_active` - whether the country appears in the marketplace at all
- `allows_registration` - whether new accounts may pick it
- `allows_buying` / `allows_selling` - per-market trading switches

The visitor's country lives in the session and is shared with every view as
`$currentCountry`; `Country::default()` is the fallback. Admins change any of these from
`/admin/countries`, and the last default country cannot be switched off.

### Authorisation

Routes are gated by role (`role:super-admin|admin|moderator` on `/admin`) and Livewire
actions are gated again by policy (`$this->authorize('manage', Country::class)`), so a
route-level check is never the only check.

## Configuration

`config/b2b.php` holds the default country code, brand strings, pagination sizes, feature
flags and the role list used by the seeder. `.env.example` documents every variable and
ships empty secrets.

## Roadmap

Phase 2 onwards, in the order I would build them:

1. **Business profiles and verification** - company profile, trade licences and documents,
   verification states (unverified / pending / verified / rejected), staff review queue.
2. **Product catalogue** - done in a first cut (products, prices, MOQ, generated imagery,
   listing filters). Still open: product detail pages, image uploads, documents per product,
   variants and a vendor-side editor.
3. **Search and filters** - category, country, MOQ, price range, verification status;
   a React island is worth it here for the multi-facet filter matrix.
4. **RFQs and quoting** - buyer RFQ forms, supplier quotes, comparison view, award.
5. **Messaging** - per-thread buyer/supplier conversations, unread counts, attachments.
6. **Orders and shipping milestones** - order states from PO to delivery, Incoterms,
   milestone timeline, documents per shipment.
7. **Disputes** - raise, evidence, staff decision, resolution notes.
8. **Notifications** - database + mail, per-user preferences, digests.
9. **Moderation and featured listings** - queue, approve/reject with reasons, featured slots.
10. **Audit logs** - who changed what, before/after values, filterable by staff member.

## Notes and limits

- No deployment, no domain and no hosting configuration is included by design.
- The Vite/`package.json` scaffolding from the Laravel skeleton is kept but unused; the
  shipped CSS and JS are plain files, so `npm install` is not needed to run the app.
- Seeded prices, suppliers and documents do not exist yet: Phase 1 seeds structure, not
  listings.
