{{--
    Animasi di dalam halaman situs tamu (hanya layouts.app), melengkapi transisi antarhalaman
    di layouts/_page-transition. Dimulai oleh window.bvMotionStart() di akhir <body>.

    Atribut:
    - data-reveal[="up|mist|zoom|left|fade"]  muncul saat discroll ke layar. Elemen yang masuk layar
      bersamaan muncul berurutan. Setelah selesai, atribut ini dihapus agar transisi dan hover milik
      elemen itu kembali normal. Jangan dipasang pada <img>, pada elemen yang punya class transform
      atau opacity sendiri, atau pada pembungkus elemen position: fixed.
    - data-reveal-delay="ms"  jeda tambahan, hanya berlaku saat halaman baru dibuka.
    - data-count  angka di dalam elemen data-reveal dihitung naik dari 0 (mis. "500+"); isinya harus teks saja.
    - data-bar    batang di dalam elemen data-reveal tumbuh dari kiri; urutannya lewat --bar-i.
    - data-intro[="mist"]  animasi masuk saat halaman dibuka; jedanya lewat style="--intro: 200ms".
    - data-kenburns[="soft"]  foto besar perlahan mengecilkan zoom setelah termuat.
    - data-parallax  foto latar bergerak lebih lambat dari halaman (browser dengan scroll-driven animation).
    - data-read  paragraf besar yang "terbaca" saat discroll: tiap <span> anaknya (satu kata) berubah dari pudar
      ke penuh mengikuti posisinya di layar, sehingga teks menyala baris demi baris. Hanya browser dengan
      scroll-driven animation; di browser lain dan saat dicetak teksnya langsung penuh.
    - data-drift  cahaya latar yang melayang terus; hanya bergerak selama terlihat di layar.
    - data-slide-up, data-check-draw, data-ping, data-shine: efek kecil, lihat CSS di bawah.
    - window.bvAnimate(el, 'bump' | 'pop' | 'star', jeda)  animasi singkat yang dipicu skrip halaman.
    Gambar di dalam <main> yang belum termuat memudar masuk, tidak muncul tiba-tiba.

    Agar ringan:
    - Status animasi memakai atribut data-*, bukan class. Tailwind Play CDN memindai seluruh halaman
      setiap kali ada class yang berubah, dan membangun ulang CSS-nya bila menemukan nama class baru.
      Untuk alasan yang sama, angka diperbarui lewat node teks, bukan textContent.
    - Keadaan tersembunyi memakai transform 2D: translate3d menjadikan setiap elemen layer GPU sendiri.
    - Hanya opacity, transform, dan filter yang dianimasikan, sehingga browser bisa menjalankannya di
      compositor tanpa menghitung ulang layout.

    Pengaman:
    - Keadaan tersembunyi hanya berlaku bila <html> memiliki atribut data-motion, yang dipasang skrip
      di bawah. Tanpa JavaScript, atau bila skrip gagal, semua konten langsung tampil.
    - Semua gerakan mati bila pengguna memilih "kurangi gerakan" di sistem operasinya.
    - Kartu yang fotonya sedang meluncur dari halaman sebelumnya (data-villa-photo) langsung tampil,
      agar foto itu tidak menghilang di akhir transisi.
--}}
<style>
    :root {
        --bv-ease: cubic-bezier(.22, 1, .36, 1);
    }

    @media (prefers-reduced-motion: no-preference) {
        /* Muncul saat discroll */
        html[data-motion] [data-reveal] {
            opacity: 0;
            transform: translateY(28px);
        }
        html[data-motion] [data-reveal="mist"] { transform: translateY(16px); filter: blur(8px); }
        html[data-motion] [data-reveal="zoom"] { transform: scale(.94); }
        html[data-motion] [data-reveal="left"] { transform: translateX(-28px); }
        html[data-motion] [data-reveal="fade"] { transform: none; }
        html[data-motion] [data-reveal][data-shown] {
            opacity: 1;
            transform: none;
            filter: none;
            transition:
                opacity .8s var(--bv-ease) var(--reveal-delay, 0ms),
                transform 1s var(--bv-ease) var(--reveal-delay, 0ms),
                filter .8s var(--bv-ease) var(--reveal-delay, 0ms);
        }

        /* Batang (mis. sebaran rating) tumbuh setelah kartunya muncul */
        html[data-motion] [data-reveal] [data-bar] { transform: scaleX(0); transform-origin: left center; }
        html[data-motion] [data-reveal][data-shown] [data-bar] {
            transform: none;
            transition: transform 1.1s var(--bv-ease) calc(var(--reveal-delay, 0ms) + 200ms + var(--bar-i, 0) * 80ms);
        }

        /* Kilau sekali lewat pada kotak penting (kode pesanan) */
        html[data-motion] [data-reveal][data-shown][data-shine]::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(110deg, transparent 35%, rgba(255, 255, 255, .7) 50%, transparent 65%);
            transform: translateX(-101%);
            animation: bv-sweep 1s var(--bv-ease) calc(var(--reveal-delay, 0ms) + 600ms) forwards;
            pointer-events: none;
        }

        /* Masuk saat halaman dibuka (hero beranda) */
        html[data-motion] [data-intro] { animation: bv-rise 1s var(--bv-ease) var(--intro, 0ms) backwards; }
        html[data-motion] [data-intro="mist"] { animation-name: bv-rise-mist; animation-duration: 1.1s; }
        html[data-motion] .hero-word { display: inline-block; }

        /* Gambar memudar masuk setelah termuat */
        html[data-motion] img[data-img="loading"] { opacity: 0; }
        html[data-motion] img[data-img="in"] { transition: opacity .9s ease, transform .7s cubic-bezier(.4, 0, .2, 1); }
        html[data-motion] img[data-img="in"]:is([data-kenburns], [data-parallax]) { transition: opacity .9s ease; }

        /* Ken Burns: zoom perlahan mengecil setelah foto termuat */
        html[data-motion] img[data-kenburns]:not([data-loaded]) { transform: scale(1.12); }
        html[data-motion] img[data-kenburns="soft"]:not([data-loaded]) { transform: scale(1.06); }
        html[data-motion] img[data-kenburns][data-loaded] { animation: bv-kenburns 2.8s var(--bv-ease) backwards; }
        html[data-motion] img[data-kenburns="soft"][data-loaded] { animation-name: bv-kenburns-soft; animation-duration: 1.8s; }

        /* Cahaya latar CTA melayang pelan, berhenti selama tidak terlihat */
        html[data-motion] [data-drift] {
            animation: bv-drift var(--drift, 16s) ease-in-out infinite alternate;
            animation-play-state: paused;
        }
        html[data-motion] [data-drift][data-active] { animation-play-state: running; }

        /* Bar pesan di HP naik dari bawah */
        html[data-motion] [data-slide-up] { animation: bv-slide-up .7s var(--bv-ease) .5s backwards; }

        /* Menu HP: tautan turun satu per satu */
        html[data-motion] [data-menu] > * { animation: bv-drop .45s var(--bv-ease) calc(var(--i, 0) * 45ms + 60ms) backwards; }

        /* Jawaban FAQ turun pelan saat dibuka */
        html[data-motion] details[open] > summary ~ * { animation: bv-drop .45s var(--bv-ease) backwards; }

        /* Tanda centang tergambar, lalu denyut lembut di belakangnya */
        html[data-motion] [data-check-draw] path {
            stroke-dasharray: 1 2;
            stroke-dashoffset: 1.05;
            animation: bv-draw .7s var(--bv-ease) .55s forwards;
        }
        html[data-motion] [data-ping] { animation: bv-ping 1.6s cubic-bezier(0, 0, .2, 1) .8s 2; }

        /* Tombol sedikit mengecil saat ditekan */
        html[data-motion] :is(.btn-solid, .btn-clay, .btn-ghost, .btn-danger):active { transform: scale(.97); }

        [data-site-header] { transition: box-shadow .35s ease, background-color .35s ease; }
    }

    /* Di layar HP efek kabut tanpa blur: blur adalah bagian terberat bagi GPU ponsel
       (terukur: waktu gambar animasi hero turun lebih dari separuh). Gerak dan pudarnya tetap. */
    @media (prefers-reduced-motion: no-preference) and (max-width: 767px) {
        html[data-motion] [data-reveal="mist"] { filter: none; }
    }

    /* Kilau tombol saat disorot (hanya perangkat dengan mouse) */
    @media (hover: hover) and (prefers-reduced-motion: no-preference) {
        html[data-motion] :is(.btn-solid, .btn-clay) { position: relative; isolation: isolate; overflow: hidden; }
        html[data-motion] :is(.btn-solid, .btn-clay)::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(115deg, transparent 30%, rgba(255, 255, 255, .22) 50%, transparent 70%);
            transform: translateX(-101%);
            pointer-events: none;
        }
        html[data-motion] :is(.btn-solid, .btn-clay):hover::after {
            transform: translateX(101%);
            transition: transform .9s var(--bv-ease);
        }
    }

    /* Parallax foto latar. Foto sedikit diperbesar agar tepinya tidak pernah terlihat saat bergeser. */
    @supports (animation-timeline: scroll()) {
        @media (prefers-reduced-motion: no-preference) {
            html[data-motion] [data-parallax] {
                animation: bv-parallax linear both;
                animation-timeline: scroll(root block);
                animation-range: 0 100vh;
            }
        }
    }

    /* Teks terbaca saat discroll. Kata yang sudah melewati sekitar 60% tinggi layar dari bawah tampil penuh,
       jadi teks di separuh atas layar selalu terbaca; kata yang sudah terlewat juga penuh (fill both). */
    @supports (animation-timeline: view()) {
        @media (prefers-reduced-motion: no-preference) {
            html[data-motion] [data-read] > span {
                display: inline-block;
                animation: bv-read linear both;
                animation-timeline: view();
                animation-range: cover 5% cover 38%;
            }
        }
    }

    /* Navbar setelah halaman discroll */
    [data-site-header][data-scrolled] {
        background-color: rgb(251 249 245 / .94);
        box-shadow: 0 1px 0 rgba(26, 56, 46, .04), 0 10px 30px -14px rgba(26, 56, 46, .28);
    }

    @media print {
        html[data-motion] [data-reveal],
        html[data-motion] [data-reveal] [data-bar] { opacity: 1 !important; transform: none !important; filter: none !important; }
        html[data-motion] [data-read] > span { animation: none !important; opacity: 1 !important; }
    }

    @keyframes bv-rise { from { opacity: 0; transform: translateY(24px); } }
    @keyframes bv-rise-mist { from { opacity: 0; transform: translateY(18px); filter: blur(10px); } }
    @media (max-width: 767px) {
        @keyframes bv-rise-mist { from { opacity: 0; transform: translateY(18px); } }
    }
    @keyframes bv-kenburns { from { transform: scale(1.12); } }
    @keyframes bv-kenburns-soft { from { transform: scale(1.06); } }
    @keyframes bv-parallax {
        from { transform: scale(1.1); }
        to { transform: translateY(20vh) scale(1.1); }
    }
    @keyframes bv-drift { to { transform: translate(var(--dx, -40px), var(--dy, 30px)) scale(1.15); } }
    @keyframes bv-slide-up { from { transform: translateY(120%); } }
    @keyframes bv-drop { from { opacity: 0; transform: translateY(-8px); } }
    @keyframes bv-draw { to { stroke-dashoffset: 0; } }
    @keyframes bv-ping { from { opacity: .45; transform: scale(1); } to { opacity: 0; transform: scale(2); } }
    @keyframes bv-sweep { to { transform: translateX(101%); } }
    @keyframes bv-read { from { opacity: .2; } }
</style>

<script>
    (function () {
        var root = document.documentElement;
        var reduce = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
        var motion = !reduce && 'IntersectionObserver' in window;

        // Sebelum halaman pertama kali tampil, agar elemen yang akan muncul tidak berkedip.
        // Atribut, bukan class: perubahan class membuat Tailwind CDN memindai ulang halaman.
        if (motion) root.setAttribute('data-motion', '');

        var STEP = 80;       // jeda antarelemen yang masuk layar bersamaan (ms)
        var MAX_STEPS = 7;   // jeda terpanjang = STEP x MAX_STEPS
        var SETTLE = 1800;   // durasi animasi muncul terpanjang, termasuk batang rating (ms)
        var introUntil = 0;
        var started = false;

        // Animasi singkat lewat Web Animations API: tanpa mengubah DOM, tanpa memaksa layout
        var EASE = 'cubic-bezier(.22, 1, .36, 1)';
        var PRESETS = {
            bump: {
                keyframes: [{ transform: 'scale(1)' }, { transform: 'scale(1.1)', color: '#c0532f', offset: .35 }, { transform: 'scale(1)' }],
                options: { duration: 500, easing: EASE },
            },
            pop: {
                keyframes: [{ transform: 'scale(1)' }, { transform: 'scale(1.08)', offset: .4 }, { transform: 'scale(1)' }],
                options: { duration: 450, easing: 'cubic-bezier(.34, 1.56, .64, 1)' },
            },
            star: {
                keyframes: [{ transform: 'scale(1)' }, { transform: 'scale(1.3) rotate(-10deg)', offset: .4 }, { transform: 'scale(.92)', offset: .7 }, { transform: 'scale(1)' }],
                options: { duration: 550, easing: EASE },
            },
        };
        window.bvAnimate = function (el, name, delay) {
            var preset = PRESETS[name];
            if (!motion || !el || !el.animate || !preset) return;
            var id = 'bv-' + name;
            el.getAnimations().forEach(function (a) { if (a.id === id) a.cancel(); });
            var options = { delay: delay || 0, fill: 'backwards', id: id };
            for (var key in preset.options) options[key] = preset.options[key];
            el.animate(preset.keyframes, options);
        };

        function each(list, fn) {
            Array.prototype.forEach.call(list, fn);
        }

        function initHeader() {
            var header = document.querySelector('[data-site-header]');
            if (!header) return;

            var scrolled = null;
            var queued = false;
            function update() {
                queued = false;
                var now = window.scrollY > 8;
                if (now === scrolled) return;
                scrolled = now;
                header.toggleAttribute('data-scrolled', now);
            }
            window.addEventListener('scroll', function () {
                if (!queued) {
                    queued = true;
                    requestAnimationFrame(update);
                }
            }, { passive: true });
            update();
        }

        // Gambar yang sudah termuat dibiarkan; yang belum, disembunyikan lalu memudar masuk saat termuat
        function initImages() {
            each(document.querySelectorAll('main img:not([aria-hidden="true"])'), function (img) {
                var kenburns = img.hasAttribute('data-kenburns');

                if (img.complete) {
                    if (kenburns) img.setAttribute('data-loaded', '');
                    return;
                }

                img.setAttribute('data-img', 'loading');
                function done() {
                    img.setAttribute('data-img', 'in');
                    if (kenburns) img.setAttribute('data-loaded', '');
                    setTimeout(function () { img.removeAttribute('data-img'); }, 1000);
                }
                img.addEventListener('load', done, { once: true });
                img.addEventListener('error', done, { once: true });
            });
        }

        // Cahaya latar hanya bergerak selama terlihat
        function initDrift() {
            var blobs = document.querySelectorAll('[data-drift]');
            if (!blobs.length) return;
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) { entry.target.toggleAttribute('data-active', entry.isIntersecting); });
            }, { rootMargin: '100px 0px' });
            each(blobs, function (blob) { observer.observe(blob); });
        }

        function finish(el) {
            el.removeAttribute('data-reveal');
            el.removeAttribute('data-reveal-delay');
            el.removeAttribute('data-shown');
            el.style.removeProperty('--reveal-delay');
        }

        // Tampil seketika, tanpa memicu transisi milik elemen itu sendiri. Satu kali hitung layout
        // untuk seluruh daftar, bukan satu kali per elemen.
        function showNow(list) {
            if (!list.length) return;
            var saved = list.map(function (el) {
                var transition = el.style.transition;
                el.style.transition = 'none';
                finish(el);
                return transition;
            });
            void root.offsetWidth;
            list.forEach(function (el, i) { el.style.transition = saved[i]; });
        }

        // Kartu yang fotonya sedang meluncur dari halaman sebelumnya (lihat layouts/_page-transition)
        function revealTransitionPhotos() {
            var list = [];
            each(document.querySelectorAll('[data-villa-photo]'), function (photo) {
                if (!photo.style.viewTransitionName) return;
                for (var el = photo.closest('[data-reveal]'); el; el = el.parentElement && el.parentElement.closest('[data-reveal]')) {
                    if (list.indexOf(el) < 0) list.push(el);
                }
            });
            showNow(list);
        }

        function countUp(el, delay) {
            var nodes = Array.prototype.slice.call(el.querySelectorAll('[data-count]'));
            if (el.hasAttribute('data-count')) nodes.unshift(el);

            nodes.forEach(function (node) {
                // Hanya angka milik elemen ini, bukan milik data-reveal lain di dalamnya
                if (node.closest('[data-reveal]') !== el) return;

                // Ubah isi node teksnya langsung: mengganti textContent membuat Tailwind CDN memindai ulang halaman
                var textNode = node.firstChild;
                if (!textNode || textNode.nodeType !== 3 || node.childNodes.length !== 1) return;

                var text = textNode.data;
                var match = text.match(/^(\s*\D*?)(\d+)([\s\S]*)$/);
                if (!match) return;

                var target = parseInt(match[2], 10);
                textNode.data = match[1] + '0' + match[3];

                setTimeout(function () {
                    var start = null;
                    var shown = 0;
                    requestAnimationFrame(function step(now) {
                        if (start === null) start = now;
                        var t = Math.min((now - start) / 1400, 1);
                        if (t >= 1) {
                            textNode.data = text;
                            return;
                        }
                        var value = Math.round((1 - Math.pow(1 - t, 3)) * target);
                        if (value !== shown) {
                            shown = value;
                            textNode.data = match[1] + value + match[3];
                        }
                        requestAnimationFrame(step);
                    });
                }, delay);
            });
        }

        function initReveal() {
            revealTransitionPhotos();

            var targets = document.querySelectorAll('[data-reveal]');
            if (!targets.length) return;
            introUntil = performance.now() + 1500;

            var observer = new IntersectionObserver(function (entries) {
                var entering = [];
                var passed = [];

                entries.forEach(function (entry) {
                    if (!entry.target.hasAttribute('data-reveal')) {
                        observer.unobserve(entry.target);
                    } else if (entry.isIntersecting) {
                        entering.push(entry);
                    } else if (entry.boundingClientRect.bottom <= 0) {
                        // Sudah terlewat (mis. halaman dibuka di tengah): tampilkan tanpa animasi
                        observer.unobserve(entry.target);
                        passed.push(entry.target);
                    }
                });
                showNow(passed);
                if (!entering.length) return;

                // Urut per baris lalu dari kiri, agar kartu dalam satu grid muncul bergiliran
                entering.sort(function (a, b) {
                    var dy = a.boundingClientRect.top - b.boundingClientRect.top;
                    return Math.abs(dy) > 8 ? dy : a.boundingClientRect.left - b.boundingClientRect.left;
                });

                var batch = [];
                var longest = 0;
                var intro = performance.now() < introUntil;
                entering.forEach(function (entry, i) {
                    var el = entry.target;
                    observer.unobserve(el);
                    var total = Math.min(i, MAX_STEPS) * STEP + (intro ? parseInt(el.getAttribute('data-reveal-delay'), 10) || 0 : 0);
                    el.style.setProperty('--reveal-delay', total + 'ms');
                    el.setAttribute('data-shown', '');
                    countUp(el, total);
                    batch.push(el);
                    longest = Math.max(longest, total);
                });

                // Satu timer per kelompok, agar atributnya dihapus bersamaan (satu kali hitung ulang style)
                setTimeout(function () { batch.forEach(finish); }, longest + SETTLE);
            }, { rootMargin: '0px 0px -60px 0px' });

            each(targets, function (el) { observer.observe(el); });
        }

        function start() {
            if (started) return;
            started = true;

            try {
                initHeader();
                if (motion) {
                    initImages();
                    initDrift();
                    initReveal();
                }
            } catch (error) {
                // Jangan biarkan konten tersembunyi bila ada yang gagal
                root.removeAttribute('data-motion');
                if (window.console) console.error(error);
            }
        }

        // Didaftarkan setelah skrip _page-transition, jadi foto transisi sudah ditandai saat ini berjalan
        window.addEventListener('pagereveal', function (e) {
            if (motion && e.viewTransition) revealTransitionPhotos();
        });

        window.bvMotionStart = start;
        document.addEventListener('DOMContentLoaded', start);
    })();
</script>
