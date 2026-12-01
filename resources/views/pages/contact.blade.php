@extends('layouts.app')

@section('title', 'Hubungi Kami - Bali Villa')

{{-- Pita ajakan di akhir halaman menempel langsung ke footer (lihat components/footer) --}}
@section('footer-flush', '1')

@section('content')

@php
    // Data kontak cukup ditulis sekali di sini (footer masih menulis email dan nomor WhatsApp yang sama)
    $whatsapp = ['label' => '+62 812-3456-7890', 'tel' => '+6281234567890'];
    $officePhone = ['label' => '(0361) 999-888', 'tel' => '+62361999888'];
    $email = 'info@balivilla.com';
    $address = ['Jalan Raya Ubud No. 123', 'Ubud, Gianyar', 'Bali 80571'];
    $waLink = 'https://wa.me/6281234567890?text='.rawurlencode('Halo Bali Villa, saya ingin bertanya tentang villa.');
    $mapsLink = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode(implode(', ', $address).', Indonesia');
    // Peta OpenStreetMap di sekitar Jalan Raya Ubud (tidak butuh kunci API)
    $mapEmbed = 'https://www.openstreetmap.org/export/embed.html?bbox=115.2525%2C-8.5139%2C115.2725%2C-8.4999&layer=mapnik&marker=-8.5069%2C115.2625';

    // Jam kantor dalam WITA (zona waktu Bali, Asia/Makassar). Kunci: hari ISO, 1 = Senin ... 7 = Minggu; null = tutup.
    $hours = [1 => ['09:00', '18:00'], 2 => ['09:00', '18:00'], 3 => ['09:00', '18:00'], 4 => ['09:00', '18:00'], 5 => ['09:00', '18:00'], 6 => ['10:00', '16:00'], 7 => null];
    $hourRows = [['Senin – Jumat', [1, 2, 3, 4, 5]], ['Sabtu', [6]], ['Minggu', [7]]];
    $clock = fn (string $time) => str_replace(':', '.', $time);

    $now = now('Asia/Makassar');
    $today = $hours[$now->dayOfWeekIso];
    $isOpen = $today && $now->format('H:i') >= $today[0] && $now->format('H:i') < $today[1];
    if ($isOpen) {
        $status = 'sampai '.$clock($today[1]).' WITA';
    } elseif ($today && $now->format('H:i') < $today[0]) {
        $status = 'buka lagi hari ini pukul '.$clock($today[0]).' WITA';
    } else {
        for ($d = 1; $d <= 7; $d++) {
            $day = $now->copy()->addDays($d);
            if ($next = $hours[$day->dayOfWeekIso]) {
                $status = 'buka lagi '.($d === 1 ? 'besok' : $day->locale('id')->translatedFormat('l')).' pukul '.$clock($next[0]).' WITA';
                break;
            }
        }
    }

    // Subjek bisa dipilihkan lewat tautan (?subjek=booking), mis. dari "Kode hilang?" di Cek Pesanan
    $subjects = \App\Models\ContactMessage::SUBJECTS;
    $preset = request()->query('subjek');
    $selected = old('subject', is_string($preset) && isset($subjects[$preset]) ? $preset : '');
    $selected = is_string($selected) ? $selected : '';

    // Contoh isi pesan, berganti mengikuti subjek yang dipilih
    $hints = [
        '' => 'Tulis pertanyaan Anda. Bila tentang pesanan yang sudah ada, sertakan kode pesanannya (BV-…).',
        'booking' => 'Contoh: Masih ada villa di Ubud untuk 4 orang pada 12–15 Januari? Untuk pesanan yang sudah ada, sertakan kode pesanan atau email yang dipakai saat memesan.',
        'partnership' => 'Ceritakan villa atau usaha Anda: lokasinya, jumlah kamar, dan kerja sama yang Anda bayangkan.',
        'complaint' => 'Sertakan kode pesanan (BV-…) dan ceritakan apa yang terjadi. Kami tanggapi secepatnya.',
        'feedback' => 'Apa yang bisa kami perbaiki, atau apa yang sudah Anda sukai?',
        'other' => 'Tulis pertanyaan Anda.',
    ];

    // Setelah validasi gagal, fokus (dan gulir) ke kolom bermasalah yang pertama di form
    $firstError = collect(['subject', 'message', 'name', 'email', 'phone'])->first(fn ($field) => $errors->has($field));
    $sent = session('contact_sent');

    $unsplash = fn (string $id, int $width) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$width}&q=60";
    $srcset = fn (string $id, array $widths) => collect($widths)->map(fn ($w) => $unsplash($id, $w)." {$w}w")->join(', ');

    // Gaya yang dipakai berulang di halaman ini: label kecil berhuruf kapital, tombol bersudut, dan kolom isian
    $eyebrow = 'kicker';
    $fieldLabel = 'mb-2 block text-[11px] font-semibold uppercase tracking-[0.12em] text-palm-900/60';
    $input = 'w-full rounded-card border border-palm-900/15 bg-sand-50 px-4 py-3 text-sm text-palm-950 placeholder-palm-900/35 transition focus:border-palm-700 focus:bg-white focus:outline-none focus:ring-4 focus:ring-palm-500/10';
    $rule = '<span class="mt-8 block h-px w-16 bg-palm-900/25" aria-hidden="true"></span>';

    $arrow = '<svg class="h-4 w-4 transition duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>';
    $external = '<svg class="h-3.5 w-3.5 transition duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>';
    $link = fn (string $href, string $text) => '<a href="'.e($href).'" class="font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800">'.e($text).'</a>';

    $channels = [
        ['WhatsApp', $whatsapp['label'], $waLink, true],
        ['Email', $email, 'mailto:'.$email, false],
        ['Telepon kantor', $officePhone['label'], 'tel:'.$officePhone['tel'], false],
    ];

    $faq = [
        ['Perlu membuat akun untuk memesan?',
            'Tidak. Cukup isi nama, email, tanggal, dan jumlah tamu di halaman villa. Kode pesanan langsung muncul setelah Anda memesan, jadi simpan baik-baik.'],
        ['Kapan pesanan saya pasti?',
            'Pesanan baru berstatus menunggu konfirmasi. Setelah tim kami memeriksanya, statusnya menjadi dikonfirmasi dan kami mengirim email ke alamat yang Anda pakai saat memesan.'],
        ['Bagaimana cara membatalkan pesanan?',
            'Buka '.$link(route('booking.lookup'), 'Cek Pesanan').' dengan email dan kode pesanan, lalu pilih Batalkan selama statusnya masih menunggu konfirmasi atau dikonfirmasi. Pengembalian dana mengikuti kebijakan pembatalan di halaman villa tersebut.'],
        ['Bisakah mengubah tanggal atau jumlah tamu?',
            'Belum bisa dilakukan sendiri. '.$link('#kirim-pesan', 'Kirim pesan').' berisi kode pesanan dan perubahan yang Anda inginkan, lalu kami cek ketersediaannya.'],
        ['Bagaimana cara membayar?',
            'Tidak ada pembayaran saat memesan di situs ini. Kami menerima transfer bank, kartu kredit, dan e-wallet; detail pembayarannya disampaikan tim kami setelah pesanan dikonfirmasi.'],
        ['Jam berapa check-in dan check-out?',
            'Umumnya check-in pukul 14.00 dan check-out pukul 11.00. Bila sebuah villa punya jam sendiri, jamnya tertulis di bagian Peraturan pada halaman villa itu.'],
        ['Boleh membawa hewan peliharaan?',
            'Tergantung villanya. Periksa bagian Peraturan di halaman villa, atau tanyakan kepada kami sebelum memesan.'],
        ['Kode pesanan saya hilang.',
            $link(route('contact', ['subjek' => 'booking']).'#kirim-pesan', 'Kirim pesan').' dengan subjek Pertanyaan pemesanan dari email yang sama dengan saat memesan. Kami balas dengan kode pesanan Anda.'],
    ];
@endphp

<!-- Pembuka: foto selebar layar setinggi separuh layar (di bawah navbar), teks di tengah -->
<section class="relative isolate flex min-h-[19rem] items-center overflow-hidden bg-palm-950 lg:min-h-[calc((100svh-72px)/2)]">
    {{-- Hero hanya setinggi separuh layar: minta Unsplash memotong foto (w x h) sesuai bentuknya, lebih tinggi
         untuk lebar HP dan lebih pipih untuk desktop, agar tidak mengunduh piksel yang terpotong --}}
    @php
        $heroCrops = [800 => 600, 1200 => 800, 1600 => 640, 2000 => 800];
        $heroSrc = fn (int $w) => $unsplash('1559628233-100c798642d4', $w).'&h='.$heroCrops[$w];
    @endphp
    <img src="{{ $heroSrc(1600) }}"
         srcset="{{ collect($heroCrops)->keys()->map(fn ($w) => $heroSrc($w)." {$w}w")->join(', ') }}" sizes="100vw"
         alt="Sawah berundak Tegallalang di utara Ubud, dilihat dari udara saat matahari terbit"
         class="absolute inset-0 -z-10 h-full w-full object-cover opacity-60" data-kenburns="soft">
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-palm-950/60 via-palm-950/35 to-palm-950/75"></div>

    <div class="mx-auto w-full max-w-3xl px-4 py-12 text-center sm:px-6">
        <h1 class="font-display text-5xl font-medium leading-none tracking-tight text-sand-50 sm:text-7xl lg:text-8xl" data-intro="mist" style="--intro: 120ms">Hubungi Kami</h1>
        <div class="mt-10 flex flex-col items-center justify-center gap-6 sm:flex-row sm:gap-8" data-intro style="--intro: 320ms">
            <a href="#kirim-pesan" class="btn-paper">Kirim pesan</a>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="border-b border-sand-100/60 pb-1 text-sm font-semibold text-sand-50 transition hover:border-sand-50">Chat WhatsApp</a>
        </div>
    </div>
</section>

<!-- Form, dengan jalur kontak langsung di bawah judulnya -->
<section class="bg-sand-100">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-24 sm:px-6 lg:grid-cols-12 lg:gap-10 lg:px-8 lg:py-28">
        <div class="lg:col-span-5 lg:self-center">
            <p class="{{ $eyebrow }} text-palm-900/55" data-reveal>Kirim pesan</p>
            <h2 class="mt-5 font-display text-4xl font-medium leading-[1.2] tracking-tight text-palm-950 sm:text-5xl sm:leading-[1.2]" data-reveal="mist">Tulis kepada kami.</h2>

            {{-- WhatsApp, email, dan telepon kantor dalam satu kotak --}}
            <ul role="list" aria-label="Kontak langsung" class="mt-8 max-w-md divide-y divide-palm-900/10 overflow-hidden rounded-card border border-palm-900/10 bg-white" data-reveal>
                @foreach($channels as [$label, $value, $href, $isExternal])
                    <li>
                        <a href="{{ $href }}" @if($isExternal) target="_blank" rel="noopener" @endif
                           class="group flex flex-wrap items-center justify-between gap-x-6 gap-y-1 px-5 py-4 transition hover:bg-sand-50 sm:px-6">
                            <span class="text-[10px] font-medium uppercase tracking-[0.14em] text-palm-900/55">{{ $label }}</span>
                            <span class="flex items-center gap-2.5 font-display text-lg text-palm-950 transition group-hover:text-clay-600">
                                {{ $value }}
                                <span class="text-palm-900/30 transition group-hover:text-clay-600">{!! $isExternal ? $external : $arrow !!}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div data-reveal>
                <div class="mt-8 max-w-md space-y-5 leading-relaxed text-palm-900/70">
                    <p>Pesan dibaca langsung oleh tim kami di Ubud dan dibalas lewat email dalam satu hari kerja.</p>
                    <p>Sudah punya kode pesanan? Status, pembatalan, dan ulasan bisa Anda urus sendiri lewat {!! $link(route('booking.lookup'), 'Cek Pesanan') !!}.</p>
                    <p>Sedang menginap dan butuh bantuan segera? Telepon atau WhatsApp <a href="tel:{{ $whatsapp['tel'] }}" class="whitespace-nowrap font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800">{{ $whatsapp['label'] }}</a> kapan saja, termasuk di luar jam kantor.</p>
                </div>
            </div>
        </div>

        {{-- Tujuan #kirim-pesan: tombol di atas, FAQ, dan "Kode hilang?" di Cek Pesanan langsung mendarat di form --}}
        <div id="kirim-pesan" class="scroll-mt-28 lg:col-span-6 lg:col-start-7">
            @if(is_array($sent))
                {{-- Pengganti form setelah pesan tersimpan (ContactController::store) --}}
                <div class="rounded-card border border-palm-900/10 bg-white p-6 sm:p-10" role="status" data-reveal>
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-palm-100 text-palm-800" aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <h3 class="mt-6 font-display text-3xl font-medium tracking-tight text-palm-950">Pesan Anda sudah kami terima.</h3>
                    <p class="mt-4 max-w-lg leading-relaxed text-palm-900/75">
                        Terima kasih, {{ $sent['name'] ?? '' }}. Balasan kami kirim ke <span class="break-all font-semibold text-palm-950">{{ $sent['email'] ?? '' }}</span> dalam satu hari kerja. Bila mendesak, hubungi kami lewat <a href="{{ $waLink }}" target="_blank" rel="noopener" class="font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800">WhatsApp</a>.
                    </p>
                    <a href="{{ route('contact') }}#kirim-pesan" class="btn-line mt-8">Tulis pesan lain</a>
                </div>
            @else
                <form method="POST" action="{{ route('contact.store') }}" class="rounded-card border border-palm-900/10 bg-white p-6 sm:p-10"
                      x-data="{ busy: false, subject: @js($selected), hints: @js($hints) }" @submit="busy = true" @pageshow.window="busy = false" data-reveal>
                    @csrf

                    <fieldset>
                        <legend class="{{ $fieldLabel }}">Tentang apa pesan Anda?</legend>
                        <div class="flex flex-wrap gap-2">
                            @foreach($subjects as $key => $label)
                                {{-- Radio transparan menutupi pilihannya, jadi klik, fokus keyboard, dan pesan "wajib dipilih" dari browser tetap di tempatnya --}}
                                <label class="relative">
                                    <input type="radio" name="subject" value="{{ $key }}" x-model="subject" @checked($selected === $key) required
                                           @if($firstError === 'subject' && $loop->first) autofocus @endif
                                           class="peer absolute inset-0 h-full w-full cursor-pointer appearance-none rounded-card opacity-0">
                                    <span class="inline-flex items-center rounded-card border border-palm-900/15 bg-white px-3.5 py-2 text-[13px] font-medium text-palm-900/80 transition peer-hover:border-palm-900/40 peer-checked:border-palm-900 peer-checked:bg-palm-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-palm-500 peer-focus-visible:ring-offset-2">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('subject')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </fieldset>

                    <div class="mt-7">
                        <label class="{{ $fieldLabel }}" for="c-message">Pesan</label>
                        <textarea id="c-message" name="message" rows="6" minlength="10" maxlength="3000" required @if($firstError === 'message') autofocus @endif
                                  class="{{ $input }} @error('message') !border-red-400 @enderror"
                                  placeholder="{{ $hints[$selected] ?? $hints[''] }}" :placeholder="hints[subject] || hints['']">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="{{ $fieldLabel }}" for="c-name">Nama</label>
                            <input id="c-name" name="name" type="text" maxlength="100" autocomplete="name" value="{{ old('name', auth()->user()?->name) }}" required
                                   @if($firstError === 'name') autofocus @endif
                                   class="{{ $input }} @error('name') !border-red-400 @enderror">
                            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="{{ $fieldLabel }}" for="c-email">Email</label>
                            <input id="c-email" name="email" type="email" maxlength="150" autocomplete="email" value="{{ old('email', auth()->user()?->email) }}" required
                                   @if($firstError === 'email') autofocus @endif
                                   class="{{ $input }} @error('email') !border-red-400 @enderror" placeholder="nama@email.com">
                            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="{{ $fieldLabel }}" for="c-phone">WhatsApp / telepon <span class="font-normal normal-case tracking-normal text-palm-900/45">(opsional)</span></label>
                            <input id="c-phone" name="phone" type="tel" maxlength="30" autocomplete="tel" value="{{ old('phone', auth()->user()?->phone) }}"
                                   @if($firstError === 'phone') autofocus @endif
                                   class="{{ $input }} @error('phone') !border-red-400 @enderror" placeholder="+62 812-…">
                            @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col gap-4 border-t border-palm-900/10 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs leading-relaxed text-palm-900/55 sm:max-w-xs">Data ini hanya kami pakai untuk membalas pesan Anda.</p>
                        <button type="submit" :disabled="busy" class="btn-ink group w-full sm:w-auto">
                            <svg x-show="busy" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                            <span x-text="busy ? 'Mengirim...' : 'Kirim pesan'">Kirim pesan</span>
                            <span x-show="!busy">{!! $arrow !!}</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>

<!-- Jam kantor -->
<section class="bg-palm-900 text-sand-100">
    <div class="mx-auto grid max-w-7xl items-center gap-14 px-4 py-24 sm:px-6 lg:grid-cols-12 lg:gap-10 lg:px-8 lg:py-28">
        <div class="lg:col-span-6">
            <p class="{{ $eyebrow }} text-palm-300" data-reveal>Jam kantor</p>
            <h2 class="mt-5 font-display text-4xl font-medium leading-[1.2] tracking-tight text-sand-50 sm:text-5xl sm:leading-[1.2] lg:text-[3.5rem] lg:leading-[1.2]" data-reveal="mist">Ada orang di kantor, enam hari seminggu.</h2>
            <p class="mt-6 max-w-md leading-relaxed text-sand-100/70" data-reveal>Semua jam dalam WITA (GMT+8), satu jam lebih cepat dari WIB. Pesan yang masuk di luar jam ini kami balas begitu kantor buka.</p>

            {{-- Status dihitung dari jam Bali saat halaman dibuka --}}
            <p class="mt-8 flex items-center gap-2.5 {{ $eyebrow }} text-palm-200" data-reveal>
                <span class="relative flex h-2 w-2 flex-shrink-0" aria-hidden="true">
                    @if($isOpen)
                        <span class="absolute inline-flex h-full w-full rounded-full bg-palm-300 opacity-70 motion-safe:animate-ping"></span>
                    @endif
                    <span @class(['relative inline-flex h-2 w-2 rounded-full', 'bg-palm-300' => $isOpen, 'bg-clay-300' => ! $isOpen])></span>
                </span>
                <span>{{ $isOpen ? 'Kantor buka sekarang' : 'Kantor sedang tutup' }} · {{ $status }}</span>
            </p>

            <dl class="mt-5 border-b border-white/15">
                @foreach($hourRows as [$label, $days])
                    @php
                        $rowHours = $hours[$days[0]];
                        $isToday = in_array($now->dayOfWeekIso, $days, true);
                    @endphp
                    <div class="flex items-center justify-between gap-4 border-t border-white/15 py-4" data-reveal>
                        <dt class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sand-50">
                            {{ $label }}
                            @if($isToday)
                                <span class="rounded-card bg-clay-500/25 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-clay-200">Hari ini</span>
                            @endif
                        </dt>
                        <dd @class(['whitespace-nowrap', 'text-sand-50' => $isToday, 'text-sand-100/60' => ! $isToday])>
                            {{ $rowHours ? $clock($rowHours[0]).' – '.$clock($rowHours[1]) : 'Tutup' }}
                        </dd>
                    </div>
                @endforeach
                <div class="flex items-center justify-between gap-4 border-t border-white/15 py-4" data-reveal>
                    <dt class="text-sand-50">Tamu yang sedang menginap</dt>
                    <dd class="whitespace-nowrap text-sand-100/60">24 jam</dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-5 lg:col-start-8" data-reveal>
            <img src="{{ $unsplash('1557093793-d149a38a1be8', 900) }}" srcset="{{ $srcset('1557093793-d149a38a1be8', [600, 900, 1200]) }}"
                 sizes="(min-width: 1024px) 40vw, 100vw" alt="Dua orang berjalan di pematang sawah berundak dekat sebuah gubuk di Bali" loading="lazy"
                 class="aspect-square w-full rounded-card object-cover">
        </div>
    </div>
</section>

<!-- Lokasi kantor -->
<section class="bg-sand-100">
    <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-28">
        <p class="{{ $eyebrow }} text-palm-900/55" data-reveal>Kantor</p>
        <h2 class="mt-5 font-display text-4xl font-medium tracking-tight text-palm-950 sm:text-5xl" data-reveal="mist">Temukan kami di Ubud.</h2>
        {{-- Peta baru dimuat saat hampir terlihat (skrip di bawah), agar tidak menahan event load halaman.
             Tanpa JavaScript, iframe di <noscript> yang tampil. --}}
        <div class="mt-10 h-[22rem] overflow-hidden rounded-card border border-palm-900/10 bg-sand-200 grayscale-[25%] sm:h-[28rem] lg:h-[30rem]"
             data-map="{{ $mapEmbed }}" data-reveal>
            <noscript><iframe src="{{ $mapEmbed }}" title="Peta lokasi kantor Bali Villa di Jalan Raya Ubud" class="block h-full w-full"></iframe></noscript>
        </div>
        <script>
            (() => {
                const box = document.querySelector('[data-map]');
                const load = () => {
                    const frame = document.createElement('iframe');
                    frame.src = box.dataset.map;
                    frame.title = 'Peta lokasi kantor Bali Villa di Jalan Raya Ubud';
                    frame.className = 'block h-full w-full';
                    box.append(frame);
                };
                if (!('IntersectionObserver' in window)) return load();
                const watcher = new IntersectionObserver((entries) => {
                    if (entries.some((entry) => entry.isIntersecting)) { watcher.disconnect(); load(); }
                }, { rootMargin: '400px 0px' });
                watcher.observe(box);
            })();
        </script>
        <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between sm:gap-8">
            <address class="max-w-xl text-xs not-italic leading-relaxed text-palm-900/55">
                {{ implode(', ', $address) }}. Kantor kami kecil, jadi kabari dulu sebelum mampir agar ada yang menyambut Anda.
            </address>
            <a href="{{ $mapsLink }}" target="_blank" rel="noopener" class="group inline-flex flex-shrink-0 items-center gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-palm-800 transition hover:text-palm-950">
                Buka di Google Maps {!! $external !!}
            </a>
        </div>
    </div>
</section>

<!-- Pertanyaan umum -->
<section id="faq" class="scroll-mt-16">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-24 sm:px-6 lg:grid-cols-12 lg:gap-10 lg:px-8 lg:py-28">
        <div class="lg:col-span-5">
            <div class="lg:sticky lg:top-28">
                <p class="{{ $eyebrow }} text-palm-900/55" data-reveal>Pertanyaan umum</p>
                <h2 class="mt-5 font-display text-4xl font-medium leading-[1.2] tracking-tight text-palm-950 sm:text-5xl sm:leading-[1.2]" data-reveal="mist">Mungkin jawabannya sudah ada di sini.</h2>
                <div data-reveal>
                    {!! $rule !!}
                    <p class="mt-8 max-w-sm leading-relaxed text-palm-900/70">Belum terjawab? {!! $link('#kirim-pesan', 'Kirim pesan') !!} dan kami bantu.</p>
                </div>
            </div>
        </div>
        <dl class="border-b border-palm-900/15 lg:col-span-6 lg:col-start-7">
            @foreach($faq as [$question, $answer])
                <div class="border-t border-palm-900/15 py-6" data-reveal>
                    <dt class="font-display text-xl font-medium text-palm-950">{{ $question }}</dt>
                    <dd class="mt-2.5 text-[15px] leading-relaxed text-palm-900/70">{!! $answer !!}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

<!-- Ajakan -->
<section class="bg-clay-600">
    <div class="mx-auto max-w-3xl px-4 py-20 text-center sm:px-6 sm:py-24" data-reveal>
        <h2 class="font-display text-4xl font-medium leading-[1.15] tracking-tight text-white sm:text-5xl sm:leading-[1.15]">Saatnya memilih<br>villa Anda.</h2>
        <a href="{{ route('villas.index') }}" class="btn-ink mt-9 !bg-palm-950 hover:!bg-black">Lihat villa</a>
    </div>
</section>

@endsection
