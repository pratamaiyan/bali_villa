@props(['title' => 'Konfirmasi', 'message' => 'Apakah Anda yakin?', 'buttonText' => 'Hapus', 'cancelText' => 'Batal', 'id' => 'modal-' . uniqid()])

<div id="{{ $id }}" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl max-w-sm w-full mx-4">
        <!-- Header -->
        <div class="bg-red-50 border-b border-red-100 px-6 py-4 rounded-t-xl">
            <h3 class="text-lg font-bold text-red-900 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ $title }}
            </h3>
        </div>

        <!-- Body -->
        <div class="px-6 py-4">
            <p class="text-gray-700">{{ $message }}</p>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 border-t border-gray-100 px-6 py-4 rounded-b-xl flex gap-3 justify-end">
            <button
                type="button"
                onclick="document.getElementById('{{ $id }}').classList.add('hidden')"
                class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition font-semibold"
            >
                {{ $cancelText }}
            </button>
            <button
                type="button"
                onclick="document.getElementById('{{ $id }}-form').submit()"
                class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-semibold"
            >
                {{ $buttonText }}
            </button>
        </div>
    </div>

    <!-- Hidden Form -->
    <div style="display: none;">
        <form id="{{ $id }}-form">
            {{ $slot }}
        </form>
    </div>
</div>

<script>
    function openConfirmModal{{ str_replace('-', '_', $id) }}() {
        document.getElementById('{{ $id }}').classList.remove('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('{{ $id }}').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.getElementById('{{ $id }}').classList.add('hidden');
        }
    });
</script>