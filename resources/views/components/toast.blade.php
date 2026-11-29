<!-- Toast Notification -->
<div x-data="{
    show: false,
    message: '',
    type: 'success',
    timer: null,
    init() {
        document.addEventListener('showToast', (e) => {
            this.message = e.detail.message;
            this.type = e.detail.type || 'success';
            this.show = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.show = false, 4000);
        });
    }
}"
x-show="show"
x-cloak
x-transition:enter="transition ease-out duration-300"
x-transition:enter-start="opacity-0 -translate-y-2"
x-transition:enter-end="opacity-100 translate-y-0"
x-transition:leave="transition ease-in duration-200"
x-transition:leave-start="opacity-100"
x-transition:leave-end="opacity-0"
class="fixed top-20 right-4 left-4 sm:left-auto sm:right-6 z-[60] sm:w-96"
role="status" aria-live="polite">

    <div class="flex items-start gap-3 rounded-2xl border bg-white px-4 py-3.5 shadow-lift"
        :class="{
            'border-palm-200': type === 'success',
            'border-red-200': type === 'error',
            'border-sky-200': type === 'info',
            'border-amber-200': type === 'warning'
        }">

        <div class="mt-0.5 flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full"
            :class="{
                'bg-palm-100 text-palm-700': type === 'success',
                'bg-red-100 text-red-600': type === 'error',
                'bg-sky-100 text-sky-600': type === 'info',
                'bg-amber-100 text-amber-600': type === 'warning'
            }">
            <template x-if="type === 'success'">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </template>
            <template x-if="type !== 'success'">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3.5h.01"/></svg>
            </template>
        </div>

        <p class="flex-1 pt-0.5 text-sm font-medium text-palm-950" x-text="message"></p>

        <button @click="show = false" class="text-palm-900/40 transition hover:text-palm-900" aria-label="Tutup">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>
</div>
<style>[x-cloak]{display:none !important}</style>
