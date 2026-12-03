# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

Next.js rewrite of the Bali Villa booking site, replacing the Laravel app in `../balivilla` (GitHub `pratamaiyan/bali_villa`: Laravel on `main`/`landing-baru`, this app on branch `nextjs`; the two histories are unrelated, never merge them), with Supabase Postgres as the database and Vercel as the host. The migration is staged (see the checklist in README.md); the Laravel app is the reference for behavior, copy and design until a page is ported. UI text, validation messages and code comments are in Indonesian.

## Next.js version

This is Next.js 16.4 with `cacheComponents` and `partialPrefetching` on (`next.config.ts`). Its APIs and caching model differ from older Next.js versions: uncached data and runtime APIs (cookies, headers, searchParams) must sit inside `<Suspense>` or use `"use cache"`. Before writing Next.js code, read the relevant guide in `node_modules/next/dist/docs/` (e.g. `01-app/01-getting-started/08-caching.md`) rather than relying on memory. Tailwind is v4 (CSS-first config in `src/app/globals.css`, no `tailwind.config.js`).

## Commands

- `npm run dev`, `npm run build`, `npm run lint`, `npm run typecheck`
- `npm test` (Node's test runner through `tsx`, files in `tests/`; pure logic only, no database or network). One file: `node --conditions=react-server --import tsx --test tests/booking.test.ts`. `--conditions=react-server` lets tests import `server-only` modules.
- `npm run smoke -- <url>`: read-only checks against a running site.
- `npm run db:migrate [-- --apply]`: apply `supabase/migrations/*.sql` in name order; applied files are recorded in `app_private.schema_migrations`. Add schema changes as new migration files, never by editing an applied one.
- `npm run admin:create -- email@contoh.com`: create an admin (Supabase Auth user plus `profiles` row), or reset that account's password. Asks for name and password.
- `npm run data:migrate [-- --apply [--replace]]`: one-off copy from the Laravel MySQL database (read-only session; credentials from `MYSQL_URL` or `../balivilla/.env`). Without `--apply` it only reports.

Scripts read `.env.local` via `process.loadEnvFile` and connect with `DATABASE_URL` (Supabase session pooler).

## Pages and components

- Guest pages live in `src/app/(site)/` (layout: `Navbar`, `Footer`, `Motion`). `src/app/not-found.tsx` sits outside that group, so it renders the navbar and footer itself.
- Data comes from `src/lib/data.ts`. `getActiveVillas()` and `getReviews()` are `"use cache"` functions tagged `villas` / `reviews` (Server Actions call `updateTag` after writes). The catalog is small, so `/villas` filters, counts, sorts and paginates in code (`src/lib/villa-list.ts`, a port of `VillaController::index`) instead of building a query per filter. Anything that reads `searchParams` sits inside `<Suspense>`.
- Next.js 16 keeps recently visited pages mounted but hidden (`display: none`) in the DOM, so two villa pages can both contain `#booking`, `#ulasan`, and so on. Client components must not look elements up with `document.getElementById` or a document-wide `querySelector`. Use refs, scope queries to the component's own section, use `useId()` for form ids, and scroll with `scrollIntoView` instead of relying on `#id` jumps (see `VillaTabs`, `BookingCard`).
- Animations follow the Laravel `_motion` system: `data-reveal`, `data-intro`, `data-count`, `data-kenburns` and `data-read` are styled in `globals.css` and run by `components/motion.tsx`. A `<head>` script in `app/layout.tsx` sets `data-motion` on `<html>`, and a 4-second fail-safe removes it if `Motion` never starts. `Motion` finds new elements with a MutationObserver, because client navigation adds pages without a reload. When a page calls `notFound()`, React re-creates `<html>` and drops `data-motion`, so that 404 renders without entrance animations but stays fully visible.
- Photos use plain `<img>` with sizes requested from Unsplash/Pexels (`src/lib/photo.ts`), not `next/image`, so they don't use Vercel's image-optimization quota. `@next/next/no-img-element` is off in `eslint.config.mjs` for that reason.
- Tailwind v4 only generates classes whose full name appears in the source. Build column classes from a count with `mdCols()` / `lgCols()` (`src/lib/grid.ts`), not with template strings. Use v4 names: `bg-linear-to-*`, `outline-hidden`, `placeholder:text-*`, `shrink-0`, the `!` suffix, and `backdrop-blur-sm` for v3's bare `backdrop-blur`.
## Page transitions

- `components/page-transition.tsx` uses React's `<ViewTransition>`. Every guest `page.tsx` (and `not-found.tsx`) wraps its content in `<PageTransition>`; a new page needs it too, and it does nothing from a layout.
- `VillaPhotoTransition` wraps the card photo (`villa-card.tsx`) and the detail hero, so the photo morphs between them. A page must not render two with the same villa id.
- The CSS is at the end of `globals.css`. The morph layers need `overflow: clip`, otherwise `object-fit: cover` spills outside the frame.
- Browser Back/Forward navigates without animation (React skips view transitions on popstate).

## Forms and guest bookings

- Writes go through Server Actions in `src/app/actions/` (`bookings.ts`: create, lookup, cancel, review; `contact.ts`). They are ports of the Laravel controllers, with the same Indonesian validation messages. Forms use `useActionState` with `FormState` (`src/lib/form.ts`: field `errors`, submitted `values`, general `message`). React resets a form after its action runs, so inputs are uncontrolled with `defaultValue` taken from `state.values`, which keeps what the guest typed when validation fails. `useFocusFirstError` focuses the first `aria-invalid` field.
- Guests have no accounts. A browser may open `/pesanan/[code]` only after creating that booking or entering email + code at `/cek-pesanan`. The codes it may open are stored in the httpOnly cookie `bv_pesanan`, signed with `BOOKING_COOKIE_SECRET` (`src/lib/booking-access.ts`; the secret must also be set on Vercel). Cookies can only be set inside Server Actions, so `grantBookingAccess` is only called there. Pages that read the cookie render inside `<Suspense>`.
- Lookup normalizes the code (`normalizeBookingCode`: case, spaces, missing `BV-`), loads the booking by its unique code, and compares emails case-insensitively in code.
- Rate limits use the Supabase function `rate_limit_hit` (fixed one-minute windows, IP hashed with the cookie secret): booking 10/min, Cek Pesanan 5/min, contact 5/min. If the database call fails, the request is allowed.
- After an action, messages go through `?info=<key>`. `components/flash.tsx` only shows keys from its whitelist, removes the parameter from the URL, and resets on every page change.
- Saving a review calls `updateTag("reviews")`, `updateTag("villas")` and `revalidatePath` for the villa, home and list pages. Pages prerendered at build use stale-while-revalidate, so the first visit from another browser can still show the old rating once. Changing data directly in the database (scripts, SQL) does not invalidate the Next.js cache at all.
- The booking card's dates use the visitor's local date for `min`. The server compares check-in with today's date in Bali (`baliToday()`).
- Navbar and `Motion` read `usePathname()`. In dynamic routes without `generateStaticParams` (`/pesanan/[code]`) the path is runtime data, so both sit inside `<Suspense>`. Without it the build fails.

## Admin area

- Pages are in `src/app/admin/(panel)/` (sidebar layout), login in `src/app/admin/login`. URLs match the Laravel ones (`/admin/booking/[id]`, `/admin/villa/[id]/edit`, ...). The Laravel "Pengguna" pages were not ported: there are no customer accounts here.
- Authorization is `requireAdmin()` (`src/lib/admin/auth.ts`), which must be the first thing every admin page and every admin Server Action does. `src/proxy.ts` only refreshes the session cookie and redirects visitors without one; actions can be posted to any path, so neither the proxy nor the layout protects them.
- `getAdmin()` calls `connection()` before touching Supabase Auth; without it, background prerendering of admin routes fails on `Date.now()`.
- "Ingat saya" unchecked stores the marker cookie `bv_admin_sementara`, and `sessionCookieOptions()` then strips expiry from the auth cookies (both in the server client and the proxy).
- Admin reads are uncached. Totals for the dashboard and reports come from the SQL function `admin_booking_stats()`, because the Supabase API caps rows per request.
- Confirming a booking sends the guest email through Resend (`src/lib/email.ts`) only when the status actually changes. A missing key or a failed send never undoes the status change. `SITE_URL` sets the link base.
- Villa writes call `updateTag("villas")`/`("reviews")` and `revalidatePath` for the guest pages.
- The build-time fallback shell of `/villa/[id]` keeps a copy of the cached villa list that tags don't invalidate. `getActiveVilla()` therefore falls back to a per-id cached query; without it a villa added after the build renders (and caches) a 404. Don't "fix" that by revalidating the whole `/villa/[id]` route: new ids then fail with a 500. On such a new page, the related-villa cards can be as old as the build until the next villa change.
- Mark-as-read on the message page runs from a client effect (`MarkRead`), not during render, so prefetching can't mark messages.

## Data access and security

- All database access happens on the server through `createAdminClient()` (`src/lib/supabase/admin.ts`, secret key, bypasses RLS, guarded by `server-only`). Every table has RLS enabled with no policies and no grants to `anon`/`authenticated`, so the publishable key can read nothing. New tables need the same `enable row level security` and `grant ... to service_role` lines.
- `villas.rating` / `review_count` are maintained by the `reviews_refresh_villa_rating` trigger; don't write them from the app.
- `bookings.code` (e.g. `BV-7KQ2M9XD`, alphabet without 0/O/1/I) plus email is how guests open a booking; guests have no accounts. Admins are Supabase Auth users with a row in `profiles`.
- `villas.image_url` can be an original multi-megabyte Pexels/Unsplash file; request a sized version (the Laravel app's `Villa::photoUrl()` rewrites `w` for those hosts) instead of loading it raw.
