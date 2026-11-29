@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-50 py-8">
    <div class="max-w-2xl mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Edit Review</h1>
            <p class="text-gray-600">Perbarui review villa</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form id="editReviewForm" method="POST" action="{{ route('admin.review.update', \->id) }}">
                @csrf
                @method('PUT')
                
                <!-- Reviewer Name Field -->
                <div class="mb-6">
                    <label for="reviewer_name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Reviewer
                    </label>
                    <input 
                        type="text" 
                        id="reviewer_name" 
                        name="reviewer_name" 
                        value="{{ old('reviewer_name', \->reviewer_name) }}"
                        placeholder="Masukkan nama reviewer"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                        required
                    >
                    @error('reviewer_name')
                        <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                    @enderror
                </div>

                <!-- Email Field -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email', \->email) }}"
                        placeholder="Masukkan email"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                        required
                    >
                    @error('email')
                        <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                    @enderror
                </div>

                <!-- Villa Field -->
                <div class="mb-6">
                    <label for="villa_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Villa
                    </label>
                    <select 
                        id="villa_id" 
                        name="villa_id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                        required
                    >
                        <option value="">Pilih Villa</option>
                        @foreach(\ as \)
                            <option value="{{ \->id }}" {{ old('villa_id', \->villa_id) == \->id ? 'selected' : '' }}>
                                {{ \->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('villa_id')
                        <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                    @enderror
                </div>

                <!-- Rating Field -->
                <div class="mb-6">
                    <label for="rating" class="block text-sm font-semibold text-gray-700 mb-2">
                        Rating (1-5)
                    </label>
                    <select 
                        id="rating" 
                        name="rating" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                        required
                    >
                        <option value="">Pilih Rating</option>
                        <option value="5" {{ old('rating', \->rating) == '5' ? 'selected' : '' }}>????? 5 - Sangat Memuaskan</option>
                        <option value="4" {{ old('rating', \->rating) == '4' ? 'selected' : '' }}>???? 4 - Memuaskan</option>
                        <option value="3" {{ old('rating', \->rating) == '3' ? 'selected' : '' }}>??? 3 - Cukup</option>
                        <option value="2" {{ old('rating', \->rating) == '2' ? 'selected' : '' }}>?? 2 - Kurang</option>
                        <option value="1" {{ old('rating', \->rating) == '1' ? 'selected' : '' }}>? 1 - Sangat Kurang</option>
                    </select>
                    @error('rating')
                        <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                    @enderror
                </div>

                <!-- Review Text -->
                <div class="mb-6">
                    <label for="review_text" class="block text-sm font-semibold text-gray-700 mb-2">
                        Isi Review
                    </label>
                    <textarea 
                        id="review_text" 
                        name="review_text" 
                        rows="5"
                        placeholder="Masukkan isi review"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition"
                        required
                    >{{ old('review_text', \->review_text) }}</textarea>
                    @error('review_text')
                        <span class="text-red-500 text-sm mt-1 block">{{ \ }}</span>
                    @enderror
                </div>

                <!-- Would Recommend -->
                <div class="mb-8">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input 
                            type="checkbox" 
                            id="would_recommend" 
                            name="would_recommend" 
                            value="1"
                            {{ old('would_recommend', \->would_recommend) ? 'checked' : '' }}
                            class="w-5 h-5 rounded border-gray-300 text-amber-500 focus:ring-amber-500"
                        >
                        <span class="text-sm font-semibold text-gray-700">Saya merekomendasikan villa ini</span>
                    </label>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    <button 
                        type="submit" 
                        class="flex items-center justify-center gap-2 flex-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold py-3 rounded-lg hover:shadow-lg transition duration-200"
                    >
                        <span id="submitIcon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                        <span id="submitText">Simpan Perubahan</span>
                    </button>
                    <a 
                        href="{{ route('admin.reviews') }}" 
                        class="flex-1 bg-gray-200 text-gray-800 font-semibold py-3 rounded-lg hover:bg-gray-300 transition text-center"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const form = document.getElementById('editReviewForm');
    let isSubmitting = false;

    form.addEventListener('submit', function(e) {
        if (isSubmitting) {
            e.preventDefault();
            return;
        }

        isSubmitting = true;
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const submitIcon = document.getElementById('submitIcon');
        const submitText = document.getElementById('submitText');
        
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.7';
        
        submitIcon.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
        submitText.textContent = 'Memproses...';
    });
</script>
@endsection
