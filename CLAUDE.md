# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

Bali villa booking site: Laravel 13 (PHP ^8.3), Blade views with Alpine.js and Tailwind. `.env.example` defaults to SQLite, but a local `.env` may use MySQL (Laragon), so check `DB_CONNECTION` before assuming. The README is the stock Laravel one.

UI text, flash messages, validation messages and code comments are in Indonesian; keep new ones consistent. `APP_LOCALE` is `en`, so pass custom messages to `validate()` or users see English ones.

## Commands

- `php artisan serve` — enough to run the app; the pages need no asset build (see Frontend)
- `composer test` — clears config, then `php artisan test`
- Single test: `php artisan test --filter=TestName` (or pass a file path)
- `vendor/bin/pint path/to/file.php` — code style (Laravel Pint). Many existing files fail it (14 in `vendor/bin/pint --test` as of November 2026), so always pass a path and expect unrelated formatting changes in older files.

PHPUnit uses in-memory SQLite and array cache/session (`phpunit.xml`). A cached config overrides these, so tests could wipe the local database: use `composer test`, or run `php artisan config:clear` before `php artisan test`.

Only `User` has a factory, and the seeder creates one test user and no villas. Tests build villas and bookings with `Model::create`.

Known broken as of November 2026:

- `composer dev` runs `php artisan pail`, which needs `pcntl` (unavailable on Windows). Because of `--kill-others`, one failing process stops all of them.
- `npm run dev` / `npm run build` (and so the last step of `composer setup`): Vite 8 requires Node `^20.19.0 || >=22.12.0`, and with 22.11.0 its native binding is missing. Separately, `postcss.config.js` loads `tailwindcss` as a PostCSS plugin, which the installed Tailwind 4 rejects.

## Architecture

### Routing and controllers

Guests have no accounts. In [routes/web.php](routes/web.php), villa browsing, booking, "Cek Pesanan" (`/cek-pesanan`) and the contact form are public. Admins enter through `/admin`; the login form is `/admin/login` (route name `login`, standalone with no links to the guest site, and logout returns there). It accepts admins only (`AuthController` rejects other roles) and there is no registration; create an admin with `php artisan admin:create {email}`. The `/admin` group (`admin.` name prefix) is guarded by `auth` plus `App\Http\Middleware\IsAdmin`, and all admin actions live in `AdminController`.

A single booking lives under `/pesanan/{booking:code}` (detail, cancel, review), guarded by `App\Http\Middleware\EnsureBookingAccess`: the session must have created the booking or matched its email + code. Pass the model to `route()`, not the id. Both middleware are referenced by class, not alias. Put new per-booking routes inside that group.

Give each throttled route its own prefix, the third argument (`throttle:10,1,booking`). Routes without one share a counter per visitor.

The villa list (`VillaController::index`, `pages/villas`) only accepts the filter values defined in that controller and silently ignores anything else. It passes the cleaned values to the view as `$filters`, so the view should read those instead of `request()`. Location, search, price, rating and sort share one form (`#villa-filter`). Price, rating and sort are radio buttons in a panel that opens from an icon-only button (Alpine), and the button's badge counts how many of the three differ from their defaults. Filters apply only when the user presses Cari or the panel's "Tampilkan villa" button. A small script drops empty fields so the URL stays clean. The counts in the location dropdown apply search, price and rating, but not location. In the Blade loops, numeric option keys such as rating `'4'` become integers, so cast them with `(string)` before a strict `@selected()` comparison.

`users` rows with role `customer` are legacy accounts. The admin "Pengguna" pages list only accounts, so guest bookings don't appear there. When an admin changes a booking to `confirmed`, `AdminController::bookingUpdateStatus` emails the guest (`App\Mail\BookingConfirmed`, view `emails/booking-confirmed`) and the guest booking page shows a banner. It is sent synchronously (no queue worker is needed) and a mail failure does not undo the status change. With `MAIL_MAILER=log` nothing is delivered. No other email is sent.

Several admin views run their own queries (e.g. the layout's unread-message badge, the booking status summary), and so do the home and about pages, whose closure routes pass them no data. Check the view as well as the controller.

The about page (`pages/about`) shows only real numbers: active villas, areas, the average of all reviews and the cheapest nightly price, each hidden when there is no data. Its area cards come from `Villa::areas()` (active villas grouped by location without ", Bali", spellings merged, each with a filter or search URL), and only areas in `Villa::AREA_INFO` (Ubud, Seminyak, Kuta) have a photo and description. Other areas are listed as text links below the cards. On branch `landing-baru` the page uses the home landing style. The headline has no italic accent. The stat cards sit right under the hero, so their `data-count` count-up runs on page load rather than on scroll. `AboutPageTest::stat()` matches the stat card markup exactly, so update it together with that markup.

On branch `landing-baru`, the home page (`pages/home`) is an alternative landing page built from a reference image the user supplied (a generic villa-rental template), kept in the palm/clay/sand palette with real data. It has:

- a hero with a search form that submits the `/villas` filters (`lokasi`, `harga`, `rating`; no date field, because nothing checks availability)
- stat cards (active villas, areas, review average), each hidden when there is no data
- a bento of the `Villa::AREA_INFO` areas plus an all-villas tile; the bento is used only with exactly four tiles
- a horizontally scrolling row of top villas and another of review testimonials
- a gallery of Bali photos
- a contact form that posts to `ContactController::store`

The scrolling rows are `[data-carousel]` tracks with `[data-carousel-prev/next]` buttons that disable at the ends. The tracks are `relative`, so absolutely positioned `sr-only` text inside scrolled cards can't widen the page, and their `scroll-px-*` equals their padding, so snapping starts at 0. The headings use Manrope (weights 200–700 are loaded), not the display serif. `main` still has the ARUNA-style home with crossfading hero photos.

The contact page (`pages/contact`) writes the contact details and office hours once at the top of that view; the footer repeats the email and WhatsApp number. The "Hari ini" row (and, on `main`, the "Kantor buka sekarang / sedang tutup" status) is computed from `$hours` in `Asia/Makassar` (WITA, Bali time), not the app timezone (UTC). On `landing-baru` the user had the status pill removed. After a message is saved, `ContactController::store` flashes `contact_sent` (name and email), not `success`, and the page shows a confirmation in place of the form instead of a toast. `?subjek=<key>` preselects one of `ContactMessage::SUBJECTS` (Cek Pesanan's "Kode hilang?" link uses `booking`). `#kirim-pesan` sits on the form's wrapper, not the section, so links land on the form. The map is an OpenStreetMap embed (no API key) that a small script in that view inserts when it nears the viewport, with a `<noscript>` iframe as fallback, so it doesn't hold up the page's load event. The half-height hero asks Unsplash for cropped sizes (`w` and `h`) instead of the full photo. On `main` the page's layout follows tissvalley.com/location, the reference the user chose: centered photo hero, square-ish buttons with small uppercase labels, alternating cream and dark bands. On branch `landing-baru` it uses the home landing style instead. The behavior and content are the same, and the user's earlier layout choices still hold: the hero holds only "Hubungi Kami" and its two buttons, and the WhatsApp/email/phone links form one box right under "Tulis kepada kami". The sections are:

- a half-height rounded banner
- a sand panel with that box on the left and the form on the right
- a dark rounded hours panel
- a rounded map with the address card over it on wide screens and below it on phones
- FAQ cards
- a glass CTA panel

The footer has `mt-24` unless the page defines `@section('footer-flush')`, which a page ending in a full-width colored band uses so the band meets the footer. On `main` the contact page uses it; on `landing-baru` every page ends in a rounded panel and none uses it. The navbar marks the current page with `aria-current="page"` (tests rely on it). The display font (`font-display`) is Cormorant Garamond.

### Frontend

The `app`, `admin` and `auth` layouts all include [layouts/_head.blade.php](resources/views/layouts/_head.blade.php), which loads the Tailwind Play CDN and Alpine from a CDN. That file is where styling lives: the inline `tailwind.config` (`palm`/`clay`/`sand` colors, `font-display`, `shadow-soft`/`shadow-lift`) and shared classes (guest: `btn-ink`, `input`, `kicker`, ...; admin: `btn-solid`, `btn-ghost`, `field`, `card`, ...). `resources/css/app.css`, `tailwind.config.js` and Vite only affect the unused stock `welcome.blade.php`.

- Guest pages follow the ARUNA mockup style: 3px corners (the `rounded-card` token, `borderRadius.card` in that config), no shadows, hairline rules instead of boxed cards, and the guest classes in `_head.blade.php`: `btn-ink` (dark), `btn-paper` (light, for dark backgrounds), `btn-line`, `btn-line-danger`, `input`, `input-label` and `kicker` (the small tracked uppercase label, used sparingly). The older `btn-solid`, `btn-ghost`, `field`, `label`, `card` and `eyebrow` classes stay as they are for the admin pages, where `.card` is still `rounded-2xl`; don't restyle them for a guest-page change.
- On branch `landing-baru` the villa card is one component, `<x-villa-card :villa="$villa" />` (`components/villa-card`), used by the home "Villa pilihan" row, `pages/villas` and the "Villa lainnya" block of `pages/villa-detail`; extra classes (width, snap) go through attributes. It keeps `data-villa-photo` on the photo link and says "Belum ada ulasan" instead of a 0.0 rating. At the user's request the villa list and detail pages on this branch have no star icons. Ratings are written as text: "Rating 4.7" on the card's photo badge with "3 ulasan" under it, "Rating 4.7 dari 3 ulasan" in the detail hero, and "Rating 5/5" on each review. The villa list and detail pages on this branch follow the landing style (rounded cards, pill buttons, Manrope headings). The detail tabs are a pill bar whose dark indicator is positioned by the same script from `offsetLeft`/`offsetWidth`. The villa filter bar is always `relative z-30`, because its `backdrop-blur` creates a stacking context and the filter panel would otherwise sit under the cards. On `main` the card is still written out in those three views.
- `APP_LOCALE` is `en`, so dates on guest pages are formatted with `->locale('id')->translatedFormat(...)` (e.g. "20 Des 2026", "Minggu").
- `errors/404.blade.php` extends `layouts.app`; it is also what guests see for a deactivated villa.

- `<x-icon name="...">` renders `public/image/{name}.png`; `IconTest` fails if a static name has no file. `Villa::amenityIcon()` maps amenity text to these names. The icons are black 512px PNGs that fill the whole canvas. `filter.png` is Flaticon icon 8017777 ("Settings-sliders" by Rahul Kaklotar), with its padding trimmed to match. Flaticon's free license requires attribution, and the site does not credit it (or the other icons) yet.
- `<x-confirm-action>` wraps destructive actions (`confirm-dialog` is an older, unused component). `<x-status-badge>` holds the Indonesian booking-status labels.
- Flash `success` / `error` are shown as toasts via `layouts/_flash`.
- Admin tables collapse into cards on mobile through `table-stack` plus `data-label` / `data-head` / `data-actions` on cells.
- The admin sidebar is the `$nav` array in `layouts/admin.blade.php`.
- `layouts.app` includes `layouts/_page-transition` (cross-page View Transitions). It depends on `data-villa-photo="{id}"` (unique per page), the URLs `/`, `/villas` and `/villa/{id}`, and the `#akhir-konten` element after the page content.
- `layouts.app` also includes `layouts/_motion` (in-page animations, started by `bvMotionStart()` at the end of `<body>`), driven by data attributes listed at the top of that file (`data-reveal`, `data-intro`, `data-count`, `data-kenburns`, `data-parallax`, `data-read`, ...); scripts trigger short effects with `window.bvAnimate(el, name)`. Hidden states apply only while `<html>` has the `data-motion` attribute, which its script sets, and nothing animates under `prefers-reduced-motion`. Don't put `data-reveal` on an `<img>`, on an element with its own transform or opacity classes, or on a wrapper of a `position: fixed` element. Admin and auth pages don't load it.
- The Tailwind Play CDN watches every `class` change in the page: each one rescans the whole document, and an unseen class name triggers a full CSS rebuild. So scripts and Alpine bindings that change often (animation state, hover, per-frame text) should toggle `data-*` attributes styled with `data-[...]:` variants, and update text through the text node rather than `textContent`.
- The editor's Tailwind extension suggests v4 class names (`h-18`, `py-2.5!`, `shrink-0`); the pages run Tailwind v3 from the Play CDN, so ignore those suggestions.

### Domain pitfalls

- **Bookings are not linked to villas.** `BookingController::store` takes `villa_id` from the form and reads name, location and price from the database, but `Booking` stores only copies of those three. There is no `villa_id` column, so `Villa::bookings()` fails if called. Reviews find the villa by name (`ReviewController`), so renaming or deleting a villa breaks reviewing its old bookings.
- A booking has at most one review, enforced in `ReviewController`. The unique index on `reviews (user_id, villa_id, booking_id)` doesn't protect guest reviews, because their `user_id` is null. `bookings.user_id` and `reviews.user_id` are null for guests; use `$booking->guest_name` (booking name, then account name, then "Tamu").
- Booking nights and totals are positive; the `abs()` calls in views date from an old sign bug that the guest-booking migration corrected.
- **Villa ratings are derived** by `ReviewObserver` (registered in `AppServiceProvider`); don't set `villas.rating` / `review_count` by hand. It skips the update when no reviews remain, leaving stale values.
- Deleting a user cascades to their bookings and reviews in the database, so `ReviewObserver` doesn't run and villa ratings go stale.
- `villas.image_url` is whatever URL the admin pastes. Original Pexels files can be 8000px and 9 MB, and decoding them made the villa pages stutter during page transitions. Guest views use `$villa->photoUrl($width)` and `photoSrcset([...])`, which ask Unsplash and Pexels for that width through URL parameters and leave other hosts unchanged (`photoSrcset()` returns null for them). Don't output `image_url` directly in a guest view. The admin list still does.
- `villas.amenities` is JSON-cast but the admin form saves a plain comma-separated string. Read it with `Villa::amenityList()`, which also accepts arrays, plain text and double-encoded values. `rules` is free text; views must accept array, JSON string or plain text.
- `is_active = false` (the `deactivate` route) hides a villa from listings, blocks booking it and returns 404 on its page for non-admins; `delete` removes it and cascades to its reviews.
- `admin/booking-create`, `user-create`, `review-create` and `review-edit` are unrouted leftovers that reference undefined routes (some also contain invalid `\->` syntax). Don't copy from them.
