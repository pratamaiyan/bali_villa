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

## Data access and security

- All database access happens on the server through `createAdminClient()` (`src/lib/supabase/admin.ts`, secret key, bypasses RLS, guarded by `server-only`). Every table has RLS enabled with no policies and no grants to `anon`/`authenticated`, so the publishable key can read nothing. New tables need the same `enable row level security` and `grant ... to service_role` lines.
- `villas.rating` / `review_count` are maintained by the `reviews_refresh_villa_rating` trigger; don't write them from the app.
- `bookings.code` (e.g. `BV-7KQ2M9XD`, alphabet without 0/O/1/I) plus email is how guests open a booking; guests have no accounts. Admins are Supabase Auth users with a row in `profiles`.
- `villas.image_url` can be an original multi-megabyte Pexels/Unsplash file; request a sized version (the Laravel app's `Villa::photoUrl()` rewrites `w` for those hosts) instead of loading it raw.
