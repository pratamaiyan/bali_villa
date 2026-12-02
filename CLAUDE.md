# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

Next.js rewrite of the Bali Villa booking site, replacing the Laravel app in `../balivilla` (GitHub `pratamaiyan/bali_villa`), with Supabase Postgres as the database and Vercel as the host. The migration is staged (see the checklist in README.md); the Laravel app is the reference for behavior, copy and design until a page is ported. UI text, validation messages and code comments are in Indonesian.

## Next.js version

This is Next.js 16.4 with `cacheComponents` and `partialPrefetching` on (`next.config.ts`). Its APIs and caching model differ from older Next.js versions: uncached data and runtime APIs (cookies, headers, searchParams) must sit inside `<Suspense>` or use `"use cache"`. Before writing Next.js code, read the relevant guide in `node_modules/next/dist/docs/` (e.g. `01-app/01-getting-started/08-caching.md`) rather than relying on memory. Tailwind is v4 (CSS-first config in `src/app/globals.css`, no `tailwind.config.js`).

## Commands

- `npm run dev`, `npm run build`, `npm run lint`
- `npm run db:migrate [-- --apply]`: apply `supabase/migrations/*.sql` in name order; applied files are recorded in `app_private.schema_migrations`. Add schema changes as new migration files, never by editing an applied one.
- `npm run data:migrate [-- --apply [--replace]]`: one-off copy from the Laravel MySQL database (read-only session; credentials from `MYSQL_URL` or `../balivilla/.env`). Without `--apply` it only reports.

Scripts read `.env.local` via `process.loadEnvFile` and connect with `DATABASE_URL` (Supabase session pooler).

## Pages and components

- Guest pages live in `src/app/(site)/` (layout: `Navbar`, `Footer`, `Motion`). `src/app/not-found.tsx` sits outside that group, so it renders the navbar and footer itself.
- Data comes from `src/lib/data.ts`. `getActiveVillas()` and `getReviews()` are `"use cache"` functions tagged `villas` / `reviews` (call `revalidateTag` after writes). The catalog is small, so `/villas` filters, counts, sorts and paginates in code (`src/lib/villa-list.ts`, a port of `VillaController::index`) instead of building a query per filter. Anything that reads `searchParams` sits inside `<Suspense>`.
- Next.js 16 keeps recently visited pages mounted but hidden (`display: none`) in the DOM, so two villa pages can both contain `#booking`, `#ulasan`, and so on. Client components must not look elements up with `document.getElementById` or a document-wide `querySelector`. Use refs, scope queries to the component's own section, use `useId()` for form ids, and scroll with `scrollIntoView` instead of relying on `#id` jumps (see `VillaTabs`, `BookingCard`).
- Animations follow the Laravel `_motion` system: `data-reveal`, `data-intro`, `data-count`, `data-kenburns` and `data-read` are styled in `globals.css` and run by `components/motion.tsx`. A `<head>` script in `app/layout.tsx` sets `data-motion` on `<html>`, and a 4-second fail-safe removes it if `Motion` never starts. `Motion` finds new elements with a MutationObserver, because client navigation adds pages without a reload. When a page calls `notFound()`, React re-creates `<html>` and drops `data-motion`, so that 404 renders without entrance animations but stays fully visible.
- Photos use plain `<img>` with sizes requested from Unsplash/Pexels (`src/lib/photo.ts`), not `next/image`, so they don't use Vercel's image-optimization quota. `@next/next/no-img-element` is off in `eslint.config.mjs` for that reason.
- Tailwind v4 only generates classes whose full name appears in the source. Build column classes from a count with `mdCols()` / `lgCols()` (`src/lib/grid.ts`), not with template strings. Use v4 names: `bg-linear-to-*`, `outline-hidden`, `placeholder:text-*`, `shrink-0`, the `!` suffix, and `backdrop-blur-sm` for v3's bare `backdrop-blur`.
- Until stage 3, the booking card and contact forms render with their submit buttons disabled and a short note.

## Data access and security

- All database access happens on the server through `createAdminClient()` (`src/lib/supabase/admin.ts`, secret key, bypasses RLS, guarded by `server-only`). Every table has RLS enabled with no policies and no grants to `anon`/`authenticated`, so the publishable key can read nothing. New tables need the same `enable row level security` and `grant ... to service_role` lines.
- `villas.rating` / `review_count` are maintained by the `reviews_refresh_villa_rating` trigger; don't write them from the app.
- `bookings.code` (e.g. `BV-7KQ2M9XD`, alphabet without 0/O/1/I) plus email is how guests open a booking; guests have no accounts. Admins are Supabase Auth users with a row in `profiles`.
- `villas.image_url` can be an original multi-megabyte Pexels/Unsplash file; request a sized version (the Laravel app's `Villa::photoUrl()` rewrites `w` for those hosts) instead of loading it raw.
