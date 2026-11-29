@props([
    'action',
    'method' => 'POST',
    'title' => 'Konfirmasi',
    'message' => 'Apakah Anda yakin?',
    'confirm' => 'Ya, lanjutkan',
    'tone' => 'danger',
])
{{-- Pemicu ditempatkan di slot "trigger". Dialog dipindah ke <body> (teleport) agar aman di dalam tabel/form lain. --}}
<div x-data="{ open: false }" class="inline-block" @keydown.escape.window="open = false">
    <span @click="open = true">{{ $trigger }}</span>

    <template x-teleport="body">
        <div x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4" role="dialog" aria-modal="true">
            <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-palm-950/50 backdrop-blur-sm"></div>

            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 class="relative w-full max-w-md rounded-3xl bg-white p-7 shadow-lift">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $tone === 'danger' ? 'bg-red-100 text-red-600' : 'bg-palm-100 text-palm-700' }}">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.4 17.6A2 2 0 004.1 20.6h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
                </div>
                <h3 class="mt-5 font-display text-2xl font-semibold text-palm-900">{{ $title }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-palm-900/70">{{ $message }}</p>

                <form method="POST" action="{{ $action }}" class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    @csrf
                    @if(strtoupper($method) !== 'POST')
                        @method($method)
                    @endif
                    <button type="button" @click="open = false" class="btn-ghost !py-2.5">Batal</button>
                    <button type="submit" class="{{ $tone === 'danger' ? 'btn-danger-solid' : 'btn-solid' }} !py-2.5">{{ $confirm }}</button>
                </form>
            </div>
        </div>
    </template>
</div>
