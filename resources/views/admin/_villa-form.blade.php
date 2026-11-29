@php
    /** @var \App\Models\Villa|null $villa */
    $villa = $villa ?? null;
    $isEdit = $villa !== null;

    // amenities/rules bisa tersimpan sebagai string atau array (cast json)
    $toText = fn ($v) => is_array($v) ? implode(', ', $v) : (string) $v;

    $policyOptions = [
        'flexible' => 'Fleksibel - gratis hingga 7 hari sebelum check-in',
        'moderate' => 'Moderat - gratis hingga 3 hari sebelum check-in',
        'strict'   => 'Ketat - gratis hingga 1 hari sebelum check-in',
    ];
    $currentPolicy = (string) old('cancellation_policy', $villa->cancellation_policy ?? '');
    $isActive = (bool) old('is_active', $villa->is_active ?? true);
@endphp

<form method="POST" action="{{ $action }}"
      x-data="{ busy: false, url: @js(old('image_url', $villa->image_url ?? '')), broken: false }"
      @submit="busy = true" @pageshow.window="busy = false"
      class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    {{-- Kolom yang salah bisa berada di luar layar, jadi beri tahu juga di bagian atas --}}
    @if($errors->any())
        <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700 lg:col-span-3">
            Periksa kembali isian yang ditandai.
        </div>
    @endif

    <!-- Main -->
    <div class="space-y-6 lg:col-span-2">

        <div class="card p-6 sm:p-8">
            <h2 class="font-display text-xl font-semibold text-palm-900">Informasi dasar</h2>
            <div class="mt-6 space-y-5">
                <div>
                    <label class="label" for="name">Nama villa <span class="text-red-500">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $villa->name ?? '') }}" placeholder="Contoh: Villa Tropical Paradise"
                           class="field @error('name') !border-red-400 @enderror" required>
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="location">Lokasi <span class="text-red-500">*</span></label>
                    <input id="location" type="text" name="location" value="{{ old('location', $villa->location ?? '') }}" placeholder="Contoh: Ubud"
                           class="field @error('location') !border-red-400 @enderror" required>
                    @error('location')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="description">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea id="description" name="description" rows="5" placeholder="Deskripsikan villa dengan detail dan menarik..."
                              class="field @error('description') !border-red-400 @enderror" required>{{ old('description', $villa->description ?? '') }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card p-6 sm:p-8">
            <h2 class="font-display text-xl font-semibold text-palm-900">Harga &amp; kapasitas</h2>
            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="label" for="price_per_night">Harga per malam (Rp) <span class="text-red-500">*</span></label>
                    <input id="price_per_night" type="number" name="price_per_night" min="0" step="any" value="{{ old('price_per_night', $villa->price_per_night ?? '') }}" placeholder="500000"
                           class="field @error('price_per_night') !border-red-400 @enderror" required>
                    @error('price_per_night')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="bedrooms">Kamar tidur <span class="text-red-500">*</span></label>
                    <input id="bedrooms" type="number" name="bedrooms" min="1" value="{{ old('bedrooms', $villa->bedrooms ?? '') }}" placeholder="3"
                           class="field @error('bedrooms') !border-red-400 @enderror" required>
                    @error('bedrooms')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="bathrooms">Kamar mandi <span class="text-red-500">*</span></label>
                    <input id="bathrooms" type="number" name="bathrooms" min="1" value="{{ old('bathrooms', $villa->bathrooms ?? '') }}" placeholder="2"
                           class="field @error('bathrooms') !border-red-400 @enderror" required>
                    @error('bathrooms')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="capacity">Kapasitas tamu <span class="text-red-500">*</span></label>
                    <input id="capacity" type="number" name="capacity" min="1" value="{{ old('capacity', $villa->capacity ?? '') }}" placeholder="8"
                           class="field @error('capacity') !border-red-400 @enderror" required>
                    @error('capacity')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card p-6 sm:p-8">
            <h2 class="font-display text-xl font-semibold text-palm-900">Detail tambahan</h2>
            <div class="mt-6 space-y-5">
                <div>
                    <label class="label" for="amenities">Fasilitas <span class="font-normal normal-case tracking-normal text-palm-900/45">(pisahkan dengan koma)</span></label>
                    <textarea id="amenities" name="amenities" rows="3" placeholder="WiFi, AC, Kolam renang, Dapur"
                              class="field @error('amenities') !border-red-400 @enderror">{{ old('amenities', $toText($villa->amenities ?? '')) }}</textarea>
                    @error('amenities')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="rules">Peraturan villa <span class="font-normal normal-case tracking-normal text-palm-900/45">(pisahkan dengan koma)</span></label>
                    <textarea id="rules" name="rules" rows="3" placeholder="Check-in 14:00, Check-out 11:00, Dilarang merokok"
                              class="field @error('rules') !border-red-400 @enderror">{{ old('rules', $toText($villa->rules ?? '')) }}</textarea>
                    @error('rules')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="cancellation_policy">Kebijakan pembatalan</label>
                    <select id="cancellation_policy" name="cancellation_policy" class="field @error('cancellation_policy') !border-red-400 @enderror">
                        <option value="">Pilih kebijakan pembatalan</option>
                        @foreach($policyOptions as $value => $label)
                            <option value="{{ $value }}" @selected($currentPolicy === $value)>{{ $label }}</option>
                        @endforeach
                        @if($currentPolicy !== '' && ! array_key_exists($currentPolicy, $policyOptions))
                            <option value="{{ $currentPolicy }}" selected>{{ \Illuminate\Support\Str::limit($currentPolicy, 80) }}</option>
                        @endif
                    </select>
                    @error('cancellation_policy')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">

        <div class="card p-6">
            <h2 class="font-display text-xl font-semibold text-palm-900">Foto villa</h2>
            <div class="mt-4 aspect-[4/3] overflow-hidden rounded-2xl bg-sand-100">
                <img x-show="url && !broken" x-cloak :src="url" x-on:error="broken = true" alt="Pratinjau foto villa" class="h-full w-full object-cover">
                <div x-show="!url || broken" class="flex h-full w-full flex-col items-center justify-center gap-2 text-palm-900/40">
                    <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.6-4.6a2 2 0 012.8 0L16 16m-2-2l1.6-1.6a2 2 0 012.8 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="text-xs" x-text="broken ? 'Gambar tidak dapat dimuat' : 'Belum ada foto'"></span>
                </div>
            </div>
            <div class="mt-4">
                <label class="label" for="image_url">URL gambar</label>
                <input id="image_url" type="url" name="image_url" x-model="url" @input="broken = false" placeholder="https://example.com/foto.jpg"
                       class="field @error('image_url') !border-red-400 @enderror">
                @error('image_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="card p-6">
            <h2 class="font-display text-xl font-semibold text-palm-900">Status</h2>

            @if($isEdit)
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-sand-100 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-palm-900/55">Rating</p>
                        <p class="mt-1 font-display text-2xl font-semibold text-palm-900">{{ number_format($villa->rating, 1) }}<span class="text-sm text-palm-900/50"> / 5</span></p>
                    </div>
                    <div class="rounded-xl bg-sand-100 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-palm-900/55">Ulasan</p>
                        <p class="mt-1 font-display text-2xl font-semibold text-palm-900">{{ $villa->review_count }}</p>
                    </div>
                </div>
                <p class="mt-3 text-xs text-palm-900/50">Rating dan jumlah ulasan dihitung otomatis dari ulasan tamu.</p>
            @endif

            <label class="mt-5 flex cursor-pointer items-start gap-3 rounded-xl border border-sand-200 p-4 transition hover:border-palm-300">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked($isActive) class="mt-0.5 h-5 w-5 rounded border-sand-300 text-palm-700 focus:ring-palm-500">
                <span>
                    <span class="block text-sm font-semibold text-palm-900">Villa aktif</span>
                    <span class="mt-0.5 block text-xs text-palm-900/55">Villa aktif tampil di halaman customer dan bisa dipesan.</span>
                </span>
            </label>
            @error('is_active')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col gap-3">
            <button type="submit" :disabled="busy" class="btn-solid w-full !py-3.5">
                <svg x-show="busy" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                <span x-text="busy ? 'Memproses...' : @js($isEdit ? 'Simpan perubahan' : 'Tambah villa')">{{ $isEdit ? 'Simpan perubahan' : 'Tambah villa' }}</span>
            </button>
            <a href="{{ route('admin.villas') }}" class="btn-ghost w-full">Batal</a>
        </div>
    </div>
</form>
