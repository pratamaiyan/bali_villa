// Gaya halaman admin, sama dengan kelas admin di Laravel (card, btn-solid, field, ...)

export const card = "rounded-2xl border border-sand-200 bg-white shadow-soft";
export const field =
  "w-full rounded-xl border border-sand-200 bg-white px-4 py-3 text-sm text-palm-950 placeholder:text-palm-900/40 transition focus:border-palm-500 focus:outline-hidden focus:ring-4 focus:ring-palm-500/15 aria-invalid:border-red-400";
export const label = "mb-1.5 block text-xs font-semibold uppercase tracking-wider text-palm-900/70";
export const eyebrow = "text-xs font-bold uppercase tracking-[0.2em] text-clay-600";
export const pageTitle = "mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl";
export const sectionTitle = "font-display text-xl font-semibold text-palm-900";
export const tableHead = "bg-sand-50 text-left text-xs font-semibold uppercase tracking-wider text-palm-900/55";

const button =
  "inline-flex items-center justify-center gap-2 rounded-full px-6 py-3 text-sm font-semibold transition focus:outline-hidden focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-60";
export const btnSolid = `${button} bg-palm-800 text-white shadow-soft hover:bg-palm-900`;
export const btnGhost = `${button} border border-palm-800/20 bg-white text-palm-900 hover:border-palm-800 hover:bg-palm-50`;
export const btnDanger = `${button} bg-red-600 text-white shadow-soft hover:bg-red-700`;
