{{--
    Transisi antarhalaman situs tamu, bertema "kabut pagi":
    - halaman lama memudar dan mengabur seperti tertutup kabut,
    - halaman baru muncul dari kabut, sedikit membesar lalu kembali tajam dan pas,
    - navbar tetap diam (view-transition-name: site-header),
    - foto villa yang diklik meluncur dan membesar menjadi foto utama di halaman detail
      (dan mengecil kembali ke kartunya saat menekan Back).

    Memakai View Transitions lintas dokumen (Chrome/Edge 126+, Safari 18.2+). Browser lain
    mendapat animasi muncul yang sederhana. Pengguna yang memilih "kurangi gerakan" di sistem
    operasinya tidak mendapat animasi apa pun. Hanya dipakai layouts.app (bukan admin).

    Foto villa ditandai data-villa-photo="{id}"; satu halaman tidak boleh memuat dua foto
    dengan id yang sama.
--}}

{{-- Tunda tampilan pertama sampai seluruh <main> terbaca, agar foto tujuan sudah ada --}}
<link rel="expect" href="#akhir-konten" blocking="render">

<style>
    @media (prefers-reduced-motion: no-preference) {
        @view-transition { navigation: auto; }
    }

    @keyframes kabut-keluar {
        to { opacity: 0; transform: translateY(-8px); filter: blur(4px); }
    }
    @keyframes kabut-masuk {
        from { opacity: 0; transform: translateY(16px); filter: blur(6px); }
    }

    ::view-transition-old(root) {
        animation: kabut-keluar .28s cubic-bezier(.4, 0, 1, 1) both;
    }
    ::view-transition-new(root) {
        animation: kabut-masuk .56s cubic-bezier(.22, 1, .36, 1) .09s both;
    }

    /* Navbar diam di tempat; hanya penanda menu aktif yang berganti halus */
    ::view-transition-group(site-header) {
        animation-duration: .4s;
    }

    /* Foto villa: meluncur dan berubah ukuran dari kartu ke foto utama */
    ::view-transition-group(villa-photo) {
        animation-duration: .65s;
        animation-timing-function: cubic-bezier(.2, 0, 0, 1);
    }
    ::view-transition-old(villa-photo),
    ::view-transition-new(villa-photo) {
        height: 100%;
        object-fit: cover;
        animation-duration: .65s;
        animation-timing-function: cubic-bezier(.2, 0, 0, 1);
    }
    /* Bila pasangannya tidak ada di halaman lain, foto ikut berkabut bersama halaman */
    ::view-transition-old(villa-photo):only-child {
        animation: kabut-keluar .28s cubic-bezier(.4, 0, 1, 1) both;
    }
    ::view-transition-new(villa-photo):only-child {
        animation: kabut-masuk .56s cubic-bezier(.22, 1, .36, 1) .09s both;
    }

    /* Browser tanpa transisi lintas halaman: konten cukup muncul perlahan.
       Hanya opacity, agar elemen fixed di dalam <main> (bar pesan di HP) tidak ikut bergeser. */
    @keyframes konten-masuk {
        from { opacity: 0; }
    }
    @media (prefers-reduced-motion: no-preference) {
        .vt-fallback main { animation: konten-masuk .5s ease-out; }
    }
</style>

<script>
    (function () {
        var motionOk = !window.matchMedia || !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Browser tanpa transisi lintas halaman: pakai animasi muncul sederhana (.vt-fallback)
        if (!('CSSViewTransitionRule' in window)) {
            if (motionOk) document.documentElement.classList.add('vt-fallback');
            return;
        }

        var NAME = 'villa-photo';
        var KEY = 'bali-villa:foto-transisi';
        var lastLink = null;
        var generation = 0;

        function pathOf(url) {
            try {
                return new URL(url, location.href).pathname.replace(/\/+$/, '') || '/';
            } catch (e) {
                return null;
            }
        }

        function villaIdOf(url) {
            var match = (pathOf(url) || '').match(/^\/villa\/(\d+)$/);
            return match ? match[1] : null;
        }

        // Halaman yang menampilkan kartu villa: beranda, daftar villa, dan detail (villa lainnya)
        function showsVillaCards(url) {
            var path = pathOf(url);
            return path === '/' || path === '/villas' || villaIdOf(url) !== null;
        }

        // Foto villa dengan id tertentu, hanya bila sedang terlihat di layar
        function visiblePhoto(id) {
            var el = id ? document.querySelector('[data-villa-photo="' + id + '"]') : null;
            if (!el) return null;
            var box = el.getBoundingClientRect();
            var onScreen = box.width > 0 && box.height > 0 && box.bottom > 0 && box.top < window.innerHeight;
            return onScreen ? el : null;
        }

        function clearNames() {
            var photos = document.querySelectorAll('[data-villa-photo]');
            for (var i = 0; i < photos.length; i++) photos[i].style.viewTransitionName = '';
        }

        // Tandai satu foto untuk transisi ini. Fungsi yang dikembalikan hanya menghapus tanda
        // milik transisi ini: halaman yang disimpan untuk tombol Back bisa menjalankan pembersihan
        // lama setelah dibuka kembali, dan itu tidak boleh menghapus tanda transisi yang baru.
        function mark(photo) {
            clearNames();
            var mine = ++generation;
            photo.style.viewTransitionName = NAME;
            return function () {
                if (generation === mine) clearNames();
            };
        }

        function remember(id) {
            try {
                if (id) sessionStorage.setItem(KEY, id);
                else sessionStorage.removeItem(KEY);
            } catch (e) {}
        }

        function recall() {
            try {
                var id = sessionStorage.getItem(KEY);
                sessionStorage.removeItem(KEY);
                return id;
            } catch (e) {
                return null;
            }
        }

        // Tujuan klik terakhir, untuk browser yang tidak memberi tahu tujuan navigasi
        document.addEventListener('click', function (e) {
            var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            var plainClick = link && e.button === 0 && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey
                && (!link.target || link.target === '_self');
            lastLink = plainClick ? link.href : null;
        }, true);

        // Halaman lama, tepat sebelum difoto browser: tandai foto villa yang akan meluncur
        window.addEventListener('pageswap', function (e) {
            if (!e.viewTransition) return;

            var target = (e.activation && e.activation.entry && e.activation.entry.url) || lastLink;
            var targetId = target ? villaIdOf(target) : null;
            var hereId = villaIdOf(location.href);
            var photo = null;
            var id = null;

            clearNames();

            // Dari kartu villa ke halaman detail villa itu
            if (targetId && targetId !== hereId) {
                id = targetId;
                photo = visiblePhoto(id);
            }
            // Dari foto utama ke halaman yang mungkin menampilkan kartunya
            if (!photo && target && hereId && hereId !== targetId && showsVillaCards(target)) {
                id = hereId;
                photo = visiblePhoto(id);
            }

            remember(photo ? id : null);
            if (!photo) return;

            var release = mark(photo);
            e.viewTransition.finished.then(release, release);
        });

        // Halaman baru, sebelum tampil pertama kali: tandai pasangannya bila terlihat
        window.addEventListener('pagereveal', function (e) {
            var id = recall();
            if (!e.viewTransition || !id) return;

            var photo = visiblePhoto(id);
            if (!photo) return;

            var release = mark(photo);
            e.viewTransition.finished.then(release, release);
        });

        // Dibuka kembali dari cache tombol Back: buang sisa tanda dan batalkan pembersihan lama
        window.addEventListener('pageshow', function (e) {
            lastLink = null;
            if (e.persisted) {
                generation++;
                clearNames();
            }
        });
    })();
</script>
