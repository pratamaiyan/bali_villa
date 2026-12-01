<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

<!-- Tailwind CSS dari CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    display: ['"Cormorant Garamond"', 'ui-serif', 'Georgia', 'serif'],
                },
                colors: {
                    palm: {
                        50: '#f1f7f4', 100: '#dcece4', 200: '#bbd9cb', 300: '#8fbfa9', 400: '#5fa085',
                        500: '#3d8269', 600: '#2d6954', 700: '#255443', 800: '#1f4337', 900: '#1a382e', 950: '#0d201a',
                    },
                    clay: {
                        50: '#fdf5f1', 100: '#fae8df', 200: '#f4cdb9', 300: '#ecab8b', 400: '#e18560',
                        500: '#d56a42', 600: '#c0532f', 700: '#a04127',
                    },
                    sand: {
                        50: '#fbf9f5', 100: '#f5f0e6', 200: '#ebe2cf', 300: '#dccdae',
                    },
                },
                boxShadow: {
                    soft: '0 1px 2px rgba(26,56,46,.05), 0 8px 24px -8px rgba(26,56,46,.12)',
                    lift: '0 2px 4px rgba(26,56,46,.06), 0 20px 40px -12px rgba(26,56,46,.22)',
                },
                // Sudut kartu di halaman tamu (rounded-card). .card sendiri tetap rounded-2xl untuk admin.
                borderRadius: {
                    card: '3px',
                },
            },
        },
    }
</script>

<!-- Alpine JS -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<style type="text/tailwindcss">
    @layer components {
        /* Dipertahankan untuk view lama */
        .btn-primary {
            @apply px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition;
        }
        .btn-secondary {
            @apply px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition;
        }

        /* Design system */
        .btn-solid {
            @apply inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-palm-800 text-white text-sm font-semibold shadow-soft transition hover:bg-palm-900 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2 disabled:opacity-60 disabled:pointer-events-none;
        }
        .btn-clay {
            @apply inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-clay-500 text-white text-sm font-semibold shadow-soft transition hover:bg-clay-600 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400 focus-visible:ring-offset-2 disabled:opacity-60 disabled:pointer-events-none;
        }
        .btn-ghost {
            @apply inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full border border-palm-800/20 bg-white text-palm-900 text-sm font-semibold transition hover:border-palm-800 hover:bg-palm-50;
        }
        .btn-danger {
            @apply inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full border border-red-200 bg-white text-red-600 text-sm font-semibold transition hover:bg-red-50 hover:border-red-300;
        }
        .btn-danger-solid {
            @apply inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-red-600 text-white text-sm font-semibold shadow-soft transition hover:bg-red-700;
        }
        .field {
            @apply w-full rounded-xl border border-sand-200 bg-white px-4 py-3 text-sm text-palm-950 placeholder-palm-900/40 transition focus:border-palm-500 focus:outline-none focus:ring-4 focus:ring-palm-500/15;
        }
        .label {
            @apply mb-1.5 block text-xs font-semibold uppercase tracking-wider text-palm-900/70;
        }
        .card {
            @apply rounded-2xl border border-sand-200 bg-white shadow-soft;
        }
        .eyebrow {
            @apply text-xs font-bold uppercase tracking-[0.2em] text-clay-600;
        }

        /* Halaman tamu (gaya mockup ARUNA): tombol dan kolom bersudut 3px tanpa bayangan, label kecil berhuruf
           kapital. Kelas di atas (btn-solid, field, card, eyebrow) tetap untuk admin. */
        .btn-ink {
            @apply inline-flex items-center justify-center gap-2.5 rounded-card bg-palm-900 px-6 py-3.5 text-sm font-semibold text-sand-50 transition hover:bg-palm-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-60;
        }
        .btn-paper {
            @apply inline-flex items-center justify-center gap-2.5 rounded-card bg-sand-50 px-6 py-3.5 text-sm font-semibold text-palm-950 transition hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-sand-50 focus-visible:ring-offset-2 focus-visible:ring-offset-palm-950;
        }
        .btn-line {
            @apply inline-flex items-center justify-center gap-2.5 rounded-card border border-palm-900/20 px-6 py-3.5 text-sm font-semibold text-palm-950 transition hover:border-palm-900 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-palm-500 focus-visible:ring-offset-2;
        }
        .btn-line-danger {
            @apply inline-flex items-center justify-center gap-2.5 rounded-card border border-red-200 px-6 py-3.5 text-sm font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400 focus-visible:ring-offset-2;
        }
        .input {
            @apply w-full rounded-card border border-palm-900/15 bg-white px-4 py-3 text-sm text-palm-950 placeholder-palm-900/35 transition focus:border-palm-700 focus:outline-none focus:ring-4 focus:ring-palm-500/10;
        }
        .input-label {
            @apply mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-palm-900/60;
        }
        .kicker {
            @apply text-[11px] font-semibold uppercase tracking-[0.24em] text-palm-900/55;
        }

        /* Varian ringkas untuk halaman masuk */
        .auth-label {
            @apply mb-1.5 block text-[13px] font-semibold text-palm-950/80;
        }
        .auth-input {
            @apply h-11 w-full rounded-lg border border-white/70 bg-white/55 px-3.5 text-sm text-palm-950 placeholder-palm-900/45 shadow-sm backdrop-blur-sm transition focus:border-palm-500 focus:bg-white/80 focus:outline-none focus:ring-4 focus:ring-palm-500/10;
        }
        .auth-btn {
            @apply inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-palm-900 text-sm font-semibold text-white shadow-sm transition hover:bg-palm-950 focus:outline-none focus-visible:ring-4 focus-visible:ring-palm-500/25 disabled:pointer-events-none disabled:opacity-60;
        }
    }
</style>
<style>
    [x-cloak]{display:none !important}
    /* Angka bawaan huruf judul bisa naik-turun (old-style); samakan tingginya agar harga dan statistik mudah dibaca */
    .font-display{font-variant-numeric:lining-nums}
    /* Cegah elemen absolute (mis. sr-only di <th>) lolos dari pembungkus overflow-x-auto dan melebarkan halaman */
    table{position:relative}
    /* Cegah teks panjang tanpa spasi (email, nama) merusak layout */
    h1,h2,h3,p,td,dd{overflow-wrap:break-word}

    /* Tabel admin: di bawah 768px setiap baris menjadi kartu bertumpuk (label diambil dari data-label) */
    @media (max-width: 767.98px) {
        table.table-stack{min-width:0 !important;display:block;width:100%}
        .table-stack thead{display:none}
        .table-stack tbody{display:block}
        .table-stack tr{display:block;padding:1rem 1.25rem}
        .table-stack td{display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;
            padding:.4rem 0 !important;text-align:right;white-space:normal !important}
        .table-stack td[data-label]::before{content:attr(data-label);flex-shrink:0;text-align:left;
            font-size:.7rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase;color:rgba(26,56,46,.55);padding-top:.15rem}
        .table-stack td[data-head]{display:block;text-align:left;padding-top:0 !important;padding-bottom:.6rem !important;
            margin-bottom:.35rem;border-bottom:1px solid #f5f0e6}
        .table-stack td[data-actions]{justify-content:flex-end;margin-top:.35rem;padding-top:.75rem !important;border-top:1px solid #f5f0e6}
        .table-stack td[data-actions] a,.table-stack td[data-actions] button{display:inline-flex;align-items:center;min-height:2.25rem;padding:0 .25rem}
    }
</style>
