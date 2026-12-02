@extends('layouts.app')

@section('title', 'Hubungi Kami - Bali Villa')

@section('content')

{{-- Gaya beranda branch landing-baru: banner foto membulat, panel membulat, judul Manrope tipis-tebal, tombol kapsul.
     Isi dan perilakunya sama dengan versi main: status kantor dari jam Bali, ?subjek=, konfirmasi setelah terkirim. --}}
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

    $u = fn (string $id, int $w, ?int $h = null) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=60".($h ? "&h={$h}" : '');

    // Gaya yang dipakai berulang, sama dengan beranda: judul tipis-tebal, label kolom, kolom isian, tombol kapsul
    $heading = 'text-3xl font-light tracking-tight text-palm-950 sm:text-4xl';
    $fieldLabel = 'mb-1.5 block text-xs font-semibold text-palm-950';
    $input = 'w-full rounded-xl border border-palm-900/15 bg-white px-4 py-3 text-sm text-palm-950 placeholder-palm-900/35 transition focus:border-palm-700 focus:outline-none focus:ring-4 focus:ring-palm-500/10';
    $pillDark = 'inline-flex items-center justify-center gap-2 rounded-full bg-palm-950 px-6 py-3 text-xs font-semibold text-sand-50 transition hover:bg-black';
    $pillLight = 'inline-flex items-center justify-center gap-2 rounded-full border border-palm-900/20 bg-white px-6 py-3 text-xs font-semibold text-palm-950 transition hover:border-palm-900';

    $arrow = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>';
    $upRight = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>';
    $link = fn (string $href, string $text) => '<a href="'.e($href).'" class="font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800">'.e($text).'</a>';

    // [label, nilai, tautan, buka di tab baru, ikon di public/image (null = gelembung chat di bawah)]
    $channels = [
        ['WhatsApp', $whatsapp['label'], $waLink, true, null],
        ['Email', $email, 'mailto:'.$email, false, 'email'],
        ['Telepon kantor', $officePhone['label'], 'tel:'.$officePhone['tel'], false, 'telephone'],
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

<!-- Pembuka: banner foto membulat setinggi separuh layar, seperti beranda; isinya hanya judul dan dua tombol -->
<section class="px-4 pt-6 sm:px-6 lg:px-8">
    {{-- Unsplash memotong foto (w x h) sesuai bentuk banner: lebih tinggi untuk HP, lebih pipih untuk desktop --}}
    @php
        $heroCrops = [800 => 600, 1200 => 700, 1600 => 640, 2000 => 800];
        $heroSrc = fn (int $w) => $u('1559628233-100c798642d4', $w, $heroCrops[$w]);
    @endphp
    <div class="relative isolate mx-auto flex min-h-[19rem] max-w-7xl items-end overflow-hidden rounded-[28px] bg-palm-900 lg:min-h-[max(19rem,calc((100svh-72px)/2))]">
        <img src="{{ $heroSrc(1600) }}"
             srcset="{{ collect($heroCrops)->keys()->map(fn ($w) => $heroSrc($w)." {$w}w")->join(', ') }}" sizes="(min-width: 1280px) 1216px, 100vw"
             alt="Sawah berundak Tegallalang di utara Ubud, dilihat dari udara saat matahari terbit"
             class="absolute inset-0 -z-10 h-full w-full object-cover" fetchpriority="high" data-kenburns="soft">
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-palm-950/80 via-palm-950/30 to-palm-950/5"></div>

        <div class="w-full px-6 pb-8 pt-20 sm:px-10 sm:pb-10">
            <h1 class="text-4xl font-bold uppercase leading-none tracking-tight text-white sm:text-6xl" data-intro="mist" style="--intro: 120ms">Hubungi Kami</h1>
            <div class="mt-6 flex flex-wrap items-center gap-3" data-intro style="--intro: 300ms">
                <a href="#kirim-pesan" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-xs font-semibold text-palm-950 transition hover:bg-sand-100">Kirim pesan</a>
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-full border border-white/40 px-6 py-3 text-xs font-semibold text-white transition hover:border-white hover:bg-white/10">Chat WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<!-- Form, dengan jalur kontak langsung di bawah judulnya, dalam satu panel seperti "Hubungi kami" di beranda -->
<section class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid gap-12 rounded-[28px] bg-sand-100 px-5 py-10 sm:p-10 lg:grid-cols-12 lg:gap-10 lg:p-14">
        <div class="lg:col-span-5">
            <h2 class="{{ $heading }}" data-reveal="mist">Tulis <span class="font-semibold">kepada kami</span></h2>

            {{-- WhatsApp, email, dan telepon kantor dalam satu kotak --}}
            <ul role="list" aria-label="Kontak langsung" class="mt-6 max-w-md divide-y divide-sand-200 overflow-hidden rounded-[20px] border border-sand-200 bg-white" data-reveal>
                @foreach($channels as [$label, $value, $href, $isExternal, $icon])
                    <li>
                        <a href="{{ $href }}" @if($isExternal) target="_blank" rel="noopener" @endif
                           class="group flex items-center gap-4 p-3 pr-4 transition hover:bg-sand-50">
                            <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-sand-100">
                                @if($icon)
                                    <x-icon :name="$icon" class="h-5 w-5" />
                                @else
                                    <svg class="h-5 w-5 text-palm-950 opacity-80" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3C6.9 3 3 6.6 3 11c0 2.1.9 4 2.4 5.4L4.5 21l4.4-1.9c1 .3 2 .4 3.1.4 5.1 0 9-3.6 9-8.5S17.1 3 12 3z"/></svg>
                                @endif
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-xs text-palm-900/55">{{ $label }}</span>
                                <span class="block truncate font-semibold text-palm-950">{{ $value }}</span>
                            </span>
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full border border-palm-900/15 text-palm-950 transition group-hover:border-palm-950 group-hover:bg-palm-950 group-hover:text-white">{!! $isExternal ? $upRight : $arrow !!}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 max-w-md space-y-4 text-sm leading-relaxed text-palm-900/70" data-reveal>
                <p>Pesan dibaca langsung oleh tim kami di Ubud dan dibalas lewat email dalam satu hari kerja.</p>
                <p>Sudah punya kode pesanan? Status, pembatalan, dan ulasan bisa Anda urus sendiri lewat {!! $link(route('booking.lookup'), 'Cek Pesanan') !!}.</p>
                <p>Sedang menginap dan butuh bantuan segera? Telepon atau WhatsApp <a href="tel:{{ $whatsapp['tel'] }}" class="whitespace-nowrap font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800">{{ $whatsapp['label'] }}</a> kapan saja, termasuk di luar jam kantor.</p>
            </div>
        </div>

        {{-- Tujuan #kirim-pesan: tombol di atas, FAQ, dan "Kode hilang?" di Cek Pesanan langsung mendarat di form --}}
        <div id="kirim-pesan" class="scroll-mt-28 lg:col-span-7 lg:border-l lg:border-palm-900/10 lg:pl-10">
            @if(is_array($sent))
                {{-- Pengganti form setelah pesan tersimpan (ContactController::store) --}}
                <div class="rounded-[20px] border border-sand-200 bg-white p-6 sm:p-10" role="status" data-reveal>
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-palm-100 text-palm-800" aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <h3 class="mt-6 text-2xl font-semibold tracking-tight text-palm-950">Pesan Anda sudah kami terima.</h3>
                    <p class="mt-3 max-w-lg text-sm leading-relaxed text-palm-900/75">
                        Terima kasih, {{ $sent['name'] ?? '' }}. Balasan kami kirim ke <span class="break-all font-semibold text-palm-950">{{ $sent['email'] ?? '' }}</span> dalam satu hari kerja. Bila mendesak, hubungi kami lewat <a href="{{ $waLink }}" target="_blank" rel="noopener" class="font-semibold text-palm-800 underline decoration-palm-800/30 underline-offset-4 transition hover:decoration-palm-800">WhatsApp</a>.
                    </p>
                    <a href="{{ route('contact') }}#kirim-pesan" class="{{ $pillLight }} mt-8">Tulis pesan lain</a>
                </div>
            @else
                <form method="POST" action="{{ route('contact.store') }}"
                      x-data="{ busy: false, subject: @js($selected), hints: @js($hints) }" @submit="busy = true" @pageshow.window="busy = false" data-reveal>
                    @csrf

                    <fieldset>
                        <legend class="{{ $fieldLabel }} mb-2.5">Tentang apa pesan Anda? <span class="text-clay-600" aria-hidden="true">*</span></legend>
                        <div class="flex flex-wrap gap-2">
                            @foreach($subjects as $key => $label)
                                {{-- Radio transparan menutupi pilihannya, jadi klik, fokus keyboard, dan pesan "wajib dipilih" dari browser tetap di tempatnya --}}
                                <label class="relative">
                                    <input type="radio" name="subject" value="{{ $key }}" x-model="subject" @checked($selected === $key) required
                                           @if($firstError === 'subject' && $loop->first) autofocus @endif
                                           class="peer absolute inset-0 h-full w-full cursor-pointer appearance-none rounded-full opacity-0">
                                    <span class="inline-flex items-center rounded-full border border-palm-900/15 bg-white px-4 py-2 text-[13px] font-medium text-palm-900/80 transition peer-hover:border-palm-900/40 peer-checked:border-palm-950 peer-checked:bg-palm-950 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-palm-500 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-sand-100">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('subject')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </fieldset>

                    <div class="mt-6">
                        <label class="{{ $fieldLabel }}" for="c-message">Pesan <span class="text-clay-600" aria-hidden="true">*</span></label>
                        <textarea id="c-message" name="message" rows="6" minlength="10" maxlength="3000" required @if($firstError === 'message') autofocus @endif
                                  class="{{ $input }} @error('message') !border-red-400 @enderror"
                                  placeholder="{{ $hints[$selected] ?? $hints[''] }}" :placeholder="hints[subject] || hints['']">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="{{ $fieldLabel }}" for="c-name">Nama <span class="text-clay-600" aria-hidden="true">*</span></label>
                            <input id="c-name" name="name" type="text" maxlength="100" autocomplete="name" value="{{ old('name', auth()->user()?->name) }}" required
                                   @if($firstError === 'name') autofocus @endif
                                   class="{{ $input }} @error('name') !border-red-400 @enderror" placeholder="Nama lengkap">
                            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="{{ $fieldLabel }}" for="c-email">Email <span class="text-clay-600" aria-hidden="true">*</span></label>
                            <input id="c-email" name="email" type="email" maxlength="150" autocomplete="email" value="{{ old('email', auth()->user()?->email) }}" required
                                   @if($firstError === 'email') autofocus @endif
                                   class="{{ $input }} @error('email') !border-red-400 @enderror" placeholder="nama@email.com">
                            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="{{ $fieldLabel }}" for="c-phone">WhatsApp / telepon <span class="font-normal text-palm-900/50">(opsional)</span></label>
                            <input id="c-phone" name="phone" type="tel" maxlength="30" autocomplete="tel" value="{{ old('phone', auth()->user()?->phone) }}"
                                   @if($firstError === 'phone') autofocus @endif
                                   class="{{ $input }} @error('phone') !border-red-400 @enderror" placeholder="+62 812-…">
                            @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col gap-4 border-t border-palm-900/10 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs leading-relaxed text-palm-900/55 sm:max-w-xs">Data ini hanya kami pakai untuk membalas pesan Anda.</p>
                        <button type="submit" :disabled="busy" class="{{ $pillDark }} w-full px-8 py-3.5 text-sm disabled:opacity-60 sm:w-auto">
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

<!-- Jam kantor: panel gelap membulat, seperti "Empat langkah" di Tentang Kami -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid items-center gap-10 rounded-[28px] bg-palm-950 px-5 py-10 text-sand-100 sm:p-10 lg:grid-cols-2 lg:gap-14 lg:p-14">
        <div>
            <h2 class="max-w-md text-3xl font-light leading-tight tracking-tight text-white sm:text-4xl" data-reveal="mist">Ada orang di kantor, <span class="font-semibold">enam hari seminggu.</span></h2>
            <p class="mt-4 max-w-md text-sm leading-relaxed text-sand-200/70" data-reveal>Semua jam dalam WITA (GMT+8), satu jam lebih cepat dari WIB. Pesan yang masuk di luar jam ini kami balas begitu kantor buka.</p>

            {{-- Status dihitung dari jam Bali saat halaman dibuka --}}
            <div class="mt-7" data-reveal>
                <p class="inline-flex items-center gap-2.5 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-sand-50">
                    <span class="relative flex h-2 w-2 flex-shrink-0" aria-hidden="true">
                        @if($isOpen)
                            <span class="absolute inline-flex h-full w-full rounded-full bg-palm-300 opacity-70 motion-safe:animate-ping"></span>
                        @endif
                        <span @class(['relative inline-flex h-2 w-2 rounded-full', 'bg-palm-300' => $isOpen, 'bg-clay-300' => ! $isOpen])></span>
                    </span>
                    <span>{{ $isOpen ? 'Kantor buka sekarang' : 'Kantor sedang tutup' }} · {{ $status }}</span>
                </p>
            </div>

            <dl class="mt-5 space-y-2">
                @foreach($hourRows as [$label, $days])
                    @php
                        $rowHours = $hours[$days[0]];
                        $isToday = in_array($now->dayOfWeekIso, $days, true);
                    @endphp
                    <div @class(['flex items-center justify-between gap-4 rounded-2xl px-5 py-3.5 text-sm', 'bg-sand-50 text-palm-950' => $isToday, 'bg-white/[0.06]' => ! $isToday]) data-reveal>
                        <dt class="flex flex-wrap items-center gap-x-3 gap-y-1 font-semibold">
                            {{ $label }}
                            @if($isToday)
                                <span class="rounded-full bg-clay-100 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-clay-700">Hari ini</span>
                            @endif
                        </dt>
                        <dd @class(['whitespace-nowrap', 'font-semibold' => $isToday, 'text-sand-100/65' => ! $isToday])>
                            {{ $rowHours ? $clock($rowHours[0]).' – '.$clock($rowHours[1]) : 'Tutup' }}
                        </dd>
                    </div>
                @endforeach
                <div class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 px-5 py-3.5 text-sm" data-reveal>
                    <dt class="font-semibold">Tamu yang sedang menginap</dt>
                    <dd class="whitespace-nowrap text-sand-100/65">24 jam</dd>
                </div>
            </dl>
        </div>

        <div class="overflow-hidden rounded-[20px] bg-palm-900" data-reveal>
            <img src="{{ $u('1557093793-d149a38a1be8', 900, 900) }}"
                 srcset="{{ $u('1557093793-d149a38a1be8', 600, 600) }} 600w, {{ $u('1557093793-d149a38a1be8', 900, 900) }} 900w, {{ $u('1557093793-d149a38a1be8', 1200, 1200) }} 1200w"
                 sizes="(min-width: 1280px) 560px, (min-width: 1024px) 45vw, 100vw" alt="Dua orang berjalan di pematang sawah berundak dekat sebuah gubuk di Bali" loading="lazy"
                 class="aspect-[4/3] w-full object-cover lg:aspect-square">
        </div>
    </div>
</section>

<!-- Lokasi kantor: peta membulat dengan kartu alamat di atasnya (layar lebar) atau di bawahnya (HP) -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <h2 class="{{ $heading }} text-center" data-reveal="mist">Temukan kami <span class="font-semibold">di Ubud</span></h2>
    <p class="mx-auto mt-3 max-w-md text-center text-sm text-palm-900/60" data-reveal>Kantor kami kecil, jadi kabari dulu sebelum mampir agar ada yang menyambut Anda.</p>
    <div class="relative mt-12" data-reveal>
        {{-- Peta baru dimuat saat hampir terlihat (skrip di bawah), agar tidak menahan event load halaman.
             Tanpa JavaScript, iframe di <noscript> yang tampil. --}}
        <div class="h-[22rem] overflow-hidden rounded-[28px] bg-sand-200 grayscale-[25%] sm:h-[28rem] lg:h-[32rem]" data-map="{{ $mapEmbed }}">
            <noscript><iframe src="{{ $mapEmbed }}" title="Peta lokasi kantor Bali Villa di Jalan Raya Ubud" class="block h-full w-full"></iframe></noscript>
        </div>
        <div class="mt-4 rounded-[20px] border border-sand-200 bg-white p-6 lg:absolute lg:bottom-6 lg:left-6 lg:mt-0 lg:w-[22rem] lg:border-white/70 lg:bg-white/85 lg:shadow-soft lg:backdrop-blur-md">
            <p class="text-xs text-palm-900/55">Kantor Bali Villa</p>
            <address class="mt-1 font-semibold not-italic leading-relaxed text-palm-950">
                @foreach($address as $line)
                    {{ $line }}@if(! $loop->last)<br>@endif
                @endforeach
            </address>
            <a href="{{ $mapsLink }}" target="_blank" rel="noopener" class="{{ $pillDark }} mt-5">Buka di Google Maps {!! $upRight !!}</a>
        </div>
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
</section>

<!-- Pertanyaan umum -->
<section id="faq" class="mx-auto mt-24 max-w-7xl scroll-mt-24 px-4 sm:px-6 lg:px-8">
    <h2 class="{{ $heading }} text-center" data-reveal="mist">Pertanyaan <span class="font-semibold">umum</span></h2>
    <p class="mx-auto mt-3 max-w-md text-center text-sm text-palm-900/60" data-reveal>Mungkin jawabannya sudah ada di sini.</p>
    <dl class="mt-12 grid gap-4 md:grid-cols-2">
        @foreach($faq as [$question, $answer])
            <div class="rounded-[20px] border border-sand-200 bg-white p-6 sm:p-7" data-reveal>
                <dt class="font-semibold text-palm-950">{{ $question }}</dt>
                <dd class="mt-2 text-sm leading-relaxed text-palm-900/70">{!! $answer !!}</dd>
            </div>
        @endforeach
    </dl>
    <p class="mt-8 text-center text-sm text-palm-900/70" data-reveal>Belum terjawab? {!! $link('#kirim-pesan', 'Kirim pesan') !!} dan kami bantu.</p>
</section>

<!-- Ajakan: panel kaca di atas foto, seperti banner beranda -->
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="relative isolate flex min-h-[22rem] items-center justify-center overflow-hidden rounded-[28px] px-4 py-14" data-reveal>
        <img src="{{ $u('1531662439848-a7ed93c51468', 1600, 700) }}" alt="" loading="lazy" class="absolute inset-0 -z-10 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-palm-950/15"></div>
        <div class="max-w-md rounded-[20px] bg-white/75 p-8 text-center backdrop-blur-md">
            <h2 class="text-2xl font-semibold text-palm-950">Saatnya memilih villa Anda.</h2>
            <p class="mt-3 text-sm leading-relaxed text-palm-900/70">Bandingkan villa menurut kawasan, harga, dan rating, lalu pesan tanpa akun.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('villas.index') }}" class="inline-flex items-center rounded-full bg-palm-950 px-5 py-2.5 text-xs font-semibold text-sand-50 transition hover:bg-black">Lihat villa</a>
                <a href="{{ route('booking.lookup') }}" class="inline-flex items-center rounded-full border border-palm-900/20 bg-white px-5 py-2.5 text-xs font-semibold text-palm-950 transition hover:border-palm-900">Cek pesanan</a>
            </div>
        </div>
    </div>
</section>

@endsection
